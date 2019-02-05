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

defined('_JEXEC') or die;

use Joomla\Registry\Registry;

class plgSystemPixanalytic extends JPlugin
{
    protected static $components = array();

    public function onBeforeRender()
    {
        $app = JFactory::getApplication();
        if ($app->isClient('administrator') || JDEBUG) {
            return;
        }

        if ($this->isCookiesAllowed() && /*JComponentHelper::getComponent( 'com_pixtracker', true )->enabled*/
            self::getComponent('com_pixtracker', true)->enabled) {
            $ids   = array();
            $db    = JFactory::getDbo();
            $query = $db->getQuery(true);
            $input = JFactory::getApplication()->input;

            switch ($input->get('option', '')) {
                case 'com_content':
                    $id = (int)$input->getInt('id', 0);
                    $query->select('tbl.pixtracker_tag_id')
                        ->from('#__pixtracker_content tbl')
                        ->where('tbl.content_id = ' . (int)$id);
                    $data = $db->setQuery($query)->loadResult();
                    if ($data) {
                        $ids[] = $data;
                    }
                    break;
            }


            $id = $app->getMenu()->getActive()->id;
            $query->clear();
            $query->select('tbl.pixtracker_tag_id')
                ->from('#__pixtracker_content tbl')
                ->where('tbl.menu_id = ' . (int)$id);
            $data = $db->setQuery($query)->loadResult();
            if ($data) {
                $ids[] = $data;
            }

            $comp_params = JComponentHelper::getParams('com_pixtracker');
            $id          = (int)$comp_params->get('default_id', 0);
            if ($id != 0) {
                $ids[] = $id;
            }

            if (count($ids) > 0) {
                $str = 'tbl.pixtracker_tag_id = ' . implode(' OR tbl.pixtracker_tag_id = ', $ids);
                $query->clear();
                $query->select('tbl.head_script')
                    ->from('#__pixtracker_tags tbl')
                    ->where($str)
                    ->andWhere('tbl.state = 1');

                $data = $db->setQuery($query)->loadColumn();
                //print_r( $data ); die();
                if ($data) {
                    $doc = JFactory::getDocument();
                    $doc->addScriptDeclaration(implode(PHP_EOL, $data));
                    return;
                }

            }
        }
    }

