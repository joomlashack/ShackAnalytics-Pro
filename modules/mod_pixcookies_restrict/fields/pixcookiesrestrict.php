<?php
/**
 * @author Pixpro Labs
 * @copyright (C) 2013 - PixPro Stockholm AB. All rights reserved.
 * @license GNU General Public License version 2 or later; see LICENSE.txt
 */

// no direct access
defined('JPATH_PLATFORM') or die;

class JFormFieldPixcookiesRestrict extends JFormField
{
	protected $type = 'PixcookiesRestrict';
	
	protected function getInput()
	{
		JLoader::import( 'modules.mod_pixcookies_restrict.helper', JPATH_ROOT );
		
		if( ModPixCookiesRestrictHelper::isPluginEnabled() )
			return JText::_( 'MOD_PIXCOOKIES_RESTRICT_PLUGIN_ENABLED' );
		return JText::_( 'MOD_PIXCOOKIES_RESTRICT_PLUGIN_NOT_ENABLED' );
	}
}
