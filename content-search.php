<?php
/**
 * Search results content
 *
 * @package blogghiamo
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'search-item' ); ?>>

	<header class="entry-header">

		<?php
		$post_type = get_post_type();
		$post_type_labels = [
			'post'   => '更新・近況',
			'novel'  => '小説',
            'lyric' =>  '詩歌',
            'music'=>'音楽',
            'japanese'=>'日本語エッセイ',
            'illust'=>'お絵描き',
            'making'=>'創作裏話',
			'record' => '鑑賞記録',
		];
		$label = $post_type_labels[ $post_type ] ?? get_post_type_object( $post_type )->labels->singular_name;
		?>

		<span class="search-post-type post-type-<?php echo esc_attr( $post_type ); ?>">
			<?php echo esc_html( $label ); ?>
		</span>

	</header>

<div class="search-card">

 <!-- アイキャッチ画像 -->
    <div class="search-thumb">
        <?php if ( has_post_thumbnail() ) : ?>
            <a href="<?php the_permalink(); ?>">
                <?php the_post_thumbnail('medium'); ?>
            </a>
        <?php endif; ?>
    </div>

<div class="search-body">

	<?php the_title('<h2 class="entry-title"><a href="'.get_permalink().'">','</a></h2>'); ?>

	<div class="entry-summary">
		<?php the_excerpt(); ?>
	</div>

	<div class="search-taxonomies">

		<?php
			$taxonomies = [
			'length',
			'genre',
			'perspective',
			'love',
			'media_of_making',
			'media_of_record',
		];

	foreach ( $taxonomies as $tax ) :
		$terms = get_the_terms( get_the_ID(), $tax );
		if ( empty( $terms ) || is_wp_error( $terms ) ) {
			continue;
		}

		foreach ( $terms as $term ) :
			?>
			<a
				class="search-tag taxonomy-<?php echo esc_attr( $tax ); ?>"
				href="<?php echo esc_url( get_term_link( $term ) ); ?>"
			>
				<?php echo esc_html( $term->name ); ?>
			</a>
			<?php
		endforeach;

	endforeach;
	?>

	</div>
	</div>
</article>					