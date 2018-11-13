<?php
/**
 * @author          Joomlashack <help@joomlashack.com>
 * @link            https://www.joomlashack.com
 * @copyright       Copyright © You Rock AB 2003-2017 All Rights Reserved.
 * @copyright       © Joomlashack 2018 All rights reserved
 * @license         GNU General Public License version 2 or later; see LICENSE.txt
 */

// No direct access.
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
