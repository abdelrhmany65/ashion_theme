<div class="search-model">
    <div class="h-100 d-flex align-items-center justify-content-center">
        <div class="search-close-switch">+</div>
        <form role="search" method="get" class="search-model-form" action="<?php echo esc_url(home_url('/')); ?>">
            <input type="text" id="search-input" 
                   name="s" 
                   placeholder="<?php echo esc_attr(get_theme_mod('search_placeholder', 'Search here.....')); ?>" 
                   value="<?php echo get_search_query(); ?>" />
        </form>
    </div>
</div>
