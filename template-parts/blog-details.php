<?php
/**
 * template-parts/blog-details.php
 */

if ( ! have_posts() ) {
    return;
}

while ( have_posts() ) : the_post();
?>

<section class="blog-details spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-8">
                <div class="blog__details__content">
                    <div class="blog__details__item">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="blog__details__item__pic">
                                <?php the_post_thumbnail( 'large', array( 'alt' => get_the_title() ) ); ?>
                            </div>
                        <?php endif; ?>

                        <div class="blog__details__item__title">
                            <?php
                                // تصنيف أو تسمية صغيرة (tip) إن وُجدت — هنا نعرض أول تصنيف للمقال إن وُجد
                                $cats = get_the_category();
                                if ( ! empty( $cats ) ) {
                                    echo '<span class="tip">' . esc_html( $cats[0]->name ) . '</span>';
                                }
                            ?>
                            <h4><?php the_title(); ?></h4>
                            <ul>
                                <li>by <span><?php the_author(); ?></span></li>
                                <li><?php echo get_the_date(); ?></li>
                                <li><?php comments_number( '0 Comments', '1 Comment', '% Comments' ); ?></li>
                            </ul>
                        </div>
                    </div>

                    <div class="blog__details__desc">
                        <?php
                            // المحتوى الكامل للمقال
                            the_content();
                        ?>
                    </div>

                    <?php
                    // مثال على اقتباس داخل المحتوى: لو تريد اقتباس ثابت يمكنك وضعه هنا،
                    // لكن عادةً الاقتباسات تكون جزء من المحتوى نفسه.
                    ?>

                    <?php if ( has_tag() ) : ?>
                        <div class="blog__details__tags">
                            <?php
                                // عرض الوسوم بنفس شكل الـ HTML المطلوب
                                $tags = get_the_tags();
                                if ( $tags ) {
                                    foreach ( $tags as $tag ) {
                                        echo '<a href="' . esc_url( get_tag_link( $tag->term_id ) ) . '">' . esc_html( $tag->name ) . '</a>';
                                    }
                                }
                            ?>
                        </div>
                    <?php endif; ?>

                    <div class="blog__details__btns">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="blog__details__btn__item">
                                    <?php
                                        $prev = get_previous_post();
                                        if ( $prev ) {
                                            echo '<h6><a href="' . get_permalink( $prev ) . '"><i class="fa fa-angle-left"></i> Previous posts</a></h6>';
                                        }
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="blog__details__btn__item blog__details__btn__item--next">
                                    <?php
                                        $next = get_next_post();
                                        if ( $next ) {
                                            echo '<h6><a href="' . get_permalink( $next ) . '">Next posts <i class="fa fa-angle-right"></i></a></h6>';
                                        }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="blog__details__comment">
                        <h5><?php printf( esc_html__( '%s Comment', 'ec-ashion' ), get_comments_number() ); ?></h5>
                        <a href="#respond" class="leave-btn"><?php esc_html_e( 'Leave a comment', 'ec-ashion' ); ?></a>

                        <?php
                        // عرض التعليقات باستخدام قالب التعليقات الافتراضي أو مخصص
                        if ( comments_open() || get_comments_number() ) {
                            comments_template();
                        }
                        ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-4">
                <?php if ( is_active_sidebar( 'blog-details-sidebar' ) ) : ?>
                    <div class="blog__sidebar">
                        <?php dynamic_sidebar( 'blog-details-sidebar' ); ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>

<?php
endwhile;
?>
