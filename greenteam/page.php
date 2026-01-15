<?php
/**
 * Template pour les pages
 */

get_header();
?>

<div class="container page-container" style="padding: 4rem 0;">
    <div class="page-content">
        <?php
        while (have_posts()) : the_post();
        ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <?php if (has_post_thumbnail()) : ?>
                    <div class="page-thumbnail" style="margin-bottom: 2rem; border-radius: 24px; overflow: hidden;">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>
                
                <header class="page-header" style="margin-bottom: 2rem;">
                    <h1 class="page-title" style="font-size: 2.5rem; font-weight: 800; color: var(--primary);">
                        <?php the_title(); ?>
                    </h1>
                </header>
                
                <div class="page-entry-content" style="line-height: 1.8; font-size: 1.1rem;">
                    <?php
                    the_content();
                    
                    wp_link_pages(array(
                        'before' => '<div class="page-links">' . __('Pages:', 'greentech'),
                        'after'  => '</div>',
                    ));
                    ?>
                </div>
                
                <?php if (comments_open() || get_comments_number()) : ?>
                    <div class="comments-area" style="margin-top: 3rem;">
                        <?php comments_template(); ?>
                    </div>
                <?php endif; ?>
            </article>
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



