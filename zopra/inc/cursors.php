<?php
/**
 * Mouse cursors: a class on any element turns one on.
 * The design is in assets/css/cursor-arrow.css, cursor-ring.css and cursor-label.css.
 *
 * @package Zopra
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tell plugins that the theme has the cursors.
 */
function zopra_cursor_support() {
	add_theme_support( 'zopra-cursors' );
}
add_action( 'after_setup_theme', 'zopra_cursor_support' );

/**
 * Load the script. It loads the CSS of a cursor when the mouse first needs it.
 * A child theme can have its own copy of each CSS file.
 */
function zopra_cursor_script() {
	$files = array();
	foreach ( array( 'arrow', 'ring', 'label' ) as $type ) {
		$files[ $type ] = add_query_arg( 'ver', ZOPRA_VERSION, get_theme_file_uri( 'assets/css/cursor-' . $type . '.css' ) );
	}

	wp_enqueue_script(
		'zopra-cursor',
		get_template_directory_uri() . '/assets/js/cursor.js',
		array(),
		ZOPRA_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_add_inline_script( 'zopra-cursor', 'window.zopraCursors = ' . wp_json_encode( $files ) . ';', 'before' );
}

/**
 * Load the cursors on the guide page too, to try them there.
 *
 * @param string $page Admin page.
 */
function zopra_cursor_guide_script( $page ) {
	if ( 'appearance_page_zopra-guide' === $page ) {
		zopra_cursor_script();
	}
}
add_action( 'admin_enqueue_scripts', 'zopra_cursor_guide_script' );

/**
 * Print the cursor part of the guide.
 */
function zopra_cursor_guide() {
	$cursors = array(
		array(
			'class'    => 'zopra-cursor-arrow',
			'name'     => __( 'Arrow with turning text', 'zopra' ),
			'file'     => 'cursor-arrow.css',
			'settings' => array(
				'--cursor-text'       => __( 'text, in quotes', 'zopra' ),
				'--cursor-color'      => __( 'arrow', 'zopra' ),
				'--cursor-line'       => __( 'line around the arrow', 'zopra' ),
				'--cursor-circle'     => __( 'circle behind the text', 'zopra' ),
				'--cursor-text-color' => __( 'text color', 'zopra' ),
				'--cursor-size'       => __( 'width of the circle', 'zopra' ),
				'--cursor-speed'      => __( 'time for one turn', 'zopra' ),
			),
			'example'  => ".zopra-cursor-arrow {\n\t--cursor-text: \"View Project\";\n\t--cursor-color: #ff6600;\n\t--cursor-circle: #003366;\n\t--cursor-text-color: #ffffff;\n\t--cursor-size: 150px;\n\t--cursor-speed: 4s;\n}",
		),
		array(
			'class'    => 'zopra-cursor-ring',
			'name'     => __( 'Ring', 'zopra' ),
			'file'     => 'cursor-ring.css',
			'settings' => array(
				'--cursor-color'     => __( 'ring', 'zopra' ),
				'--cursor-line'      => __( 'thin line inside and outside the ring', 'zopra' ),
				'--cursor-fill'      => __( 'inside the ring over a link', 'zopra' ),
				'--cursor-size'      => __( 'width of the ring', 'zopra' ),
				'--cursor-thickness' => __( 'thickness of the ring', 'zopra' ),
			),
			'example'  => ".zopra-cursor-ring {\n\t--cursor-color: #ff6600;\n\t--cursor-fill: rgb(255 102 0 / .3);\n\t--cursor-size: 60px;\n\t--cursor-thickness: 4px;\n}",
		),
		array(
			'class'    => 'zopra-cursor-label',
			'name'     => __( 'Label beside the mouse', 'zopra' ),
			'file'     => 'cursor-label.css',
			'settings' => array(
				'--cursor-text'       => __( 'text, in quotes', 'zopra' ),
				'--cursor-color'      => __( 'background', 'zopra' ),
				'--cursor-text-color' => __( 'text color', 'zopra' ),
				'--cursor-size'       => __( 'text size', 'zopra' ),
				'--cursor-radius'     => __( 'round corners', 'zopra' ),
			),
			'example'  => ".zopra-cursor-label {\n\t--cursor-text: \"View Project\";\n\t--cursor-color: #003366;\n\t--cursor-text-color: #ffffff;\n\t--cursor-size: 18px;\n\t--cursor-radius: 30px;\n}",
		),
	);
	?>
	<h2 id="zopra-cursors"><?php esc_html_e( 'Mouse cursor effects', 'zopra' ); ?></h2>
	<p><?php esc_html_e( 'There are three cursors. Each one has its own class name and its own CSS file. They show on computers with a mouse, not on phones.', 'zopra' ); ?></p>
	<ol>
		<li><?php esc_html_e( 'In Elementor, click a section, column or widget and open Advanced > CSS Classes. In the block editor, open Advanced > Additional CSS class(es).', 'zopra' ); ?></li>
		<li><?php esc_html_e( 'Type one class name from the table, without a dot. The cursor shows only over that part.', 'zopra' ); ?></li>
		<li><?php esc_html_e( 'To change the design, copy the example CSS to Appearance > Customize > Additional CSS and change the values. Keep only the lines you need.', 'zopra' ); ?></li>
	</ol>
	<table class="widefat striped" style="max-width: 1100px;">
		<thead>
			<tr>
				<th><?php esc_html_e( 'Class name', 'zopra' ); ?></th>
				<th><?php esc_html_e( 'What you can change', 'zopra' ); ?></th>
				<th><?php esc_html_e( 'Example CSS', 'zopra' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( $cursors as $cursor ) : ?>
				<tr>
					<td>
						<p><strong><?php echo esc_html( $cursor['name'] ); ?></strong></p>
						<p><code><?php echo esc_html( $cursor['class'] ); ?></code></p>
						<p><?php esc_html_e( 'File:', 'zopra' ); ?> <code>assets/css/<?php echo esc_html( $cursor['file'] ); ?></code></p>
						<div class="<?php echo esc_attr( $cursor['class'] ); ?>" style="display: grid; place-items: center; height: 110px; background: #f3edff; border-radius: 8px;"><?php esc_html_e( 'Move the mouse here', 'zopra' ); ?></div>
					</td>
					<td>
						<?php foreach ( $cursor['settings'] as $name => $label ) : ?>
							<p><code><?php echo esc_html( $name ); ?></code> <?php echo esc_html( $label ); ?></p>
						<?php endforeach; ?>
					</td>
					<td><pre style="margin: 1em 0; white-space: pre-wrap;"><?php echo esc_html( $cursor['example'] ); ?></pre></td>
				</tr>
			<?php endforeach; ?>
			<tr>
				<td><p><strong><?php esc_html_e( 'Normal mouse', 'zopra' ); ?></strong></p><p><code>zopra-cursor-off</code></p></td>
				<td colspan="2"><p><?php esc_html_e( 'For a part inside a section that has one of the cursors above.', 'zopra' ); ?></p></td>
			</tr>
		</tbody>
	</table>
	<p><strong><?php esc_html_e( 'A different design for one section only:', 'zopra' ); ?></strong> <?php esc_html_e( 'give the section a second class of your own, for example "zopra-cursor-ring my-cursor", and write the CSS for that class:', 'zopra' ); ?> <code>.my-cursor { --cursor-color: #ff6600; }</code></p>
	<p><strong><?php esc_html_e( 'With Elementor Pro:', 'zopra' ); ?></strong> <?php esc_html_e( 'you can also write it in Advanced > Custom CSS of the section:', 'zopra' ); ?> <code>selector { --cursor-color: #ff6600; }</code></p>
	<p><strong><?php esc_html_e( 'To change everything:', 'zopra' ); ?></strong> <?php esc_html_e( 'copy a CSS file to the same folder of a child theme and edit it there. Changes in the theme itself are lost when the theme is updated.', 'zopra' ); ?></p>
	<?php
}
