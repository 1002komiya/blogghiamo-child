<aside id="secondary" class="widget-area">

<?php
/**
 * The sidebar containing the main widget area.
 *
 * @package blogghiamo
 */

// if ( ! is_active_sidebar( 'sidebar-1' ) ) {
//   return;
// }
?>

<!-- 更新履歴や近況の欄 -->

<nav class="sidebar-block sidebar-posts">
  <h3 class="sidebar-title">📅更新・近況</h3>
  <ul>
    <?php
    $recent_posts = get_posts([
      'post_type'      => 'post',
      'posts_per_page' => 5,
      'post_status'    => 'publish',
    ]);

    foreach ( $recent_posts as $post ) :
      setup_postdata( $post );
    ?>
      <li>
        <a href="<?php the_permalink(); ?>">
          <?php the_title(); ?>
        </a>
        <span class="post-date">
          <?php echo get_the_date('Y.m.d'); ?>
        </span>
      </li>
    <?php endforeach; wp_reset_postdata(); ?>
  </ul>
</nav>

<!-- 更新履歴を更新履歴をカテゴリー別に表示 -->
<nav class="sidebar-block sidebar-category">
  <h3 class="sidebar-title">📅更新・近況（カテゴリー別）</h3>
    <p>
        <a href="<?php echo esc_url( get_category_link( get_cat_ID('お知らせ') ) ); ?>">お知らせ</a>
        ／
        <a href="<?php echo esc_url( get_category_link(get_cat_ID('更新履歴')) ); ?>">更新履歴</a>
        ／
        <a href="<?php echo esc_url( get_category_link(get_cat_ID('備忘録')) ); ?>">備忘録</a>
    </p>
</nav>

<!-- 作品検索ページに飛ぶリンク -->
<nav class="sidebar-block sidebar-search">
	<h3 class="sidebar-title">🔎作品を探す</h3>
	<ul>
    <li><a href="<?php echo esc_url( home_url('/search/') ); ?>">
	作品検索ページへ
	</a></li>
	</ul>
</nav>

<!-- カスタム投稿タイプ別に表示 -->
<nav class="sidebar-block sidebar-posttypes">
	<h3 class="sidebar-title">📖コンテンツの形式</h3>
	<ul>
    <?php
    $post_types = [
		'novel'     => '小説',
		'lyric'     => '詩歌',
		'music'     => '音楽',
		'japanese'  => '日本語エッセイ',
		'illust'    => 'お絵描き',
		'making'    => '創作裏話',
		'record'    => '鑑賞記録',
    ];

    foreach ($post_types as $slug => $label) :
		$obj = get_post_type_object($slug);
		if ($obj && $obj->has_archive) :
		?>
		<li>
			<a href="<?php echo esc_url( get_post_type_archive_link($slug) ); ?>">
				<?php echo esc_html($label); ?>
			</a>
		</li>
		<?php endif; endforeach; ?>
	</ul>
</nav>

<!-- 予備　ウィジット -->
<?php 
//dynamic_sidebar( 'sidebar-1' ); 
?>

</aside>