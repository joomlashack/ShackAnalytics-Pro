<?php
/**
 * @package   ShackAnalytics-Pro
 * @contact   www.joomlashack.com, help@joomlashack.com
 * @copyright 2003-2017 You Rock AB All Rights Reserved.
 * @copyright 2018-2021 Joomlashack.com. All rights reserved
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

defined('JPATH_PLATFORM') or die;

class JFormFieldPixcookiesRestrict extends JFormField
{
    protected $type = 'PixcookiesRestrict';

    protected function getInput()
    {
        JLoader::import('modules.mod_pixcookies_restrict.helper', JPATH_ROOT);

        if (ModPixCookiesRestrictHelper::isPluginEnabled()) {
            return JText::_('MOD_PIXCOOKIES_RESTRICT_PLUGIN_ENABLED');
        }
        return JText::_('MOD_PIXCOOKIES_RESTRICT_PLUGIN_NOT_ENABLED');
    }
}
