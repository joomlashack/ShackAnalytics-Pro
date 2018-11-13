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

require_once dirname(__FILE__) . '/helper.php';

//if (!ModPixCookiesRestrictHelper::isCookiesAllowed()){

ModPixCookiesRestrictHelper::init($params);

$moduleclass_sfx = htmlspecialchars($params->get('moduleclass_sfx'));

$pixCookiesRestrictText = "";
if ((boolean)$params->get('show_text_field', 1)) {
    $pixCookiesRestrictText = $params->get('text');
}
$pixCookiesRestrictBtnLabel       = htmlspecialchars($params->get('accept_button_label'));
$pixCookiesRestrictLinkLabel      = htmlspecialchars($params->get('link_title'));
$pixCookiesRestrictBtnRejectLabel = htmlspecialchars($params->get('reject_button_label'));

$menu                       = JFActory::getApplication()->getMenu();
$menu_item                  = $menu->getItem($params->get('link_href'));
$pixCookiesRestrictLinkHref = $menu_item->link . '&Itemid=' . $menu_item->id;

require JModuleHelper::getLayoutPath('mod_pixcookies_restrict', $params->get('layout', 'default'));
//}

