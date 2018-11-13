<?php
/**
 * @version    CVS: 0.0.1
 * @package    Com_Pixanalytic
 * @contact    www.joomlashack.com, help@joomlashack.com
 * @copyright  Copyright © You Rock AB 2003-2017 All Rights Reserved.
 * @copyright  2018 Joomlashack. All rights reserved
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */

// No direct access
defined('_JEXEC') or die;

jimport('joomla.application.component.controllerform');

/**
 * Tag controller class.
 *
 * @since  1.6
 */
class PixanalyticControllerTag extends JControllerForm
{
    /**
     * Constructor
     *
     * @throws Exception
     */
    public function __construct()
    {
        $this->view_list = 'tags';
        parent::__construct();
    }
}
