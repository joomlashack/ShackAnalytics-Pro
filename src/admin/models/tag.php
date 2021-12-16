<?php
/**
 * @package   ShackAnalytics-Pro
 * @contact   www.joomlashack.com, help@joomlashack.com
 * @copyright 2003-2017 You Rock AB All Rights Reserved.
 * @copyright 2018-2021 Joomlashack.com. All rights reserved
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 *
 * This file is part of ShackAnalytics-Pro.
 *
 * ShackAnalytics-Pro is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 2 of the License, or
 * (at your option) any later version.
 *
 * ShackAnalytics-Pro is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with ShackAnalytics-Pro.  If not, see <http://www.gnu.org/licenses/>.
 */

use Alledia\Framework\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\AdminModel;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\CMS\Table\Table;

defined('_JEXEC') or die();

class PixTrackerModelTag extends AdminModel
{
    /**
     * @inheritdoc
     */
    protected $text_prefix = 'COM_PIXTRACKER';

    /**
     * @var object
     */
    protected $item = null;

    /**
     * @var array[]
     */
    protected $contentItems = [];

    /**
     * @var array[]
     */
    protected $menuItems = [];

    /**
     * @var string[]
     */
    protected $categories = null;

    /**
     * @var string[]
     */
    protected $viewLevels = null;

    /**
     * @var string[]
     */
    protected $menuTypes = null;

    /**
     * @inheritDoc
     */
    public function getTable($name = 'Tag', $prefix = 'PixTrackerTable', $options = [])
    {
        return Table::getInstance($name, $prefix, $options);
    }

    /**
     * @inheritDoc
     */
    public function getForm($data = [], $loadData = true)
    {
        $form = $this->loadForm(
            'com_pixtracker.tag',
            'tag',
            [
                'control'   => 'jform',
                'load_data' => $loadData
            ]
        );

        if (empty($form)) {
            return null;
        }

        return $form;
    }

    /**
     * @inheritDoc
     * @throws Exception
     */
    protected function loadFormData()
    {
        $data = Factory::getApplication()->getUserState('com_pixtracker.edit.tag.data', []);

        if (empty($data)) {
            if ($this->item === null) {
                $this->item = $this->getItem();
            }

            $data = $this->item;
        }

        return $data;
    }

    /**
     * @inheritDoc
     * @throws Exception
     */
    public function save($data)
    {
        if (empty($data['pixtracker_tag_id'])) {
            $data['ordering'] = $this->getTable()->getNextOrder();
        }

        return parent::save($data);
    }

    /**
     * Method to duplicate a Tag
     *
     * @param int[] $pks An array of primary key IDs.
     *
     * @return bool
     * @throws Exception
     */
    public function duplicate(array $pks): bool
    {
        $user = Factory::getUser();

        if (!$user->authorise('core.create', 'com_pixtracker')) {
            throw new Exception(Text::_('JERROR_CORE_CREATE_NOT_PERMITTED'));
        }

        $dispatcher = Factory::getDispatcher();
        $context    = $this->option . '.' . $this->name;

        // Include the plugins for the save events.
        PluginHelper::importPlugin($this->events_map['save']);

        $table = $this->getTable();

        foreach ($pks as $pk) {
            if ($table->load($pk, true)) {
                $table->pixtracker_tag_id = 0;

                if (!$table->check()) {
                    throw new Exception($table->getError());
                }

                $result = $dispatcher->trigger($this->event_before_save, [$context, $table, true]);

                if (in_array(false, $result, true) || !$table->store()) {
                    throw new Exception($table->getError());
                }

                $dispatcher->trigger($this->event_after_save, [$context, $table, true]);
            } else {
                throw new Exception($table->getError());
            }
        }

        $this->cleanCache();

        return true;
    }