    public function onAfterRender()
    {
        $app = JFactory::getApplication();
        if ($app->isClient('administrator') || JDEBUG) {
            return;
        }

        $params = $this->getParams();

        $script = '';

        if ($params->classicAccountId != '' && $params->classicModeEnabled && $this->isCookiesAllowed()) {

            $script .= "var _gaq = _gaq || [];";

            if ($params->enchancedAttributionEnabled) {
                $script .=
                    "var pluginUrl = '//www.google-analytics.com/plugins/ga/inpage_linkid.js';" .
                    "_gaq.push(['_require', 'inpage_linkid', pluginUrl]);";
            }

            $script .= "_gaq.push(['_setAccount', '{$params->classicAccountId}']);";

            if ($params->classicCookieDomain) {
                $script .= "_gaq.push(['_setDomainName', '{$params->classicCookieDomain}']);";
            }

            $script .= "_gaq.push(['_trackPageview']);";

            $script .=
                "(function() {" .
                "var ga = document.createElement('script');     ga.type = 'text/javascript'; ga.async = true;" .
                "ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';" .
                "var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);" .
                "})();\n";
        }

        if ($params->universalAccountId != '' && $params->universalModeEnabled) {

            if ($params->ipAsClientId) {

                // Ip-as-client_id does not use cookies.
                $script .=
                    "(function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){" .
                    "(i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o)," .
                    "m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)" .
                    "})(window,document,'script','//www.google-analytics.com/analytics.js','_pixGAnalytics');" .
                    "_pixGAnalytics('create', '{$params->universalAccountId}', {cookieDomain: '{$params->universalCookieDomain}', 'storage': 'none', clientId:'{$this->getClientId()}'});" .
                    $params->anonymizeIp .
                    "_pixGAnalytics('send', 'pageview');\n";
            } else {

                // In regular mode we need to be blessed to create cookies
                if ($this->isCookiesAllowed()) {

                    $script .=
                        "(function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){" .
                        "(i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o)," .
                        "m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)" .
                        "})(window,document,'script','//www.google-analytics.com/analytics.js','_pixGAnalytics');" .
                        "_pixGAnalytics('create', '{$params->universalAccountId}', {cookieDomain: '{$params->universalCookieDomain}'});" .
                        $params->anonymizeIp .
                        "_pixGAnalytics('send', 'pageview');\n";
                }
            }
        }

        if (!empty($script)) {
            $script = "\n\n<script type=\"text/javascript\">\n" . $script . "\n</script>\n\n";

            $out = JResponse::getBody();
            $out = $this->str_lreplace('</head>', $script . '</head>', $out);
            JResponse::setBody($out);
        }

        if ($this->isCookiesAllowed() && JComponentHelper::getComponent('com_pixtracker', true)->enabled) {
            $ids   = array();
            $db    = JFactory::getDbo();
            $query = $db->getQuery(true);
            $input = JFactory::getApplication()->input;

            switch ($input->get('option', '')) {
                case 'com_content':
                    $id = (int)$input->getInt('id', 0);
                    $query->select('tbl.pixtracker_tag_id')
                        ->from('#__pixtracker_content tbl')
                        ->where('tbl.content_id = ' . (int)$id);
                    $data = $db->setQuery($query)->loadResult();
                    if ($data) {
                        $ids[] = $data;
                    }
                    break;
            }


            $id = $app->getMenu()->getActive()->id;
            $query->clear();
            $query->select('tbl.pixtracker_tag_id')
                ->from('#__pixtracker_content tbl')
                ->where('tbl.menu_id = ' . (int)$id);
            $data = $db->setQuery($query)->loadResult();
            if ($data) {
                $ids[] = $data;
            }

            $comp_params = JComponentHelper::getParams('com_pixtracker');
            $id          = (int)$comp_params->get('default_id', 0);
            if ($id != 0) {
                $ids[] = $id;
            }

            if (count($ids) > 0) {
                $str = 'tbl.pixtracker_tag_id = ' . implode(' OR tbl.pixtracker_tag_id = ', $ids);
                $query->clear();
                $query->select('tbl.script')
                    ->from('#__pixtracker_tags tbl')
                    ->where($str)
                    ->andWhere('tbl.state = 1');

                $data = $db->setQuery($query)->loadColumn();

                if ($data) {
                    $body = JFactory::getApplication()->getBody();
                    $body = str_ireplace('</body>', implode(PHP_EOL, $data) . '</body>', $body);
                    JFactory::getApplication()->setBody($body);
                    return;
                }

            }
        }
    }

    private function str_lreplace($search, $replace, $subject)
    {
        return preg_replace('~(.*)' . preg_quote($search, '~') . '~', '$1' . $replace, $subject, 1);
    }

    private function isCookiesAllowed()
    {
        if (JLoader::import('modules.mod_pixcookies_restrict.helper', JPATH_ROOT)) {
            return ModPixCookiesRestrictHelper::isCookiesAllowed() || !ModPixCookiesRestrictHelper::isPluginEnabled();
        }
        if (JLoader::import('modules.mod_pixgdpr_cookies.helper', JPATH_ROOT)) {
            return ModPixGDPRCookiesHelper::isCookiesAllowed() || !ModPixGDPRCookiesHelper::isPluginEnabled();
        }
        return true;
    }

