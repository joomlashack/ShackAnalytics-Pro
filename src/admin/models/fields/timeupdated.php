<?php
/**
 * @package   ShackAnalytics-Pro
 * @contact   www.joomlashack.com, help@joomlashack.com
 * @copyright 2003-2017 You Rock AB All Rights Reserved.
 * @copyright 2018-2020 Joomlashack.com. All rights reserved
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

defined('JPATH_BASE') or die;

class JFormFieldTimeupdated extends JFormField
{
    /**
     * The form field type.
     *
     * @var      string
     * @since    1.6
     */
    protected $type = 'timeupdated';

    /**
     * Method to get the field input markup.
     *
     * @return    string    The field input markup.
     *
     * @since    1.6
     */
    protected function getInput()
    {
        // Initialize variables.
        $html = array();

        $old_time_updated = $this->value;
        $hidden           = (boolean)$this->element['hidden'];

        if ($hidden == null || !$hidden) {
            if (!strtotime($old_time_updated)) {
                $html[] = '-';
            } else {
                $jdate       = new JDate($old_time_updated);
                $pretty_date = $jdate->format(JText::_('DATE_FORMAT_LC2'));
                $html[]      = "<div>" . $pretty_date . "</div>";
            }
        }

        $time_updated = JFactory::getDate('now', JFactory::getConfig()->get('offset'))->toSql(true);
        $html[]       = '<input type="hidden" name="' . $this->name . '" value="' . $time_updated . '" />';

        return implode($html);
    }
}
