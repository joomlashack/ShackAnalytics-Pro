<?php
/**
 * @package    Shack Analytics Pro
 * @contact    www.joomlashack.com, help@joomlashack.com
 * @author     Joomlashack <help@joomlashack.com>
 * @copyright  2018 Open Source Training, LLC. All rights reserved
 * @license    http://www.gnu.org/licenses/gpl.html GNU/GPL
 *
 * This file is part of Shack Analytics Pro.
 *
 * Shack Analytics Pro is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 2 of the License, or
 * (at your option) any later version.
 *
 * Shack Analytics Pro is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with Shack Analytics Pro.  If not, see <http://www.gnu.org/licenses/>.
 */

use Alledia\Installer\AbstractScript;

defined('_JEXEC') or die();
// Adapt for install and uninstall environments
if (file_exists(__DIR__ . '/admin/library/Installer/AbstractScript.php')) {
    require_once __DIR__ . '/admin/library/Installer/AbstractScript.php';
} else {
    require_once __DIR__ . '/library/Installer/AbstractScript.php';
}

class com_pixtrackerInstallerScript extends AbstractScript
{
    /**
     * @param string            $type
     * @param JInstallerAdapter $parent
     *
     * @return void
     * @throws Exception
     */
    public function postFlight($type, $parent)
    {
        switch ($type) {
            case 'update':
                $this->removeLanguageFiles();
                break;

        }

        parent::postFlight($type, $parent);
    }

    /**
     * Removes all non-localized language files
     * Probably not needed, but better safe than sorry!
     */
    public function removeLanguageFiles()
    {
        $regex = '.*(pixtracker|pixcookies|pixanalytics).*';

        $files = array_merge(
            JFolder::files(JPATH_SITE . '/language', $regex, true, true),
            JFolder::files(JPATH_ADMINISTRATOR . '/language', $regex, true, true)
        );

        foreach ($files as $file) {
            JFile::delete($file);
        }
    }
}
