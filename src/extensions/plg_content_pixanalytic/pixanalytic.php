<?php
/**
 * @copyright      Copyright (C) 2016 Johan Sundell. All rights reserved.
 * @license        GNU General Public License version 2 or later; see LICENSE.txt
 */

// No direct access.
defined('_JEXEC') or die;

class PlgContentPixanalytic extends JPlugin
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
            $data->pixanalytic['tracking_id'] = $item->pixanalytic_tag_id;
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
            $query->insert('#__pixanalytic_content');
            $query->set('pixanalytic_content_id = ' . (int)$article->id);
        } else {
            $query->update('#__pixanalytic_content');
            $query->where('pixanalytic_content_id = ' . (int)$article->id);
        }

        $query->set('pixanalytic_tag_id = ' . (int)$data['pixanalytic']['tracking_id']);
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
            ->from('#__pixanalytic_content AS tbl')
            ->where('pixanalytic_content_id = ' . (int)$id);
        return $db->setQuery($query)->loadObject();
    }

    protected function getContextNames()
    {
        return array('com_content.article');
    }
}
