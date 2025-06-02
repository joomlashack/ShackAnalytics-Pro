<?php

/**
 * @package   ShackAnalytics-Pro
 * @contact   www.joomlashack.com, help@joomlashack.com
 * @copyright 2003-2017 You Rock AB All Rights Reserved.
 * @copyright 2018-2025 Joomlashack.com. All rights reserved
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

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\ListModel;

defined('_JEXEC') or die();

class PixTrackerModelTags extends ListModel
{
    /**
     * @inheritDoc
     */
    public function __construct($config = [])
    {
        $config['filter_fields'] = [
            'pixtracker_tag_id',
            'a.pixtracker_tag_id',
            'name',
            'a.name',
            'ordering',
            'a.ordering',
            'state',
            'a.state',
            'created_by',
            'a.created_by',
            'script',
            'a.script',
        ];

        parent::__construct($config);
    }

    /**
     * @inheritDoc
     */
    protected function populateState($ordering = 'a.name', $direction = 'asc')
    {
        // Initialise variables.
        $app = Factory::getApplication();

        // Load the filter state.
        $search = $app->getUserStateFromRequest($this->context . '.filter.search', 'filter_search');
        $this->setState('filter.search', $search);

        $published = $app->getUserStateFromRequest($this->context . '.filter.state', 'filter_published', '', 'string');
        $this->setState('filter.state', $published);

        // Load the parameters.
        $params = ComponentHelper::getParams('com_pixtracker');
        $this->setState('params', $params);

        parent::populateState($ordering, $direction);
    }

    /**
     * @inheritDoc
     */
    protected function getListQuery()
    {
        // Create a new query object.
        $db    = $this->getDbo();
        $query = $db->getQuery(true)
            ->select([
                'a.*',
                'uc.name AS editor',
                'created_by.name AS created_by'
            ])
            ->from('#__pixtracker_tags AS a')
            ->leftJoin('#__users AS uc ON uc.id = a.checked_out')
            ->leftJoin('#__users AS created_by ON created_by.id = a.created_by');

        $published = $this->getState('filter.state');
        if ($published == '') {
            $query->where('a.state IN (0, 1)');

        } elseif ($published != '*') {
            $query->where('a.state = ' . (int)$published);
        }

        $search = $this->getState('filter.search');
        if (empty($search) == false) {
            if (stripos($search, 'id:') === 0) {
                $query->where('a.id = ' . (int)substr($search, 3));

            } else {
                $search = $db->quote('%' . $db->escape($search, true) . '%');
                $query->where('a.name LIKE ' . $search);
            }
        }

        $ordering  = $this->state->get('list.ordering');
        $direction = $this->state->get('list.direction');

        if ($ordering && $direction) {
            $query->order($db->escape($ordering . ' ' . $direction));
        }

        return $query;
    }
}