    /**
     * Normalizes params and returns it.
     * Set defaults if param is not set.
     */
    private function getParams()
    {
        $params = new stdClass();

        // Name should be the same as in prev versions
        $params->classicAccountId = trim($this->params->get('account_id', ''));

        $params->universalAccountId = trim($this->params->get('universal_account_id', ''));

        // Checking GA version
        // Classic
        // Update proofing version checks
        if ($this->params->get('classic_mode_enabled', '0') == '1') {
            $params->classicModeEnabled = $this->params->get('classic_mode_enabled', '0') == '1';
        } else {
            $params->classicModeEnabled = $this->params->get('analytics_mode', '0') == 'classic';
        }

        // Universal
        // Update proofing version checks
        if ($this->params->get('universal_mode_enabled', '0') == '1') {
            $params->universalModeEnabled = $this->params->get('universal_mode_enabled', '0') == '1';
        } else {
            $params->universalModeEnabled = $this->params->get('analytics_mode', '0') == 'universal';
        }

        // Is enchanced attribution on? Default is OFF.
        $params->enchancedAttributionEnabled = $this->params->get('enchanced_attribution_enabled', '0') == '1';

        // If there is Universal analytics
        $arr = explode('.', $_SERVER['HTTP_HOST']);
        if (count($arr) > 1) {
            $topLevelDomain = $arr[count($arr) - 2] . '.' . $arr[count($arr) - 1];
        } else {
            $topLevelDomain = $arr[0];
        }

        // Is enchanced attribution on? Default is OFF.
        $params->classicCookieDomain = trim($this->params->get('classic_cookie_domain', ''));
        if ($params->classicCookieDomain == '') {
            $params->classicCookieDomain = null;
        }

        $params->universalCookieDomain = trim($this->params->get('universal_cookie_domain', ''));
        if ($params->universalCookieDomain == '') {
            $params->universalCookieDomain = $topLevelDomain;
        }

        $params->ipAsClientId = $this->params->get('ip_as_clientid', '0') == '1';

        $params->anonymizeIp = ($this->params->get('anonymize_ip',
            '0') == '1' ? "_pixGAnalytics('set', 'anonymizeIp', true);\n" : '');

        return $params;
    }

    function getClientId()
    {
        return md5(
            (!empty($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '') .
            (!empty($_SERVER['HTTP_X_FORWARDED_FOR']) ? $_SERVER['HTTP_X_FORWARDED_FOR'] : '') .
            (!empty($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '')
        );

    }

    protected static function getComponent($option, $strict = false)
    {
        if (!isset(static::$components[$option])) {
            if (static::load($option)) {
                $result = static::$components[$option];
            } else {
                $result          = new stdClass;
                $result->enabled = $strict ? false : true;
                $result->params  = new Registry;
            }
        } else {
            $result = static::$components[$option];
        }

        if (is_string($result->params)) {
            $temp = new Registry;
            $temp->loadString(static::$components[$option]->params);
            static::$components[$option]->params = $temp;
        }

        return $result;
    }

    protected static function load($option)
    {
        $db    = JFactory::getDbo();
        $query = $db->getQuery(true)
            ->select('extension_id AS id, element AS "option", params, enabled')
            ->from('#__extensions')
            ->where($db->quoteName('type') . ' = ' . $db->quote('component'));
        $db->setQuery($query);

        $cache = JFactory::getCache('_system', 'callback');

        try {
            $components = $cache->get(array($db, 'loadObjectList'), array('option'), $option, false);

            /**
             * Verify $components is an array, some cache handlers return an object even though
             * the original was a single object array.
             */
            if (!is_array($components)) {
                static::$components[$option] = $components;
            } else {
                static::$components = $components;
            }
        } catch (RuntimeException $e) {
            /*
             * Fatal error
            *
            * It is possible for this error to be reached before the global JLanguage instance has been loaded so we check for its presence
            * before logging the error to ensure a human friendly message is always given
            */

            if (JFactory::$language) {
                $msg = JText::sprintf('JLIB_APPLICATION_ERROR_COMPONENT_NOT_LOADING', $option, $e->getMessage());
            } else {
                $msg = sprintf('Error loading component: %1$s, %2$s', $option, $e->getMessage());
            }

            //JLog::add($msg, JLog::WARNING, 'jerror');

            return false;
        }

        if (empty(static::$components[$option])) {
            /*
             * Fatal error
            *
            * It is possible for this error to be reached before the global JLanguage instance has been loaded so we check for its presence
            * before logging the error to ensure a human friendly message is always given
            */

            if (JFactory::$language) {
                $msg = JText::sprintf('JLIB_APPLICATION_ERROR_COMPONENT_NOT_LOADING', $option,
                    JText::_('JLIB_APPLICATION_ERROR_COMPONENT_NOT_FOUND'));
            } else {
                $msg = sprintf('Error loading component: %1$s, %2$s', $option, 'Component not found.');
            }

            //JLog::add($msg, JLog::WARNING, 'jerror');

            return false;
        }

        return true;
    }

}
