<?php
/**
 * @package   ShackAnalytics-Pro
 * @contact   www.joomlashack.com, help@joomlashack.com
 * @copyright 2003-2017 You Rock AB All Rights Reserved.
 * @copyright 2018-2019 Joomlashack.com. All rights reserved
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

class PixTrackerViewTags extends JViewLegacy
{
    /**
     * @var object[]
     */
    protected $items = null;

    /**
     * @var JPagination
     */
    protected $pagination = null;

    /**
     * @var JObject
     */
    protected $state = null;

    /**
     * @var string
     */
    protected $extra_sidebar = '';

    protected $content_plugin;

    protected $system_plugin;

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
        $this->state          = $this->get('State');
        $this->items          = $this->get('Items');
        $this->pagination     = $this->get('Pagination');
        $this->content_plugin = PixTrackerHelper::isEnabled('content', 'pixtracker');
        $this->system_plugin  = PixTrackerHelper::isEnabled('system', 'pixanalytic');

        // Check for errors.
        if (count($errors = $this->get('Errors'))) {
            throw new Exception(implode("\n", $errors));
        }

        PixTrackerHelper::addSubmenu('tags');

        $this->addToolbar();

        $this->sidebar = JHtmlSidebar::render();
        parent::display($tpl);
    }

    /**
     * Add the page title and toolbar.
     *
     * @return void
     *
     * @since    1.6
     */
    protected function addToolbar()
    {
        require_once JPATH_COMPONENT . '/helpers/pixtracker.php';

        $state = $this->get('State');
        $canDo = PixTrackerHelper::getActions($state->get('filter.category_id'));

        JToolBarHelper::title(JText::_('COM_PIXTRACKER_TITLE_TAGS'), 'tags.png');

        // Check if the form exists before showing the add/edit buttons
        $formPath = JPATH_COMPONENT_ADMINISTRATOR . '/views/tag';

        if (file_exists($formPath)) {
            if ($canDo->get('core.create')) {
                JToolBarHelper::addNew('tag.add', 'JTOOLBAR_NEW');
                JToolbarHelper::custom('tags.duplicate', 'copy.png', 'copy_f2.png', 'JTOOLBAR_DUPLICATE', true);
            }

            if ($canDo->get('core.edit') && isset($this->items[0])) {
                JToolBarHelper::editList('tag.edit', 'JTOOLBAR_EDIT');
            }
        }

        if ($canDo->get('core.edit.state')) {
            if (isset($this->items[0]->state)) {
                JToolBarHelper::divider();
                JToolBarHelper::custom('tags.publish', 'publish.png', 'publish_f2.png', 'JTOOLBAR_PUBLISH', true);
                JToolBarHelper::custom('tags.unpublish', 'unpublish.png', 'unpublish_f2.png', 'JTOOLBAR_UNPUBLISH',
                    true);
            } elseif (isset($this->items[0])) {
                // If this component does not use state then show a direct delete button as we can not trash
                JToolBarHelper::deleteList('', 'tags.delete', 'JTOOLBAR_DELETE');
            }

            if (isset($this->items[0]->state)) {
                JToolBarHelper::divider();
                JToolBarHelper::archiveList('tags.archive', 'JTOOLBAR_ARCHIVE');
            }

            if (isset($this->items[0]->checked_out)) {
                JToolBarHelper::custom('tags.checkin', 'checkin.png', 'checkin_f2.png', 'JTOOLBAR_CHECKIN', true);
            }
        }

        // Show trash and delete for components that uses the state field
        if (isset($this->items[0]->state)) {
            if ($state->get('filter.state') == -2 && $canDo->get('core.delete')) {
                JToolBarHelper::deleteList('', 'tags.delete', 'JTOOLBAR_EMPTY_TRASH');
                JToolBarHelper::divider();
            } elseif ($canDo->get('core.edit.state')) {
                JToolBarHelper::trash('tags.trash', 'JTOOLBAR_TRASH');
                JToolBarHelper::divider();
            }
        }

        if ($canDo->get('core.admin')) {
            JToolBarHelper::preferences('com_pixtracker');
        }

        // Set sidebar action - New in 3.0
        JHtmlSidebar::setAction('index.php?option=com_pixtracker&view=tags');

        JHtmlSidebar::addFilter(
            JText::_('JOPTION_SELECT_PUBLISHED'),
            'filter_published',
            JHtml::_(
                'select.options',
                JHtml::_('jgrid.publishedOptions'),
                "value",
                "text",
                $this->state->get('filter.state'),
                true
            )
        );

       JHtmlSidebar::addEntry(
            'Shack Analytics System Plugin',
            'index.php?option=com_plugins&task=plugin.edit&extension_id=' . PixTrackerHelper::getShackAnalyticsPluginId('system','pixanalytic')
        );

        JHtmlSidebar::addEntry(
            'Shack Analytics Content Plugin',
            'index.php?option=com_plugins&task=plugin.edit&extension_id=' . PixTrackerHelper::getShackAnalyticsPluginId('content','pixanalytic')
        );

        JHtmlSidebar::addEntry(
            'Shack Tracker Content Plugin',
            'index.php?option=com_plugins&task=plugin.edit&extension_id=' . PixTrackerHelper::getShackAnalyticsPluginId('content','pixtracker')
        );
    }

    /**
     * Method to order fields
     *
     * @return string[]
     */
    protected function getSortFields()
    {
        return array(
            'a.`pixtracker_tag_id`' => JText::_('COM_PIXTRACKER_TAGS_PIXTRACKER_TAG_ID'),
            'a.`name`'              => JText::_('COM_PIXTRACKER_TAGS_NAME'),
            'a.`ordering`'          => JText::_('JGRID_HEADING_ORDERING'),
            'a.`state`'             => JText::_('JSTATUS'),
        );
    }
}
