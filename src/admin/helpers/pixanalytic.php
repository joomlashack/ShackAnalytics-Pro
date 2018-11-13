<?php

/**
 * @version    CVS: 0.0.1
 * @package    Com_Pixanalytic
 * @contact    www.joomlashack.com, help@joomlashack.com
 * @copyright  Copyright © You Rock AB 2003-2017 All Rights Reserved.
 * @copyright  2018 Joomlashack. All rights reserved
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */
// No direct access
defined('_JEXEC') or die;

/**
 * Pixanalytic helper.
 *
 * @since  1.6
 */
class PixanalyticHelper
{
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
            JText::_('COM_PIXANALYTIC_TITLE_TAGS'),
            'index.php?option=com_pixanalytic&view=tags',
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

        $assetName = 'com_pixanalytic';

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
