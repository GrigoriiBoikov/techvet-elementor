<?php
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

// BEGIN ENQUEUE PARENT ACTION
// AUTO GENERATED - Do not modify or remove comment markers above or below:

if ( !function_exists( 'chld_thm_cfg_locale_css' ) ):
    function chld_thm_cfg_locale_css( $uri ){
        if ( empty( $uri ) && is_rtl() && file_exists( get_template_directory() . '/rtl.css' ) )
            $uri = get_template_directory_uri() . '/rtl.css';
        return $uri;
    }
endif;
add_filter( 'locale_stylesheet_uri', 'chld_thm_cfg_locale_css' );
         
if ( !function_exists( 'child_theme_configurator_css' ) ):
    function child_theme_configurator_css() {
        wp_enqueue_style( 'chld_thm_cfg_child', trailingslashit( get_stylesheet_directory_uri() ) . 'style.css', array( 'hello-elementor','hello-elementor-theme-style','hello-elementor-header-footer' ) );
    }
endif;
add_action( 'wp_enqueue_scripts', 'child_theme_configurator_css', 10 );

// END ENQUEUE PARENT ACTION

if ( !function_exists( 'child_theme_configurator_js' ) ):
  function child_theme_configurator_js() {
    wp_enqueue_script( 'kwinsjs', get_stylesheet_directory_uri() . '/assets/main.js', array( 'jquery' ), null, true );
  }
endif;

add_action( 'wp_enqueue_scripts', 'child_theme_configurator_js', 10 );

if ( function_exists( 'acf_add_options_page' ) ) {

   acf_add_options_page( array(
       'page_title'    => 'Site options',
       'menu_title'    => 'Site options',
       'menu_slug'     => 'general-settings',
       'capability'    => 'edit_posts',
       'redirect'      => false,
       'position'      => '25.1',
   ) );
}

add_action( 'wp_enqueue_scripts', 'kwins_localize_catalog_script', 20 );
function kwins_localize_catalog_script() {
	wp_localize_script( 'kwinsjs', 'kwinsCatalog', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'kwins_catalog_nonce' ),
	) );

	$checkbox_css = '
		.filters-block .elementor-icon-list-item { cursor: pointer; }
		.filters-block .elementor-icon-list-item .filter-checkbox-checked { display: none; }
		.filters-block .elementor-icon-list-item.is-checked .filter-checkbox-unchecked { display: none; }
		.filters-block .elementor-icon-list-item.is-checked .filter-checkbox-checked { display: inline-block; }
	';
	wp_add_inline_style( 'chld_thm_cfg_child', $checkbox_css );
}

function kwins_get_term_product_ids( $term_id ) {
	$query = new WP_Query( array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'tax_query'      => array(
			array(
				'taxonomy' => 'product_cat',
				'field'    => 'term_id',
				'terms'    => (int) $term_id,
			),
		),
	) );

	return $query->posts ? $query->posts : array();
}

function kwins_get_used_attributes_for_term( $term_id ) {
	$product_ids = kwins_get_term_product_ids( $term_id );
	$grouped     = array();

	foreach ( $product_ids as $product_id ) {
		$product = wc_get_product( $product_id );
		if ( ! $product ) {
			continue;
		}

		foreach ( $product->get_attributes() as $attribute ) {
			if ( ! $attribute->is_taxonomy() ) {
				continue;
			}

			$taxonomy = $attribute->get_name();
			$label    = wc_attribute_label( $taxonomy );
			$terms    = wc_get_product_terms( $product_id, $taxonomy, array( 'fields' => 'all' ) );

			if ( empty( $terms ) || is_wp_error( $terms ) ) {
				continue;
			}

			if ( ! isset( $grouped[ $taxonomy ] ) ) {
				$grouped[ $taxonomy ] = array(
					'label' => $label,
					'terms' => array(),
				);
			}

			foreach ( $terms as $term ) {
				$grouped[ $taxonomy ]['terms'][ $term->slug ] = $term->name;
			}
		}
	}

	foreach ( $grouped as $taxonomy => $data ) {
		if ( empty( $data['terms'] ) ) {
			unset( $grouped[ $taxonomy ] );
			continue;
		}
		asort( $grouped[ $taxonomy ]['terms'], SORT_NATURAL | SORT_FLAG_CASE );
	}

	return $grouped;
}

