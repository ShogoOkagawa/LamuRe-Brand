<?php

//アイキャッチON
add_theme_support('post-thumbnails');

//アイキャッチ画像表示---------------------------
//各投稿一覧ページにアイキャッチ画像用の列を追加
add_filter( 'manage_posts_columns', 'add_custom_post_columns');    //投稿 & カスタム投稿
add_filter( 'manage_pages_columns', 'add_custom_post_columns' );   //固定ページ
if ( !function_exists( 'add_custom_post_columns' ) ) {
    function add_custom_post_columns( $columns ) {
        global $post_type;
        if( in_array( $post_type, array('post', 'page', 'blog') ) ) { //列を追加するタイプをここで指定
            $columns['thumbnail'] = 'アイキャッチ画像';    //カラム表示名
        }
        return $columns;
    }
}
//サムネイル画像を表示
add_action( 'manage_posts_custom_column', 'output_custom_post_columns', 10, 2 );  //投稿 & カスタム投稿(階層構造が無効)
add_action( 'manage_pages_custom_column', 'output_custom_post_columns', 10, 2 );  //固定ページ & カスタム投稿(階層構造が有効)
if ( !function_exists( 'output_custom_post_columns' ) ) {
    function output_custom_post_columns( $column_name, $post_id ) {
        if ( 'thumbnail' === $column_name ) {
            $thumb_id  = get_post_thumbnail_id( $post_id );
            if ( $thumb_id ) {
                $thumb_img = wp_get_attachment_image_src( $thumb_id, '1200, 628, true' );  //サイズはご自由に
                echo '<img src="',$thumb_img[0],'" width="160px">';
            } else {
                echo 'アイキャッチ画像が<br>設定されていません';
            }
        }
    }
}

// 投稿画面にカスタム CSS を追加
add_action('admin_menu', 'custom_css_hooks');
add_action('save_post',  'save_custom_css');
add_action('wp_head',    'insert_custom_css');

function custom_css_hooks() {
	// 投稿ページ編集画面用
	add_meta_box('custom_css', 'カスタム CSS', 'custom_css_input', 'post', 'normal', 'high');
	// 固定ページ編集画面用
	add_meta_box('custom_css', 'カスタム CSS', 'custom_css_input', 'page', 'normal', 'high');
}

function custom_css_input() {
    global $post;
	echo '<input type="hidden" name="custom_css_noncename" id="custom_css_noncename" value="' . wp_create_nonce('custom-css') . '" />';
	echo '<textarea name="custom_css" id="custom_css" rows="5" cols="30" style="width:100%;">' . get_post_meta($post->ID, '_custom_css', true) . '</textarea>';
}

function save_custom_css($post_id) {
	if ( ! isset( $_POST['custom_css_noncename'] ) ) return $post_id;
    if ( ! wp_verify_nonce($_POST['custom_css_noncename'], 'custom-css')) return $post_id;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return $post_id;
    $custom_css = $_POST['custom_css'];
    update_post_meta($post_id, '_custom_css', $custom_css);
}

function insert_custom_css() {
    if (is_page() || is_single()) {
        if (have_posts()) : 
            while (have_posts()) : the_post();
                echo '<style type="text/css">' . get_post_meta(get_the_ID(), '_custom_css', true) . '</style>';
            endwhile; 
        endif;
        rewind_posts();
    }
}

/** パンクズリスト **/
if (function_exists('rank_math_the_breadcrumbs')) rank_math_the_breadcrumbs();



/* =====================================================
   1. CSS / JS 読み込み
   ===================================================== */
function lamure_enqueue_assets() {
    wp_enqueue_style(
        'lamure-fonts',
        'https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Noto+Sans+JP:wght@300;400;500&family=Outfit:wght@300;400;500;600;700&display=swap',
        [], null
    );
    wp_enqueue_style(
        'lamure-style',
        get_template_directory_uri() . '/css/lamure.css',
        ['lamure-fonts'], '1.0.0'
    );
    wp_enqueue_script(
        'lamure-main',
        get_template_directory_uri() . '/js/lamure.js',
        [], '1.0.0', true
    );
}
add_action( 'wp_enqueue_scripts', 'lamure_enqueue_assets' );


/* =====================================================
   2. WordPress カスタマイザー — サイト共通設定
   管理画面 > 外観 > カスタマイズ > LamuRe サイト設定
   ===================================================== */
