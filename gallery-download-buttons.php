<?php
/**
* Plugin Name: Gallery Download Buttons
* Description: Adiciona um botão de download à lightbox do Spectra e sobreposições de download nas imagens de galerias.
* Version:     1.0
* Author: Sergio Alexandre de Carvalho
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Insere um botão de download na lightbox do Spectra Swiper para a imagem do slide ativo. */
function add_download_button_to_spectra_swiper_lightbox() {
	?>
	<script>
		document.addEventListener('DOMContentLoaded', function () {
			const selectors = '.spectra-image-gallery__control-lightbox, .spectra-image-gallery__control-lightbox--main';
			const swiperContainers = document.querySelectorAll(selectors);

			if (swiperContainers.length === 0) {
				console.warn('Swiper container(s) não encontrados para os seletores:', selectors);
				return;
			}

			swiperContainers.forEach(function(swiperContainer) {
				const observer = new MutationObserver(() => {
					const activeSlide = swiperContainer.querySelector('.swiper-slide-active');
					if (activeSlide) {
						const existingButton = activeSlide.querySelector('.download-button');
						if (!existingButton) {
							const img = activeSlide.querySelector('img');
							let imgUrl = null;

							if (img) {
								imgUrl = img.src || img.getAttribute('data-src');
							}

							if (imgUrl) {
								const downloadButton = document.createElement('a');
								downloadButton.href = imgUrl;
								downloadButton.download = '';
								downloadButton.className = 'download-button';
								downloadButton.innerHTML = `
									<span style="display: flex; align-items: center; justify-content: center; gap: 5px;">
										<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
											<path d="M.5 9.9v4.6a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V9.9a.5.5 0 0 1 1 0v4.6A2 2 0 0 1 13.5 16h-12a2 2 0 0 1-2-2V9.9a.5.5 0 0 1 1 0z"/>
											<path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 1 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/>
										</svg>
										Baixar
									</span>
								`;

								downloadButton.style.display = 'block';
								downloadButton.style.margin = '10px auto 0';
								downloadButton.style.padding = '10px 15px';
								downloadButton.style.backgroundColor = '#0073aa';
								downloadButton.style.color = '#fff';
								downloadButton.style.textAlign = 'center';
								downloadButton.style.textDecoration = 'none';
								downloadButton.style.borderRadius = '5px';
								downloadButton.style.fontSize = '16px';
								downloadButton.style.zIndex = '1000';
								downloadButton.style.width = 'max-content';

								downloadButton.addEventListener('mouseover', function () {
									this.style.backgroundColor = '#005a87';
								});
								downloadButton.addEventListener('mouseout', function () {
									this.style.backgroundColor = '#0073aa';
								});

								img.insertAdjacentElement('afterend', downloadButton);
							}
						}
					}
				});
				observer.observe(swiperContainer, { childList: true, subtree: true });
			});
		});
	</script>
	<?php
}
add_action('wp_footer', 'add_download_button_to_spectra_swiper_lightbox');

/* Adiciona um overlay com botão de download às imagens de galerias do bloco WordPress. */
function add_overlay_to_gallery_images() {
	?>
	<script>
		document.addEventListener('DOMContentLoaded', function () {
			const galleryImages = document.querySelectorAll('.wp-block-gallery img');

			if (galleryImages.length === 0) {
				console.warn('Nenhuma imagem encontrada na galeria.');
				return;
			}

			galleryImages.forEach(img => {
				const overlay = document.createElement('div');
				overlay.className = 'gallery-overlay';
				overlay.style.position = 'absolute';
				overlay.style.bottom = '10px';
				overlay.style.left = '10px';
				overlay.style.padding = '5px 10px';
				overlay.style.backgroundColor = '#0073aa';
				overlay.style.color = '#fff';
				overlay.style.borderRadius = '5px';
				overlay.style.fontSize = '14px';
				overlay.style.zIndex = '10';

				overlay.innerHTML = `
					<a href="${img.src}" download style="color: white; text-decoration: none; display: flex; align-items: center; gap: 5px;">
						<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
							<path d="M.5 9.9v4.6a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V9.9a.5.5 0 0 1 1 0v4.6A2 2 0 0 1 13.5 16h-12a2 2 0 0 1-2-2V9.9a.5.5 0 0 1 1 0z"/>
							<path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 1 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/>
						</svg>
						Baixar
					</a>
				`;

				const parent = img.parentElement;
				if (window.getComputedStyle(parent).position === 'static') {
					parent.style.position = 'relative';
				}
				parent.appendChild(overlay);
			});
		});
	</script>
	<style>
		.gallery-overlay a {
			font-family: Arial, sans-serif;
			font-weight: bold;
			transition: background-color 0.3s ease;
		}
		.gallery-overlay a:hover {
			background-color: #005a87;
		}
	</style>
	<?php
}
add_action('wp_footer', 'add_overlay_to_gallery_images');