function kwins_render_category_card( $cat ) {
	$thumbnail_id = get_term_meta( $cat->term_id, 'thumbnail_id', true );
	$image_url    = $thumbnail_id ? wp_get_attachment_image_url( $thumbnail_id, 'full' ) : '';

	if ( ! $image_url ) {
		return '';
	}

	ob_start();
	?>
	<a class="elementor-element elementor-element-a681ed4 e-con-full e-flex e-con e-child animated fadeIn" data-id="a681ed4" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;animation&quot;:&quot;fadeIn&quot;,&quot;animation_delay&quot;:0,&quot;animation_tablet&quot;:&quot;none&quot;}" href="<?php echo esc_url( get_term_link( $cat->term_id ) ); ?>">
		<div class="elementor-element elementor-element-2021bc78 elementor-widget elementor-widget-image" data-id="2021bc78" data-element_type="widget" data-widget_type="image.default">
			<img width="1920" height="1281" src="<?php echo esc_url( $image_url ); ?>" class="attachment-full size-full wp-image-<?php echo esc_attr( $thumbnail_id ); ?>" alt="<?php echo esc_attr( $cat->name ); ?>">
		</div>
		<div class="elementor-element elementor-element-41118626 e-con-full e-flex e-con e-child" data-id="41118626" data-element_type="container">
			<div class="elementor-element elementor-element-26497c93 elementor-widget elementor-widget-heading" data-id="26497c93" data-element_type="widget" data-widget_type="heading.default">
				<h4 class="elementor-heading-title elementor-size-default"><?php echo esc_html( $cat->name ); ?></h4>
			</div>
			<div class="elementor-element elementor-element-7a9799d3 elementor-view-stacked elementor-shape-circle elementor-widget elementor-widget-icon" data-id="7a9799d3" data-element_type="widget" data-widget_type="icon.default">
				<div class="elementor-icon-wrapper">
					<div class="elementor-icon">
						<svg xmlns="http://www.w3.org/2000/svg" id="_Layer_2" data-name="Layer 2" viewBox="0 0 114 114"><g id="_Layer_1-2" data-name="Layer 1"><polygon points="114 114 0 114 0 85 64 84.99 0 21 0 0 21 0 84.99 64 85 0 114 0 114 114"></polygon></g></svg>
					</div>
				</div>
			</div>
		</div>
	</a>
	<?php
	return ob_get_clean();
}

function kwins_render_product_card() {
	ob_start();
	?>
	<div class="elementor-element elementor-element-22f3799 e-con-full e-flex e-con e-child animated fadeIn" data-id="22f3799" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;animation&quot;:&quot;fadeIn&quot;,&quot;animation_delay&quot;:0,&quot;animation_tablet&quot;:&quot;none&quot;}">
		<div class="elementor-element elementor-element-be00876 elementor-widget elementor-widget-heading" data-id="be00876" data-element_type="widget" data-widget_type="heading.default">
			<h4 class="elementor-heading-title elementor-size-default"><?php the_title(); ?></h4>
		</div>
		<div class="elementor-element elementor-element-45ef0c2 elementor-align-left elementor-widget elementor-widget-button" data-id="45ef0c2" data-element_type="widget" data-widget_type="button.default">
			<a class="elementor-button elementor-button-link elementor-size-sm" href="<?php the_permalink(); ?>">
				<span class="elementor-button-content-wrapper">
					<span class="elementor-button-text">Product details</span>
				</span>
			</a>
		</div>
		<div class="elementor-element elementor-element-3d47427 elementor-align-left elementor-widget elementor-widget-button" data-id="3d47427" data-element_type="widget" data-widget_type="button.default">
			<a class="elementor-button elementor-button-link elementor-size-sm" href="#elementor-action%3Aaction%3Dpopup%3Aopen%26settings%3DeyJpZCI6IjEyNTYiLCJ0b2dnbGUiOmZhbHNlfQ%3D%3D">
				<span class="elementor-button-content-wrapper">
					<span class="elementor-button-text">Order</span>
				</span>
			</a>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

function kwins_render_products_html( $term_id, $filters = array() ) {
	$tax_query = array(
		'relation' => 'AND',
		array(
			'taxonomy' => 'product_cat',
			'field'    => 'term_id',
			'terms'    => (int) $term_id,
		),
	);

	if ( ! empty( $filters ) && is_array( $filters ) ) {
		foreach ( $filters as $taxonomy => $slugs ) {
			if ( empty( $slugs ) || ! is_array( $slugs ) ) {
				continue;
			}
			$taxonomy = sanitize_title( $taxonomy );
			$slugs    = array_map( 'sanitize_title', $slugs );
			$tax_query[] = array(
				'taxonomy' => $taxonomy,
				'field'    => 'slug',
				'terms'    => $slugs,
				'operator' => 'IN',
			);
		}
	}

	$query = new WP_Query( array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'tax_query'      => $tax_query,
	) );

	if ( ! $query->have_posts() ) {
		return '<p>No products found</p>';
	}

	$html = '';
	while ( $query->have_posts() ) {
		$query->the_post();
		$html .= kwins_render_product_card();
	}
	wp_reset_postdata();

	return $html;
}

function kwins_render_categories_html( $term_id ) {
	$child_categories = get_terms( array(
		'taxonomy'   => 'product_cat',
		'parent'     => (int) $term_id,
		'hide_empty' => false,
		'orderby'    => 'id',
		'order'      => 'ASC',
	) );

	if ( empty( $child_categories ) || is_wp_error( $child_categories ) ) {
		return '';
	}

	$html = '';
	foreach ( $child_categories as $cat ) {
		$html .= kwins_render_category_card( $cat );
	}

	return $html;
}

