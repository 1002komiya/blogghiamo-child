<?php
add_action('wp_enqueue_scripts', function() {
  wp_enqueue_style(
    'parent-style',
    get_template_directory_uri() . '/style.css'
  );
});

add_filter( 'get_the_archive_title', function ( $title ) {

  if ( is_post_type_archive('novel') ) {
    $title = '小説';
  } elseif ( is_post_type_archive('lyric') ) {
    $title = '詩歌';
  } elseif ( is_post_type_archive('music') ) {
    $title = '音楽';  
  } elseif ( is_post_type_archive('japanese') ) {
    $title = '日本語エッセイ';
  } elseif ( is_post_type_archive('illust') ) {
    $title = 'お絵描き';
  } elseif ( is_post_type_archive('making') ) {
    $title = '創作裏話';
  } elseif ( is_post_type_archive('record') ) {
    $title = '鑑賞記録';
//　タクソノミーも実装するなら
//  } elseif ( is_tax('novel_genre') ) {
//    $title = single_term_title('', false) . ' の小説';
  }

  return $title;
});

function exclude_pages_from_search( $query ) {

	if ( is_admin() ) {
		return;
	}

	if ( $query->is_main_query() && $query->is_search() ) {

		$post_types = get_post_types(
			array(
				'public' => true,
			),
			'names'
		);

		// 固定ページを除外
		unset( $post_types['page'] );

		$query->set( 'post_type', $post_types );
	}
}
add_action( 'pre_get_posts', 'exclude_pages_from_search' );

//2025/12/22の寝る前に追加したやつ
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
        }

        // 固定ページを除外したい場合（既に要望ありましたね）
        $query->set( 'post_type', $query->get( 'post_type' ) ?: [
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
