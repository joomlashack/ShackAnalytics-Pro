<?php
/**
 * @package   ShackAnalytics-Pro
 * @contact   www.joomlashack.com, help@joomlashack.com
 * @copyright 2003-2017 You Rock AB All Rights Reserved.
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

class PlgContentPixTracker extends JPlugin
{
    protected $autoloadLanguage = true;

    public function __construct(&$subject, $config)
    {
        parent::__construct($subject, $config);
    }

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

        if (!in_array($name, $this->getContextNames()) || !JComponentHelper::getComponent('com_pixtracker',
                true)->enabled) {
            return true;
        }
        JForm::addFormPath(__DIR__ . '/forms');
        $form->loadFile('pixtracker', false);
        return true;
    }

    public function onContentPrepareData($context, &$data)
    {
        if (!in_array($context, $this->getContextNames()) || !JComponentHelper::getComponent('com_pixtracker',
                true)->enabled) {
            return true;
        }
        $was_array = false;
        if (is_array($data)) {
            $data      = new JObject($data);
            $was_array = true;
        }
        $item = $this->getItem($data->id, $context);
        if ($item) {
            $data->pixtracker                = array();
            $data->pixtracker['tracking_id'] = $item->pixtracker_tag_id;
        }
        if ($was_array) {
            $data = $data->getProperties();
        }
        return true;
    }

    public function onContentAfterSave($context, $article, $isNew)
    {
        if (!in_array($context, $this->getContextNames()) || !JComponentHelper::getComponent('com_pixtracker',
                true)->enabled) {
            return true;
        }
        $input = JFactory::getApplication()->input;
        $data  = $input->post->get('jform', array(), 'array');

        $db    = JFactory::getDbo();
        $query = $db->getQuery(true);

        if (!$this->getItem($article->id, $context)) {
            $query->insert('#__pixtracker_content');
            foreach ($this->getContextNames() as $key => $row) {
                if ($context == $row) {
                    $query->set($key . ' = ' . (int)$article->id);
                }
            }
        } else {
            $query->update('#__pixtracker_content');
            foreach ($this->getContextNames() as $key => $row) {
                if ($context == $row) {
                    $query->where($key . ' = ' . (int)$article->id);
                }
            }
        }

        $query->set('pixtracker_tag_id = ' . (int)$data['pixtracker']['tracking_id']);
        if (!$db->setQuery($query)->execute()) {
            //print_r( $db->getErrorMsg() ); die();
        }

    }

    protected function getItem($id, $context)
    {
        $db    = JFactory::getDbo();
        $query = $db->getQuery(true);
        $query->select('tbl.*')
            ->from('#__pixtracker_content AS tbl');

        foreach ($this->getContextNames() as $key => $row) {
            if ($context == $row) {
                $query->where($key . ' = ' . (int)$id);
            }
        }
        return $db->setQuery($query)->loadObject();
    }

    protected function getContextNames()
    {
        return array('content_id' => 'com_content.article', 'menu_id' => 'com_menus.item');
    }
}
