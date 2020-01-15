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

use Joomla\CMS\Application\CMSApplication;
use Joomla\Registry\Registry;

class plgSystemPixanalytic extends JPlugin
{
    protected static $components = array();

    /**
     * @var CMSApplication
     */
    protected $app = null;

    /**
     * @var bool
     */
    protected static $enabled = null;

    /**
     * @return void
     * @throws Exception
     */
    public function onBeforeRender()
    {
        if ($this->isEnabled()
            && $this->isCookiesAllowed()
            && self::getComponent('com_pixtracker', true)->enabled
        ) {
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


            $id = $this->app->getMenu()->getActive()->id;
            $query->clear();
            $query->select('tbl.pixtracker_tag_id')
                ->from('#__pixtracker_content AS tbl')
                ->where('tbl.menu_id = ' . (int)$id);
            $data = $db->setQuery($query)->loadResult();
            if ($data) {
                $ids[] = $data;
            }

            $pixParams = JComponentHelper::getParams('com_pixtracker');
            $id        = $pixParams->get('default_id', 0);
            if ($id != 0) {
                $ids[] = $id;
            }

            $ids = array_filter(array_map('intval', $ids[1]));
            if ($ids) {
                $whereIds = sprintf(
                    'tbl.pixtracker_tag_id IN (%s)',
                    join(',', $ids)
                );

                $query->clear()
                    ->select('tbl.head_script')
                    ->from('#__pixtracker_tags tbl')
                    ->where(
                        array(
                            $whereIds,
                            'tbl.state = 1'
                        )
                    );

                $data = $db->setQuery($query)->loadColumn();
                if ($data) {
                    $doc = JFactory::getDocument();
                    $doc->addScriptDeclaration(implode(PHP_EOL, $data));

                }

                $query->clear()
                    ->select('tbl.head_custom')
                    ->from('#__pixtracker_tags tbl')
                    ->where(
                        array(
                            $whereIds,
                            'tbl.state = 1'
                        )
                    );

                $data = $db->setQuery($query)->loadColumn();
                if ($data) {
                    $doc = JFactory::getDocument();
                    if ($doc instanceof JDocumentHtml) {
                        $doc->addCustomTag(implode(PHP_EOL, $data));
                    }
                }
            }
        }
    }

    /**
     * @return void
     * @throws Exception
     */
    public function onAfterRender()
    {
        $app = JFactory::getApplication();
        if ($app->isClient('administrator') || JDEBUG) {
            return;
        }

        $params = $this->getParams();

        $script = '';

        if ($params->classicAccountId != ''
            && $params->classicModeEnabled && $this->isCookiesAllowed()
        ) {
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

            $out = $app->getBody();
            $out = $this->strLReplace('</head>', $script . '</head>', $out);
            $app->setBody($out);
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

            $pixParams = JComponentHelper::getParams('com_pixtracker');
            $id        = $pixParams->get('default_id', 0);
            if ($id != 0) {
                $ids[] = $id;
            }

            $ids = array_filter(array_map('intval', $ids));
            if ($ids) {
                $whereIds = sprintf(
                    'tbl.pixtracker_tag_id IN (%s)',
                    join(',', $ids)
                );

                $query->clear()
                    ->select('tbl.script')
                    ->from('#__pixtracker_tags tbl')
                    ->where(
                        array(
                            $whereIds,
                            'tbl.state = 1'
                        )
                    );

                $data = $db->setQuery($query)->loadColumn();

                if ($data) {
                    $body = JFactory::getApplication()->getBody();
                    $body = str_ireplace('</body>', implode(PHP_EOL, $data) . '</body>', $body);
                    JFactory::getApplication()->setBody($body);
                }
            }
        }
    }

    /**
     * @param string $search
     * @param string $replace
     * @param string $subject
     *
     * @return string|string[]
     */
    private function strLReplace($search, $replace, $subject)
    {
        return preg_replace('~(.*)' . preg_quote($search, '~') . '~', '$1' . $replace, $subject, 1);
    }

    /**
     * @return bool
     */
    private function isCookiesAllowed()
    {
        if ($this->isEnabled()) {
            return ModPixCookiesRestrictHelper::isCookiesAllowed() || !ModPixCookiesRestrictHelper::isPluginEnabled();
        }

        return true;
    }

    /**
     * Normalizes params and returns it.
     * Set defaults if param is not set.
     *
     * @return stdClass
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

        $params->anonymizeIp = ($this->params->get('anonymize_ip', '0') == '1')
            ? "_pixGAnalytics('set', 'anonymizeIp', true);\n"
            : '';

        return $params;
    }

    /**
     * @return string
     * @throws Exception
     */
    protected function getClientId()
    {
        $server = JFactory::getApplication()->input->server;

        return md5(
            $server->getString('REMOTE_ADDR', '')
            . $server->getString('HTTP_X_FORWARDED_FOR', '')
            . $server->getString('HTTP_USER_AGENT', '')
        );
    }

    /**
     * @TODO: This method sucks
     *
     * @param string $option
     * @param bool   $strict
     *
     * @return mixed|stdClass
     */
    protected static function getComponent($option, $strict = false)
    {
        if (!isset(static::$components[$option])) {
            if (static::load($option)) {
                $result = static::$components[$option];

            } else {
                $result = (object)array(
                    'enabled' => $strict ? false : true,
                    'params'  => new Registry()
                );
            }

        } else {
            $result = static::$components[$option];
        }

        if (is_string($result->params)) {
            static::$components[$option]->params = new Registry(static::$components[$option]->params);
        }

        return $result;
    }

    /**
     * @param string $option
     *
     * @return bool
     */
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
             * @TODO: Are we supposed to do something?
             */

            return false;
        }

        if (empty(static::$components[$option])) {
            /*
             * Fatal error
             * @TODO: Are we supposed to do something?
             */

            return false;
        }

        return true;
    }

    /**
     * @return bool
     */
    protected function isEnabled()
    {
        if (static::$enabled === null) {
            if ($this->app->isClient('administrator') || JDEBUG) {
                static::$enabled = false;

            } else {
                JLoader::import('modules.mod_pixcookies_restrict.helper', JPATH_ROOT);
                static::$enabled = class_exists('ModPixCookiesRestrictHelper');
            }
        }

        return static::$enabled;
    }
}
