<?php get_header(); ?>

<main class="error-page">

    <section class="error-hero">
        <div class="inner">
            <h1 class="error-code">404</h1>
            <h2 class="error-title">PAGE NOT FOUND</h2>
            <p class="error-message">
                お探しのページは削除されたか、URLが変更された可能性があります。<br>
                以下のリンクからトップページへ戻るか、カテゴリーから記事をお探しください。
            </p>
            <div class="error-btn-wrap">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="sparkle-btn">HOMEへ戻る</a>
            </div>
        </div>
    </section>

    <!-- CATEGORY -->
    <section class="CATEGORY">
        <div class="inner">
            <h2>CATEGORY</h2>
            <ul class="tag-list">
                <li><a href="<?php echo esc_url(home_url('/category/')); ?>" class="sparkle-btn">お知らせ</a></li>
                <li><a href="<?php echo esc_url(home_url('/category/')); ?>" class="sparkle-btn">このBLOGについて</a></li>
                <li><a href="<?php echo esc_url(home_url('/category/')); ?>" class="sparkle-btn">セミナー参加レポート</a></li>
                <li><a href="<?php echo esc_url(home_url('/category/')); ?>" class="sparkle-btn">備忘録</a></li>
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
