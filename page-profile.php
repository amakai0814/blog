<?php
/*
Template Name: PROFILE
*/
get_header();
?>

<main class="article-page">
    <div class="inner">
        <!-- セクションタイトル -->
        <h2>PROFILE</h2>

        <div class="profile-box">
            <!-- プロフィール画像 -->
            <div class="selfie">
                <img src="<?php echo esc_url(get_theme_file_uri('/images/アセット 36.png')); ?>" alt="天野 海翔">
            </div>

            <!-- プロフィール詳細 -->
            <div class="profile-detail">
                <p class="info">
                    <strong>名前 ：</strong>天野 海翔<br>
                    <strong>生年月日：</strong>2007年8月14日<br>
                    高校卒業後トライデントコンピュータ専門学校に入学、現在はWebデザイン学科として精進中。
                </p>

                <!-- このブログについて -->
                <div class="profile-sub-block">
                    <h3>■ このブログについて</h3>
                    <p>自分の趣味だったり日常のことなどの記事を上げていく予定です。</p>
                </div>

                <!-- すきなもの -->
                <div class="profile-sub-block">
                    <h3>■ すきなもの</h3>

                    <p><strong>【アーティスト】</strong><br>
                        Eveくんとヨルシカがだいすきです。<br>
                        好きな曲：Eveくん（心海、feel like） / ヨルシカ（エルマ、雨とカプチーノ）</p>

                    <p><strong>【ゲーム】</strong><br>
                        音ゲーやFPSを中心にプレイしています。（VALORANT, Apex Legends, League of Legends, Overwatch 2 など）<br>
                        とくに <strong>VALORANT</strong> と <strong>League of Legends</strong> が一番好きです！</p>
                </div>

                <div class="profile-footer">
                    <ul class="sns-list">
                        <li><a href="#" target="_blank" rel="noopener"><img src="<?php echo esc_url(get_theme_file_uri('/images/logo-white.png')); ?>" alt="X"></a></li>
                        <li><a href="#" target="_blank" rel="noopener"><img src="<?php echo esc_url(get_theme_file_uri('/images/Instagram_Glyph_White.png')); ?>" alt="Instagram"></a></li>
                    </ul>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="sparkle-btn view-more">HOMEへ戻る</a>
                </div>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>