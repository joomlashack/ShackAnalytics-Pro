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

class ModPixCookiesRestrictHelper
{
    protected static $_isCookiesAllowed = null;

    public static function init($params)
    {
        if ($params->get('pix_style') == 'legacy' || $params->get('pix_style') == null) {
            $document = JFactory::getDocument();
            $document->addStyleSheet(JURI::base() . 'modules/mod_pixcookies_restrict/media/css/pix_cookies_restrict.css');
        }
    }

    public static function isCookiesAllowed()
    {
        if (self::$_isCookiesAllowed == null) {
            self::$_isCookiesAllowed = JRequest::getBool('pixCookieRestrictIsAllow', false, 'cookie');
        }
        return self::$_isCookiesAllowed;
    }

    public static function setCookiesAllowed($isAllowed = true)
    {
        self::$_isCookiesAllowed = $isAllowed;

        $plugin       = JPluginHelper::getPlugin('system', 'pixcookiesrestrict');
        $pluginParams = new JRegistry();
        $pluginParams->loadString($plugin->params);
        $days = (int)$pluginParams->get('days_to_keep_the_cookie', 365);

        $conf   = JFactory::getConfig();
        $domain = $conf->get('config.cookie_domain', '');
        $path   = $conf->get('config.cookie_path', '/');
        setcookie('pixCookieRestrictIsAllow', self::$_isCookiesAllowed, time() + (int)$days * 86400, $path, $domain);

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
