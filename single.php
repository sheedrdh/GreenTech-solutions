<?php
/**
 * Template pour les articles individuels
 */

get_header();
?>

<div class="container single-post-container" style="padding: 4rem 0;">
    <div class="single-post-content">
        <?php
        while (have_posts()) : the_post();
        ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <?php if (has_post_thumbnail()) : ?>
                    <div class="post-featured-image" style="margin-bottom: 2rem; border-radius: 24px; overflow: hidden;">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>
                
                <header class="entry-header" style="margin-bottom: 2rem;">
                    <h1 class="entry-title" style="font-size: 2.5rem; font-weight: 800; color: var(--primary); margin-bottom: 1rem;">
                        <?php the_title(); ?>
                    </h1>
                    
                    <div class="entry-meta" style="color: var(--text-muted); font-size: 0.95rem;">
                        <span class="posted-on">
                            Publié le <?php echo get_the_date(); ?>
                        </span>
                        <span class="byline" style="margin-left: 1rem;">
                            Par <?php the_author_posts_link(); ?>
                        </span>
                        <?php if (has_category()) : ?>
                            <span class="categories" style="margin-left: 1rem;">
                                Dans <?php the_category(', '); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </header>
                
                <div class="entry-content" style="line-height: 1.8; font-size: 1.1rem;">
                    <?php
                    the_content();
                    
                    wp_link_pages(array(
                        'before' => '<div class="page-links">' . __('Pages:', 'greentech'),
                        'after'  => '</div>',
                    ));
                    ?>
                </div>
                
                <footer class="entry-footer" style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid #eee;">
                    <?php if (has_tag()) : ?>
                        <div class="tags-list" style="margin-bottom: 1.5rem;">
                            <strong>Tags:</strong> <?php the_tags('', ', ', ''); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php
                    // Navigation entre articles
                    the_post_navigation(array(
                        'prev_text' => '<span class="nav-subtitle">Article précédent</span><span class="nav-title">%title</span>',
                        'next_text' => '<span class="nav-subtitle">Article suivant</span><span class="nav-title">%title</span>',
                    ));
                    ?>
                </footer>
                
                <?php if (comments_open() || get_comments_number()) : ?>
                    <div class="comments-area" style="margin-top: 3rem;">
                        <?php comments_template(); ?>
                    </div>
                <?php endif; ?>
            </article>
            
            <?php
            // Articles similaires
            $related = new WP_Query(array(
                'category__in'   => wp_get_post_categories(get_the_ID()),
                'post__not_in'   => array(get_the_ID()),
                'posts_per_page' => 3,
                'orderby'        => 'rand'
            ));
            
            if ($related->have_posts()) :
            ?>
                <div class="related-posts" style="margin-top: 4rem;">
                    <h3 style="font-size: 1.8rem; margin-bottom: 2rem; text-align: center;">Articles similaires</h3>
                    <div class="services-grid">
                        <?php while ($related->have_posts()) : $related->the_post(); ?>
                            <div class="service-card" style="text-align: left;">
                                <?php if (has_post_thumbnail()) : ?>
                                    <div style="margin-bottom: 1rem; border-radius: 12px; overflow: hidden;">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_post_thumbnail('medium'); ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                                <h4 style="margin-bottom: 0.5rem;">
                                    <a href="<?php the_permalink(); ?>" style="color: var(--text-dark); text-decoration: none;">
                                        <?php the_title(); ?>
                                    </a>
                                </h4>
                                <p style="font-size: 0.9rem; color: var(--text-muted);">
                                    <?php echo get_the_date(); ?>
                                </p>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            <?php
                wp_reset_postdata();
            endif;
            ?>
            
        <?php
        endwhile;
        ?>
    </div>
    
    <?php if (is_active_sidebar('sidebar-1')) : ?>
        <aside class="sidebar">
            <?php dynamic_sidebar('sidebar-1'); ?>
        </aside>
    <?php endif; ?>
</div>

<?php
get_footer();



