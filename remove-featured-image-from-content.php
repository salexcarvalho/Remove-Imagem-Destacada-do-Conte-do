<?php
/*
Plugin Name: Remove Imagem Destacada do Conteúdo
Description: Remove a primeira ocorrência da imagem destacada dentro do conteúdo do post.
Version: 1.0
Author: Sergio Alexandre de Carvalho
*/

// Evita acesso direto aos arquivos
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function remove_featured_image_from_content($content) {
    if ( is_singular('post') && in_the_loop() && is_main_query() ) {
        global $post;

        $featured_image_id = get_post_thumbnail_id( $post->ID );
        if ( ! $featured_image_id ) {
            return $content;
        }

        $featured_image_data = wp_get_attachment_image_src( $featured_image_id, 'full' );
        if ( ! $featured_image_data ) {
            return $content;
        }
        $featured_image_url = $featured_image_data[0];
        $featured_image_file = basename( $featured_image_url );
        
        $pattern = '/<img[^>]+src=["\'][^"\']*' . preg_quote( $featured_image_file, '/' ) . '[^"\']*["\'][^>]*>/i';

        // Remove apenas a primeira ocorrência
        $content = preg_replace( $pattern, '', $content, 1 );
    }
    return $content;
}
add_filter( 'the_content', 'remove_featured_image_from_content' );
