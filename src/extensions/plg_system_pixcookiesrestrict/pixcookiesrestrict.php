<?php
/**
 * @package   ShackAnalytics-Pro
 * @contact   www.joomlashack.com, help@joomlashack.com
 * @copyright 2003-2017 You Rock AB All Rights Reserved.
 * @copyright 2018-2019 Joomlashack.com. All rights reserved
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

use Joomla\CMS\Application\CMSApplication;

defined('_JEXEC') or die;

jimport('joomla.application.web.webclient');

class plgSystemPixCookiesRestrict extends JPlugin
{
    protected $autoloadLanguage = true;

    /**
     * @var CMSApplication
     */
    protected $app = null;

    public function onAfterInitialise()
    {
        if ($this->app->isClient('administrator') || JDEBUG) {
            return;
        }

        if ($this->app->input->post->getInt('pixCookieRestrictIsAllow', -1) == 1) {
            if (JLoader::import('modules.mod_pixcookies_restrict.helper', JPATH_ROOT)) {
                ModPixCookiesRestrictHelper::setCookiesAllowed(true);
            }

        } elseif ($this->app->input->post->getInt('pixCookieRestrictIsAllow', -1) == 0) {
            if (JLoader::import('modules.mod_pixcookies_restrict.helper', JPATH_ROOT)) {
                ModPixCookiesRestrictHelper::setCookiesAllowed(false);
            }
        }

        $this->preventCookies();
    }

    public function onAfterModuleList(&$modules)
    {
        foreach ($modules as $key => $row) {
            if ($row->module == 'mod_pixcookies_restrict') {
                $params = json_decode($row->params);
                if (($params->layout == '_:accept' && ModPixCookiesRestrictHelper::isCookiesAllowed())
                    || ($params->layout == '_:reject' && !ModPixCookiesRestrictHelper::isCookiesAllowed())
                ) {
                    unset($modules[$key]);
                }
            }
        }
    }

    public function onBeforeRender()
    {
        if ($this->app->isClient('administrator') || JDEBUG) {
            return;
        }

        if ($this->isPreventCookiesNeed()) {
            $messages = $this->app->getMessageQueue();
            if (count($messages)) {
                $this->app->enqueueMessage(JText::_('PLG_SYSTEM_PIXCOOKIESRESTRICT_WARNING'), 'warning');
            }
            $this->addScripts();
        }
    }

    public function onAfterRender()
    {
        if ($this->app->isClient('administrator') || JDEBUG) {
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
            $doc     = $this->app->getBody();
            $doc     = preg_replace($pattern, '<!-- ' . JText::_('PLG_SYSTEM_PIXCOOKIESRESTRICT_CUTED') . ' -->', $doc);

            $this->app->setBody($doc);

            if (function_exists('headers_list')) {
                $headers = headers_list();
                $conf    = JFactory::getConfig();

                foreach ($headers as $header) {
                    if (preg_match('/Set-Cookie/', $header)) {
                        $parts = explode(';', $header);
                        $name  = '';
                        $path  = $conf->get('config.cookie_path', '/');

                        foreach ($parts as $part) {
                            $part = trim($part);
                            if (preg_match('/Set-Cookie: /', $part)) {
                                $name = substr($part, stripos($part, 'Set-Cookie: ') + 12);
                                $name = substr($name, 0, strpos($name, '='));
                            }

                            if (preg_match('/path=/', $part)) {
                                $path = substr($part, 5);
                            }

                        }
                        if ($adminCookieName != $name && trim($name) != '') {
                            header(
                                sprintf(
                                    'Set-Cookie: %s=deleted; expires=Thu, 01-Jan-1970 00:00:01 GMT; path=%s',
                                    $name,
                                    $path
                                ),
                                true
                            );

                            header(
                                sprintf(
                                    'Set-Cookie: %s=deleted; expires=Thu, 01-Jan-1970 00:00:01 GMT; path=%s; domain=.%s',
                                    $name,
                                    $path,
                                    $_SERVER['HTTP_HOST']
                                ),
                                true
                            );
                        }
                    }
                }
            }

        } else {
            $scripts = $this->params->get('scripts', '');
            if ($scripts != '') {
                $body = $this->app->getBody();
                $body = str_ireplace('</body>', $scripts . '</body>', $body);
                $this->app->setBody($body);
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

        JHtml::_('script', 'modules/mod_pixcookies_restrict/media/js/pix_cookies_restrict.js');
        $doc->addScriptDeclaration("var pixCookieRestrict_isCookiesDeleteJs={$isCookiesDeleteJs};");

        $adminCookieName = self::getAdminCookieName();
        $excludeList     = $this->params->get('is_exclude_admin_cookie', 1) ? "'{$adminCookieName}'" : "";
        $doc->addScriptDeclaration("var pixCookieRestrict_excludeFromDelList=[{$excludeList}];");

        $doc->addScriptDeclaration(
            sprintf(
                'var pixCookieRestrict_days_to_keep_cookie=%s;',
                (int)$this->params->get('days_to_keep_the_cookie', 365)
            )
        );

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
        return MD5(JApplicationHelper::getHash('administrator'));
    }
}
