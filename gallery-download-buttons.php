<?php
/**
 * Plugin Name:       Gallery Download Buttons
 * Plugin URI:        https://github.com/salexcarvalho/Gallery-Download-Buttons
 * Description:       Adds a download button to the Spectra lightbox and download overlays to the images of WordPress gallery blocks.
 * Version:           1.0
 * Requires at least: 5.0
 * Requires PHP:      7.2
 * Author:            Sergio Alexandre de Carvalho
 * Author URI:        https://github.com/salexcarvalho
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       gallery-download-buttons
 *
 * @package Gallery_Download_Buttons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GALLERY_DOWNLOAD_BUTTONS_VERSION', '1.0' );

/**
 * Estilos dos botões de download (lightbox do Spectra e overlay das galerias).
 *
 * @return string
 */
function gallery_download_buttons_css() {
	return <<<'CSS'
.download-button{display:block;margin:10px auto 0;padding:10px 15px;background-color:#0073aa;color:#fff;text-align:center;text-decoration:none;border-radius:5px;font-size:16px;z-index:1000;width:max-content}
.download-button:hover{background-color:#005a87;color:#fff}
.download-button span{display:flex;align-items:center;justify-content:center;gap:5px}
.gallery-overlay{position:absolute;bottom:10px;left:10px;padding:5px 10px;background-color:#0073aa;color:#fff;border-radius:5px;font-size:14px;z-index:10}
.gallery-overlay a{display:flex;align-items:center;gap:5px;color:#fff;text-decoration:none;font-family:Arial,sans-serif;font-weight:bold;transition:background-color .3s ease}
.gallery-overlay a:hover{background-color:#005a87}
CSS;
}

/**
 * Script que cria o botão na lightbox do Spectra e o overlay nas galerias.
 *
 * @return string
 */
function gallery_download_buttons_js() {
	return <<<'JS'
document.addEventListener('DOMContentLoaded', function () {
	var label = (window.galleryDownloadButtons && window.galleryDownloadButtons.label) || 'Download';
	var svgNs = 'http://www.w3.org/2000/svg';

	function buildIcon() {
		var svg = document.createElementNS(svgNs, 'svg');
		svg.setAttribute('width', '16');
		svg.setAttribute('height', '16');
		svg.setAttribute('fill', 'currentColor');
		svg.setAttribute('viewBox', '0 0 16 16');
		[
			'M.5 9.9v4.6a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V9.9a.5.5 0 0 1 1 0v4.6A2 2 0 0 1 13.5 16h-12a2 2 0 0 1-2-2V9.9a.5.5 0 0 1 1 0z',
			'M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 1 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z'
		].forEach(function (d) {
			var path = document.createElementNS(svgNs, 'path');
			path.setAttribute('d', d);
			svg.appendChild(path);
		});
		return svg;
	}

	/* Botão de download na lightbox do Spectra Swiper, para a imagem do slide ativo. */
	var selectors = '.spectra-image-gallery__control-lightbox, .spectra-image-gallery__control-lightbox--main';
	document.querySelectorAll(selectors).forEach(function (swiperContainer) {
		var observer = new MutationObserver(function () {
			var activeSlide = swiperContainer.querySelector('.swiper-slide-active');
			if (!activeSlide || activeSlide.querySelector('.download-button')) {
				return;
			}
			var img = activeSlide.querySelector('img');
			var imgUrl = img ? (img.src || img.getAttribute('data-src')) : null;
			if (!imgUrl) {
				return;
			}
			var link = document.createElement('a');
			link.href = imgUrl;
			link.download = '';
			link.className = 'download-button';
			var wrap = document.createElement('span');
			wrap.appendChild(buildIcon());
			wrap.appendChild(document.createTextNode(label));
			link.appendChild(wrap);
			img.insertAdjacentElement('afterend', link);
		});
		observer.observe(swiperContainer, { childList: true, subtree: true });
	});

	/* Overlay com botão de download nas imagens das galerias de bloco do WordPress. */
	document.querySelectorAll('.wp-block-gallery img').forEach(function (img) {
		var overlay = document.createElement('div');
		overlay.className = 'gallery-overlay';
		var link = document.createElement('a');
		link.href = img.src;
		link.setAttribute('download', '');
		link.appendChild(buildIcon());
		link.appendChild(document.createTextNode(label));
		overlay.appendChild(link);

		var parent = img.parentElement;
		if (window.getComputedStyle(parent).position === 'static') {
			parent.style.position = 'relative';
		}
		parent.appendChild(overlay);
	});
});
JS;
}

/**
 * Enfileira estilo e script (inline) no frontend.
 */
function gallery_download_buttons_enqueue() {
	if ( is_admin() ) {
		return;
	}

	wp_register_style( 'gallery-download-buttons', false, array(), GALLERY_DOWNLOAD_BUTTONS_VERSION );
	wp_enqueue_style( 'gallery-download-buttons' );
	wp_add_inline_style( 'gallery-download-buttons', gallery_download_buttons_css() );

	wp_register_script( 'gallery-download-buttons', false, array(), GALLERY_DOWNLOAD_BUTTONS_VERSION, true );
	wp_enqueue_script( 'gallery-download-buttons' );
	wp_add_inline_script(
		'gallery-download-buttons',
		'window.galleryDownloadButtons = ' . wp_json_encode( array( 'label' => __( 'Baixar', 'gallery-download-buttons' ) ) ) . ';',
		'before'
	);
	wp_add_inline_script( 'gallery-download-buttons', gallery_download_buttons_js() );
}
add_action( 'wp_enqueue_scripts', 'gallery_download_buttons_enqueue' );
