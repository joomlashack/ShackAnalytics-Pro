<?php
/**
 * @author          Joomlashack <help@joomlashack.com>
 * @link            https://www.joomlashack.com
 * @copyright       Copyright © You Rock AB 2003-2017 All Rights Reserved.
 * @copyright       © Joomlashack 2018 All rights reserved
 * @license         GNU General Public License version 2 or later; see LICENSE.txt
 */

class plgSystemPixCookiesRestrictInstallerScript
{
    /**
     * Constructor
     *
     * @param   JAdapterInstance $adapter The object responsible for running this script
     */
//	public function __constructor(JAdapterInstance $adapter);

    /**
     * Called before any type of action
     *
     * @param   string           $route   Which action is happening (install|uninstall|discover_install)
     * @param   JAdapterInstance $adapter The object responsible for running this script
     *
     * @return  boolean  True on success
     */
//	public function preflight($route, JAdapterInstance $adapter);

    /**
     * Called after any type of action
     *
     * @param   string           $route   Which action is happening (install|uninstall|discover_install)
     * @param   JAdapterInstance $adapter The object responsible for running this script
     *
     * @return  boolean  True on success
     */
//	public function postflight($route, JAdapterInstance $adapter){
//		echo JText::_('PLG_SYSTEM_PIXCOOKIESRESTRICT_FIELD_INSTRUCTION_TEXT');
//	}

    /**
     * Called on installation
     *
     * @param   JAdapterInstance $adapter The object responsible for running this script
     *
     * @return  boolean  True on success
     */
    public function install(JAdapterInstance $adapter)
    {
        $lang = JFactory::getLanguage();
        $res  = $lang->load('plg_system_pixcookiesrestrict.sys', JPATH_ADMINISTRATOR, null, true);
        echo JText::_('PLG_SYSTEM_PIXCOOKIESRESTRICT_INSTALATION_INSTRUCTION_TEXT');
    }

    /**
     * Called on update
     *
     * @param   JAdapterInstance $adapter The object responsible for running this script
     *
     * @return  boolean  True on success
     */
    public function update(JAdapterInstance $adapter)
    {
        $lang = JFactory::getLanguage();
        $res  = $lang->load('plg_system_pixcookiesrestrict.sys', JPATH_ADMINISTRATOR, null, true);
        echo JText::_('PLG_SYSTEM_PIXCOOKIESRESTRICT_INSTALATION_INSTRUCTION_TEXT');
    }

    /**
     * Called on uninstallation
     *
     * @param   JAdapterInstance $adapter The object responsible for running this script
     */
//	public function uninstall(JAdapterInstance $adapter);
}