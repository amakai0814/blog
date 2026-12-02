<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/destyle.css/destyle.min.css">
    <link rel="stylesheet" href="<?php echo esc_url(get_stylesheet_uri()); ?>">
    <?php wp_head(); ?>
</head>

<body>
    <?php wp_body_open(); ?>
    <!-- ヘッダー -->
    <header>
        <div class="inner">
            <h1><a href="<?php echo esc_url(home_url('/')); ?>">Re:Notes</a></h1>
            <nav class="gnav">
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/')); ?>">HOME</a></li>
                    <li><a href="<?php echo esc_url(home_url('/category/')); ?>">CATEGORY</a></li>
                    <li><a href="<?php echo esc_url(home_url('/profile/')); ?>">PROFILE</a></li>
                    <li>
                        <aside class="side-search">
                            <?php get_search_form(); ?>
                    </li>
                </ul>
            </nav>

            <div id="hamburger">
                <img class="menu" src="<?php echo esc_url(get_theme_file_uri('/images/アセット 32.png')); ?>" alt="MENU">
            </div>

            <nav class="sm">
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/')); ?>">HOME</a></li>
                    <li><a href="<?php echo esc_url(home_url('/category/')); ?>">CATEGORY</a></li>
                    <li><a href="<?php echo esc_url(home_url('/profile/')); ?>">PROFILE</a></li>
                    <li>
                        <aside class="side-search">
                            <?php get_search_form(); ?>
                    </li>
                </ul>
            </nav>

        </div>
    </header>

    <script>
        jQuery(function($) {
            $('#hamburger').on('click', function() {
                $('.sm').slideToggle();
            });
        });
    </script>