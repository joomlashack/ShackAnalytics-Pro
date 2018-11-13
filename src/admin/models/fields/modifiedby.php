<?php
/**
 * @version    CVS: 0.0.1
 * @package    Com_Pixanalytic
 * @contact    www.joomlashack.com, help@joomlashack.com
 * @copyright  Copyright © You Rock AB 2003-2017 All Rights Reserved.
 * @copyright  2018 Joomlashack. All rights reserved
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('JPATH_BASE') or die;

jimport('joomla.form.formfield');

/**
 * Supports an HTML select list of categories
 *
 * @since  1.6
 */
class JFormFieldModifiedby extends JFormField
{
    /**
     * The form field type.
     *
     * @var        string
     * @since    1.6
     */
    protected $type = 'modifiedby';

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
        $html   = array();
        $user   = JFactory::getUser();
        $html[] = '<input type="hidden" name="' . $this->name . '" value="' . $user->id . '" />';
        $html[] = "<div>" . $user->name . " (" . $user->username . ")</div>";

        return implode($html);
    }
}
