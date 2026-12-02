<?php get_header(); ?>

<main>
    <section class="mv">
        <img class="main_visual" src="<?php echo esc_url(get_theme_file_uri('/images/main_visual.jpg')); ?>" alt="メインビジュアル">
    </section>

    <!-- CATEGORY -->
    <section class="CATEGORY">
        <div class="inner">
            <h2>CATEGORY</h2>
            <ul class="tag-list">
                <li><a href="<?php echo esc_url(home_url('/category/お知らせ/')); ?>" class="sparkle-btn">お知らせ</a></li>
                <li><a href="<?php echo esc_url(home_url('/category/このBLOGについて/')); ?>" class="sparkle-btn">このBLOGについて</a></li>
                <li><a href="<?php echo esc_url(home_url('/category/セミナー参加レポート/')); ?>" class="sparkle-btn">セミナー参加レポート</a></li>
                <li><a href="<?php echo esc_url(home_url('/category/備忘録/')); ?>" class="sparkle-btn">備忘録</a></li>
            </ul>
        </div>
    </section>

</main>

<?php get_footer(); ?>