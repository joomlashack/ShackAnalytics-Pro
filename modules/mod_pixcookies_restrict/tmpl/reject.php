<?php
/**
 * @author Pixpro Labs
 * @copyright (C) 2013 - PixPro Stockholm AB. All rights reserved.
 * @license GNU General Public License version 2 or later; see LICENSE.txt
 */
 
// no direct access
defined('_JEXEC') or die('Restricted access');
?>
<?php if( ModPixCookiesRestrictHelper::isCookiesAllowed() ) : ?>
<div class="pix_cookies_restrict_box pix_cookies_restrict<?php echo $moduleclass_sfx; ?>">
	<form action="<?php echo JURI::current(); ?>" method="post" >
		<input type="hidden" name="pixCookieRestrictIsAllow" value="0" />
		<button class="pix_cookies_reject_btn" type="submit">
			<?php echo $pixCookiesRestrictBtnRejectLabel; ?>
		</button>
	</form>
	<div class="clear"></div>
</div>
<?php endif; ?>
