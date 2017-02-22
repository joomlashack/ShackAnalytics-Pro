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
	
<?php if( $params->get('pix_style') == 'classic' || $params->get('style') == null ) : ?>
<div class="pix_cookies_restrict_box pix_cookies_restrict<?php echo $moduleclass_sfx; ?>">
	<form action="<?php echo JURI::current(); ?>" method="post" >
		<input type="hidden" name="pixCookieRestrictIsAllow" value="0" />
		<button class="pix_cookies_reject_btn" type="submit">
			<?php echo $pixCookiesRestrictBtnRejectLabel; ?>
		</button>
	</form>
	<div class="clear"></div>
</div>
<?php elseif( $params->get('pix_style') == 'bootstrap' ) : ?>
<div class="alert alert-danger <?php echo $moduleclass_sfx; ?>">
	<form action="<?php echo JURI::current(); ?>" method="post" >
		<?php
		// Setting conditions
		$hasText		= !empty($pixCookiesRestrictText);
		$hasLeading		= JString::substr($pixCookiesRestrictText, 0, 2) == "<p";
		$hasTrailing	= JString::substr($pixCookiesRestrictText, -4) == "</p>";
		$hasLink		= !empty($pixCookiesRestrictLinkLabel);
		// Output
		if( $hasText ) {
			if( !$hasLeading ) {
				echo "<p>";
			}
			echo $pixCookiesRestrictText . " ";
		}
		if( $hasLink ) {
			if( ( $hasText && $hasTrailing ) || !$hasText ) {
				echo "<p>";
			}
			echo JHtml::link( $pixCookiesRestrictLinkHref, $pixCookiesRestrictLinkLabel, ['class' => 'alert-link'] );
		}
		if( ( $hasText && !$hasTrailing ) || $hasLink ) {
			echo "</p>";
		}
		?>
		<button class="btn btn-danger" type="submit">
			<?php echo $pixCookiesRestrictBtnRejectLabel; ?>
		</button>
		<input type="hidden" name="pixCookieRestrictIsAllow" value="0" />
	</form>
</div>
<?php elseif( $params->get('pix_style') == 'clean' ) : ?>
<div class="pcr pcr-reject <?php echo $moduleclass_sfx; ?>">
	<form action="<?php echo JURI::current(); ?>" method="post" >
		<?php
		// Setting conditions
		$hasText		= !empty($pixCookiesRestrictText);
		$hasLeading		= JString::substr($pixCookiesRestrictText, 0, 2) == "<p";
		$hasTrailing	= JString::substr($pixCookiesRestrictText, -4) == "</p>";
		$hasLink		= !empty($pixCookiesRestrictLinkLabel);
		// Output
		if( $hasText ) {
			if( !$hasLeading ) {
				echo "<p>";
			}
			echo $pixCookiesRestrictText . " ";
		}
		if( $hasLink ) {
			if( ( $hasText && $hasTrailing ) || !$hasText ) {
				echo "<p>";
			}
			echo JHtml::link( $pixCookiesRestrictLinkHref, $pixCookiesRestrictLinkLabel, ['class' => 'alert-link'] );
		}
		if( ( $hasText && !$hasTrailing ) || $hasLink ) {
			echo "</p>";
		}
		?>
		<button type="submit">
			<?php echo $pixCookiesRestrictBtnRejectLabel; ?>
		</button>
		<input type="hidden" name="pixCookieRestrictIsAllow" value="0" />
	</form>
</div>
<?php endif; ?>

<?php endif; ?>
