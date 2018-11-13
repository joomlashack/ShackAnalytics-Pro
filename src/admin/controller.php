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

/**
 * Class PixanalyticController
 *
 * @since  1.6
 */
class PixanalyticController extends JControllerLegacy
{
    /**
     * Method to display a view.
     *
     * @param   boolean $cachable  If true, the view output will be cached
     * @param   mixed   $urlparams An array of safe url parameters and their variable types, for valid values see
     *                             {@link JFilterInput::clean()}.
     *
     * @return   JController This object to support chaining.
     *
     * @since    1.5
     */
    public function display($cachable = false, $urlparams = false)
    {
        require_once JPATH_COMPONENT . '/helpers/pixanalytic.php';

        $view = JFactory::getApplication()->input->getCmd('view', 'tags');
        JFactory::getApplication()->input->set('view', $view);

        parent::display($cachable, $urlparams);

        return $this;
    }
}
