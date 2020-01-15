<?php
/**
 * @package   ShackAnalytics-Pro
 * @contact   www.joomlashack.com, help@joomlashack.com
 * @copyright 2003-2017 You Rock AB All Rights Reserved.
 * @copyright 2018-2020 Joomlashack.com. All rights reserved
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

require_once dirname(__FILE__) . '/helper.php';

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

