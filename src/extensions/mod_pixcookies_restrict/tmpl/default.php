<?php
/**
 * @author          Joomlashack <help@joomlashack.com>
 * @link            https://www.joomlashack.com
 * @copyright       Copyright © You Rock AB 2003-2017 All Rights Reserved.
 * @copyright       © Joomlashack 2018 All rights reserved
 * @license         GNU General Public License version 2 or later; see LICENSE.txt
 */

// no direct access
defined('_JEXEC') or die('Restricted access');

$show_reject_form = intval($params->get('show_reject_form', 0)) ? 'true' : 'false';

require JModuleHelper::getLayoutPath('mod_pixcookies_restrict', 'accept');
require JModuleHelper::getLayoutPath('mod_pixcookies_restrict', 'reject');
