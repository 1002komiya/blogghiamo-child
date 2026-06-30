<?php
/**
 * @package blogghiamo
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry-header">
		<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>

		<div class="entry-meta smallPart">
			<?php blogghiamo_posted_on(); ?>
		</div><!-- .entry-meta -->
	</header><!-- .entry-header -->
	
	<?php
		if ( '' != get_the_post_thumbnail() ) {
			echo '<div class="entry-featuredImg">';
			the_post_thumbnail('blogghiamo-normal-post', array( 'class' => 'blogghiamo-single-featured-image'));
			echo '</div>';
		}
	?>

	<div class="entry-content">
		<?php the_content(); ?>

		<!--　カテゴリーやタクソノミーを本文の下部に表示 -->

		<!--  「投稿」のカテゴリー　-->
<?php
$categories = get_the_category();
if ( $categories ) :
?>
  <div class="entry-taxonomy entry-categories">
    <span class="tax-label">属性タグ：</span>
    <?php foreach ( $categories as $cat ) : ?>
      <a href="<?php echo esc_url( get_category_link( $cat ) ); ?>">
        <?php echo esc_html( $cat->name ); ?>
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

	<!--　「カスタム投稿タイプ」のタクソノミー　-->
<?php

/* 以下に示すのはターム
$taxonomies = [
  'ss'  => '掌編',
  'short' => '短編',
  'poem'   => '詞・俳句・短歌など',
  'long'   => '長編',
  'perspective_1'   => '一人称',
  'perspective_3zenchi'   => '三人称全知視点',
  'perspective_3kyakkan'   => '三人称客観視点',
  'perspective_3gentei'   => '三人称限定視点',
  'love_bl'   => 'BL',
  'love_gl'   => 'GL（百合）',
  'love_hl'   => 'HL（男女）',
  'love_reciprocal'   => '両想い',
  'love_lost'   => '失恋',
  'love_onesided'   => '片想い',
  'love_no'   => '恋愛傾向なし',
  'sf'   => 'SF',
  'other'   => 'その他',
  'fantasy'   => 'ファンタジー',
  'life'   => '日常',
  'modern_japanese'   => '現代日本',
  'animation'   => 'アニメ',
  'movie'   => '映画',
  'book'   => '本',
  'report'   => '論文',
  'tool'   => '道具・ツール',
];
*/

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
  <div class="entry-taxonomy">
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

<!--　カテゴリーやタクソノミーを本文の下部に表示　ここまで -->

		<?php
			wp_link_pages( array(
				'before' => '<div class="page-links smallPart"><i class="fa fa-file-text spaceRight aria-hidden="true""></i>' . esc_html__( 'Pages:', 'blogghiamo' ),
				'after'  => '</div>',
				'link_before'      => '<span>',
				'link_after'       => '</span>',
			) );
		?>

	</div><!-- .entry-content -->

	<footer class="entry-footer smallPart">
		<?php blogghiamo_entry_footer(); ?>
	</footer><!-- .entry-footer -->
	
</article><!-- #post-## -->
