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

use Joomla\CMS\HTML\HTMLHelper;

HTMLHelper::addIncludePath(JPATH_COMPONENT . '/helpers/html');

HTMLHelper::_('bootstrap.tooltip');
HTMLHelper::_('behavior.formvalidator');
HTMLHelper::_('behavior.keepalive');
HTMLHelper::_('formbehavior.chosen', 'select');

// Load data
$db = JFactory::getDbo();
// Categories
$query = $db->getQuery(true);
$query->select($db->quoteName(array('id', 'title')));
$query->from($db->quoteName('#__categories'));
$db->setQuery($query);
$categories = $db->loadAssocList('id', 'title');
// View Levels
$query = $db->getQuery(true);
$query->select($db->quoteName(array('id', 'title')));
$query->from($db->quoteName('#__viewlevels'));
$db->setQuery($query);
$viewlevels = $db->loadAssocList('id', 'title');
// Menues
$query = $db->getQuery(true);
$query->select($db->quoteName(array('menutype', 'title')));
$query->from($db->quoteName('#__menu_types'));
$db->setQuery($query);
$menutypes = $db->loadAssocList('menutype', 'title');

// Replace values
// Articles
for ($i = 0; $i < count($this->content_items); $i++) {
    $this->content_items[$i]->catid = $categories[$this->content_items[$i]->catid];
    $this->content_items[$i]->access = $viewlevels[$this->content_items[$i]->access];
}
// Menu Items
for ($i = 0; $i < count($this->menu_items); $i++) {
    $this->menu_items[$i]->menutype = $menutypes[$this->menu_items[$i]->menutype];
    $this->menu_items[$i]->access   = $viewlevels[$this->menu_items[$i]->access];
}

// Sort data
function sortArrayOnObjectKeys(&$array, $props)
{
    usort($array, function ($a, $b) use ($props) {
        for ($i = 1; $i < count($props); $i++) {
            if ($a->$props[$i - 1] == $b->$props[$i - 1]) {
                return $a->$props[$i] > $b->$props[$i] ? 1 : -1;
            }
        }
        return $a->$props[0] > $b->$props[0] ? 1 : -1;
    });
}

// Articles
sortArrayOnObjectKeys($this->content_items, array("catid", "title"));
// Menu Items
sortArrayOnObjectKeys($this->menu_items, array("menutype", "title"));

?>

