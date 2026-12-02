<?php get_header(); ?>

<main>
    <section class="mv">
        <img class="main_visual" src="<?php echo esc_url(get_theme_file_uri('/images/main_visual.jpg')); ?>" alt="メインビジュアル">
    </section>

    <!-- BLOG -->
    <section class="BLOG" id="blog">
        <div class="inner">
            <h2> <?php
                    if (is_category()):
                        echo single_cat_title('', false) . 'の記事一覧';
                    elseif (is_tag()):
                        echo single_tag_title('', false) . 'の記事一覧';
                    elseif (is_month()):
                        echo get_the_time('Y年n月') . 'の記事一覧';
                    elseif (is_search()):
                        echo get_search_query() . 'の検索結果';
                    else:
                        echo '過去の記事一覧';
                    endif;
                    ?></h2>

            <?php if (have_posts()): ?>

                <div class="posts">
                    <?php
                    while (have_posts()):
                        the_post();
                    ?>
                        <article class="post">
                            <a href="<?php the_permalink(); ?>">
                                <div class="post-img">
                                    <?php
                                    if (has_post_thumbnail()):
                                        the_post_thumbnail('medium');
                                    else:
                                    ?>
                                        <img src="<?php echo esc_url(get_theme_file_uri('/images/pic_post01.jpg')); ?>" alt="No Image">
                                    <?php
                                    endif;
                                    ?>
                                </div>
                                <p class="title"><?php the_title(); ?></p>
                                <p class="day">
                                    <time datetime="<?php echo get_the_date('Y-m-d'); ?>">
                                        <?php the_time('Y年n月j日'); ?>
                                    </time>
                                </p>
                            </a>
                        </article>
                    <?php
                    endwhile;
                    ?>
                </div>

                <!-- ページネーション -->
                <div class="pagination">
                    <?php if (get_previous_posts_link()) : ?>
                        <div class="arrow">
                            <a href="<?php echo esc_url(get_previous_posts_page_link() . '#blog'); ?>">
                                <img src="<?php echo esc_url(get_theme_file_uri('/images/left.png')); ?>" alt="前へ">
                            </a>
                        </div>
                    <?php else : ?>
                        <div class="arrow is-disabled">
                            <img src="<?php echo esc_url(get_theme_file_uri('/images/left.png')); ?>" alt="前へ">
                        </div>
                    <?php endif; ?>

                    <span class="line"></span>

                    <?php if (get_next_posts_link()) : ?>
                        <div class="arrow">
                            <a href="<?php echo esc_url(get_next_posts_page_link() . '#blog'); ?>">
                                <img src="<?php echo esc_url(get_theme_file_uri('/images/right.png')); ?>" alt="次へ">
                            </a>
                        </div>
                    <?php else : ?>
                        <div class="arrow is-disabled">
                            <img src="<?php echo esc_url(get_theme_file_uri('/images/right.png')); ?>" alt="次へ">
                        </div>
                    <?php endif; ?>
                </div>

            <?php else: ?>

                <!-- 検索結果がない場合の表示 -->
                <p class="no-keywords">検索結果はありません。</p>

            <?php endif; ?>

        </div>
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

    <!-- PROFILE -->
    <section class="profile-section">
        <div class="inner">
            <h2>PROFILE</h2>
            <div class="profile-box">
                <div class="selfie">
                    <img src="<?php echo esc_url(get_theme_file_uri('/images/アセット 36.png')); ?>" alt="天野 海翔">
                </div>
                <div class="profile-detail">
                    <p class="info">
                        名前 ：天野 海翔<br>
                        生年月日：2007年8月14日<br>
                        高校卒業後トライデントコンピュータ専門学校に入学、現在はWebデザイン学科として精進している。
                    </p>
                    <div class="profile-footer">
                        <ul class="sns-list">
                            <li><a href="#"><img src="<?php echo esc_url(get_theme_file_uri('/images/logo-white.png')); ?>" alt="X"></a></li>
                            <li><a href="#"><img src="<?php echo esc_url(get_theme_file_uri('/images/Instagram_Glyph_White.png')); ?>" alt="Instagram"></a></li>
                        </ul>
                        <a href="<?php echo esc_url(home_url('/profile/')); ?>" class="sparkle-btn view-more">view more</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>