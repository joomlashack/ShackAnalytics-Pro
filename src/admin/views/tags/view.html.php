<?php

/**
 * @package   ShackAnalytics-Pro
 * @contact   www.joomlashack.com, help@joomlashack.com
 * @copyright 2003-2017 You Rock AB All Rights Reserved.
 * @copyright 2018-2025 Joomlashack.com. All rights reserved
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

defined('_JEXEC') or die();

use Alledia\Framework\Joomla\View\Admin\AbstractList;
use Joomla\CMS\HTML\Helpers\Sidebar;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\CMS\Toolbar\ToolbarHelper;

class PixTrackerViewTags extends AbstractList
{
    /**
     * Shim for Component Creator?
     *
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
     * @inheritDoc
     */
    public function display($tpl = null)
    {
        $this->model         = $this->getModel();
        $this->state         = $this->model->getState();
        $this->items         = $this->model->getItems();
        $this->pagination    = $this->model->getPagination();
        $this->filterForm    = $this->model->getFilterForm();
        $this->activeFilters = $this->model->getActiveFilters();

        $this->content_plugin = PluginHelper::isEnabled('content', 'pixtracker');
        $this->system_plugin  = PluginHelper::isEnabled('system', 'pixanalytic');

        PixTrackerHelper::addSubmenu('tags');

        $this->addToolbar();

        $this->sidebar = Sidebar::render();
        // Shim for Component Creator?
        if ($this->extra_sidebar) {
            $this->sidebar .= $this->extra_sidebar;
        }

        $pluginErrors = [];
        if (empty($this->content_plugin)) {
            $pluginErrors[] = Text::_('COM_PIXTRACKER_PLUGIN_ERROR_CONTENT');
        }
        if (empty($this->system_plugin)) {
            $pluginErrors[] = Text::_('COM_PIXTRACKER_PLUGIN_ERROR_SYSTEM');
        }
        if ($pluginErrors) {
            $msg = sprintf(
                '%s<ul><li>%s</li></ul>',
                Text::_('COM_PIXTRACKER_PLUGIN_ERROR'),
                join('</li><li>', $pluginErrors)
            );
            $this->app->enqueueMessage($msg, 'warning');
        }

        parent::display($tpl);
    }

    /**
     * @return void
     */
    protected function addToolbar()
    {
        $state = $this->get('State');
        $canDo = PixTrackerHelper::getActions();

        ToolbarHelper::title(Text::_('COM_PIXTRACKER_TITLE_TAGS'), 'tags.png');

        if ($canDo->get('core.create')) {
            ToolbarHelper::addNew('tag.add');
            ToolbarHelper::custom('tags.duplicate', 'copy.png', 'copy_f2.png', 'JTOOLBAR_DUPLICATE', true);
        }

        if ($canDo->get('core.edit')) {
            ToolbarHelper::editList('tag.edit');
        }

        if ($canDo->get('core.edit.state')) {
            ToolbarHelper::custom('tags.publish', 'publish.png', 'publish_f2.png', 'JTOOLBAR_PUBLISH', true);
            ToolbarHelper::custom(
                'tags.unpublish',
                'unpublish.png',
                'unpublish_f2.png',
                'JTOOLBAR_UNPUBLISH',
                true
            );

            ToolbarHelper::divider();

            if ($state->get('filter.state') == -2 && $canDo->get('core.delete')) {
                ToolbarHelper::deleteList('', 'tags.delete', 'JTOOLBAR_EMPTY_TRASH');

            } else {
                ToolbarHelper::trash('tags.trash');
            }

            ToolbarHelper::archiveList('tags.archive');

        }

        if ($canDo->get('core.admin')) {
            ToolbarHelper::preferences('com_pixtracker');
        }

        Sidebar::setAction('index.php?option=com_pixtracker&view=tags');
    }
}
