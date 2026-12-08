<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <input type="search" class="search-field" aria-label="検索キーワード" placeholder="キーワードを入力…" value="<?php echo get_search_query(); ?>" name="s">
    <input type="submit" class="search-submit" value="検索">
</form>
