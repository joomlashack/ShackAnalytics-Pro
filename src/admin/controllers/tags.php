<?php
/**
 * @author          Joomlashack <help@joomlashack.com>
 * @link            https://www.joomlashack.com
 * @copyright       Copyright © You Rock AB 2003-2017 All Rights Reserved.
 * @copyright       © Joomlashack 2018 All rights reserved
 * @license         GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\Utilities\ArrayHelper;

class PixTrackerControllerTags extends JControllerAdmin
{
    /**
     * Method to clone existing Tags
     *
     * @return void
     * @throws Exception
     */
    public function duplicate()
    {
        $this->checkToken();

        // Get id(s)
        $pks = $this->input->post->get('cid', array(), 'array');

        try {
            if (empty($pks)) {
                throw new Exception(JText::_('COM_PIXTRACKER_NO_ELEMENT_SELECTED'));
            }

            ArrayHelper::toInteger($pks);

            /** @var PixTrackerModelTag $model */
            $model = $this->getModel();
            $model->duplicate($pks);
            $this->setMessage(Jtext::_('COM_PIXTRACKER_ITEMS_SUCCESS_DUPLICATED'));

        } catch (Exception $e) {
            JFactory::getApplication()->enqueueMessage($e->getMessage(), 'warning');
        }

        $this->setRedirect('index.php?option=com_pixtracker&view=tags');
    }

    public function getModel($name = 'tag', $prefix = 'PixTrackerModel', $config = array())
    {
        $model = parent::getModel($name, $prefix, $config);

        return $model;
    }
}
