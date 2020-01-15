<?php
/**
 * @package   ShackAnalytics-Pro
 * @contact   www.joomlashack.com, help@joomlashack.com
 * @copyright 2003-2017 You Rock AB All Rights Reserved.
 * @copyright 2018-2020 Joomlashack.com. All rights reserved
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

defined('_JEXEC') or die;

class PixTrackerModelTag extends JModelAdmin
{
    protected $text_prefix = 'COM_PIXTRACKER';

    protected $item = null;

    public function getTable($type = 'Tag', $prefix = 'PixTrackerTable', $config = array())
    {
        return JTable::getInstance($type, $prefix, $config);
    }

    public function getForm($data = array(), $loadData = true)
    {
        $form = $this->loadForm(
            'com_pixtracker.tag',
            'tag',
            array(
                'control'   => 'jform',
                'load_data' => $loadData
            )
        );

        if (empty($form)) {
            return null;
        }

        return $form;
    }

    protected function loadFormData()
    {
        // Check the session for previously entered form data.
        $data = JFactory::getApplication()->getUserState('com_pixtracker.edit.tag.data', array());

        if (empty($data)) {
            if ($this->item === null) {
                $this->item = $this->getItem();
            }

            $data = $this->item;
        }

        return $data;
    }

    /**
     * Method to duplicate a Tag
     *
     * @param int[] $pks An array of primary key IDs.
     *
     * @return boolean
     * @throws Exception
     */
    public function duplicate(&$pks)
    {
        $user = JFactory::getUser();

        // Access checks.
        if (!$user->authorise('core.create', 'com_pixtracker')) {
            throw new Exception(JText::_('JERROR_CORE_CREATE_NOT_PERMITTED'));
        }

        $dispatcher = JEventDispatcher::getInstance();
        $context    = $this->option . '.' . $this->name;

        // Include the plugins for the save events.
        JPluginHelper::importPlugin($this->events_map['save']);

        $table = $this->getTable();

        foreach ($pks as $pk) {
            if ($table->load($pk, true)) {
                // Reset the id to create a new record.
                $table->pixtracker_tag_id = 0;

                if (!$table->check()) {
                    throw new Exception($table->getError());
                }


                // Trigger the before save event.
                $result = $dispatcher->trigger($this->event_before_save, array($context, &$table, true));

                if (in_array(false, $result, true) || !$table->store()) {
                    throw new Exception($table->getError());
                }

                // Trigger the after save event.
                $dispatcher->trigger($this->event_after_save, array($context, &$table, true));
            } else {
                throw new Exception($table->getError());
            }
        }

        // Clean cache
        $this->cleanCache();

        return true;
    }

    protected function prepareTable($table)
    {
        jimport('joomla.filter.output');

        if (empty($table->id)) {
            // Set ordering to the last item if not set
            if (@$table->ordering === '') {
                $db = JFactory::getDbo();
                $db->setQuery('SELECT MAX(ordering) FROM #__pixtracker_tags');
                $max             = $db->loadResult();
                $table->ordering = $max + 1;
            }
        }
    }

    public function getContentItems($id = null)
    {
        if ($id == null) {
            return array();
        }
        $db    = JFactory::getDbo();
        $query = $db->getQuery(true);
        $query->select('c.*')
            ->from('#__pixtracker_content pc')
            ->innerJoin('#__content c ON c.id = pc.content_id')
            ->where('pc.pixtracker_tag_id = ' . $id);
        return $db->setQuery($query)->loadObjectList();
    }

    public function getMenuItems($id = null)
    {
        if ($id == null) {
            return array();
        }
        $db    = JFactory::getDbo();
        $query = $db->getQuery(true);
        $query->select('m.*')
            ->from('#__pixtracker_content pc')
            ->innerJoin('#__menu m ON m.id = pc.menu_id')
            ->where('pc.pixtracker_tag_id = ' . $id);
        return $db->setQuery($query)->loadObjectList();
    }
}
