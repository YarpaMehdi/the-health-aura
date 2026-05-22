<?php
/**
 * Order Item (single line in the order-details table — Reta modern look).
 *
 * Renders a thumbnail + product name + variation/meta + quantity in the
 * "Product" column and the line total in the "Total" column.
 *
 * @package Reta
 * @version 5.2.0
 */

defined( 'ABSPATH' ) || exit;

$is_visible = $product && $product->is_visible();
$permalink  = $is_visible ? $product->get_permalink( $item ) : '';
$qty        = $item->get_quantity();
$thumb_html = $product ? $product->get_image( 'thumbnail', array( 'class' => 'h-16 w-16 rounded-md object-contain bg-[var(--color-bg-body)]/60 p-1' ) ) : '';
?>
<tr class="<?php echo esc_attr( apply_filters( 'woocommerce_order_item_class', 'reta-order-item woocommerce-table__line-item order_item', $item, $order ) ); ?>">
	<td class="py-4 pe-4 align-top">
		<div class="flex items-start gap-4">
			<?php if ( $thumb_html ) : ?>
				<div class="shrink-0">
					<?php
					if ( $permalink ) {
						printf( '<a href="%s" class="block">%s</a>', esc_url( $permalink ), $thumb_html ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					} else {
						echo $thumb_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</div>
			<?php endif; ?>

			<div class="min-w-0 flex-1">
				<?php
				$name = apply_filters( 'woocommerce_order_item_name', $item->get_name(), $item, $is_visible );
				if ( $permalink ) {
					printf( '<a href="%s" class="text-sm font-medium text-[var(--color-text-main)] hover:text-[var(--color-primary-700)]">%s</a>', esc_url( $permalink ), wp_kses_post( $name ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				} else {
					echo '<span class="text-sm font-medium text-[var(--color-text-main)]">' . wp_kses_post( $name ) . '</span>';
				}

				do_action( 'woocommerce_order_item_meta_start', $item_id, $item, $order, false );

				$meta_html = wc_display_item_meta( $item, array( 'echo' => false ) );
				if ( $meta_html ) {
					echo '<div class="mt-1 text-xs text-[var(--color-text-muted)] wc-item-meta">' . $meta_html . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}

				do_action( 'woocommerce_order_item_meta_end', $item_id, $item, $order, false );
				?>
				<div class="mt-2 inline-flex items-center rounded-md bg-[var(--color-bg-body)] px-2 py-0.5 text-xs font-medium text-[var(--color-text-muted)]">
					<?php
					/* translators: %s: order item quantity */
					printf( esc_html__( 'Qty: %s', 'reta' ), esc_html( $qty ) );
					?>
				</div>

				<?php if ( $show_purchase_note && $purchase_note ) : ?>
					<div class="mt-2 rounded-md border border-[var(--color-info-dark)]/10 bg-[var(--color-info-light)] p-2 text-xs text-[var(--color-info-dark)]">
						<?php echo wp_kses_post( wpautop( wptexturize( $purchase_note ) ) ); ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</td>

	<td class="py-4 ps-4 text-right align-top">
		<span class="text-sm font-semibold text-[var(--color-text-main)]"><?php echo wp_kses_post( $order->get_formatted_line_subtotal( $item ) ); ?></span>
	</td>
</tr>
