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

defined('_JEXEC') or die();

abstract class PixTrackerHelper
{
    /**
     * Configure the Linkbar.
     *
     * @param string $vName string
     *
     * @return void
     */
    public static function addSubmenu($vName = '')
    {
        JHtmlSidebar::addEntry(
            JText::_('COM_PIXTRACKER_LEGEND_TAGS'),
            'index.php?option=com_pixtracker&view=tags',
            $vName == 'tags'
        );

        static::addPluginSidebarLink('system', 'pixanalytic');
    }

    /**
     * @return    JObject
     */
    public static function getActions()
    {
        $user   = JFactory::getUser();
        $result = new JObject;

        $assetName = 'com_pixtracker';

        $actions = array(
            'core.admin',
            'core.manage',
            'core.create',
            'core.edit',
            'core.edit.own',
            'core.edit.state',
            'core.delete'
        );

        foreach ($actions as $action) {
            $result->set($action, $user->authorise($action, $assetName));
        }

        return $result;
    }

    /**
     * Add an edit link to the sidebar for plugins
     *
     * @param string $type
     * @param string $element
     * @param string $title
     *
     * @return void
     */
    public static function addPluginSidebarLink($type, $element, $title = null)
    {
        if ($plugin = self::getPluginInfo($type, $element)) {
            $extension = "plg_{$type}_{$element}";
            $path      = JPATH_SITE . strtolower("/plugins/{$type}/{$element}");

            JFactory::getLanguage()->load($extension, $path);

            JHtmlSidebar::addEntry(
                JText::_($title ?: $plugin->name),
                'index.php?option=com_plugins&task=plugin.edit&extension_id=' . $plugin->id
            );
        }
    }

    public static function getPluginInfo($type, $element)
    {
        $db = JFactory::getDbo();

        $query = $db->getQuery(true)
            ->select(
                array(
                    'extension_id AS id',
                    'name'
                )
            )
            ->from('#__extensions')
            ->where(
                array(
                    'folder = ' . $db->quote($type),
                    'element =' . $db->quote($element)
                )
            );

        return $db->setQuery($query)->loadObject();
    }
}
