<?php
/**
 * @package blogghiamo
 */
?>

<?php
// 月見出し用：直前の年月を保持
global $blogghiamo_prev_month;

$current_month = get_the_date('Y年n月');

if ( $blogghiamo_prev_month !== $current_month ) {
	echo '<h2 class="archive-month-heading">' . esc_html( $current_month ) . '</h2>';
	$blogghiamo_prev_month = $current_month;
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

<!-- 2026/06/15改変後のコード　ここから-->
<div class="archive-card">

	<div class="archive-thumbnail">
		<?php if ( has_post_thumbnail() ) : ?>
			<a href="<?php the_permalink(); ?>">
				<?php
				the_post_thumbnail(
					'medium',
					array(
						'alt'   => the_title_attribute( array( 'echo' => false ) ),
						'class' => 'blogghiamo-loop-featured-image'
					)
				);
				?>
			</a>
		<?php endif; ?>
	</div>

	<div class="archive-content">

		<header class="entry-header">
			<?php the_title(
				sprintf(
					'<h2 class="entry-title"><a href="%s" rel="bookmark">',
					esc_url( get_permalink() )
				),
				'</a></h2>'
			); ?>
		</header>

		<div class="entry-summary">
			<?php
			if ( has_excerpt() ) {
				the_excerpt();
			} else {
				echo wp_trim_words( get_the_content(), 40, '…' );
			}
			?>
		</div>

  <div class="entry-taxonomy">

<?php if ( get_post_type() === 'post' ) : ?>

    <span class="tax-label">属性タグ：</span>

    <?php
    $categories = get_the_category();

    foreach ( $categories as $category ) :
    ?>
        <a
            class="term-link"
            href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>"
        >
            <?php echo esc_html( $category->name ); ?>
        </a>
    <?php endforeach; ?>

<?php else : ?>

    <?php
  	$taxonomies = [
	  	'length'      => '文章の長さ',
		  'genre'      	=> 'ジャンル',
		  'perspective'	=> '視点',
		  'love'       	=> '恋愛傾向',
		  'media_of_making'	=>	'媒体',
		  'media_of_record'	=>	'媒体'
	  ];
	
  	foreach ( $taxonomies as $tax => $label ) :
    	$terms = get_the_terms( get_the_ID(), $tax );
    	if ( $terms && ! is_wp_error( $terms ) ) :
  	?>

  <div class="taxonomy-row">
    <span class="tax-label"><?php echo esc_html( $label ); ?>：</span>

	<?php foreach ( $terms as $term ) : ?>
  	<a
    	class="term-link"
    	href="<?php echo esc_url( get_term_link( $term ) ); ?>"
 	 >
    	<?php echo esc_html( $term->name ); ?>
  	</a>
	<?php endforeach; ?>
	</div>

<?php
  endif;
endforeach; ?>

<?php endif; ?>

</div>

	</div><!-- archive-content -->
</div><!-- archive-card -->
<!-- 2026/06/15改変後のコード　ここまで-->

	<footer class="entry-footer smallPart">
		<?php edit_post_link( esc_html__( 'Edit', 'blogghiamo' ), '<span class="edit-link"><i class="fa fa-wrench spaceRight" aria-hidden="true"></i>', '</span>' ); ?>
	</footer><!-- .entry-footer -->
</article><!-- #post-## -->
