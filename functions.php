<?php

# 初期設定（命令の名前は被らないようにする「例：mytheme_...」）
function mytheme_setup()
{
    add_theme_support('post-thumbnails'); // アイキャッチ画像を有効化
    add_theme_support('title-tag'); // <title>タグの出力をWordPressに任せる
    add_theme_support('automatic-feed-links'); // RSSフィードのリンクを自動出力
    add_theme_support('wp-block-styles'); // ブロックエディタの基本スタイル
    add_theme_support('responsive-embeds'); // YouTubeなどの埋め込み動画をレスポンシブ対応

    // HTML5準拠のマークアップを有効化
    add_theme_support('html5', array(
        'search-form',
        'gallery',
        'caption',
        'style',
        'script'
    ));

    // 絵文字のスクリプトとスタイルを削除
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');

    // WordPressのバージョン情報などを削除
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wlwmanifest_link');
}
add_action('after_setup_theme', 'mytheme_setup');

function mytheme_enqueue_scripts()
{
    // destyle.css
    wp_enqueue_style(
        'my-reset',
        'https://cdn.jsdelivr.net/npm/destyle.css/destyle.min.css'
    );

    // Google Fonts
    wp_enqueue_style(
        'my-googlefont',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;700&family=Zen+Kaku+Gothic+New:wght@400;700&display=swap',
        array(),
        null
    );

    // style.css
    wp_enqueue_style(
        'my-style',
        get_stylesheet_uri(),
        array('my-reset', 'my-googlefont'),
        filemtime(get_theme_file_path('/style.css'))
    );
}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_scripts');


/**
 * Google Fontsの高速読み込み
 */
function mytheme_resource_hints($urls, $relation_type)
{
    if ($relation_type === 'preconnect') {
        array_push(
            $urls,
            array(
                'rel' => 'preconnect',
                'href' => 'https://fonts.googleapis.com'
            )
        );

        array_push(
            $urls,
            array(
                'rel' => 'preconnect',
                'href' => 'https://fonts.gstatic.com',
                1 => 'crossorigin'
            )
        );
    }

    return $urls;
}
add_filter('wp_resource_hints', 'mytheme_resource_hints', 10, 2);


/**
 * コメント入力欄の順番を変更
 */
function mytheme_reorder_comment_field($fields)
{
    $new_fields = array(
        'author'  => $fields['author'],
        'email'   => $fields['email'],
        'url'     => $fields['url'],
        'cookies' => $fields['cookies'],
        'comment' => $fields['comment'],
    );

    return $new_fields;
}
add_filter('comment_form_fields', 'mytheme_reorder_comment_field');


/**
 * 検索結果を投稿（post）のみにする
 */
function mytheme_search_post_only($query)
{
    if ($query->is_search() && $query->is_main_query() && !is_admin()) {
        $query->set('post_type', array('post'));
    }

    return $query;
}
add_filter('pre_get_posts', 'mytheme_search_post_only');


/**
 * コメントフォームの表示内容を変更
 */
function mytheme_comment_form_defaults($defaults)
{
    // ログイン中のユーザー情報を表示しない
    $defaults['logged_in_as'] = '';

    // 「コメントを残す」を非表示
    $defaults['title_reply'] = '';

    // 入力欄の前の説明文を非表示
    $defaults['comment_notes_before'] = '';

    // 入力欄の後ろの注意書き（※）を非表示
    $defaults['comment_notes_after'] = '';

    return $defaults;
}
add_filter('comment_form_defaults', 'mytheme_comment_form_defaults');
