<?php
/**
 * @package   ShackAnalytics-Pro
 * @contact   www.joomlashack.com, help@joomlashack.com
 * @copyright 2003-2017 You Rock AB All Rights Reserved.
 * @copyright 2018-2021 Joomlashack.com. All rights reserved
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
