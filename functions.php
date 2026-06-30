<?php
add_action('wp_enqueue_scripts', function() {
  wp_enqueue_style(
    'parent-style',
    get_template_directory_uri() . '/style.css'
  );
});

add_filter( 'get_the_archive_title', function ( $title ) {
  $post_type_titles = [
    'novel'    => '小説',
    'lyric'    => '詩歌',
    'music'    => '音楽',
    'japanese' => '日本語エッセイ',
    'illust'   => 'お絵描き',
    'making'   => '創作裏話',
    'record'   => '鑑賞記録',
  ];

  foreach ( $post_type_titles as $post_type => $post_title ) {
    if ( is_post_type_archive( $post_type ) ) {
      return $post_title;
    }
  }

  // タクソノミーも実装するなら
  // if ( is_tax('novel_genre') ) {
  //   return single_term_title('', false) . ' の小説';
  // }

  return $title;
});

add_action( 'pre_get_posts', function ( $query ) {
  if ( is_admin() || ! $query->is_main_query() ) {
    return;
  }

  // 検索結果ページのみ対象
  if ( $query->is_search() ) {
    // URLに post_type が指定されている場合
    if ( isset( $_GET['post_type'] ) && $_GET['post_type'] !== '' ) {
      $post_type = sanitize_text_field( $_GET['post_type'] );
      $query->set( 'post_type', $post_type );
    } else {
      // 固定ページを除外したデフォルトリスト
      $query->set( 'post_type', [
        'post',
        'novel',
        'record',
        'lyric',
        'music',
        'japanese',
        'making',
        'illust',
      ]);
    }
  }
});

//Contact Form 7 のスパム対策
add_filter( 'wpcf7_validate_textarea*', 'validate_japanese_message', 10, 2 );

function validate_japanese_message( $result, $tag ) {

    if ( $tag->name !== 'your-message' ) {
        return $result;
    }

    $value = isset( $_POST['your-message'] )
        ? trim( $_POST['your-message'] )
        : '';

    if ( $value !== '' ) {

        // 日本語が1文字も含まれていない場合はNG
        if ( ! preg_match( '/[ぁ-んァ-ヶ一-龠]/u', $value ) ) {
            $result->invalidate(
                $tag,
                '日本語で入力してください。'
            );
        }
    }

    return $result;
}

// サイト全体OGPを設定（個別記事用ではなくトップページ・固定）
function my_site_ogp() {
    // サイト情報
    $site_name = get_bloginfo('居酒屋やしゆめ');
    $site_description = get_bloginfo('創作物の置き場');
    $site_url = home_url();
    $og_image = 'https://teus0909.shop/wp-content/uploads/2026/01/ogp-siteimage.png'; // サイトOGP画像のURL

    echo '<meta property="og:title" content="' . esc_attr( $site_name ) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr( $site_description ) . '">' . "\n";
    echo '<meta property="og:type" content="website">' . "\n";
    echo '<meta property="og:url" content="' . esc_url( $site_url ) . '">' . "\n";
    echo '<meta property="og:image" content="' . esc_url( $og_image ) . '">' . "\n";
}
add_action('wp_head', 'my_site_ogp');
