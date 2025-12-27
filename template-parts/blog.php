<?php
// جلب عدد المقالات من الكاستمايزر
$blog_posts_count = get_theme_mod('blog_posts_count', 6);

$args = array(
    'post_type'      => 'post',
    'posts_per_page' => $blog_posts_count,
);

$query = new WP_Query($args);

if ($query->have_posts()) : ?>
<section class="blog spad">
    <div class="container">
        <div class="row">
            <?php 
            $post_count = 0; 
            while ($query->have_posts()) : $query->the_post(); 
                $post_count++;
                $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'large');

                $extra_class = ($post_count == 1 || $post_count == 6) ? 'large__item' : '';
            ?>
                <div class="col-lg-4 col-md-4 col-sm-6">
                    <div class="blog__item">
                        <div class="blog__item__pic set-bg <?php echo $extra_class; ?>" 
                             data-setbg="<?php echo esc_url($thumbnail_url); ?>">
                        </div>
                        
                        <div class="blog__item__text">
                            <h6><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h6>
                            <ul>
                                <li>by <span><?php the_author(); ?></span></li>
                                <li><?php echo get_the_date('M d, Y'); ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>

            <div class="col-lg-12 text-center">
                <a href="<?php echo get_permalink( get_option( 'page_for_posts' ) ); ?>" class="primary-btn load-btn">
                    <?php esc_html_e('Load more posts', 'your-theme-textdomain'); ?>
                </a>
            </div>
        </div>
    </div>
</section>
<?php 
wp_reset_postdata(); 
endif; 
?>