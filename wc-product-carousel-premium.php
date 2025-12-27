<?php
/**
 * Plugin Name: WooCommerce Premium Carousel
 * Plugin URI:  https://github.com/TG12r/wc-product-carousel-premium
 * Description: A robust and premium product carousel for WooCommerce.
 * Version:     1.0.0
 * Author:      Tomás Hoyos
 * Author URI:  https://github.com/TG12r
 * License:     GPL-2.0+
 * Text Domain: wpc-premium
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WPC_Premium_Carousel {

	public function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_shortcode( 'wpc_carousel', array( $this, 'render_shortcode' ) );
	}

	public function enqueue_assets() {
		// Enqueue SwiperJS from CDN for robustness and performance
		wp_enqueue_style( 'swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), '11.0.0' );
		wp_enqueue_script( 'swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), '11.0.0', true );

		// Local Assets
		wp_enqueue_style( 'wpc-style', plugin_dir_url( __FILE__ ) . 'assets/css/style.css', array( 'swiper-css' ), '1.0.0' );
		wp_enqueue_script( 'wpc-script', plugin_dir_url( __FILE__ ) . 'assets/js/main.js', array( 'jquery', 'swiper-js' ), '1.0.0', true );
	}

	public function render_shortcode( $atts ) {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return '<p class="wpc-error">WooCommerce is not active.</p>';
		}

		$atts = shortcode_atts( array(
			'limit'     => '10',
			'columns'   => '4',
			'orderby'   => 'date', // date, price, sales, rand, title
			'order'     => 'DESC', // ASC, DESC
			'category'  => '',
			'tag'       => '',
			'free_only' => 'false',
		), $atts, 'wpc_carousel' );

		// Map 'sales' to meta_value_num for total_sales
		$query_args = array(
			'post_type'      => 'product',
			'posts_per_page' => intval( $atts['limit'] ),
			'post_status'    => 'publish',
			'order'          => $atts['order'],
		);

		if ( 'true' === $atts['free_only'] ) {
			$query_args['meta_query'][] = array(
				'key'     => '_price',
				'value'   => 0,
				'compare' => '=',
				'type'    => 'NUMERIC',
			);
		}

		switch ( $atts['orderby'] ) {
			case 'price':
				$query_args['meta_key'] = '_price';
				$query_args['orderby']  = 'meta_value_num';
				break;
			case 'sales':
			case 'popularity':
				$query_args['meta_key'] = 'total_sales';
				$query_args['orderby']  = 'meta_value_num';
				break;
			case 'rand':
			case 'title':
			case 'date':
			default:
				$query_args['orderby'] = $atts['orderby'];
				break;
		}

		// Tax Query Container
		if ( ! empty( $atts['category'] ) || ! empty( $atts['tag'] ) ) {
			$query_args['tax_query'] = array( 'relation' => 'AND' );

			if ( ! empty( $atts['category'] ) ) {
				$query_args['tax_query'][] = array(
					'taxonomy' => 'product_cat',
					'field'    => 'slug',
					'terms'    => explode( ',', $atts['category'] ),
				);
			}

			if ( ! empty( $atts['tag'] ) ) {
				$query_args['tax_query'][] = array(
					'taxonomy' => 'product_tag',
					'field'    => 'slug',
					'terms'    => explode( ',', $atts['tag'] ),
				);
			}
		}

		$products = new WP_Query( $query_args );

		if ( ! $products->have_posts() ) {
			return '<p class="wpc-info">No products found.</p>';
		}

		ob_start();
		
		// Generate unique ID for multiple carousels on one page
		$carousel_id = 'wpc-' . wp_rand(); 
		?>
		<div class="wpc-carousel-wrapper">
			<div class="swiper wpc-swiper" id="<?php echo esc_attr( $carousel_id ); ?>" data-columns="<?php echo esc_attr( $atts['columns'] ); ?>">
				<div class="swiper-wrapper">
					<?php while ( $products->have_posts() ) : $products->the_post(); global $product; ?>
						<div class="swiper-slide">
							<div class="wpc-product-card">
								<div class="wpc-image-wrapper">
									<a href="<?php the_permalink(); ?>">
										<?php echo $product->get_image( 'woocommerce_thumbnail' ); ?>
									</a>
									<?php if ( $product->is_on_sale() ) : ?>
										<span class="wpc-badge sale"><?php echo esc_html__( 'Sale!', 'woocommerce' ); ?></span>
									<?php endif; ?>
									<div class="wpc-actions">
                                        <?php woocommerce_template_loop_add_to_cart(); ?>
									</div>
								</div>
								<div class="wpc-content">
									<h3 class="wpc-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
									<div class="wpc-price"><?php echo $product->get_price_html(); ?></div>
									<div class="wpc-rating">
										<?php if ( $rating_html = wc_get_rating_html( $product->get_average_rating() ) ) : ?>
											<?php echo $rating_html; ?>
										<?php endif; ?>
									</div>
								</div>
							</div>
						</div>
					<?php endwhile; ?>
				</div>
				<!-- Pagination & Navigation -->
				<div class="swiper-pagination"></div>
				<div class="swiper-button-next"></div>
				<div class="swiper-button-prev"></div>
			</div>
		</div>
		<?php
		wp_reset_postdata();
		return ob_get_clean();
	}
}

new WPC_Premium_Carousel();
