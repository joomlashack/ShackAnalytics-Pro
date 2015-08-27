<?php
/**
 * @author Pixpro Labs
 * @copyright (C) 2013 - PixPro Stockholm AB. All rights reserved.
 * @license GNU General Public License version 2 or later; see LICENSE.txt
 */
 
// no direct access
defined('_JEXEC') or die('Restricted access');
?>
<?php if( !ModPixCookiesRestrictHelper::isCookiesAllowed() ) : ?>
<div class="pix_cookies_restrict_box pix_cookies_restrict<?php echo $moduleclass_sfx; ?>">
	<form action="<?php echo JURI::current(); ?>" method="post" >
		<div class="pix_cookies_restrict_text">
			<?php echo $pixCookiesRestrictText; ?>
		</div>
		<?php if (!empty($pixCookiesRestrictLinkLabel)) : ?>
		<div class="pix_cookies_restrict_link">
			<?php echo JHtml::link($pixCookiesRestrictLinkHref, $pixCookiesRestrictLinkLabel);?>
		</div>
		<?php endif; ?>
		<button class="pix_cookies_restrict_btn" type="submit">
			<?php echo $pixCookiesRestrictBtnLabel; ?>
		</button>
		<div class="clear"></div>
		<input type="hidden" name="pixCookieRestrictIsAllow" value="1" />
	</form>
</div>
<?php endif; ?>