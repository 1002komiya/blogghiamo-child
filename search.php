<?php
/**
 * The template for displaying search results pages.
 *
 * @package blogghiamo
 */

get_header(); ?>

	<section id="primary" class="content-area">
		<main id="main" class="site-main">
			<?php if ( have_posts() ) : ?>
				
				<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'archive' ) ) : ?>

					<header class="page-header">
							<h1 class="page-title">検索結果</h1>
							<?php
	$conditions = [];

	/* 投稿タイプ */
	if ( ! empty( $_GET['post_type'] ) ) {
		$post_type = get_post_type_object( $_GET['post_type'] );
		if ( $post_type ) {
			$conditions[] = '投稿タイプ：' . esc_html( $post_type->labels->name );
		}
	}

	/* タクソノミー条件（使っているものだけ列挙） */
	$taxonomies = [
		'length'      => '文章の長さ',
		'genre'       => 'ジャンル',
		'perspective' => '視点',
		'love'        => '恋愛傾向',
		'media_of_making'       => '創作物の媒体',
		'media_of_record'       => '鑑賞記録の媒体'
	];

	foreach ( $taxonomies as $tax => $label ) {
		if ( ! empty( $_GET[ $tax ] ) ) {
			$term = get_term_by( 'slug', $_GET[ $tax ], $tax );
			if ( $term ) {
				$conditions[] = $label . '：' . esc_html( $term->name );
			}
		}
	}

	/* フリーワード */
	if ( get_search_query() ) {
		$conditions[] = 'キーワード：「' . esc_html( get_search_query() ) . '」';
	}
	?>

	<?php if ( $conditions ) : ?>
		<div class="search-conditions">
			<strong>検索条件：</strong>
			<ul>
				<?php foreach ( $conditions as $cond ) : ?>
					<li><?php echo $cond; ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

<?php
global $wp_query;
?>
<p class="search-count">
	該当する記事は、<?php echo esc_html( $wp_query->found_posts ); ?>件あります。
</p>

</header>
<!-- .page-header -->

					<?php /* Start the Loop */ ?>
					<?php while ( have_posts() ) : the_post(); ?>

						<?php
							get_template_part( 'content', 'search' );
						?>


					<?php endwhile; ?>

					<?php
						the_posts_pagination( array(
							'prev_text'          => '<i class="fa fa-angle-double-left spaceRight"></i>' . esc_html__( 'Previous', 'blogghiamo' ),
							'next_text'          => esc_html__( 'Next', 'blogghiamo' ) . '<i class="fa fa-angle-double-right spaceLeft"></i>',
							'before_page_number' => '<span class="meta-nav screen-reader-text">' . esc_html__( 'Page', 'blogghiamo' ) . ' </span>',
						) );
					?>
				
				<?php endif; ?>

			<?php else : ?>

				<?php get_template_part( 'content', 'none' ); ?>

			<?php endif; ?>
		</main><!-- #main -->
	</section><!-- #primary -->

<?php get_sidebar(); ?>
<?php get_footer(); ?>
