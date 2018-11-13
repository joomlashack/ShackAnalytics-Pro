<?php
/**
 * @author          Joomlashack <help@joomlashack.com>
 * @link            https://www.joomlashack.com
 * @copyright       Copyright © You Rock AB 2003-2017 All Rights Reserved.
 * @copyright       © Joomlashack 2018 All rights reserved
 * @license         GNU General Public License version 2 or later; see LICENSE.txt
 */

// no direct access
defined('_JEXEC') or die;

jimport('joomla.application.web.webclient');

class plgSystemPixCookiesRestrict extends JPlugin
{
    public function __construct(&$subject, $config)
    {
        parent::__construct($subject, $config);
        $this->loadLanguage();
    }

    public function onAfterInitialise()
    {
        $app = JFactory::getApplication();
        if ($app->isAdmin() || JDEBUG) {
            return;
        }

        if (JRequest::getInt('pixCookieRestrictIsAllow', -1, 'POST') == 1) {
            if (JLoader::import('modules.mod_pixcookies_restrict.helper', JPATH_ROOT)) {
                ModPixCookiesRestrictHelper::setCookiesAllowed(true);
            }
        } else {
            if (JRequest::getInt('pixCookieRestrictIsAllow', -1, 'POST') == 0) {
                if (JLoader::import('modules.mod_pixcookies_restrict.helper', JPATH_ROOT)) {
                    ModPixCookiesRestrictHelper::setCookiesAllowed(false);
                }
            }
        }

        $this->preventCookies();
    }

    public function onAfterModuleList(&$modules)
    {
        /*
                if( $this->isPreventCookiesNeed() )
                    return;
        */
        foreach ($modules as $key => $row) {
            if ($row->module == 'mod_pixcookies_restrict') {
                $params = json_decode($row->params);
                if (($params->layout == '_:accept' && ModPixCookiesRestrictHelper::isCookiesAllowed()) || ($params->layout == '_:reject' && !ModPixCookiesRestrictHelper::isCookiesAllowed())) {
                    unset($modules[$key]);
                }
            }
        }
    }

    public function onBeforeRender()
    {
        $app = JFactory::getApplication();
        if ($app->isAdmin() || JDEBUG) {
            return;
        }
        if ($this->isPreventCookiesNeed()) {
            $messages = $app->getMessageQueue();
            if (count($messages)) {
//				$appl->enqueueMessage(JText::_('PLG_SYSTEM_PIXCOOKIESRESTRICT_WARNING'),'message');
                $app->enqueueMessage(JText::_('PLG_SYSTEM_PIXCOOKIESRESTRICT_WARNING'), 'warning');
            }
            $this->addScripts();
        }

    }

    public function onAfterRender()
    {
        $app = JFactory::getApplication();
        if ($app->isAdmin() || JDEBUG) {
            return;
        }

        $this->preventCookies();
    }

    private function isPreventCookiesNeed()
    {
        if (JLoader::import('modules.mod_pixcookies_restrict.helper', JPATH_ROOT)) {
            return !ModPixCookiesRestrictHelper::isCookiesAllowed();
        }
        return true;
    }

    private function preventCookies()
    {
        if ($this->isPreventCookiesNeed()) {
            header('Set-Cookie:', true);
            $adminCookieName = self::getAdminCookieName();
            foreach ($_COOKIE as $name => $value) {
                if ($adminCookieName != $name) {
                    setcookie($name, '', time() - 1000);
                    setcookie($name, '', time() - 1000, '/');
                    setcookie($name, '', time() - 1000, '/', '.' . $_SERVER['HTTP_HOST']);
                }
            }
            $pattern = "/<meta.*http-equiv\s*=\s*[\'\"]?Set-Cookie[\'\"]?.*>/i";
            $doc     = JResponse::getBody();
            $doc     = preg_replace($pattern, '<!-- ' . JText::_('PLG_SYSTEM_PIXCOOKIESRESTRICT_CUTED') . ' -->', $doc);
            JResponse::setBody($doc);

            if (function_exists('headers_list')) {
                $headers = headers_list();
                $conf    = JFactory::getConfig();

                foreach ($headers as $header) {
                    if (preg_match('/Set-Cookie/', $header)) {
                        $parts  = explode(';', $header);
                        $name   = '';
                        $time   = 0;
                        $domain = $conf->get('config.cookie_domain', '');
                        $path   = $conf->get('config.cookie_path', '/');

                        foreach ($parts as $part) {
                            $part = trim($part);
                            if (preg_match('/Set-Cookie: /', $part)) {
                                $name = substr($part, stripos($part, 'Set-Cookie: ') + 12);
                                $name = substr($name, 0, strpos($name, '='));
                            }
                            /*if( preg_match( '/expires=/', $part ) )
                            {
                                $time = time( substr( $part, 8 ) );
                            }*/
                            if (preg_match('/path=/', $part)) {
                                $path = substr($part, 5);
                            }

                        }
                        if ($adminCookieName != $name && trim($name) != '') {
                            header('Set-Cookie: ' . $name . '=deleted; expires=Thu, 01-Jan-1970 00:00:01 GMT; path=' . $path,
                                true);
                            header('Set-Cookie: ' . $name . '=deleted; expires=Thu, 01-Jan-1970 00:00:01 GMT; path=' . $path . '; domain=.' . $_SERVER['HTTP_HOST'],
                                true);
                        }
                    }
                }
            }
        } else {
            $scripts = $this->params->get('scripts', '');
            if ($scripts != '') {
                $body = JFactory::getApplication()->getBody();
                $body = str_ireplace('</body>', $scripts . '</body>', $body);
                JFactory::getApplication()->setBody($body);
            }
        }
    }

    private function addScripts()
    {
        $isCookiesDeleteJs = $this->params->get('is_cookies_delete_js', 1) ? 'true' : 'false';
        if (!$isCookiesDeleteJs) {
            return;
        }

        $doc = JFactory::getDocument();
        $doc->addScript(JURI::root() . 'modules/mod_pixcookies_restrict/media/js/pix_cookies_restrict.js');
        $doc->addScriptDeclaration("var pixCookieRestrict_isCookiesDeleteJs={$isCookiesDeleteJs};");
        $adminCookieName = self::getAdminCookieName();
        $excludeList     = $this->params->get('is_exclude_admin_cookie', 1) ? "'{$adminCookieName}'" : "";
        $doc->addScriptDeclaration("var pixCookieRestrict_excludeFromDelList=[{$excludeList}];");

        $doc->addScriptDeclaration('var pixCookieRestrict_days_to_keep_cookie=' . (int)$this->params->get('days_to_keep_the_cookie',
                365) . ';');

        if ($isCookiesDeleteJs) {
            $webClient = new JWebClient();
            if ($webClient->browser == 19 || $webClient->browser == 17) {
                $doc->addScriptDeclaration('Object.defineProperty(document, "cookie", ' .
                    '{' .
                    'get : function ()' .
                    '{' .
                    'return "";' .
                    '},' .
                    'set : function (val)' .
                    '{' .
                    //'console.log( "fångad ie/chrome" );'.
                    '}' .
                    '});');
            } else {
                $doc->addScriptDeclaration('document.__defineGetter__("cookie", function ()' .
                    '{' .
                    'return "";' .
                    '});');
                $doc->addScriptDeclaration('document.__defineSetter__("cookie", function (val)' .
                    '{' .
                    //'console.log( "fångad" );'.
                    '});');
            }
        }

    }

    public static function getAdminCookieName()
    {
        return MD5(JApplication::getHash('administrator'));
    }
}
