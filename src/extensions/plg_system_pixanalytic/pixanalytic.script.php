<?php
/**
 * @author          Claes Holmgren <labs@pixpro.net>
 * @link            https://www.joomlashack.com
 * @copyright       Copyright © You Rock AB 2003-2018 All Rights Reserved.
 * @license         GNU General Public License version 2 or later; see LICENSE.txt
 */

// no direct access
defined('_JEXEC') or die();

class plgSystemPixAnalyticInstallerScript
{
    /**
     * Define variables
     */
    public $ext_name  = 'Shack Analytics';
    public $ext_alias = 'pixanalytic';
    public $ext_path  = JPATH_SITE . '/plugins/system/pixanalytic';
    public $ext_admin = 'index.php?option=com_plugins&view=plugins';

    /**
     * Load language file
     *
     * @return void
     */
    private function loadLang()
    {
        JFactory::getLanguage()->load('pixpro_labs.sys', $this->ext_path, null, true);
    }

    /**
     * Output Joomlashack info
     *
     * @return void
     */
    private function labs()
    {
        $this->loadLang();
        echo '<div style="border:1px solid #ddd;padding:10px;">' .
            '<p style="text-align:center;"><img src="https://www.joomlashack.com/images/logo_circle.png"></p>' .
            JText::sprintf('PIXPRO_LABS_WELCOME_TEXT', $this->ext_name, $this->ext_alias) .
            '</div><br>';
    }

    private function printInStyle($msg, $type = 'info')
    {
        echo '<div class="alert alert-' . $type . '"><button type="button" class="close" data-dismiss="alert">×</button>' .
//				'<h4 class="alert-heading">' . JText::_( 'JMESSAGE' ) . '</h4>'.
            '<div class="alert-message">' . $msg . '</div>' .
            '</div>';
    }

    /**
     * Called on installation
     *
     * @param   \stdClass $parent - Parent object calling this method
     *
     * @return  void
     */
    public function install($parent)
    {
        $this->loadLang();
        $this->printInStyle(
            JText::sprintf('PIXPRO_LABS_INSTALL_TEXT', $this->ext_name) . JText::sprintf('PIXPRO_LABS_ADMIN_TEXT',
                $this->ext_admin)
        );
    }

    /**
     * Called on update
     *
     * @param   \stdClass $parent - Parent object calling this method
     *
     * @return  void
     */
    public function update($parent)
    {
        $this->loadLang();
        $this->printInStyle(
            JText::sprintf('PIXPRO_LABS_UPDATE_TEXT', $this->ext_name, $parent->get('manifest')->version) .
            ' ' . JText::sprintf('PIXPRO_LABS_CHANGELOG_TEXT', $this->ext_alias) .
            ' ' . JText::sprintf('PIXPRO_LABS_ADMIN_TEXT', $this->ext_admin)
        );
    }

    /**
     * Called on uninstallation
     *
     * @param   \stdClass $parent - Parent object calling this method
     *
     * @return  void
     */
    public function uninstall($parent)
    {
        $this->loadLang();
        $this->printInStyle(
            JText::sprintf('PIXPRO_LABS_UNINSTALL_TEXT', $this->ext_name)
        );
    }

    /**
     * Called before any type of action
     *
     * @param   string    $type   - Type of PreFlight action (install|update|uninstall|discover_install)
     * @param   \stdClass $parent - Parent object calling this method
     *
     * @return  void
     */
    public function preflight($type, $parent)
    {

    }

    /**
     * Called after any type of action
     *
     * @param   string    $type   - Type of PostFlight action (install|update|discover_install)
     * @param   \stdClass $parent - Parent object calling this method
     *
     * @return  void
     */
    public function postflight($type, $parent)
    {
        $this->labs();
    }

}
