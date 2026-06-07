<?php
/**
 * Class for registering new custom fields for metabox.
 */
class IBX_WPFomo_Fields {
	/**
	 * Initialize the hooks and filters.
	 * 
	 * @since 2.0
	 */
	static public function init()
	{
		add_action( 'mbt_field_template', __CLASS__ . '::register_template_field', 10, 4 );
	}

	/**
	 * Register a new field and call it template.
	 * 
	 * @since 2.0
	 * 
	 * @param string $name
	 * @param mixed $value
	 * @param array $field
	 * @param int $post_id
	 * 
	 * @hook mbt_field_template
	 */
	static public function register_template_field( $name, $value, $field, $post_id )
	{
		$vars = array();
		$class = 'mbt-input-field ibx-wpfomo-notification-template';
		$source = '';
		if (isset($field['source'])) {
			$source = ' data-source="' . $field['source'].'"';
		}

		if ( isset( $field['class'] ) ) {
			$class .= ' ' . $field['class'];
		}
		if ( isset( $field['variables'] ) ) {
			$vars = (array)$field['variables'];
		}

		if ( empty( $value ) ) {
			$value = array();
		}

		if ( ! is_array( $value ) ) {
			$value_array = explode( '{{title}}', $value );
			$value = array(
				isset( $value_array[0] ) ? trim( $value_array[0] ) : '',
				'{{title}}',
				isset( $value_array[1] ) ? trim( $value_array[1] ) : '',
			);
		}

		$layout = get_post_meta( $post_id, 'ibx_wpfomo_notification_layout', true );
		?>

		<div class="ibx-wpfomo-template-field<?php echo ( $layout ) ? ' ibx-wpfomo-layout-' . $layout : ''; ?>">
			<?php for ( $i = 0; $i < 3; $i++ ) { ?>
				<div><input type="text" id="ibx_wpfomo_<?php echo $name; ?>_<?php echo $i; ?>" name="ibx_wpfomo_<?php echo $name; ?>[]" class="<?php echo $class; ?>" value="<?php echo isset( $value[$i] ) ? $value[$i] : ''; ?>" autocomplete="false" data-index="<?php echo $i; ?>"<?php echo $source; ?> /></div>
			<?php } ?>
		</div>
		<?php if ( ! empty( $vars ) ) { ?>
			<div class="ibx-wpfomo-template-vars">
				<?php _e( 'Variables: ', 'ibx-wpfomo' ); ?>
				<?php foreach ( $vars as $var ) { ?>
					<span class="ibx-wpfomo-merge-tag"><?php echo $var; ?></span>&nbsp;
				<?php } ?>
			</div>
		<?php } ?>
		<?php
	}
}

// Initialize the class.
IBX_WPFomo_Fields::init();