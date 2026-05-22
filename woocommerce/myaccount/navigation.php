<?php
/**
 * My Account navigation (Reta — sidebar with user card + icon nav).
 *
 * Renders an avatar/initials user card on top, followed by an icon-prefixed
 * link list. Active state is detected from the `is-active` class WooCommerce
 * already adds via wc_get_account_menu_item_classes().
 *
 * @package Reta
 * @version 9.3.0
 */

defined( 'ABSPATH' ) || exit;

$current_user = wp_get_current_user();
$display_name = $current_user->display_name ?: $current_user->user_login;
$first_l      = $current_user->first_name ? mb_substr( $current_user->first_name, 0, 1 ) : '';
$last_l       = $current_user->last_name ? mb_substr( $current_user->last_name, 0, 1 ) : '';
$initials     = strtoupper( $first_l . $last_l );
if ( ! $initials ) {
	$initials = strtoupper( mb_substr( $display_name, 0, 1 ) );
}
$avatar_url = get_avatar_url( $current_user->ID, array( 'size' => 96 ) );
$first_name = $current_user->first_name ?: $display_name;

$icons = array(
	'dashboard'        => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3v-6h6v6h3a1 1 0 001-1V10"/>',
	'orders'           => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>',
	'downloads'        => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>',
	'edit-address'     => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>',
	'payment-methods'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>',
	'edit-account'     => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>',
	'customer-logout'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>',
);
?>

<nav class="reta-account-nav woocommerce-MyAccount-navigation !w-full rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] shadow-sm" aria-label="<?php esc_attr_e( 'Account navigation', 'reta' ); ?>">

	<!-- User card (desktop only) -->
	<div class="hidden border-b border-[var(--color-border)] p-5 text-center lg:block">
		<?php if ( $avatar_url ) : ?>
			<img src="<?php echo esc_url( $avatar_url ); ?>" alt="" width="48" height="48" style="width:3rem;height:3rem" class="mx-auto h-12 w-12 shrink-0 rounded-full bg-[var(--color-primary-50)] object-cover ring-2 ring-[var(--color-primary-100)] dark:ring-[var(--color-primary-900)]" loading="lazy" />
		<?php else : ?>
			<div class="mx-auto flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[var(--color-primary-100)] text-base font-semibold text-[var(--color-primary-700)] dark:bg-[var(--color-primary-900)] dark:text-[var(--color-primary-200)]">
				<?php echo esc_html( $initials ); ?>
			</div>
		<?php endif; ?>
		<p class="mt-3 truncate text-sm font-semibold text-[var(--color-text-main)]">
			<?php
			/* translators: %s: customer first name or display name */
			printf( esc_html__( 'Hi, %s 👋', 'reta' ), esc_html( $first_name ) );
			?>
		</p>
		<p class="mt-0.5 truncate text-xs text-[var(--color-text-muted)]"><?php echo esc_html( $current_user->user_email ); ?></p>
	</div>

	<!-- Nav items -->
	<ul class="flex gap-1 overflow-x-auto p-2 lg:flex-col lg:gap-0 lg:space-y-1 lg:overflow-visible">
		<?php foreach ( wc_get_account_menu_items() as $endpoint => $label ) :
			$classes   = wc_get_account_menu_item_classes( $endpoint );
			$is_active = false !== strpos( $classes, 'is-active' );
			$href      = wc_get_account_endpoint_url( $endpoint );
			$icon      = isset( $icons[ $endpoint ] ) ? $icons[ $endpoint ] : '';
			$is_logout = ( 'customer-logout' === $endpoint );

			$base = 'flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition whitespace-nowrap';
			if ( $is_active ) {
				$state = 'bg-[var(--color-primary-50)] text-[var(--color-primary-700)] dark:bg-[var(--color-primary-900)]/40 dark:text-[var(--color-primary-200)]';
			} elseif ( $is_logout ) {
				$state = 'text-[var(--color-error)] hover:bg-[var(--color-error-light)]/20';
			} else {
				$state = 'text-[var(--color-text-main)] hover:bg-[var(--color-bg-body)] hover:text-[var(--color-primary-700)]';
			}
			?>
			<li class="<?php echo esc_attr( $classes ); ?> <?php echo $is_logout ? 'lg:mt-2 lg:border-t lg:border-[var(--color-border)] lg:pt-2' : ''; ?>">
				<a href="<?php echo esc_url( $href ); ?>" class="<?php echo esc_attr( $base . ' ' . $state ); ?>" <?php echo $is_active ? 'aria-current="page"' : ''; ?>>
					<?php if ( $icon ) : ?>
						<svg class="h-5 w-5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg>
					<?php endif; ?>
					<span><?php echo esc_html( $label ); ?></span>
					<?php if ( $is_active ) : ?>
						<svg class="ms-auto hidden h-4 w-4 shrink-0 lg:block" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
					<?php endif; ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