function kwins_render_filters_block( $term_id = null ) {
	if ( null === $term_id ) {
		$current_term = get_queried_object();
		$term_id      = ( $current_term && isset( $current_term->term_id ) ) ? (int) $current_term->term_id : 0;
	}

	$attributes = $term_id ? kwins_get_used_attributes_for_term( $term_id ) : array();

	$unchecked_svg = '<svg aria-hidden="true" class="e-font-icon-svg e-far-square filter-checkbox-unchecked" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M400 32H48C21.5 32 0 53.5 0 80v352c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48V80c0-26.5-21.5-48-48-48zm-6 400H54c-3.3 0-6-2.7-6-6V86c0-3.3 2.7-6 6-6h340c3.3 0 6 2.7 6 6v340c0 3.3-2.7 6-6 6z"></path></svg>';
	$checked_svg   = '<svg aria-hidden="true" class="e-font-icon-svg e-fas-check-square filter-checkbox-checked" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M400 480H48c-26.51 0-48-21.49-48-48V80c0-26.51 21.49-48 48-48h352c26.51 0 48 21.49 48 48v352c0 26.51-21.49 48-48 48zm-204.686-98.059l184-184c6.248-6.248 6.248-16.379 0-22.627l-22.627-22.627c-6.248-6.248-16.379-6.249-22.628 0L184 302.745l-70.059-70.059c-6.248-6.248-16.379-6.248-22.628 0l-22.627 22.627c-6.248 6.248-6.248 16.379 0 22.627l104 104c6.249 6.25 16.379 6.25 22.628.001z"></path></svg>';

	ob_start();
	?>
	<div class="elementor-element elementor-element-17ab5411 e-con-full filters-block e-flex e-con e-child" data-id="17ab5411" data-element_type="container" data-term-id="<?php echo esc_attr( $term_id ); ?>">
		<div class="elementor-element elementor-element-2b454e8 e-con-full e-grid e-con e-child animated fadeIn" data-id="2b454e8" data-element_type="container" data-settings="{&quot;animation&quot;:&quot;fadeIn&quot;,&quot;animation_delay&quot;:0}">
			<?php foreach ( $attributes as $taxonomy => $data ) : ?>
				<div class="elementor-element elementor-element-57e0d98e e-con-full e-flex e-con e-child" data-id="57e0d98e" data-element_type="container" data-taxonomy="<?php echo esc_attr( $taxonomy ); ?>">
					<div class="elementor-element elementor-element-176d64e9 elementor-widget elementor-widget-heading" data-id="176d64e9" data-element_type="widget" data-widget_type="heading.default">
						<p class="elementor-heading-title elementor-size-default"><?php echo esc_html( $data['label'] ); ?></p>
					</div>
					<div class="elementor-element elementor-element-90e8af3 elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list" data-id="90e8af3" data-element_type="widget" data-widget_type="icon-list.default">
						<ul class="elementor-icon-list-items">
							<?php foreach ( $data['terms'] as $slug => $name ) : ?>
								<li class="elementor-icon-list-item" data-taxonomy="<?php echo esc_attr( $taxonomy ); ?>" data-term="<?php echo esc_attr( $slug ); ?>" data-selected="0">
									<span class="elementor-icon-list-icon">
										<?php echo $unchecked_svg . $checked_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</span>
									<span class="elementor-icon-list-text"><?php echo esc_html( $name ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="elementor-element elementor-element-6d6143ab elementor-align-left apply-filters elementor-widget elementor-widget-button" data-id="6d6143ab" data-element_type="widget" data-widget_type="button.default">
			<a class="elementor-button elementor-button-link elementor-size-sm" href="#">
				<span class="elementor-button-content-wrapper">
					<span class="elementor-button-text">Apply filters</span>
				</span>
			</a>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

add_action( 'wp_ajax_kwins_load_catalog', 'kwins_ajax_load_catalog' );
add_action( 'wp_ajax_nopriv_kwins_load_catalog', 'kwins_ajax_load_catalog' );
function kwins_ajax_load_catalog() {
	check_ajax_referer( 'kwins_catalog_nonce', 'nonce' );

	$term_id = isset( $_POST['term_id'] ) ? absint( $_POST['term_id'] ) : 0;
	if ( ! $term_id ) {
		wp_send_json_error( array( 'message' => 'Invalid term' ), 400 );
	}

	$filters = array();
	if ( ! empty( $_POST['filters'] ) ) {
		$raw = wp_unslash( $_POST['filters'] );
		if ( is_string( $raw ) ) {
			$decoded = json_decode( $raw, true );
			if ( is_array( $decoded ) ) {
				$filters = $decoded;
			}
		} elseif ( is_array( $raw ) ) {
			$filters = $raw;
		}
	}

	$children = get_terms( array(
		'taxonomy'   => 'product_cat',
		'parent'     => $term_id,
		'hide_empty' => false,
		'fields'     => 'ids',
	) );

	$has_children = ! is_wp_error( $children ) && ! empty( $children );

	if ( $has_children ) {
		wp_send_json_success( array(
			'type' => 'categories',
			'html' => kwins_render_categories_html( $term_id ),
		) );
	}

	wp_send_json_success( array(
		'type' => 'products',
		'html' => kwins_render_products_html( $term_id, $filters ),
	) );
}
