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

    /**
     * @var bool
     */
    protected $content_plugin;

    /**
     * @var bool
     */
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
        $this->content_plugin = JPluginHelper::isEnabled('content', 'pixtracker');
        $this->system_plugin  = JPluginHelper::isEnabled('system', 'pixanalytic');

        // Check for errors.
        if (count($errors = $this->get('Errors'))) {
            throw new Exception(implode("\n", $errors));
        }

        PixTrackerHelper::addSubmenu('tags');

        $this->addToolbar();

        $this->sidebar = JHtmlSidebar::render();
        parent::display($tpl);
    }

    protected function addToolbar()
    {
        $state = $this->get('State');
        $canDo = PixTrackerHelper::getActions();

        JToolBarHelper::title(JText::_('COM_PIXTRACKER_TITLE_TAGS'), 'tags.png');

        if ($canDo->get('core.create')) {
            JToolBarHelper::addNew('tag.add', 'JTOOLBAR_NEW');
            JToolbarHelper::custom('tags.duplicate', 'copy.png', 'copy_f2.png', 'JTOOLBAR_DUPLICATE', true);
        }

        if ($canDo->get('core.edit')) {
            JToolBarHelper::editList('tag.edit', 'JTOOLBAR_EDIT');
        }

        if ($canDo->get('core.edit.state')) {
            JToolBarHelper::custom('tags.publish', 'publish.png', 'publish_f2.png', 'JTOOLBAR_PUBLISH', true);
            JToolBarHelper::custom(
                'tags.unpublish',
                'unpublish.png',
                'unpublish_f2.png',
                'JTOOLBAR_UNPUBLISH',
                true
            );

            JToolBarHelper::divider();

            if ($state->get('filter.state') == -2 && $canDo->get('core.delete')) {
                JToolBarHelper::deleteList('', 'tags.delete', 'JTOOLBAR_EMPTY_TRASH');

            } else {
                JToolBarHelper::trash('tags.trash', 'JTOOLBAR_TRASH');
            }

            JToolBarHelper::archiveList('tags.archive', 'JTOOLBAR_ARCHIVE');

        }

        if ($canDo->get('core.admin')) {
            JToolBarHelper::preferences('com_pixtracker');
        }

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
            JText::_('PLG_CONTENT_PIXANALYTIC'),
            'index.php?option=com_plugins&task=plugin.edit&extension_id=' . PixTrackerHelper::getShackAnalyticsPluginId('content',
                'pixanalytic')
        );

        JHtmlSidebar::addEntry(
            JText::_('PLG_SYSTEM_PIXCOOKIESRESTRICT'),
            'index.php?option=com_plugins&task=plugin.edit&extension_id=' . PixTrackerHelper::getShackAnalyticsPluginId('system',
                'pixcookiesrestrict')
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
