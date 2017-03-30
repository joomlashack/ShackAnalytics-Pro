<?php
/**
* @author		Johan Sundell <johan@pixpro.net>
* @link			https://www.pixpro.net/labs
* @copyright	Copyright © You Rock AB 2003-2017 All Rights Reserved.
* @license		GNU General Public License version 2 or later; see LICENSE.txt
*/
 
// no direct access
defined('_JEXEC') or die('Restricted access');

$show_reject_form = intval( $params->get( 'show_reject_form', 0 ) ) ? 'true' : 'false';

require JModuleHelper::getLayoutPath( 'mod_pixcookies_restrict', 'accept' );
require JModuleHelper::getLayoutPath( 'mod_pixcookies_restrict', 'reject' );
