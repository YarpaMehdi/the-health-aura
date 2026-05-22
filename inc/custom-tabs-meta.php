<?php
/**
 * Custom Meta Box for Product Tabs Repeater
 * Provides a native WordPress interface for adding custom tabs with Rich Text Editors.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the meta box
 */
function reta_add_product_tabs_meta_box() {
	add_meta_box(
		'reta_product_tabs_meta',
		__( 'Custom Product Tabs', 'reta' ),
		'reta_render_product_tabs_meta_box',
		'product',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'reta_add_product_tabs_meta_box' );

/**
 * Enqueue editor scripts for the admin
 */
function reta_enqueue_admin_editor_scripts( $hook ) {
	if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) {
		return;
	}
	if ( 'product' !== get_post_type() ) {
		return;
	}
	wp_enqueue_editor();
}
add_action( 'admin_enqueue_scripts', 'reta_enqueue_admin_editor_scripts' );

/**
 * Render the meta box content
 */
function reta_render_product_tabs_meta_box( $post ) {
	$tabs = get_post_meta( $post->ID, '_reta_custom_tabs', true );
	if ( ! is_array( $tabs ) ) {
		$tabs = array();
	}

	wp_nonce_field( 'reta_save_tabs_meta', 'reta_tabs_nonce' );
	?>
	<div id="reta-tabs-repeater">
		<div class="reta-tabs-list">
			<?php if ( ! empty( $tabs ) ) : ?>
				<?php foreach ( $tabs as $index => $tab ) : ?>
					<div class="reta-tab-row" data-index="<?php echo $index; ?>" style="padding: 20px; border: 1px solid #ccd0d4; background: #fff; margin-bottom: 15px; border-radius: 8px; border-left: 4px solid #2271b1;">
						<p style="margin-top: 0;">
							<label><strong><?php _e( 'Tab Title', 'reta' ); ?></strong></label><br>
							<input type="text" name="reta_tabs[<?php echo $index; ?>][title]" value="<?php echo esc_attr( $tab['title'] ); ?>" class="large-text" placeholder="e.g. Features, Specifications...">
						</p>
						<p>
							<label><strong><?php _e( 'Tab Content', 'reta' ); ?></strong></label><br>
							<?php
							$editor_id = 'retacontent' . $index;
							wp_editor( 
								$tab['content'], 
								$editor_id, 
								array( 
									'textarea_name' => "reta_tabs[$index][content]",
									'media_buttons' => true,
									'textarea_rows' => 8,
									'tinymce'       => array(
										'setup' => 'function(ed) { ed.on("change", function(e) { tinyMCE.triggerSave(); }); }'
									),
									'quicktags'     => true
								) 
							);
							?>
						</p>
						<button type="button" class="button button-link-delete reta-remove-tab" style="color: #d63638;"><?php _e( 'Remove Tab', 'reta' ); ?></button>
					</div>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
		
		<div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee;">
			<button type="button" id="reta-add-tab" class="button button-secondary">
				<span class="dashicons dashicons-plus-alt" style="vertical-align: middle; margin-top: 4px;"></span>
				<?php _e( 'Add New Tab', 'reta' ); ?>
			</button>
		</div>

		<style>
			.reta-tab-row { position: relative; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
			.reta-remove-tab { position: absolute; top: 15px; right: 20px; }
			.wp-editor-wrap { margin-top: 10px; background: #fff; }
		</style>

		<script>
			jQuery(document).ready(function($) {
				var container = $('.reta-tabs-list');
				var addButton = $('#reta-add-tab');
				
				addButton.on('click', function() {
					var index = new Date().getTime(); // Use timestamp for unique IDs
					var editorId = 'retacontent' + index;
					
					var html = `
						<div class="reta-tab-row" data-index="${index}" style="padding: 20px; border: 1px solid #ccd0d4; background: #fff; margin-bottom: 15px; border-radius: 8px; border-left: 4px solid #2271b1;">
							<p style="margin-top: 0;">
								<label><strong>Tab Title</strong></label><br>
								<input type="text" name="reta_tabs[${index}][title]" value="" class="large-text" placeholder="e.g. Features, Specifications...">
							</p>
							<p>
								<label><strong>Tab Content</strong></label><br>
								<div class="reta-editor-container">
									<textarea id="${editorId}" name="reta_tabs[${index}][content]" class="large-text" rows="8"></textarea>
								</div>
							</p>
							<button type="button" class="button button-link-delete reta-remove-tab" style="color: #d63638;">Remove Tab</button>
						</div>
					`;
					
					container.append(html);

					// Initialize the WP Editor for the new row
					if (typeof wp !== 'undefined' && wp.editor) {
						wp.editor.initialize(editorId, {
							tinymce: {
								wpautop: true,
								plugins: 'charmap colorpicker hr lists paste tabfocus textcolor wpemoji wplink wpview',
								toolbar1: 'formatselect bold italic | bullist numlist | blockquote | alignleft aligncenter alignright | link unlink | wp_adv',
								setup: function(ed) {
									ed.on('change', function() {
										tinyMCE.triggerSave();
									});
								}
							},
							quicktags: true,
							mediaButtons: true
						});
					}
				});

				container.on('click', '.reta-remove-tab', function() {
					if (confirm('Are you sure you want to remove this tab?')) {
						var row = $(this).closest('.reta-tab-row');
						var editorId = row.find('textarea').attr('id');
						
						// Properly destroy TinyMCE instance
						if (typeof tinyMCE !== 'undefined' && tinyMCE.get(editorId)) {
							tinyMCE.get(editorId).remove();
						}
						
						row.remove();
					}
				});
			});
		</script>
	</div>
	<?php
}

/**
 * Save the meta box data
 */
function reta_save_product_tabs_meta( $post_id ) {
	// Check post type
	if ( 'product' !== get_post_type( $post_id ) ) {
		return;
	}

	if ( ! isset( $_POST['reta_tabs_nonce'] ) || ! wp_verify_nonce( $_POST['reta_tabs_nonce'], 'reta_save_tabs_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['reta_tabs'] ) ) {
		$tabs = array();
		foreach ( $_POST['reta_tabs'] as $tab ) {
			if ( ! empty( $tab['title'] ) ) {
				$tabs[] = array(
					'title'   => sanitize_text_field( $tab['title'] ),
					'content' => wp_kses_post( $tab['content'] ),
				);
			}
		}
		update_post_meta( $post_id, '_reta_custom_tabs', $tabs );
	} else {
		delete_post_meta( $post_id, '_reta_custom_tabs' );
	}
}
add_action( 'save_post', 'reta_save_product_tabs_meta' );
