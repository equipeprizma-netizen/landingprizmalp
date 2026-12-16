<?php
/**
 * Plugin Name: Prizma LP Colchões
 * Description: Landing page da Prizma Mídia como template de página em tela cheia. Crie uma página e escolha o modelo "Prizma LP Colchões (tela cheia)".
 * Version: 1.3.0
 * Author: Prizma Mídia
 * Text Domain: prizma-lp-colchoes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PRIZMA_LPC_TEMPLATE', 'prizma-lpc-fullscreen' );

// Registra o modelo na lista "Modelo" do editor de páginas (funciona com qualquer tema).
add_filter( 'theme_page_templates', function ( $templates ) {
	$templates[ PRIZMA_LPC_TEMPLATE ] = 'Prizma LP Colchões (tela cheia)';
	return $templates;
} );

// Quando a página usa o modelo, serve a landing no lugar do tema.
add_filter( 'template_include', function ( $template ) {
	$page_id = (int) get_option( 'prizma_lpc_page_id' );
	if ( is_singular( 'page' ) && ( get_page_template_slug() === PRIZMA_LPC_TEMPLATE || ( $page_id && get_queried_object_id() === $page_id ) ) ) {
		return plugin_dir_path( __FILE__ ) . 'template.php';
	}
	return $template;
}, 99 );

// Configurações > Prizma LP Colchões.
add_action( 'admin_menu', function () {
	add_options_page( 'Prizma LP Colchões', 'Prizma LP Colchões', 'manage_options', 'prizma-lp-colchoes', 'prizma_lpc_settings_page' );
} );

add_action( 'admin_init', function () {
	register_setting( 'prizma_lpc', 'prizma_lpc_page_id', array(
		'type'              => 'integer',
		'sanitize_callback' => 'absint',
		'default'           => 0,
	) );
	register_setting( 'prizma_lpc', 'prizma_lpc_whatsapp', array(
		'type'              => 'string',
		'sanitize_callback' => function ( $v ) { return preg_replace( '/\D/', '', (string) $v ); },
		'default'           => '',
	) );
	register_setting( 'prizma_lpc', 'prizma_lpc_wp_hooks', array(
		'type'              => 'boolean',
		'sanitize_callback' => function ( $v ) { return (bool) $v; },
		'default'           => false,
	) );
} );

function prizma_lpc_settings_page() {
	?>
	<div class="wrap">
		<h1>Prizma LP Colchões</h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'prizma_lpc' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="prizma_lpc_page_id">Página da landing</label></th>
					<td>
						<?php
						wp_dropdown_pages( array(
							'name'              => 'prizma_lpc_page_id',
							'id'                => 'prizma_lpc_page_id',
							'selected'          => (int) get_option( 'prizma_lpc_page_id' ),
							'show_option_none'  => '— Nenhuma —',
							'option_none_value' => '0',
							'post_status'       => array( 'publish', 'draft', 'private' ),
						) );
						?>
						<p class="description">Essa página passa a mostrar a landing em tela cheia, sem o tema. Não precisa escolher modelo no editor.</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="prizma_lpc_whatsapp">WhatsApp</label></th>
					<td>
						<input name="prizma_lpc_whatsapp" id="prizma_lpc_whatsapp" type="text" class="regular-text"
							value="<?php echo esc_attr( get_option( 'prizma_lpc_whatsapp' ) ); ?>" placeholder="5511999999999">
						<p class="description">Só dígitos, com 55 + DDD. Usado em todos os botões "Falar no WhatsApp".</p>
					</td>
				</tr>
				<tr>
					<th scope="row">Scripts de plugins</th>
					<td>
						<label>
							<input name="prizma_lpc_wp_hooks" type="checkbox" value="1" <?php checked( get_option( 'prizma_lpc_wp_hooks' ) ); ?>>
							Carregar wp_head / wp_footer na landing
						</label>
						<p class="description">Ative se usar plugins de Pixel da Meta, Google Analytics ou Tag Manager. Pode trazer CSS do tema/plugins junto; desative se o layout quebrar.</p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
