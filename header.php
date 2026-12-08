<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php bloginfo('description'); ?>">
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
                    <li><a href="<?php echo esc_url(home_url('/')); ?>"<?php if (is_front_page()) : ?> aria-current="page"<?php endif; ?>>HOME</a></li>
                    <li><a href="<?php echo esc_url(home_url('/category/')); ?>"<?php if (is_page('category')) : ?> aria-current="page"<?php endif; ?>>CATEGORY</a></li>
                    <li><a href="<?php echo esc_url(home_url('/profile/')); ?>"<?php if (is_page('profile')) : ?> aria-current="page"<?php endif; ?>>PROFILE</a></li>
                    <li>
                        <?php get_search_form(); ?>
                    </li>
                </ul>
            </nav>

            <button type="button" id="hamburger" class="menu-toggle" aria-label="メニュー" aria-controls="mobile-navigation" aria-expanded="false">
                <img class="menu" src="<?php echo esc_url(get_theme_file_uri('/images/アセット 32.png')); ?>" alt="">
                <span aria-hidden="true">MENU</span>
            </button>

            <nav class="sm" id="mobile-navigation" hidden>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/')); ?>"<?php if (is_front_page()) : ?> aria-current="page"<?php endif; ?>>HOME</a></li>
                    <li><a href="<?php echo esc_url(home_url('/category/')); ?>"<?php if (is_page('category')) : ?> aria-current="page"<?php endif; ?>>CATEGORY</a></li>
                    <li><a href="<?php echo esc_url(home_url('/profile/')); ?>"<?php if (is_page('profile')) : ?> aria-current="page"<?php endif; ?>>PROFILE</a></li>
                    <li>
                        <?php get_search_form(); ?>
                    </li>
                </ul>
            </nav>

        </div>
    </header>

    <script>
        const menuToggle = document.getElementById('hamburger');
        const mobileNavigation = document.getElementById('mobile-navigation');
        const desktopWidth = window.matchMedia('(min-width: 780px)');

        function setMobileMenu(open) {
            menuToggle.setAttribute('aria-expanded', String(open));
            mobileNavigation.hidden = !open;
        }

        menuToggle.addEventListener('click', () => {
            setMobileMenu(mobileNavigation.hidden);
        });

        desktopWidth.addEventListener('change', (event) => {
            if (event.matches) {
                setMobileMenu(false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !mobileNavigation.hidden) {
                setMobileMenu(false);
                menuToggle.focus();
            }
        });
    </script>