<form
        action="<?php echo JRoute::_('index.php?option=com_pixtracker&layout=edit&pixtracker_tag_id=' . (int)$this->item->pixtracker_tag_id); ?>"
        method="post" enctype="multipart/form-data" name="adminForm" id="tag-form" class="form-validate">

    <div class="form-inline form-inline-header">
        <div class="control-group">
            <div class="control-label"><?php echo $this->form->getLabel('name'); ?></div>
            <div class="controls"><?php echo $this->form->getInput('name'); ?></div>
        </div>
    </div>
    <div class="form-horizontal">
        <?php echo  HTMLHelper::_('uitab.startTabSet'); ?>

        <?php echo HTMLHelper::_('uitab.addTab', 'myTab', 'general', JText::_('COM_PIXTRACKER_LEGEND_TAG_GENERAL'),
            true); ?>
        <div class="row-fluid">
            <div class="col-lg-12 form-horizontal">
                <fieldset class="adminform">

                    <input type="hidden" name="jform[pixtracker_tag_id]"
                           value="<?php echo $this->item->pixtracker_tag_id; ?>"/>
                    <input type="hidden" name="jform[ordering]" value="<?php echo $this->item->ordering; ?>"/>
                    <input type="hidden" name="jform[state]" value="<?php echo $this->item->state; ?>"/>
                    <input type="hidden" name="jform[checked_out]" value="<?php echo $this->item->checked_out; ?>"/>
                    <input type="hidden" name="jform[checked_out_time]"
                           value="<?php echo $this->item->checked_out_time; ?>"/>

                    <?php if (empty($this->item->created_by)) : ?>
                        <input type="hidden" name="jform[created_by]" value="<?php echo JFactory::getUser()->id; ?>"/>
                    <?php else : ?>
                        <input type="hidden" name="jform[created_by]" value="<?php echo $this->item->created_by; ?>"/>
                    <?php endif; ?>
                    <div class="control-group">
                        <div class="control-label"><?php echo $this->form->getLabel('head_script'); ?></div>
                        <div class="controls"><?php echo $this->form->getInput('head_script'); ?></div>
                    </div>
                    <div class="control-group">
                        <div class="control-label"><?php echo $this->form->getLabel('head_custom'); ?></div>
                        <div class="controls"><?php echo $this->form->getInput('head_custom'); ?></div>
                    </div>
                    <div class="control-group">
                        <div class="control-label"><?php echo $this->form->getLabel('script'); ?></div>
                        <div class="controls"><?php echo $this->form->getInput('script'); ?></div>
                    </div>


                </fieldset>
            </div>
        </div>
        <?php echo HTMLHelper::_('uitab.endTab'); ?>

        <?php echo HTMLHelper::_('uitab.addTab', 'myTab', 'content_tab', JText::_('COM_PIXTRACKER_LEGEND_TAG_CONTENT'),
            true); ?>
        <div class="row-fluid">
            <div class="col-lg-12">
                <ul class="horizontal-buttons unstyled">
                    <li>
                        <div class="control-group">
                            <div class="control-label">
                                <label id="toggle_unpublished-articles-lbl" for="toggle_unpublished-articles"
                                       class="hasPopover" title=""
                                       data-content="Show or hide articles that are unpublished."
                                       data-original-title="Unpublished Articles">
                                    <?php echo JText::_('COM_PIXTRACKER_EDIT_TOGGLE_CONTENT_LBL'); ?>
                                </label>
                            </div>
                            <div class="controls">
                                <fieldset id="toggle_unpublished-articles" class="btn-group btn-group-yesno radio">
                                    <input type="radio" id="toggle_unpublished-articles1"
                                           name="toggle_unpublished-articles" value="1" checked="checked">
                                    <label for="toggle_unpublished-articles1" class="btn active btn-success">
                                        <?php echo JText::_('JSHOW'); ?>
                                    </label>
                                    <input type="radio" id="toggle_unpublished-articles0"
                                           name="toggle_unpublished-articles" value="0">
                                    <label for="toggle_unpublished-articles0" class="btn">
                                        <?php echo JText::_('JHIDE'); ?>
                                    </label>
                                </fieldset>
                            </div>
                        </div>
                    </li>
                </ul>
                <table id="unpublished-articles" class="table table-striped">
                    <thead>
                    <tr>
                        <th class="left">
                            <?php echo JText::_('COM_PIXTRACKER_EDIT_TABLE_CONTENT'); ?>
                        </th>
                        <th class="left">
                            <?php echo JText::_('COM_PIXTRACKER_EDIT_TABLE_CATEGORY'); ?>
                        </th>
                        <th class="left">
                            <?php echo JText::_('COM_PIXTRACKER_EDIT_TABLE_ACCESS'); ?>
                        </th>
                        <th class="left">
                            <?php echo JText::_('COM_PIXTRACKER_EDIT_TABLE_PUBLISHED'); ?>
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($this->content_items AS $item) : ?>
                        <?php if ($item->state == 1 || $item->state == 0) : ?>
                            <tr class="state-<?php echo $item->state; ?>">
                                <td>
                                    <a class="modal-trigger" data-type="article"
                                       href="<?php echo JURI::base(); ?>index.php?option=com_content&amp;task=article.edit&amp;id=<?php echo $item->id; ?>&amp;tmpl=component&amp;layout=modal"><?php echo $item->title; ?></a>
                                </td>
                                <td>
                                    <?php echo $item->catid; ?>
                                </td>
                                <td>
                                    <?php echo $item->access; ?>
                                </td>
                                <td>
									<span
                                            class=<?php echo($item->state ? '"label label-success">' . JText::_('JYES') : '"label label-important">' . JText::_('JNO')); ?></span>
                                </td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php echo HTMLHelper::_('uitab.endTab'); ?>
        <?php echo HTMLHelper::_('uitab.addTab', 'myTab', 'menu_tab', JText::_('COM_PIXTRACKER_LEGEND_TAG_MENU', true)); ?>
        <div class="row-fluid">
            <div class="col-lg-12">
                <ul class="horizontal-buttons unstyled">
                    <li>
                        <div class="control-group">
                            <div class="control-label">
                                <label id="toggle_unpublished-menu-items-lbl" for="toggle_unpublished-menu-items"
                                       class="hasPopover" title=""
                                       data-content="Show or hide menu item that are unpublished."
                                       data-original-title="Unpublished Menu Items">
                                    <?php echo JText::_('COM_PIXTRACKER_EDIT_TOGGLE_MENU_ITEMS_LBL'); ?>
                                </label>
                            </div>
                            <div class="controls">
                                <fieldset id="toggle_unpublished-menu-items" class="btn-group btn-group-yesno radio">
                                    <input type="radio" id="toggle_unpublished-menu-items1"
                                           name="toggle_unpublished-menu-items" value="1" checked="checked">
                                    <label for="toggle_unpublished-menu-items1" class="btn active btn-success">
                                        <?php echo JText::_('JSHOW'); ?>
                                    </label>
                                    <input type="radio" id="toggle_unpublished-menu-items0"
                                           name="toggle_unpublished-menu-items" value="0">
                                    <label for="toggle_unpublished-menu-items0" class="btn">
                                        <?php echo JText::_('JHIDE'); ?>
                                    </label>
                                </fieldset>
                            </div>
                        </div>
                    </li>
                </ul>
                <table id="unpublished-menu-items" class="table table-striped">
                    <thead>
                    <tr>
                        <th class="left">
                            <?php echo JText::_('COM_PIXTRACKER_EDIT_TABLE_MENU_ITEM'); ?>
                        </th>
                        <th class="left">
                            <?php echo JText::_('COM_PIXTRACKER_EDIT_TABLE_MENUTYPE'); ?>
                        </th>
                        <th class="left">
                            <?php echo JText::_('COM_PIXTRACKER_EDIT_TABLE_ACCESS'); ?>
                        </th>
                        <th class="left">
                            <?php echo JText::_('COM_PIXTRACKER_EDIT_TABLE_PUBLISHED'); ?>
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($this->menu_items AS $item) : ?>
                        <?php if ($item->published == 1 || $item->published == 0) : ?>
                            <tr class="state-<?php echo $item->published; ?>">
                                <td>
                                    <a class="modal-trigger" data-type="item"
                                       href="<?php echo JURI::base(); ?>index.php?option=com_menus&amp;task=item.edit&amp;id=<?php echo $item->id; ?>&amp;tmpl=component"><?php echo $item->title; ?></a>
                                </td>
                                <td>
                                    <?php echo $item->menutype; ?>
                                </td>
                                <td>
                                    <?php echo $item->access; ?>
                                </td>
                                <td>
									<span
                                            class=<?php echo($item->published ? '"label label-success">' . JText::_('JYES') : '"label label-important">' . JText::_('JNO')); ?></span>
                                </td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php echo HTMLHelper::_('uitab.endTab'); ?>

        <?php echo HTMLHelper::_('uitab.endTabSet'); ?>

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
        <?php echo JHtml::_('form.token'); ?>

    </div>
</form>