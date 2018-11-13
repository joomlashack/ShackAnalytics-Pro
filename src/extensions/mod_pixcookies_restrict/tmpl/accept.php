<?php
/**
 * @author          Joomlashack <help@joomlashack.com>
 *                Claes Holmgren <labs@pixpro.net>
 * @link            https://www.joomlashack.com
 * @copyright       Copyright © You Rock AB 2003-2017 All Rights Reserved.
 * @copyright       © Joomlashack 2018 All rights reserved
 * @license         GNU General Public License version 2 or later; see LICENSE.txt
 */

// no direct access
defined('_JEXEC') or die('Restricted access');

// Position modifications
$positionStyle = '';
if ($params->get('pix_position') == 'top') {
    $moduleclass_sfx .= ' pcr-top';
    // output javascript to move the module
    ?>
    <script type="text/javascript">
        jQuery(function($) {
            $.noConflict();

            // Run on DOM ready
            $(document).ready(function() {
                $('body').prepend($('.pcr-top'));
            });
        });
    </script>
    <?php
} elseif ($params->get('pix_position') == 'bottom') {
    // Position: Footer
    $positionStyle = ' style="position:fixed;bottom:0;left:0;right:0;z-index:9999;"';
}
?>

<?php if (!ModPixCookiesRestrictHelper::isCookiesAllowed()) : ?>

    <?php if ($params->get('pix_style') == 'bootstrap') : ?>
        <div class="alert alert-warning <?php echo $moduleclass_sfx; ?>" role="alert"<?php echo $positionStyle; ?>>
            <form action="<?php echo JURI::current(); ?>" method="post">
                <?php
                // Setting conditions
                $hasText     = !empty($pixCookiesRestrictText);
                $hasLeading  = JString::substr($pixCookiesRestrictText, 0, 2) == '<p';
                $hasTrailing = JString::substr($pixCookiesRestrictText, -4) == '</p>';
                $hasLink     = !empty($pixCookiesRestrictLinkLabel);
                // Output
                if ($hasText) {
                    if (!$hasLeading) {
                        echo '<p>';
                    }
                    echo $pixCookiesRestrictText . ' ';
                }
                if ($hasLink) {
                    if (($hasText && $hasTrailing) || !$hasText) {
                        echo '<p>';
                    }
                    echo JHtml::link($pixCookiesRestrictLinkHref, $pixCookiesRestrictLinkLabel,
                        ['class' => 'alert-link']);
                }
                if (($hasText && !$hasTrailing) || $hasLink) {
                    echo '</p>';
                }
                ?>
                <div>
                    <button class="btn btn-warning" type="submit">
                        <?php echo $pixCookiesRestrictBtnLabel; ?>
                    </button>
                </div>
                <input type="hidden" name="pixCookieRestrictIsAllow" value="1"/>
            </form>
        </div>
    <?php elseif ($params->get('pix_style') == 'clean') : ?>
        <div class="pcr pcr-accept <?php echo $moduleclass_sfx; ?>"<?php echo $positionStyle; ?>>
            <form action="<?php echo JURI::current(); ?>" method="post">
                <?php
                // Setting conditions
                $hasText     = !empty($pixCookiesRestrictText);
                $hasLeading  = JString::substr($pixCookiesRestrictText, 0, 2) == '<p';
                $hasTrailing = JString::substr($pixCookiesRestrictText, -4) == '</p>';
                $hasLink     = !empty($pixCookiesRestrictLinkLabel);
                // Output
                if ($hasText) {
                    if (!$hasLeading) {
                        echo '<p>';
                    }
                    echo $pixCookiesRestrictText . ' ';
                }
                if ($hasLink) {
                    if (($hasText && $hasTrailing) || !$hasText) {
                        echo '<p>';
                    }
                    echo JHtml::link($pixCookiesRestrictLinkHref, $pixCookiesRestrictLinkLabel);
                }
                if (($hasText && !$hasTrailing) || $hasLink) {
                    echo '</p>';
                }
                ?>
                <div>
                    <button type="submit">
                        <?php echo $pixCookiesRestrictBtnLabel; ?>
                    </button>
                </div>
                <input type="hidden" name="pixCookieRestrictIsAllow" value="1"/>
            </form>
        </div>
    <?php else : // legacy as default style ?>
        <div
            class="pix_cookies_restrict_box pix_cookies_restrict<?php echo $moduleclass_sfx; ?>"<?php echo $positionStyle; ?>>
            <form action="<?php echo JURI::current(); ?>" method="post">
                <div class="pix_cookies_restrict_text">
                    <?php echo $pixCookiesRestrictText; ?>
                </div>
                <?php if (!empty($pixCookiesRestrictLinkLabel)) : ?>
                    <div class="pix_cookies_restrict_link">
                        <?php echo JHtml::link($pixCookiesRestrictLinkHref, $pixCookiesRestrictLinkLabel); ?>
                    </div>
                <?php endif; ?>
                <button class="pix_cookies_restrict_btn" type="submit">
                    <?php echo $pixCookiesRestrictBtnLabel; ?>
                </button>
                <div class="clear"></div>
                <input type="hidden" name="pixCookieRestrictIsAllow" value="1"/>
            </form>
        </div>
    <?php endif; ?>

<?php endif; ?>