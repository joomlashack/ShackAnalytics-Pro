<?php
/**
 * @author          Joomlashack <help@joomlashack.com>
 *                Claes Holmgren <labs@pixpro.net>
 * @link            https://www.joomlashack.com
 * @copyright       Copyright © You Rock AB 2003-2017 All Rights Reserved.
 * @copyright       © Joomlashack 2018 All rights reserved
 * @license         GNU General Public License version 2 or later; see LICENSE.txt
 */

// No direct access
defined('_JEXEC') or die;

jimport('joomla.application.component.view');

/**
 * View to edit
 *
 * @since  1.6
 */
class PixTrackerViewTag extends JViewLegacy
{
    protected $state;

    protected $item;

    protected $form;

    protected $content_items;

    protected $menu_items;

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
