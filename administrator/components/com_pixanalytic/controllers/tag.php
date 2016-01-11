<?php
/**
 * @version    CVS: 0.0.1
 * @package    Com_Pixanalytic
 * @author     Johan Sundell <johan@pixpro.net>
 * @copyright  Copyright (C) Johan Sundell 2016.  Alla rättigheter förbehållna.
 * @license    GNU General Public License version 2 eller senare; se LICENSE.txt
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
