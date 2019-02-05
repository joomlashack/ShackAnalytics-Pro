<?php
/**
 * @package   ShackAnalytics-Pro
 * @contact   www.joomlashack.com, help@joomlashack.com
 * @copyright 2016 Johan Sundell. All rights reserved.
 * @copyright 2018-2019 Joomlashack.com. All rights reserved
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

class PlgContentPixanalytic extends JPlugin
{
    protected $autoloadLanguage = true;

    /**
     * Adds additional fields to the user editing form
     *
     * @param   JForm $form The form to be altered.
     * @param   mixed $data The associated data for the form.
     *
     * @return  boolean
     *
     * @since   1.6
     */
    public function onContentPrepareForm($form, $data)
    {
        if (!($form instanceof JForm)) {
            $this->_subject->setError('JERROR_NOT_A_FORM');
            return false;
        }
        $name = $form->getName();

        if (!in_array($name, $this->getContextNames())) {
            return true;
        }

        JForm::addFormPath(__DIR__ . '/forms');
        $form->loadFile('pixanalytic', false);
        return true;
    }

    public function onContentPrepareData($context, $data)
    {
        if (!in_array($context, $this->getContextNames())) {
            return true;
        }
        //print_r( $data ); die();
        $item = $this->getItem($data->id);
        if ($item) {
            $data->pixanalytic                = array();
            $data->pixanalytic['tracking_id'] = $item->pixtracker_tag_id;
        }
        return true;
    }

    public function onContentAfterSave($context, $article, $isNew)
    {
        if (!in_array($context, $this->getContextNames())) {
            return true;
        }
        $input = JFactory::getApplication()->input;
        $data  = $input->post->get('jform', array(), 'array');
        //print_r( $data['pixanalytic']['tracking_id'] ); die();
        $db    = JFactory::getDbo();
        $query = $db->getQuery(true);

        if (!$this->getItem($article->id)) {
            $query->insert('#__pixtracker_content');
            $query->set('pixtracker_content_id = ' . (int)$article->id);
        } else {
            $query->update('#__pixtracker_content');
            $query->where('pixtracker_content_id = ' . (int)$article->id);
        }

        $query->set('pixtracker_tag_id = ' . (int)$data['pixanalytic']['tracking_id']);
        //print_r( (string)$query ); die();
        if (!$db->setQuery($query)->execute()) {
            //print_r( $db->getErrorMsg() ); die();
        }

    }

    protected function getItem($id)
    {
        $db    = JFactory::getDbo();
        $query = $db->getQuery(true);
        $query->select('tbl.*')
            ->from('#__pixtracker_content AS tbl')
            ->where('pixtracker_content_id = ' . (int)$id);
        return $db->setQuery($query)->loadObject();
    }

    protected function getContextNames()
    {
        return array('com_content.article');
    }
}
