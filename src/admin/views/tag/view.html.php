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
use Alledia\Framework\Joomla\View\Admin\AbstractForm;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Toolbar\ToolbarHelper;

defined('_JEXEC') or die();

class PixTrackerViewTag extends AbstractForm
{
    /**
     * @var object
     */
    protected $item = null;

    /**
     * @var object[]
     */
    protected $content_items = null;

    /**
     * @var object[]
     */
    protected $menu_items = null;

    /**
     * Display the view
     *
     * @param string $tpl Template name
     *
     * @return void
     *
     * @throws Exception
     */
    public function display($tpl = null)
    {
        $this->state         = $this->get('State');
        $this->item          = $this->get('Item');
        $this->form          = $this->get('Form');
        $this->content_items = $this->getModel()->getContentItems($this->item->pixtracker_tag_id);
        $this->menu_items    = $this->getModel()->getMenuItems($this->item->pixtracker_tag_id);

        // Check for errors.
        if (count($errors = $this->get('Errors'))) {
            throw new Exception(implode("\n", $errors));
        }

        HTMLHelper::_('jquery.framework');
        HTMLHelper::_('script', 'com_pixtracker/pixtracker.js', ['relative' => true]);

        $this->addToolbar();

        parent::display($tpl);
    }

    /**
     * Add the page title and toolbar.
     *
     * @return void
     *
     * @throws Exception
     */
    protected function addToolbar()
    {
        $this->app->input->set('hidemainmenu', true);

        $user  = Factory::getUser();
        $isNew = ($this->item->pixtracker_tag_id == 0);

        if (isset($this->item->checked_out)) {
            $checkedOut = !($this->item->checked_out == 0 || $this->item->checked_out == $user->get('id'));
        } else {
            $checkedOut = false;
        }

        $canDo = PixTrackerHelper::getActions();

        if ($isNew) {
            ToolbarHelper::title(Text::_('COM_PIXTRACKER_TITLE_TAG_NEW'), 'tag.png');
        } else {
            ToolbarHelper::title(Text::_('COM_PIXTRACKER_TITLE_TAG_EDIT'), 'tag.png');
        }

        if (!$checkedOut && ($canDo->get('core.edit') || ($canDo->get('core.create')))) {
            ToolbarHelper::apply('tag.apply');
            ToolbarHelper::save('tag.save');
        }

        if (!$checkedOut && ($canDo->get('core.create'))) {
            ToolbarHelper::custom('tag.save2new', 'save-new.png', 'save-new_f2.png', 'JTOOLBAR_SAVE_AND_NEW', false);
        }

        // If an existing item, can save to a copy.
        if (!$isNew && $canDo->get('core.create')) {
            ToolbarHelper::custom('tag.save2copy', 'save-copy.png', 'save-copy_f2.png', 'JTOOLBAR_SAVE_AS_COPY',
                false);
        }

        if (empty($this->item->id)) {
            ToolbarHelper::cancel('tag.cancel', 'JTOOLBAR_CANCEL');
        } else {
            ToolbarHelper::cancel('tag.cancel', 'JTOOLBAR_CLOSE');
        }
    }

    /**
     * @param object $item
     * @param string $type
     *
     * @return string
     */
    protected function createItemLink(object $item, string $type): string
    {
        $type   = strtolower($type);
        $task   = array_search($type, [
            'article.edit' => 'article',
            'item.edit'    => 'menu'
        ]);
        $option = array_search($type,
            [
                'com_content' => 'article',
                'com_menus'   => 'menu'
            ]);

        return HTMLHelper::_(
            'link',
            'index.php?' . http_build_query([
                'option' => $option,
                'task'   => $task,
                'id'     => $item->id,
            ]),
            $item->title,
            [
                'target' => '_blank'
            ]
        );
    }
}
