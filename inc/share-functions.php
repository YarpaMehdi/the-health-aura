<?php
/**
 * Reta Share Functions
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get share button HTML
 */
function reta_share_button( $product_id = null, $class = '' ) {
	if ( ! $product_id ) {
		global $product;
		$product_id = $product ? $product->get_id() : get_the_ID();
	}

	$product = wc_get_product( $product_id );
	if ( ! $product ) return '';

	$product_url   = get_permalink( $product_id );
	$product_title = $product->get_name();
	$product_img   = wp_get_attachment_image_url( $product->get_image_id(), 'large' );

	$btn_class = $class ? $class : 'w-10 h-10 rounded-full bg-surface hover:scale-110';
	$icon_size = strpos($class, 'p-4') !== false ? 'w-6 h-6' : 'w-5 h-5';

	ob_start();
	?>
	<button type="button" 
			class="reta-share-btn <?php echo esc_attr( $btn_class ); ?> group flex items-center justify-center transition-all duration-300"
			data-product-id="<?php echo esc_attr( $product_id ); ?>"
			data-product-url="<?php echo esc_url( $product_url ); ?>"
			data-product-title="<?php echo esc_attr( $product_title ); ?>"
			data-product-img="<?php echo esc_url( $product_img ); ?>"
			aria-label="<?php esc_attr_e( 'Share product', 'reta' ); ?>">
		<svg class="<?php echo esc_attr( $icon_size ); ?> text-muted group-hover:text-primary-600 transition-colors" 
			 fill="none" 
			 viewBox="0 0 24 24" 
			 stroke="currentColor" 
			 stroke-width="2">
			<path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 1 0 0 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186 9.566-5.314m-9.566 7.5 9.566 5.314m0 0a2.25 2.25 0 1 0 3.935 2.186 2.25 2.25 0 0 0-3.935-2.186Zm0-12.814a2.25 2.25 0 1 0 3.933-2.185 2.25 2.25 0 0 0-3.933 2.185Z" />
		</svg>
	</button>
	<?php
	return ob_get_clean();
}

/**
 * Output Share Modal in Footer
 */
add_action( 'wp_footer', 'reta_share_modal_html' );
function reta_share_modal_html() {
	?>
	<div id="reta-share-modal" tabindex="-1" aria-hidden="true" class="fixed inset-0 z-[110] hidden items-center justify-center p-4">
		<!-- Backdrop -->
		<div class="fixed inset-0 bg-black/40 backdrop-blur-md animate-fade-in" modal-backdrop data-share-modal-close></div>
		
		<div class="relative w-full max-w-md max-h-full mx-auto">
			<div class="relative bg-[var(--color-bg-surface)] rounded-2xl shadow-2xl border border-[var(--color-border)] animate-fade-in-up">
				<!-- Modal header -->
				<div class="flex items-center justify-between p-4 border-b border-[var(--color-border)]">
					<h3 class="text-xl font-bold text-[var(--color-text-main)]">
						<?php esc_html_e( 'Share this product', 'reta' ); ?>
					</h3>
					<button type="button" class="text-[var(--color-text-muted)] hover:text-[var(--color-text-main)] rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center hover:bg-[var(--color-bg-body)] transition-colors" data-share-modal-close>
						<svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
							<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
						</svg>
						<span class="sr-only">Close modal</span>
					</button>
				</div>
				<!-- Modal body -->
				<div class="p-6">
					<div class="grid grid-cols-4 gap-4 mb-8">
						<!-- Facebook -->
						<a href="#" target="_blank" class="reta-share-link flex flex-col items-center gap-2 group" data-type="facebook">
							<div class="w-12 h-12 rounded-full bg-[#1877F2]/10 flex items-center justify-center text-[#1877F2] group-hover:bg-[#1877F2] group-hover:text-white transition-all duration-300">
								<svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
							</div>
							<span class="text-xs font-medium text-[var(--color-text-muted)]"><?php esc_html_e( 'Facebook', 'reta' ); ?></span>
						</a>
						<!-- Twitter/X -->
						<a href="#" target="_blank" class="reta-share-link flex flex-col items-center gap-2 group" data-type="twitter">
							<div class="w-12 h-12 rounded-full bg-[var(--color-text-main)]/5 flex items-center justify-center text-[var(--color-text-main)] group-hover:bg-[var(--color-text-main)] group-hover:text-[var(--color-bg-surface)] transition-all duration-300">
								<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
							</div>
							<span class="text-xs font-medium text-[var(--color-text-muted)]"><?php esc_html_e( 'X', 'reta' ); ?></span>
						</a>
						<!-- WhatsApp -->
						<a href="#" target="_blank" class="reta-share-link flex flex-col items-center gap-2 group" data-type="whatsapp">
							<div class="w-12 h-12 rounded-full bg-[#25D366]/10 flex items-center justify-center text-[#25D366] group-hover:bg-[#25D366] group-hover:text-white transition-all duration-300">
								<svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
							</div>
							<span class="text-xs font-medium text-[var(--color-text-muted)]"><?php esc_html_e( 'WhatsApp', 'reta' ); ?></span>
						</a>
						<!-- Email -->
						<a href="#" target="_blank" class="reta-share-link flex flex-col items-center gap-2 group" data-type="email">
							<div class="w-12 h-12 rounded-full bg-[var(--color-primary-600)]/10 flex items-center justify-center text-[var(--color-primary-600)] group-hover:bg-[var(--color-primary-600)] group-hover:text-white transition-all duration-300">
								<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
									<path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
								</svg>
							</div>
							<span class="text-xs font-medium text-[var(--color-text-muted)]"><?php esc_html_e( 'Email', 'reta' ); ?></span>
						</a>
					</div>

					<div class="relative">
						<label for="share-url" class="sr-only">Product URL</label>
						<input type="text" id="reta-share-url" class="w-full bg-[var(--color-bg-body)]/50 border border-[var(--color-border)] rounded-xl px-4 py-3 text-sm text-[var(--color-text-main)] focus:ring-[var(--color-primary-500)] focus:border-[var(--color-primary-500)] pr-24" readonly>
						<button type="button" id="reta-copy-link" class="absolute right-2 top-2 bottom-2 px-4 rounded-lg bg-[var(--color-primary-600)] text-white text-xs font-bold hover:bg-[var(--color-primary-700)] transition-colors">
							<?php esc_html_e( 'Copy Link', 'reta' ); ?>
						</button>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php
}
