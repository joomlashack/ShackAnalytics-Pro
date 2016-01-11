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

// Access check.
if (!JFactory::getUser()->authorise('core.manage', 'com_pixanalytic'))
{
	throw new Exception(JText::_('JERROR_ALERTNOAUTHOR'));
}

// Include dependancies
jimport('joomla.application.component.controller');

$controller = JControllerLegacy::getInstance('Pixanalytic');
$controller->execute(JFactory::getApplication()->input->get('task'));
$controller->redirect();
