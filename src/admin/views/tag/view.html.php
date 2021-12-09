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

defined('_JEXEC') or die;

use Alledia\Framework\Joomla\View\Admin\AbstractBase;

class PixTrackerViewTag extends AbstractBase
{
    /**
     * @var object
     */
    protected $item = null;

    protected $content_items = null;

    protected $menu_items = null;

    /**
     * Display the view
     *
     * @param   string $tpl Template name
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

        JHtml::_('jquery.framework');
        JFactory::getDocument()
            ->addScript(JUri::root() . 'administrator/components/com_pixtracker/assets/js/pixtracker.js');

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
        JFactory::getApplication()->input->set('hidemainmenu', true);

        $user  = JFactory::getUser();
        $isNew = ($this->item->pixtracker_tag_id == 0);

        if (isset($this->item->checked_out)) {
            $checkedOut = !($this->item->checked_out == 0 || $this->item->checked_out == $user->get('id'));
        } else {
            $checkedOut = false;
        }

        $canDo = PixTrackerHelper::getActions();

        if ($isNew) {
            JToolBarHelper::title(JText::_('COM_PIXTRACKER_TITLE_TAG_NEW'), 'tag.png');
        } else {
            JToolBarHelper::title(JText::_('COM_PIXTRACKER_TITLE_TAG_EDIT'), 'tag.png');
        }

        // If not checked out, can save the item.
        if (!$checkedOut && ($canDo->get('core.edit') || ($canDo->get('core.create')))) {
            JToolBarHelper::apply('tag.apply', 'JTOOLBAR_APPLY');
            JToolBarHelper::save('tag.save', 'JTOOLBAR_SAVE');
        }

        if (!$checkedOut && ($canDo->get('core.create'))) {
            JToolBarHelper::custom('tag.save2new', 'save-new.png', 'save-new_f2.png', 'JTOOLBAR_SAVE_AND_NEW', false);
        }

        // If an existing item, can save to a copy.
        if (!$isNew && $canDo->get('core.create')) {
            JToolBarHelper::custom('tag.save2copy', 'save-copy.png', 'save-copy_f2.png', 'JTOOLBAR_SAVE_AS_COPY',
                false);
        }

        if (empty($this->item->id)) {
            JToolBarHelper::cancel('tag.cancel', 'JTOOLBAR_CANCEL');
        } else {
            JToolBarHelper::cancel('tag.cancel', 'JTOOLBAR_CLOSE');
        }
    }
}
