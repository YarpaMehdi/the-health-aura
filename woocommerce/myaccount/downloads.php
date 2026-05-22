<?php
/**
 * My Account → Downloads (Reta — modern card grid).
 *
 * `$downloads` is provided by WooCommerce. Each entry is rendered as a small
 * card with the file name, expiry, remaining downloads, and a download button.
 * The empty state shows a friendly call-to-action.
 *
 * @package Reta
 * @version 7.8.0
 */

defined( 'ABSPATH' ) || exit;

$shop_url = wc_get_page_permalink( 'shop' );
?>

<div class="reta-account-page space-y-6">
	<?php if ( ! empty( $downloads ) ) : ?>

		<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
			<?php
			foreach ( $downloads as $download ) :
				$remaining = $download['downloads_remaining'];
				$expires   = $download['access_expires'];
				?>
				<article class="flex flex-col rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] p-5 shadow-sm transition hover:shadow-md">
					<div class="flex items-start gap-3">
						<div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[var(--color-primary-50)] text-[var(--color-primary-600)] dark:bg-[var(--color-primary-900)]/40 dark:text-[var(--color-primary-300)]">
							<svg class="h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
						</div>
						<div class="min-w-0 flex-1">
							<h3 class="truncate text-sm font-semibold text-[var(--color-text-main)]" title="<?php echo esc_attr( $download['download_name'] ); ?>"><?php echo esc_html( $download['download_name'] ); ?></h3>
							<a href="<?php echo esc_url( $download['order_url'] ); ?>" class="text-xs text-[var(--color-text-muted)] hover:text-[var(--color-primary-700)]">
								<?php
								/* translators: %s: order number */
								printf( esc_html__( 'Order #%s', 'reta' ), esc_html( $download['order_id'] ) );
								?>
							</a>
						</div>
					</div>

					<dl class="mt-4 space-y-1.5 text-xs">
						<div class="flex items-center justify-between">
							<dt class="text-[var(--color-text-muted)]"><?php esc_html_e( 'Remaining', 'reta' ); ?></dt>
							<dd class="font-medium text-[var(--color-text-main)]">
								<?php
								if ( '' === $remaining ) {
									esc_html_e( 'Unlimited', 'reta' );
								} else {
									echo esc_html( $remaining );
								}
								?>
							</dd>
						</div>
						<div class="flex items-center justify-between">
							<dt class="text-[var(--color-text-muted)]"><?php esc_html_e( 'Expires', 'reta' ); ?></dt>
							<dd class="font-medium text-[var(--color-text-main)]">
								<?php
								if ( ! empty( $expires ) ) {
									echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $expires ) ) );
								} else {
									esc_html_e( 'Never', 'reta' );
								}
								?>
							</dd>
						</div>
					</dl>

					<a href="<?php echo esc_url( $download['download_url'] ); ?>" class="mt-4 inline-flex items-center justify-center gap-2 rounded-lg bg-[var(--color-primary-700)] px-4 py-2 text-sm font-medium text-white hover:bg-[var(--color-primary-800)] focus:outline-none focus:ring-4 focus:ring-[var(--color-primary-300)] dark:bg-[var(--color-primary-600)] dark:hover:bg-[var(--color-primary-700)]">
						<svg class="h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
						<?php esc_html_e( 'Download', 'reta' ); ?>
					</a>
				</article>
			<?php endforeach; ?>
		</div>

	<?php else : ?>

		<div class="rounded-2xl border border-dashed border-[var(--color-border)] bg-[var(--color-bg-surface)] p-10 text-center shadow-sm sm:p-16">
			<div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-[var(--color-primary-50)] ring-8 ring-[var(--color-primary-50)]/50 dark:bg-[var(--color-primary-900)]/40 dark:ring-[var(--color-primary-900)]/20">
				<svg class="h-7 w-7 text-[var(--color-primary-600)] dark:text-[var(--color-primary-300)]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
			</div>
			<h3 class="text-lg font-semibold text-[var(--color-text-main)]"><?php esc_html_e( 'No downloads available yet', 'reta' ); ?></h3>
			<p class="mt-2 text-sm text-[var(--color-text-muted)]"><?php esc_html_e( 'Downloadable files from your purchases will appear here.', 'reta' ); ?></p>
			<a href="<?php echo esc_url( $shop_url ); ?>" class="mt-6 inline-flex items-center gap-2 rounded-lg bg-[var(--color-primary-700)] px-5 py-2.5 text-sm font-medium text-white hover:bg-[var(--color-primary-800)] focus:outline-none focus:ring-4 focus:ring-[var(--color-primary-300)] dark:bg-[var(--color-primary-600)] dark:hover:bg-[var(--color-primary-700)]">
				<?php esc_html_e( 'Browse products', 'reta' ); ?>
				<svg class="h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
			</a>
		</div>

	<?php endif; ?>
</div>
