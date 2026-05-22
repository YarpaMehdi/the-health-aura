<?php
/**
 * Order details
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/order/order-details.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 10.1.0
 */

defined( 'ABSPATH' ) || exit;

$order = wc_get_order( $order_id );

if ( ! $order ) {
	return;
}

$order_items           = $order->get_items( apply_filters( 'woocommerce_purchase_order_item_types', 'line_item' ) );
$show_purchase_note    = $order->has_status( apply_filters( 'woocommerce_purchase_note_order_statuses', array( 'completed', 'processing' ) ) );
$show_customer_details = isset( $show_customer_details ) ? $show_customer_details : ( is_user_logged_in() && $order->get_user_id() === get_current_user_id() );
$downloads             = $order->get_downloadable_items();
$show_downloads        = $order->has_downloadable_item() && $order->is_download_permitted();

if ( $show_downloads ) {
	wc_get_template(
		'order/order-downloads.php',
		array(
			'downloads'  => $downloads,
			'show_title' => true,
		)
	);
}
?>

<section class="woocommerce-order-details rounded-2xl border border-[var(--color-border)] bg-[var(--color-bg-surface)] p-6 shadow-sm sm:p-8">

	<?php do_action( 'woocommerce_order_details_before_order_table', $order ); ?>

	<div class="flex items-start justify-between gap-4">
		<h2 class="text-lg font-semibold text-[var(--color-text-main)] sm:text-xl"><?php esc_html_e( 'Order Details', 'reta' ); ?></h2>
		<span class="text-sm text-[var(--color-text-muted)]">#<?php echo esc_html( $order->get_order_number() ); ?></span>
	</div>

	<div class="mt-6 overflow-x-auto">
		<table class="reta-order-table w-full text-sm">
			<thead>
				<tr class="border-b border-[var(--color-border)] text-left">
					<th class="py-3 pe-4 font-medium text-[var(--color-text-muted)]"><?php esc_html_e( 'Product', 'reta' ); ?></th>
					<th class="py-3 ps-4 text-right font-medium text-[var(--color-text-muted)]"><?php esc_html_e( 'Total', 'reta' ); ?></th>
				</tr>
			</thead>

			<tbody class="divide-y divide-[var(--color-border)]">
				<?php
				do_action( 'woocommerce_order_details_before_order_table_items', $order );

				foreach ( $order_items as $item_id => $item ) {
					$product = $item->get_product();

					wc_get_template(
						'order/order-details-item.php',
						array(
							'order'              => $order,
							'item_id'            => $item_id,
							'item'               => $item,
							'show_purchase_note' => $show_purchase_note,
							'purchase_note'      => $product ? $product->get_purchase_note() : '',
							'product'            => $product,
						)
					);
				}

				do_action( 'woocommerce_order_details_after_order_table_items', $order );
				?>
			</tbody>

			<tfoot>
				<?php
				foreach ( $order->get_order_item_totals() as $key => $total ) {
					$is_grand_total = ( 'order_total' === $key );
					?>
					<tr class="<?php echo $is_grand_total ? 'border-t-2 border-[var(--color-border)]' : 'border-t border-[var(--color-border)]'; ?>">
						<th scope="row" class="py-3 pe-4 text-left font-medium <?php echo $is_grand_total ? 'text-base text-[var(--color-text-main)]' : 'text-[var(--color-text-muted)]'; ?>"><?php echo esc_html( $total['label'] ); ?></th>
						<td class="py-3 ps-4 text-right <?php echo $is_grand_total ? 'text-base font-bold text-[var(--color-text-main)]' : 'font-medium text-[var(--color-text-main)]'; ?>"><?php echo wp_kses_post( $total['value'] ); ?></td>
					</tr>
					<?php
				}
				?>
			</tfoot>
		</table>
	</div>

	<?php if ( $order->get_customer_note() ) : ?>
		<div class="mt-6 rounded-lg border border-[var(--color-border)] bg-[var(--color-bg-body)]/60 p-4">
			<h3 class="text-sm font-semibold text-[var(--color-text-main)]"><?php esc_html_e( 'Note', 'reta' ); ?></h3>
			<p class="mt-1 text-sm text-[var(--color-text-muted)]"><?php echo wp_kses_post( nl2br( wptexturize( $order->get_customer_note() ) ) ); ?></p>
		</div>
	<?php endif; ?>

	<?php do_action( 'woocommerce_order_details_after_order_table', $order ); ?>
</section>

<?php
if ( $show_customer_details ) {
	wc_get_template( 'order/order-details-customer.php', array( 'order' => $order ) );
}