    /**
     * @param ?int $id
     *
     * @return object[]
     */
    public function getContentItems(?int $id = null): array
    {
        if ($id == null) {
            return [];
        }

        if ($id && isset($this->contentItems[$id]) == false) {
            $db    = Factory::getDbo();
            $query = $db->getQuery(true);
            $query->select('c.*')
                ->from('#__pixtracker_content pc')
                ->innerJoin('#__content c ON c.id = pc.content_id')
                ->where([
                    'pc.pixtracker_tag_id = ' . $id,
                    'c.state IN (0,1)'
                ]);

            $this->contentItems[$id] = $db->setQuery($query)->loadObjectList();
            $this->prepareContentItems($this->contentItems[$id]);
        }

        return $this->contentItems[$id] ?? [];
    }

    /**
     * @param ?int $id
     *
     * @return object[]
     */
    public function getMenuItems(?int $id = null): array
    {
        if ($id && isset($this->menuItems[$id]) == false) {
            $db    = Factory::getDbo();
            $query = $db->getQuery(true)
                ->select('m.*')
                ->from('#__pixtracker_content pc')
                ->innerJoin('#__menu m ON m.id = pc.menu_id')
                ->where([
                    'pc.pixtracker_tag_id = ' . $id,
                    'm.published IN (0,1)'
                ]);

            $this->menuItems[$id] = $db->setQuery($query)->loadObjectList();

            $this->prepareMenuItems($this->menuItems[$id]);
        }

        return $this->menuItems[$id] ?? [];
    }

    /**
     * @param object[] $contentItems
     *
     * @return void
     */
    protected function prepareContentItems(array &$contentItems)
    {
        $categories = $this->getCategories();
        $viewLevels = $this->getViewLevels();

        foreach ($contentItems as &$contentItem) {
            $contentItem->catid  = $categories[$contentItem->catid];
            $contentItem->access = $viewLevels[$contentItem->access];
        }

        $this->sortTagArray($contentItems, ['catid', 'title']);
    }

    /**
     * @param object[] $menuItems
     *
     * @return void
     */
    protected function prepareMenuItems(array &$menuItems)
    {
        $menuTypes  = $this->getMenuTypes();
        $viewLevels = $this->getViewLevels();

        foreach ($menuItems as &$menuItem) {
            $menuItem->menutype = $menuTypes[$menuItem->menutype];
            $menuItem->access   = $viewLevels[$menuItem->access];
        }

        $this->sortTagArray($menuItems, ['menutype', 'title']);
    }

    /**
     * @return string[]
     */
    protected function getCategories(): array
    {
        if ($this->categories === null) {
            $db = $this->getDbo();

            $query = $db->getQuery(true)
                ->select($db->quoteName(['id', 'title']))
                ->from($db->quoteName('#__categories'));

            $this->categories = $db->setQuery($query)->loadAssocList('id', 'title');
        }

        return $this->categories;
    }

    /**
     * @return string[]
     */
    protected function getMenuTypes(): array
    {
        if ($this->menuTypes === null) {
            $db = $this->getDbo();

            $query = $db->getQuery(true)
                ->select($db->quoteName(['menutype', 'title']))
                ->from($db->quoteName('#__menu_types'));

            $this->menuTypes = $db->setQuery($query)->loadAssocList('menutype', 'title');
        }

        return $this->menuTypes;
    }

    /**
     * @return string[]
     */
    protected function getViewLevels(): array
    {
        if ($this->viewLevels === null) {
            $db = $this->getDbo();

            $query = $db->getQuery(true)
                ->select($db->quoteName(['id', 'title']))
                ->from($db->quoteName('#__viewlevels'));

            $this->viewLevels = $db->setQuery($query)->loadAssocList('id', 'title');
        }

        return $this->viewLevels;
    }

    /**
     * @param object[] $array
     * @param string[] $props
     *
     * @return void
     */
    protected function sortTagArray(array &$array, array $props)
    {
        usort($array, function ($a, $b) use ($props) {
            for ($i = 1; $i < count($props); $i++) {
                if ($a->$props[$i - 1] == $b->$props[$i - 1]) {
                    return $a->$props[$i] > $b->$props[$i] ? 1 : -1;
                }
            }

            return $a->$props[0] > $b->$props[0] ? 1 : -1;
        });
    }
}
