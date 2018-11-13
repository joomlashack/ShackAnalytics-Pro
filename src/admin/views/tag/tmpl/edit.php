<?php
/**
 * @version    CVS: 0.0.1
 * @package    Com_Pixanalytic
 * @contact    www.joomlashack.com, help@joomlashack.com
 * @copyright  Copyright © You Rock AB 2003-2017 All Rights Reserved.
 * @copyright  2018 Joomlashack. All rights reserved
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */
// No direct access
defined('_JEXEC') or die;

JHtml::addIncludePath(JPATH_COMPONENT . '/helpers/html');
JHtml::_('behavior.tooltip');
JHtml::_('behavior.formvalidation');
JHtml::_('formbehavior.chosen', 'select');
JHtml::_('behavior.keepalive');

// Import CSS
$document = JFactory::getDocument();
$document->addStyleSheet(JPATH_ROOT . 'media/com_pixanalytic/css/edit.css');
?>
<script type="text/javascript">
    js = jQuery.noConflict();
    js(document).ready(function() {

    });

    Joomla.submitbutton = function(task) {
        if (task == 'tag.cancel') {
            Joomla.submitform(task, document.getElementById('tag-form'));
        }
        else {

            if (task != 'tag.cancel' && document.formvalidator.isValid(document.id('tag-form'))) {

                Joomla.submitform(task, document.getElementById('tag-form'));
            }
            else {
                alert('<?php echo $this->escape(JText::_('JGLOBAL_VALIDATION_FORM_FAILED')); ?>');
            }
        }
    }
</script>

<form
    action="<?php echo JRoute::_('index.php?option=com_pixanalytic&layout=edit&pixanalytic_tag_id=' . (int)$this->item->pixanalytic_tag_id); ?>"
    method="post" enctype="multipart/form-data" name="adminForm" id="tag-form" class="form-validate">

    <div class="form-horizontal">
        <?php echo JHtml::_('bootstrap.startTabSet', 'myTab', array('active' => 'general')); ?>

        <?php echo JHtml::_('bootstrap.addTab', 'myTab', 'general', JText::_('COM_PIXANALYTIC_TITLE_TAG', true)); ?>
        <div class="row-fluid">
            <div class="span10 form-horizontal">
                <fieldset class="adminform">

                    <input type="hidden" name="jform[pixanalytic_tag_id]"
                           value="<?php echo $this->item->pixanalytic_tag_id; ?>"/>
                    <div class="control-group">
                        <div class="control-label"><?php echo $this->form->getLabel('name'); ?></div>
                        <div class="controls"><?php echo $this->form->getInput('name'); ?></div>
                    </div>
                    <input type="hidden" name="jform[ordering]" value="<?php echo $this->item->ordering; ?>"/>
                    <input type="hidden" name="jform[state]" value="<?php echo $this->item->state; ?>"/>
                    <input type="hidden" name="jform[checked_out]" value="<?php echo $this->item->checked_out; ?>"/>
                    <input type="hidden" name="jform[checked_out_time]"
                           value="<?php echo $this->item->checked_out_time; ?>"/>

                    <?php if (empty($this->item->created_by)) { ?>
                        <input type="hidden" name="jform[created_by]" value="<?php echo JFactory::getUser()->id; ?>"/>

                    <?php } else { ?>
                        <input type="hidden" name="jform[created_by]" value="<?php echo $this->item->created_by; ?>"/>

                    <?php } ?>
                    <div class="control-group">
                        <div class="control-label"><?php echo $this->form->getLabel('script'); ?></div>
                        <div class="controls"><?php echo $this->form->getInput('script'); ?></div>
                    </div>


                </fieldset>
            </div>
        </div>
        <?php echo JHtml::_('bootstrap.endTab'); ?>



        <?php echo JHtml::_('bootstrap.endTabSet'); ?>

        <input type="hidden" name="task" value=""/>
        <?php echo JHtml::_('form.token'); ?>

    </div>
</form>
