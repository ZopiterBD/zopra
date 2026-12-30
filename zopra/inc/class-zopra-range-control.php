<?php
/**
 * Slider with a number box and a reset button.
 *
 * @package Zopra
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Slider control.
 */
class Zopra_Range_Control extends WP_Customize_Control {

	/**
	 * Control type.
	 *
	 * @var string
	 */
	public $type = 'zopra-range';

	/**
	 * Unit shown after the number.
	 *
	 * @var string
	 */
	public $unit = '';

	/**
	 * Print the control.
	 */
	protected function render_content() {
		$id = '_customize-input-' . $this->id;
		?>
		<label class="customize-control-title" for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $this->label ); ?></label>
		<?php if ( $this->description ) : ?>
			<span class="description customize-control-description" id="<?php echo esc_attr( $id ); ?>-info"><?php echo esc_html( $this->description ); ?></span>
		<?php endif; ?>
		<span class="zopra-range">
			<input type="range" value="<?php echo esc_attr( $this->value() ); ?>" aria-label="<?php echo esc_attr( $this->label ); ?>" <?php $this->input_attrs(); ?>>
			<input type="number" id="<?php echo esc_attr( $id ); ?>" value="<?php echo esc_attr( $this->value() ); ?>" <?php $this->input_attrs(); ?> <?php $this->link(); ?>
				<?php echo $this->description ? 'aria-describedby="' . esc_attr( $id ) . '-info"' : ''; ?>>
			<span class="zopra-range__unit"><?php echo esc_html( $this->unit ); ?></span>
			<button type="button" class="button-link zopra-range__reset" data-default="<?php echo esc_attr( $this->setting->default ); ?>">
				<span class="dashicons dashicons-image-rotate" aria-hidden="true"></span>
				<span class="screen-reader-text">
					<?php
					/* translators: %s: option name. */
					echo esc_html( sprintf( __( 'Reset %s', 'zopra' ), $this->label ) );
					?>
				</span>
			</button>
		</span>
		<?php
	}
}
