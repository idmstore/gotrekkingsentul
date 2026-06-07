<div class="ibx-notification-popup notification-animate ibx-notification-popup-<?php echo $id; ?><?php echo $classes; ?>" id="ibx-notification-popup-<?php echo $id; ?>" data-popup-id="<?php echo $id; ?>" data-sequence="<?php echo $sequence; ?>">
	<div class="ibx-notification-popup-wrapper">

	<?php if ( $is_closable_popup ) : ?>
		<p class="ibx-notification-popup-close" title="<?php esc_html_e( 'Close', 'ibx-wpfomo' ); ?>">×</p>
	<?php endif; ?>

	<div class="ibx-notification-popup-content">
		<?php

		if (! $settings->disable_img) :
			include IBX_WPFOMO_DIR . 'includes/parts/notification/image.php';
		endif;			
		?>
		<div class="ibx-notification-popup-text" style='max-width:160px'>
		<?php echo '<span class="ibx-notification-row-first"><span class="ibx-notification-span-anaytics">
		<span id="ibx-notification-popup-analytics-page">' . $analytics_count . '</span> '. $analytics_title .' </span>' . $analytics_text . ' </span>'; ?>
		<?php require IBX_WPFOMO_DIR . 'includes/parts/notification/branding.php'; ?>
		</div>

	</div>
	</div>
</div>