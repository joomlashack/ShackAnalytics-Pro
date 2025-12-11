<?php

/**
 * @package    Shack Analytics Pro
 * @contact    www.joomlashack.com, help@joomlashack.com
 * @author     Joomlashack <help@joomlashack.com>
 * @copyright  2018-2026 Joomlashack.com. All rights reserved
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
use Joomla\CMS\Filesystem\File;
use Joomla\CMS\Filesystem\Folder;

// phpcs:disable PSR1.Files.SideEffects
defined('_JEXEC') or die();

$installPath = __DIR__ . (is_dir(__DIR__ . '/admin') ? '/admin' : '');
require_once $installPath . '/library/Installer/include.php';

// phpcs:enable PSR1.Files.SideEffects
// phpcs:disable PSR1.Classes.ClassDeclaration.MissingNamespace
// phpcs:disable Squiz.Classes.ValidClassName.NotCamelCaps

class com_pixtrackerInstallerScript extends AbstractScript
{
    /**
     * @inheritDoc
     */
    protected function customPostFlight($type, $parent): void
    {
        if ($type == 'update') {
            $this->removeLanguageFiles();
        }
    }

    /**
     * Removes all non-localized language files
     * Probably not needed, but better safe than sorry!
     */
    protected function removeLanguageFiles()
    {
        $regex = '.*(pixtracker|pixcookies|pixanalytics).*';

        $files = array_merge(
            Folder::files(JPATH_SITE . '/language', $regex, true, true),
            Folder::files(JPATH_ADMINISTRATOR . '/language', $regex, true, true)
        );

        foreach ($files as $file) {
            File::delete($file);
        }
    }
}
