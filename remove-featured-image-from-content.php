<?php
/**
 * Plugin Name:       Remove Imagem Destacada do Conteúdo
 * Plugin URI:        https://github.com/salexcarvalho/Remove-Imagem-Destacada-do-Conte-do
 * Description:       Removes the first occurrence of the featured image from inside the post content, avoiding duplicated images when the theme already shows it.
 * Version:           1.0
 * Requires at least: 5.0
 * Requires PHP:      7.2
 * Author:            Sergio Alexandre de Carvalho
 * Author URI:        https://github.com/salexcarvalho
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       remove-featured-image-from-content
 *
 * @package Remove_Featured_Image_From_Content
 */

// Evita acesso direto aos arquivos.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Remove do conteúdo a primeira tag <img> que usa o arquivo da imagem destacada.
 *
 * @param string $content Conteúdo do post.
 * @return string
 */
function rfic_remove_featured_image_from_content( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	$featured_image_id = get_post_thumbnail_id( get_the_ID() );
	if ( ! $featured_image_id ) {
		return $content;
	}

	$featured_image_data = wp_get_attachment_image_src( $featured_image_id, 'full' );
	if ( ! $featured_image_data ) {
		return $content;
	}

	$featured_image_file = basename( wp_parse_url( $featured_image_data[0], PHP_URL_PATH ) );
	if ( '' === $featured_image_file ) {
		return $content;
	}

	$removed = false;

	// Percorre as tags <img> (padrão linear) e remove apenas a primeira que usa o arquivo.
	return preg_replace_callback(
		'/<img\b[^>]*>/i',
		static function ( $matches ) use ( &$removed, $featured_image_file ) {
			if ( $removed ) {
				return $matches[0];
			}
			if ( preg_match( '/\bsrc=["\']([^"\']*)["\']/i', $matches[0], $src ) && false !== stripos( $src[1], $featured_image_file ) ) {
				$removed = true;
				return '';
			}
			return $matches[0];
		},
		$content
	);
}
add_filter( 'the_content', 'rfic_remove_featured_image_from_content' );
