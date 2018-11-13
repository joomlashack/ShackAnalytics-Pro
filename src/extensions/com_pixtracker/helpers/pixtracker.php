<?php
/**
 * @author          Joomlashack <help@joomlashack.com>
 * @link            https://www.joomlashack.com
 * @copyright       Copyright © You Rock AB 2003-2017 All Rights Reserved.
 * @copyright       © Joomlashack 2018 All rights reserved
 * @license         GNU General Public License version 2 or later; see LICENSE.txt
 */

// No direct access
defined('_JEXEC') or die;

/**
 * Pixanalytic helper.
 *
 * @since  1.6
 */
class PixTrackerHelper
{
    public static function isEnabled($folder, $element)
    {
        $db    = JFactory::getDbo();
        $query = $db->getQuery(true);
        $query->select('enabled')
            ->from('#__extensions')
            ->where('folder = ' . $db->q($folder))
            ->where('element = ' . $db->q($element));
        $db->setQuery($query);
        //echo (string)$query; die();
        $result = (boolean)$db->loadResult();
        return $result;
    }

    /**
     * Configure the Linkbar.
     *
     * @param   string $vName string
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

    }

    /**
     * Gets a list of the actions that can be performed.
     *
     * @return    JObject
     *
     * @since    1.6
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
}
