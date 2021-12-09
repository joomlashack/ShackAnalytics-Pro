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

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Controller\BaseController;

defined('_JEXEC') or die;

JLoader::register('PixTrackerHelper', JPATH_ADMINISTRATOR . '/components/com_pistracker/helpers/pixtracker.php');

class PixTrackerController extends BaseController
{
    /**
     * @inheritDoc
     * @throws Exception
     */
    public function display($cachable = false, $urlparams = false)
    {
        $app = Factory::getApplication();
        $view = $app->input->getCmd('view', 'tags');
        $app->input->set('view', $view);

        return parent::display($cachable, $urlparams);
    }

    /**
     * @return void
     */
    public function pluginPixAnalytics()
    {
        if ($plugin = PixTrackerHelper::getPluginInfo('system', 'pixanalytic')) {
            $return = 'index.php?option=com_plugins&task=plugin.edit&extension_id=' . $plugin->id;

        } else {
            $return = 'index.php?option=com_pixtracker&view=tags';
        }

        $this->setRedirect($return);
    }
}
