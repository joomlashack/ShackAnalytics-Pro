<?php

/**
 * @package   ShackAnalytics-Pro
 * @contact   www.joomlashack.com, help@joomlashack.com
 * @copyright 2003-2017 You Rock AB All Rights Reserved.
 * @copyright 2018-2025 Joomlashack.com. All rights reserved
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
use Joomla\CMS\Cache\Controller\CallbackController;
use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Registry\Registry;

defined('_JEXEC') or die();

// phpcs:disable PSR1.Files.SideEffects.FoundWithSymbols
// phpcs:disable PSR1.Classes.ClassDeclaration.MissingNamespace
// phpcs:disable Squiz.Classes.ValidClassName.NotCamelCaps

class plgSystemPixanalytic extends CMSPlugin
{
    /**
     * @var object[]
     */
    protected static array $components = [];

    /**
     * @var ?bool
     */
    protected static ?bool $enabled = null;

    /**
     * @var ?CMSApplication
     */
    protected ?CMSApplication $app = null;

    /**
     * @var ?object[]
     */
    protected ?array $currentTags = null;

    /**
     * @return void
     * @throws Exception
     */
    public function onBeforeRender()
    {
        if (
            $this->isEnabled()
            && self::getComponent('com_pixtracker', true)->enabled
        ) {
            if ($tags = $this->getTags()) {
                $doc = $this->app->getDocument();

                foreach ($tags as $tag) {
                    if ($tag->head_script) {
                        $doc->addScriptDeclaration($tag->head_script);
                    }

                    if ($tag->head_custom && method_exists($doc, 'addCustomTag')) {
                        $doc->addCustomTag($tag->head_custom);
                    }
                }
            }
        }
    }

    /**
     * @return bool
     */
    protected function isEnabled(): bool
    {
        if (static::$enabled === null) {
            if (
                JDEBUG
                || $this->app->isClient('administrator')
                || $this->app->getDocument()->getType() != 'html'
            ) {
                static::$enabled = false;
            } else {
                static::$enabled = true;
            }
        }

        return static::$enabled;
    }

    /**
     * @TODO: This method sucks
     *
     * @param string $option
     * @param ?bool  $strict
     *
     * @return object
     */
    protected static function getComponent(string $option, ?bool $strict = false): object
    {
        if (!isset(static::$components[$option])) {
            if (static::load($option)) {
                $result = static::$components[$option];

            } else {
                $result = (object)[
                    'enabled' => !$strict,
                    'params'  => new Registry(),
                ];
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
    protected static function load(string $option): bool
    {
        $db    = Factory::getDbo();
        $query = $db->getQuery(true)
            ->select('extension_id AS id, element AS "option", params, enabled')
            ->from('#__extensions')
            ->where($db->quoteName('type') . ' = ' . $db->quote('component'));
        $db->setQuery($query);

        /** @var CallbackController $cache */
        $cache = Factory::getCache('_system');

        try {
            $components = $cache->get([$db, 'loadObjectList'], ['option'], $option);

            /**
             * Verify $components is an array, some cache handlers return an object even though
             * the original was a single object array.
             */
            if (is_array($components)) {
                static::$components = $components;

            } else {
                static::$components[$option] = $components;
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
     * Get all the tags that apply to the current context
     *
     * @return object[]
     */
    protected function getTags(): array
    {
        if ($this->currentTags === null) {
            $this->currentTags = [];

            $tagIds = [];

            $db    = Factory::getDbo();
            $input = $this->app->input;

            $context = $input->getCmd('option') . '.' . $input->getCmd('view');
            if ($context == 'com_content.article') {
                $id    = $input->getInt('id');
                $query = $db->getQuery(true)
                    ->select('tbl.pixtracker_tag_id')
                    ->from('#__pixtracker_content AS tbl')
                    ->where('tbl.content_id = ' . $id);

                $tagIds[] = (int)$db->setQuery($query)->loadResult();
            }

            $menu = $this->app->getMenu()->getActive();
            if ($menu) {
                $query = $db->getQuery(true)
                    ->select('tbl.pixtracker_tag_id')
                    ->from('#__pixtracker_content AS tbl')
                    ->where('tbl.menu_id = ' . $menu->id);

                $tagIds[] = (int)$db->setQuery($query)->loadResult();
            }

            $params = ComponentHelper::getParams('com_pixtracker');

            if ($defaultIds = $params->get('default_id', [])) {
                $tagIds = array_merge($tagIds, $defaultIds);
            }

            if ($tagIds = array_values(array_filter(array_unique(array_map('intval', $tagIds))))) {
                $query = $db->getQuery(true)
                    ->select('*')
                    ->from('#__pixtracker_tags AS tbl')
                    ->where([
                        sprintf(
                            'tbl.pixtracker_tag_id IN (%s)',
                            join(',', $tagIds)
                        ),
                        'tbl.state = 1',
                    ]);

                $this->currentTags = $db->setQuery($query)->loadObjectList();
            }

        }

        return $this->currentTags;
    }

    /**
     * Normalizes params and returns it.
     * Set defaults if param is not set.
     *
     * @return object
     */
    protected function getParams(): object
    {
        $params = (object)[];

        // Name should be the same as in prev versions
        $params->classicAccountId = trim($this->params->get('account_id', ''));

        $params->universalAccountId = trim($this->params->get('universal_account_id', ''));

        $params->meassureID = trim($this->params->get('measure_id', ''));
        $params->ga4        = $this->params->get('analytics_mode') == 'ga4';

        // Checking GA version
        // Classic
        // Update proofing version checks
        if ($this->params->get('classic_mode_enabled') == '1') {
            $params->classicModeEnabled = $this->params->get('classic_mode_enabled') == '1';
        } else {
            $params->classicModeEnabled = $this->params->get('analytics_mode') == 'classic';
        }

        // Universal
        // Update proofing version checks
        if ($this->params->get('universal_mode_enabled') == '1') {
            $params->universalModeEnabled = $this->params->get('universal_mode_enabled') == '1';
        } else {
            $params->universalModeEnabled = $this->params->get('analytics_mode') == 'universal';
        }

        // Is enchanced attribution on? Default is OFF.
        $params->enchancedAttributionEnabled = $this->params->get('enchanced_attribution_enabled') == '1';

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

        $params->ipAsClientId = $this->params->get('ip_as_clientid') == '1';

        $params->anonymizeIp = ($this->params->get('anonymize_ip') == '1')
            ? "_pixGAnalytics('set', 'anonymizeIp', true);\n"
            : '';

        return $params;
    }

    /**
     * @return void
     * @throws Exception
     */
    public function onAfterRender(): void
    {
        if ($this->isEnabled() == false) {
            return;
        }

        $params = $this->getParams();

        $script = '';
        $files  = [];

        if (
            $params->classicAccountId != ''
            && $params->classicModeEnabled
        ) {
            $script .= 'let _gaq = _gaq || [];';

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

            $script .= <<<JSCRIPT
(function() {
    let ga = document.createElement('script'),
        s  = document.getElementsByTagName('script')[0];
     
    ga.type = 'text/javascript'; ga.async = true;
    ga.src = ('https:' === document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
    s.parentNode.insertBefore(ga, s);
})();
JSCRIPT;
        }

        if ($params->universalAccountId != '' && $params->universalModeEnabled) {
            if ($params->ipAsClientId) {
                // Ip-as-client_id does not use cookies.
                $script .=
                    sprintf(
                        "(function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){" .
                        "(i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o)," .
                        "m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)" .
                        "})(window,document,'script','//www.google-analytics.com/analytics.js','_pixGAnalytics');" .
                        "_pixGAnalytics('create', '%s', {cookieDomain: '%s', 'storage': 'none', clientId:'%s'});" .
                        "%s_pixGAnalytics('send', 'pageview');\n",
                        $params->universalAccountId,
                        $params->universalCookieDomain,
                        $this->getClientId(),
                        $params->anonymizeIp
                    );

            } else {
                // In regular mode we need to be blessed to create cookies
                $script .=
                    "(function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){" .
                    "(i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o)," .
                    "m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)" .
                    "})(window,document,'script','//www.google-analytics.com/analytics.js','_pixGAnalytics');" .
                    sprintf(
                        "_pixGAnalytics('create', '%s', {cookieDomain: '%s'});",
                        $params->universalAccountId,
                        $params->universalCookieDomain
                    ) .
                    $params->anonymizeIp .
                    "_pixGAnalytics('send', 'pageview');\n";
            }
        }

        if ($params->meassureID != '' && $params->ga4) {
            $script = "window.dataLayer = window.dataLayer || [];"
                . "function gtag(){dataLayer.push(arguments);}"
                . "gtag('js', new Date()); gtag('config', '{$params->meassureID}');";

            $files[] = sprintf(
                "<!-- Global site tag (gtag.js) - Google Analytics -->\n"
                . '<script async src="https://www.googletagmanager.com/gtag/js?id=%s"></script>',
                $params->meassureID
            );
        }

        if (!empty($script)) {
            $script = join("\n", $files) . "\n\n<script>\n" . $script . "\n</script>\n\n";

            $out = $this->app->getBody();
            $out = $this->strLReplace('</head>', $script . '</head>', $out);
            $this->app->setBody($out);
        }

        if (ComponentHelper::getComponent('com_pixtracker', true)->enabled) {
            if ($tags = $this->getTags()) {
                $scripts = array_map(
                    function ($row) {
                        return $row->script;
                    },
                    $tags
                );

                $scripts = array_filter($scripts);
                if ($scripts) {
                    $body = Factory::getApplication()->getBody();
                    $body = str_ireplace('</body>', implode("\n", $scripts) . '</body>', $body);

                    Factory::getApplication()->setBody($body);
                }
            }
        }
    }

    /**
     * @return string
     * @throws Exception
     */
    protected function getClientId(): string
    {
        $server = Factory::getApplication()->input->server;

        return md5(
            $server->getString('REMOTE_ADDR', '')
            . $server->getString('HTTP_X_FORWARDED_FOR', '')
            . $server->getString('HTTP_USER_AGENT', '')
        );
    }

    /**
     * @param string $search
     * @param string $replace
     * @param string $subject
     *
     * @return string|string[]
     */
    protected function strLReplace(string $search, string $replace, string $subject)
    {
        return preg_replace('~(.*)' . preg_quote($search, '~') . '~', '$1' . $replace, $subject, 1);
    }
}
