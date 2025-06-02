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

use Alledia\Framework\Factory;
use Joomla\CMS\Button\PublishedButton;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;
use Joomla\Utilities\ArrayHelper;

defined('_JEXEC') or die();

HTMLHelper::_('bootstrap.tooltip');

$user      = Factory::getUser();
$userId    = $user->get('id');
$ordering  = $this->state->get('list.ordering');
$direction = $this->state->get('list.direction');
$canOrder  = $user->authorise('core.edit.state', 'com_pixtracker');
$saveOrder = $ordering == 'a.ordering';

if ($saveOrder && $this->items) :
    HTMLHelper::_('draggablelist.draggable');

    $saveOrderingUrl = 'index.php?' . http_build_query([
            'option'                => 'com_pixtracker',
            'task'                  => 'tags.saveOrderAjax',
            'tmpl'                  => 'component',
            Session::getFormToken() => '1'
        ]);

    $bodyAttribs = ArrayHelper::toString([
        'class'          => 'js-draggable',
        'data-url'       => $saveOrderingUrl,
        'data-direction' => strtolower($direction),
    ]);

endif;

?>
<form action="<?php echo Route::_('index.php?option=com_pixtracker&view=tags'); ?>"
      method="post"
      name="adminForm"
      id="adminForm">
    <div id="j-main-container">
        <?php echo LayoutHelper::render('joomla.searchtools.default', ['view' => $this]); ?>
        <table class="table table-striped" id="tagList">
            <thead>
            <tr>
                <th scope="col" class="w-1 text-nowrap text-center d-none d-md-table-cell">
                    <?php
                    echo HTMLHelper::_(
                        'searchtools.sort',
                        null,
                        'a.ordering',
                        $direction,
                        $ordering,
                        null,
                        'asc',
                        'JGRID_HEADING_ORDERING',
                        'icon-menu-2'
                    );
                    ?>
                </th>

                <th scope="col" class="w-1 d-none d-md-table-cell">
                    <?php echo HTMLHelper::_('grid.checkall'); ?>
                </th>

                <th style="width: 1%" class="w-1 text-nowrap text-center d-none d-md-table-cell">
                    <?php
                    echo HTMLHelper::_(
                        'searchtools.sort',
                        'JSTATUS',
                        'a.state',
                        $direction,
                        $ordering
                    );
                    ?>
                </th>

                <th class='text-left'>
                    <?php
                    echo HTMLHelper::_(
                        'searchtools.sort',
                        'COM_PIXTRACKER_TAGS_NAME',
                        'a.name',
                        $direction,
                        $ordering
                    );
                    ?>
                </th>

                <th style="width: 1%" class="w-1 text-nowrap text-left">
                    <?php
                    echo HTMLHelper::_(
                        'searchtools.sort',
                        'COM_PIXTRACKER_TAGS_PIXTRACKER_TAG_ID',
                        'a.pixtracker_tag_id',
                        $direction,
                        $ordering
                    );
                    ?>
                </th>
            </tr>
            </thead>

            <tbody <?php echo $bodyAttribs ?? ''; ?>>
            <?php foreach ($this->items as $i => $item) :
                $ordering = ($ordering == 'a.ordering');
                $canCreate = $user->authorise('core.create', 'com_pixtracker');
                $canEdit = $user->authorise('core.edit', 'com_pixtracker');
                $canCheckin = $user->authorise('core.manage', 'com_pixtracker');
                $canChange = $user->authorise('core.edit.state', 'com_pixtracker');
                ?>
                <tr class="<?php echo 'row' . ($i % 2); ?>">
                    <td class="text-nowrap text-center d-none d-md-table-cell">
                        <?php
                        if ($canChange) :
                            $disableClassName = '';
                            $disabledLabel = '';

                            if (!$saveOrder) :
                                $disabledLabel    = Text::_('JORDERINGDISABLED');
                                $disableClassName = 'inactive tip-top';
                            endif;
                            ?>

                            <span class="sortable-handler hasTooltip <?php echo $disableClassName ?>"
                                  title="<?php echo $disabledLabel ?>">
                                <i class="icon-menu"></i>
                            </span>

                            <input type="text"
                                   style="display:none"
                                   name="order[]"
                                   value="<?php echo $item->ordering; ?>" class="width-20 text-area-order "/>
                        <?php else : ?>
                            <span class="sortable-handler inactive">
                                <i class="icon-menu"></i>
                            </span>
                        <?php endif; ?>
                    </td>

                    <td class="d-none d-md-table-cell">
                        <?php echo HTMLHelper::_('grid.id', $i, $item->pixtracker_tag_id); ?>
                    </td>

                    <td class="text-center">
                        <?php
                        $options = [
                            'task_prefix' => 'tags.',
                            'id'          => 'state-' . $item->pixtracker_tag_id,
                            'disabled'    => $canChange == false
                        ];

                        echo (new PublishedButton())->render(
                            (int)$item->state,
                            $i,
                            $options
                        );

                        ?>
                    </td>

                    <td>
                        <?php
                        if ($item->checked_out) :
                            echo HTMLHelper::_(
                                'jgrid.checkedout',
                                $i,
                                $item->editor,
                                $item->checked_out_time,
                                'tags.',
                                $canCheckin
                            );
                        endif;

                        if ($canEdit) :
                            echo HTMLHelper::_(
                                'link',
                                Route::_('index.php?option=com_pixtracker&task=tag.edit&pixtracker_tag_id=' . (int)$item->pixtracker_tag_id),
                                $this->escape($item->name)
                            );
                        else :
                            echo $this->escape($item->name);
                        endif;
                        ?>
                    </td>

                    <td>
                        <?php echo $item->pixtracker_tag_id; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <?php echo $this->pagination->getListFooter(); ?>

        <input type="hidden" name="task" value=""/>
        <input type="hidden" name="boxchecked" value="0"/>
        <?php echo HTMLHelper::_('form.token'); ?>
    </div>
</form>
