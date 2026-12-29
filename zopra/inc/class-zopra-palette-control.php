<?php
/**
 * Buttons that fill in all colors at once.
 *
 * @package Zopra
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Color set control.
 */
class Zopra_Palette_Control extends WP_Customize_Control {

	/**
	 * Control type.
	 *
	 * @var string
	 */
	public $type = 'zopra-palette';

	/**
	 * Print the control.
	 */
	protected function render_content() {
		?>
		<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
		<span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
		<div class="zopra-palettes">
			<?php foreach ( zopra_palettes() as $slug => $palette ) : ?>
				<button type="button" class="zopra-palette" data-palette="<?php echo esc_attr( $slug ); ?>">
					<span class="zopra-palette__colors" aria-hidden="true">
						<?php foreach ( array( 'color_primary', 'color_accent', 'color_heading', 'color_surface' ) as $color ) : ?>
							<i style="background:<?php echo esc_attr( $palette['colors'][ $color ] ); ?>"></i>
						<?php endforeach; ?>
					</span>
					<?php echo esc_html( $palette['label'] ); ?>
				</button>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