function lamure_customizer_settings( $wp_customize ) {

    // ─── セクション追加 ───────────────────────────────
    $wp_customize->add_section( 'lamure_site_options', [
        'title'    => 'LamuRe サイト設定',
        'priority' => 30,
    ]);

    // ─── Pickup バー テキスト ─────────────────────────
    $wp_customize->add_setting( 'lamure_pickup_text', [
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage', // リアルタイムプレビュー対応
    ]);
    $wp_customize->add_control( 'lamure_pickup_text', [
        'label'       => 'Pickup バー テキスト',
        'description' => '空欄にするとPickupバーは非表示になります',
        'section'     => 'lamure_site_options',
        'type'        => 'text',
    ]);

    // ─── Pickup バー リンク先URL ──────────────────────
    $wp_customize->add_setting( 'lamure_pickup_url', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control( 'lamure_pickup_url', [
        'label'       => 'Pickup バー リンク先URL',
        'description' => '空欄の場合はリンクなし',
        'section'     => 'lamure_site_options',
        'type'        => 'url',
    ]);

    // ─── SNS リンク ───────────────────────────────────
    $sns_fields = [
        'lamure_sns_instagram' => 'Instagram URL',
        'lamure_sns_twitter'   => 'X / Twitter URL',
        'lamure_sns_youtube'   => 'YouTube URL',
        'lamure_sns_line'      => 'LINE URL',
    ];
    foreach ( $sns_fields as $key => $label ) {
        $wp_customize->add_setting( $key, [
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ]);
        $wp_customize->add_control( $key, [
            'label'   => $label,
            'section' => 'lamure_site_options',
            'type'    => 'url',
        ]);
    }

    // ─── フッター キャッチコピー ──────────────────────
    $wp_customize->add_setting( 'lamure_footer_catch', [
        'default'           => '美しさの、その先へ。',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control( 'lamure_footer_catch', [
        'label'   => 'フッター キャッチコピー（日本語）',
        'section' => 'lamure_site_options',
        'type'    => 'text',
    ]);
}
add_action( 'customize_register', 'lamure_customizer_settings' );


/* =====================================================
   3. カスタマイザー リアルタイムプレビュー JS
   ===================================================== */
function lamure_customizer_preview_js() {
    wp_enqueue_script(
        'lamure-customizer-preview',
        get_template_directory_uri() . '/customizer-preview.js',
        ['customize-preview'], '1.0.0', true
    );
}
add_action( 'customize_preview_init', 'lamure_customizer_preview_js' );


/* =====================================================
   4. カスタム投稿タイプ「ニュース」登録
   ===================================================== */
function lamure_register_news_post_type() {
    register_post_type( 'news', [
        'labels' => [
            'name'               => 'ニュース',
            'singular_name'      => 'ニュース',
            'add_new_item'       => '新規ニュースを追加',
            'edit_item'          => 'ニュースを編集',
            'new_item'           => '新規ニュース',
            'view_item'          => 'ニュースを表示',
            'search_items'       => 'ニュースを検索',
            'not_found'          => 'ニュースが見つかりません',
            'not_found_in_trash' => 'ゴミ箱にニュースはありません',
        ],
        'public'       => true,
        'has_archive'  => true,
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt'],
        'rewrite'      => ['slug' => 'news'],
        'menu_icon'    => 'dashicons-megaphone',
        'show_in_rest' => true, // Gutenberg 対応
    ]);
}
add_action( 'init', 'lamure_register_news_post_type' );


/* =====================================================
   5. ニュースカテゴリー タクソノミー登録
   ===================================================== */
function lamure_register_news_taxonomy() {
    register_taxonomy( 'news_cat', 'news', [
        'labels' => [
            'name'          => 'カテゴリー',
            'singular_name' => 'カテゴリー',
            'add_new_item'  => '新規カテゴリーを追加',
            'edit_item'     => 'カテゴリーを編集',
        ],
        'hierarchical' => true,
        'rewrite'      => ['slug' => 'news-cat'],
        'show_in_rest' => true,
    ]);
}
add_action( 'init', 'lamure_register_news_taxonomy' );


/* =====================================================
   6. ヘルパー関数 — カスタマイザー値を取得
   テンプレート内で呼び出して使います
   ===================================================== */

/**
 * Pickupバーのテキストを取得
 * @return string 空文字の場合は非表示
 */
function lamure_get_pickup_text() {
    return get_theme_mod( 'lamure_pickup_text', '' );
}

/**
 * Pickupバーのリンク先URLを取得
 * @return string
 */
function lamure_get_pickup_url() {
    return get_theme_mod( 'lamure_pickup_url', '' );
}

/**
 * SNS URLを取得
 * @param  string $platform  'instagram' | 'twitter' | 'youtube' | 'line'
 * @return string
 */
function lamure_get_sns_url( $platform ) {
    return get_theme_mod( 'lamure_sns_' . $platform, '' );
}

/**
 * フッターキャッチコピーを取得
 * @return string
 */
function lamure_get_footer_catch() {
    return get_theme_mod( 'lamure_footer_catch', '美しさの、その先へ。' );
}

/**
 * WordPressの絵文字自動変換を無効化
 */
function disable_emoji() {
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'admin_print_styles', 'print_emoji_styles' );
    remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
    remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
    remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
add_action( 'init', 'disable_emoji' );
