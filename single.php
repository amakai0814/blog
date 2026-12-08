<?php get_header(); ?>

<main class="article-page">
    <div class="inner">
        <?php
        if (have_posts()) :
            while (have_posts()) :
                the_post();
        ?>
                <!-- 記事ヘッダー（タイトルのみ） -->
                <section class="article-header">
                    <h2 class="title"><?php the_title(); ?></h2>
                </section>

                <!-- アイキャッチ画像 -->
                <?php if (has_post_thumbnail()) : ?>
                    <div class="article-visual">
                        <?php the_post_thumbnail('full'); ?>
                    </div>
                <?php endif; ?>

                <!-- 記事本文 -->
                <section class="article-content">
                    <?php the_content(); ?>

                    <!-- 日付 -->
                    <p class="day">
                        <time datetime="<?php echo get_the_date('Y-m-d'); ?>">
                            <?php the_time('Y年n月j日'); ?>
                        </time>
                    </p>
                </section>

        <?php
            endwhile;
        endif;
        ?>

        <!-- カテゴリー表示部分 -->
        <?php
        $categories = get_the_category();
        if (! empty($categories)) :
        ?>
            <div class="article-category">
                <span class="category-label">Category：</span>
                <?php
                foreach ($categories as $category) :
                ?>
                    <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>" class="category-link">
                        <?php echo esc_html($category->name); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- コメントエリア -->
        <section class="comment-section">
            <?php
            // コメントが開いている、またはコメントが1件以上ある場合に表示
            if (comments_open() || get_comments_number()) :
                comments_template();
            endif;
            ?>
        </section>

        <!-- ページネーション -->
        <div class="pagination">
            <?php
            $prev_post = get_previous_post();
            $next_post = get_next_post();
            ?>

            <!-- 左側：前の記事（古い記事へ） -->
            <?php if ($prev_post) : ?>
                <div class="arrow">
                    <a href="<?php echo esc_url(get_permalink($prev_post->ID)); ?>">
                        <img src="<?php echo esc_url(get_theme_file_uri('/images/left.png')); ?>" alt="">
                        <span class="pagination-label">PREV</span>
                    </a>
                </div>
            <?php else : ?>
                <div class="arrow is-disabled">
                    <img src="<?php echo esc_url(get_theme_file_uri('/images/left.png')); ?>" alt="">
                    <span class="pagination-label">PREV</span>
                </div>
            <?php endif; ?>

            <span class="line"></span>

            <!-- 右側：次の記事（新しい記事へ） -->
            <?php if ($next_post) : ?>
                <div class="arrow">
                    <a href="<?php echo esc_url(get_permalink($next_post->ID)); ?>">
                        <img src="<?php echo esc_url(get_theme_file_uri('/images/right.png')); ?>" alt="">
                        <span class="pagination-label">NEXT</span>
                    </a>
                </div>
            <?php else : ?>
                <div class="arrow is-disabled">
                    <img src="<?php echo esc_url(get_theme_file_uri('/images/right.png')); ?>" alt="">
                    <span class="pagination-label">NEXT</span>
                </div>
            <?php endif; ?>
        </div>

        <!-- PROFILE -->
        <section class="profile-section">
            <h2 class="section-title">PROFILE</h2>
            <div class="profile-box">
                <div class="selfie">
                    <img src="<?php echo esc_url(get_theme_file_uri('/images/profile-photo.webp')); ?>" width="534" height="534" decoding="async" loading="lazy" alt="天野 海翔">
                </div>
                <div class="profile-detail">
                    <p class="info">
                        名前 ：天野 海翔<br>
                        生年月日：2007年8月14日<br>
                        高校卒業後トライデントコンピュータ専門学校に入学、現在はWebデザイン学科として精進している。
                    </p>
                    <div class="profile-footer">
                        <?php get_template_part('template-parts/profile-links'); ?>
                        <a href="<?php echo esc_url(home_url('/profile/')); ?>" class="sparkle-btn view-more">view more</a>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>

<?php get_footer(); ?>