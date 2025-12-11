<?php

/**
 * @package   ShackAnalytics-Pro
 * @contact   www.joomlashack.com, help@joomlashack.com
 * @copyright 2003-2017 You Rock AB All Rights Reserved.
 * @copyright 2018-2026 Joomlashack.com. All rights reserved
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

use Joomla\CMS\Application\CMSApplication;
use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Plugin\CMSPlugin;

defined('_JEXEC') or die();

class PlgContentPixTracker extends CMSPlugin
{
    /**
     * @inheritdoc
     */
    protected $autoloadLanguage = true;

    /**
     * @var CMSApplication
     */
    protected $app = null;

    protected $contexts = [
        'content_id' => 'com_content.article',
        'menu_id'    => 'com_menus.item'
    ];

    /**
     * Adds additional fields to the user editing form
     *
     * @param Form $form The form to be altered.
     *
     * @return void
     */
    public function onContentPrepareForm($form): bool
    {
        if ($form instanceof Form) {
            $name = $form->getName();

            if ($this->isEnabled($name)) {
                Form::addFormPath(__DIR__ . '/forms');
                $form->loadFile('pixtracker', false);
            }

            return true;
        }

        $this->_subject->setError('JERROR_NOT_A_FORM');

        return false;
    }

    /**
     * @param string $context
     * @param mixed  $data
     *
     * @return bool
     */
    public function onContentPrepareData(string $context, &$data)
    {
        if ($this->isEnabled($context) && empty($data->id) == false) {
            if ($item = $this->getItem($data->id, $context)) {
                $trackingId = ['tracking_id' => $item->pixtracker_tag_id];

                if (is_array($data)) {
                    $data['pixtracker'] = $trackingId;

                } elseif (is_object($data)) {
                    $data->pixtracker = (object)$trackingId;
                }
            }
        }

        return true;
    }

    /**
     * @param string  $context
     * @param ?object $article
     *
     * @return void
     */
    public function onContentAfterSave(string $context, ?object $article)
    {
        if ($this->isEnabled($context) && empty($article->id) == false) {
            $data = $this->app->input->post->get('jform', [], 'array');

            $db    = Factory::getDbo();
            $query = $db->getQuery(true);

            if ($this->getItem($article->id, $context)) {
                $query->update('#__pixtracker_content');
                foreach ($this->contexts as $key => $row) {
                    if ($context == $row) {
                        $query->where($key . ' = ' . (int)$article->id);
                    }
                }

            } else {
                $query->insert('#__pixtracker_content');
                foreach ($this->contexts as $key => $row) {
                    if ($context == $row) {
                        $query->set($key . ' = ' . (int)$article->id);
                    }
                }
            }

            $query->set('pixtracker_tag_id = ' . (int)$data['pixtracker']['tracking_id']);

            $db->setQuery($query)->execute();
        }
    }

    /**
     * @param int    $id
     * @param string $context
     *
     * @return ?object
     */
    protected function getItem(int $id, string $context): ?object
    {
        $db    = Factory::getDbo();
        $query = $db->getQuery(true)
            ->select('tbl.*')
            ->from('#__pixtracker_content AS tbl');

        foreach ($this->contexts as $key => $row) {
            if ($context == $row) {
                $query->where($key . ' = ' . $id);
            }
        }

        return $db->setQuery($query)->loadObject();
    }

    /**
     * @param string $formName
     *
     * @return bool
     */
    protected function isEnabled(string $formName): bool
    {
        return in_array($formName, $this->contexts)
            && ComponentHelper::getComponent('com_pixtracker', true)->enabled;
    }
}
