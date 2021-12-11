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

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

defined('_JEXEC') or die();

HTMLHelper::_('bootstrap.tooltip');
HTMLHelper::_('behavior.formvalidator');
HTMLHelper::_('formbehavior.chosen', 'select');
HTMLHelper::_('behavior.keepalive');

?>
<form
    action="<?php echo Route::_('index.php?option=com_pixtracker&layout=edit&pixtracker_tag_id=' . (int)$this->item->pixtracker_tag_id); ?>"
    method="post"
    enctype="multipart/form-data"
    name="adminForm"
    id="tag-form"
    class="form-validate">

    <div class="form-inline form-inline-header">
        <?php echo $this->form->renderField('name'); ?>
    </div>

    <div class="form-horizontal">
        <?php echo HTMLHelper::_('bootstrap.startTabSet', 'myTab', ['active' => 'general']); ?>

        <?php
        echo HTMLHelper::_(
            'bootstrap.addTab',
            'myTab',
            'general',
            Text::_('COM_PIXTRACKER_LEGEND_TAG_GENERAL'),
            true
        );
        ?>

        <div class="row-fluid">
            <div class="span12 form-horizontal">
                <?php echo $this->form->renderFieldset('main'); ?>
            </div>
        </div>
        <?php
        echo HTMLHelper::_('bootstrap.endTab');

        echo HTMLHelper::_(
            'bootstrap.addTab',
            'myTab',
            'content_tab',
            Text::_('COM_PIXTRACKER_LEGEND_TAG_CONTENT', true)
        );
        ?>
        <div class="row-fluid">
            <div class="span12 toggle_items">
                <div class="toggle_unpublished">
                    <?php echo $this->form->renderField('toggle_unpublished-articles'); ?>
                </div>
                <table id="unpublished-articles" class="table table-striped">
                    <thead>
                    <tr>
                        <th class="left">
                            <?php echo Text::_('COM_PIXTRACKER_EDIT_TABLE_CONTENT'); ?>
                        </th>
                        <th class="left">
                            <?php echo Text::_('COM_PIXTRACKER_EDIT_TABLE_CATEGORY'); ?>
                        </th>
                        <th class="left">
                            <?php echo Text::_('COM_PIXTRACKER_EDIT_TABLE_ACCESS'); ?>
                        </th>
                        <th class="left">
                            <?php echo Text::_('COM_PIXTRACKER_EDIT_TABLE_PUBLISHED'); ?>
                        </th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php
                    foreach ($this->content_items as $item) :
                        ?>
                        <tr class="<?php echo 'state-' . $item->state; ?>">
                            <td>
                                <?php
                                echo HTMLHelper::_(
                                    'link',
                                    'index.php?' . http_build_query([
                                        'option' => 'com_content',
                                        'task'   => 'article.edit',
                                        'id'     => $item->id,
                                        'tmpl'   => 'component',
                                        'layout' => 'modal'
                                    ]),
                                    $item->title,
                                    [
                                        'class'     => 'modal-trigger',
                                        'data-type' => 'article'
                                    ]
                                );
                                ?>
                            </td>
                            <td>
                                <?php echo $item->catid; ?>
                            </td>
                            <td>
                                <?php echo $item->access; ?>
                            </td>
                            <td>
                                <?php
                                echo sprintf(
                                    '<span class="%s">%s</span>',
                                    $item->state ? 'label label-success' : 'label label-important',
                                    $item->state ? Text::_('JYES') : Text::_('JNO')
                                );
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php
        echo HTMLHelper::_('bootstrap.endTab');

        echo HTMLHelper::_(
            'bootstrap.addTab',
            'myTab',
            'menu_tab',
            Text::_('COM_PIXTRACKER_LEGEND_TAG_MENU', true)
        );
        ?>
        <div class="row-fluid">
            <div class="span12 toggle_items">
                <div class="toggle_unpublished">
                    <?php echo $this->form->renderField('toggle_unpublished-menu-items'); ?>
                </div>

                <table id="unpublished-menu-items" class="table table-striped">
                    <thead>
                    <tr>
                        <th class="left">
                            <?php echo Text::_('COM_PIXTRACKER_EDIT_TABLE_MENU_ITEM'); ?>
                        </th>
                        <th class="left">
                            <?php echo Text::_('COM_PIXTRACKER_EDIT_TABLE_MENUTYPE'); ?>
                        </th>
                        <th class="left">
                            <?php echo Text::_('COM_PIXTRACKER_EDIT_TABLE_ACCESS'); ?>
                        </th>
                        <th class="left">
                            <?php echo Text::_('COM_PIXTRACKER_EDIT_TABLE_PUBLISHED'); ?>
                        </th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php foreach ($this->menu_items as $item) : ?>
                        <tr class="<?php echo 'state-' . $item->published; ?>">
                            <td>
                                <?php
                                echo HTMLHelper::_(
                                    'link',
                                    'index.php?' . http_build_query([
                                        'option' => 'com_menus',
                                        'task'   => 'item.edit',
                                        'id'     => $item->id,
                                        'tmpl'   => 'component'
                                    ]),
                                    $item->title,
                                    [
                                        'class'     => 'modal-trigger',
                                        'data-type' => 'item'
                                    ]
                                );
                                ?>
                            </td>
                            <td>
                                <?php echo $item->menutype; ?>
                            </td>
                            <td>
                                <?php echo $item->access; ?>
                            </td>
                            <td>
                                <?php
                                echo sprintf(
                                    '<span class="%s">%s</span>',
                                    $item->published ? 'label label-success' : 'label label-important',
                                    $item->published ? Text::_('JYES') : Text::_('JNO')
                                );
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php
        echo HTMLHelper::_('bootstrap.endTab');

        echo HTMLHelper::_('bootstrap.endTabSet'); ?>

        <div id="pp-modal" tabindex="-1" class="modal hide fade jviewport-width80 in" data-backdrop="static"
             data-keyboard="false" aria-hidden="true">
            <div class="modal-header">
                <button type="button" class="close" data-action="#closeBtn" data-dismiss="modal">&times;</button>
                <h3 data-type="article"><?php echo JText::_('COM_PIXTRACKER_MODAL_TITLE_CONTENT'); ?></h3>
                <h3 data-type="item"><?php echo JText::_('COM_PIXTRACKER_MODAL_TITLE_MENU_ITEM'); ?></h3>
            </div>
            <div class="modal-body jviewport-height70">
                <iframe class="iframe jviewport-height70" src="" name="modal-iframe" height="400px" width="800px">
                </iframe>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn" data-action="cancel" data-dismiss="true">Close</button>
                <button type="button" class="btn btn-primary" data-action="save" data-dismiss="true">Save &amp; Close
                </button>
                <button type="button" class="btn btn-success" data-action="apply">Save</button>
            </div>
        </div>

        <input type="hidden" name="task" value=""/>
        <?php echo HTMLHelper::_('form.token'); ?>
    </div>
</form>
