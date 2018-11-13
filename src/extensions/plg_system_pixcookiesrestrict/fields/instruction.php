<?php
/**
 * @author          Joomlashack <help@joomlashack.com>
 * @link            https://www.joomlashack.com
 * @copyright       Copyright © You Rock AB 2003-2017 All Rights Reserved.
 * @copyright       © Joomlashack 2018 All rights reserved
 * @license         GNU General Public License version 2 or later; see LICENSE.txt
 */

// no direct access
defined('JPATH_PLATFORM') or die;

class JFormFieldInstruction extends JFormField
{
    /**
     * The form field type.
     *
     * @var    string
     * @since  11.1
     */
    protected $type = 'Instruction';

    /**
     * Method to get the field input markup for e-mail addresses.
     *
     * @return  string  The field input markup.
     *
     * @since   11.1
     */
    protected function getInput()
    {
        return JText::_($this->element['text']);
    }
}