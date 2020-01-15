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

use Joomla\Registry\Registry;

defined('_JEXEC') or die();

abstract class ModPixCookiesRestrictHelper
{
    /**
     * @var bool
     */
    protected static $isCookiesAllowed = null;

    /**
     * @param Registry $params
     */
    public static function init($params)
    {
        if ($params->get('pix_style') == 'legacy' || $params->get('pix_style') == null) {
            JHtml::_('stylesheet', 'modules/mod_pixcookies_restrict/media/css/pix_cookies_restrict.css');
        }
    }

    public static function isCookiesAllowed()
    {
        if (self::$isCookiesAllowed == null) {
            self::$isCookiesAllowed = JFactory::getApplication()->input->cookie->getBool(
                'pixCookieRestrictIsAllow',
                false
            );
        }

        return self::$isCookiesAllowed;
    }

    public static function setCookiesAllowed($isAllowed = true)
    {
        self::$isCookiesAllowed = $isAllowed;

        $plugin       = JPluginHelper::getPlugin('system', 'pixcookiesrestrict');
        $pluginParams = new JRegistry();
        $pluginParams->loadString($plugin->params);
        $days = (int)$pluginParams->get('days_to_keep_the_cookie', 365);

        $conf   = JFactory::getConfig();
        $domain = $conf->get('config.cookie_domain', '');
        $path   = $conf->get('config.cookie_path', '/');
        setcookie('pixCookieRestrictIsAllow', self::$isCookiesAllowed, time() + (int)$days * 86400, $path, $domain);

        JFactory::getApplication()->redirect(JURI::current());
    }

    public static function isPluginEnabled()
    {
        $db    = JFactory::getDbo();
        $query = $db->getQuery(true);
        $query->select('enabled')
            ->from('#__extensions')
            ->where('folder = "system"')
            ->where('element = "pixcookiesrestrict"');
        $db->setQuery($query);

        return (boolean)$db->loadResult();
    }
}
