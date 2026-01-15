<?php
/**
 * Template principal
 */

get_header();
?>

<!-- Hero Section -->
<?php if (is_front_page()) : ?>
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h2><?php echo esc_html(get_theme_mod('hero_title', 'L\'énergie verte pour votre entreprise')); ?></h2>
            <p><?php echo esc_html(get_theme_mod('hero_subtitle', 'Réduisez vos coûts énergétiques de 40% avec nos solutions écologiques sur-mesure')); ?></p>
            <a href="#contact" class="cta-button">
                <?php echo esc_html(get_theme_mod('hero_cta_text', 'Demander un devis gratuit')); ?>
            </a>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="services" id="services">
    <div class="container">
        <h2>Nos Services</h2>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">⚡</div>
                <h3>Audit Énergétique</h3>
                <p>Analyse complète de votre consommation pour identifier les économies potentielles</p>
            </div>
            <div class="service-card">
                <div class="service-icon">☀️</div>
                <h3>Panneaux Solaires</h3>
                <p>Installation de panneaux photovoltaïques adaptés à vos besoins</p>
            </div>
            <div class="service-card">
                <div class="service-icon">📊</div>
                <h3>Optimisation</h3>
                <p>Suivi et optimisation continue de votre consommation énergétique</p>
            </div>
        </div>
    </div>
</section>

<!-- Sidebar avec widget -->
<?php if (is_active_sidebar('projects-widget')) : ?>
<aside class="sidebar-widget-area">
    <?php dynamic_sidebar('projects-widget'); ?>
</aside>
<?php endif; ?>

<!-- Contact Section -->
<section class="contact" id="contact">
    <div class="container">
        <h2>Demandez votre devis gratuit</h2>
        <div class="contact-form">
            <?php
            echo do_shortcode(']');
            // Ici vous pouvez utiliser Contact Form 7 ou un autre plugin de formulaire
            // Exemple avec Contact Form 7 : echo do_shortcode('[contact-form-7 id="123"]');
            ?>
            <!-- Formulaire du plugin sera inséré ici -->
        </div>
    </div>
</section>

<?php else : ?>

<!-- Liste des articles pour les autres pages -->
<div class="container" style="padding: 4rem 0;">
    <div class="blog-content">
        <?php if (have_posts()) : ?>
            <div class="posts-grid">
                <?php while (have_posts()) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="post-thumbnail">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('medium'); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="post-content">
                            <h2 class="post-title">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h2>
                            
                            <div class="post-meta">
                                <span class="post-date"><?php echo get_the_date(); ?></span>
                                <span class="post-author">Par <?php the_author(); ?></span>
                            </div>
                            
                            <div class="post-excerpt">
                                <?php the_excerpt(); ?>
                            </div>
                            
                            <a href="<?php the_permalink(); ?>" class="read-more">
                                Lire la suite →
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
            
            <!-- Pagination -->
            <div class="pagination">
                <?php
                the_posts_pagination(array(
                    'mid_size'  => 2,
                    'prev_text' => __('← Précédent', 'greentech'),
                    'next_text' => __('Suivant →', 'greentech'),
                ));
                ?>
            </div>
            
        <?php else : ?>
            <p><?php _e('Aucun contenu trouvé.', 'greentech'); ?></p>
        <?php endif; ?>
    </div>
    
    <?php if (is_active_sidebar('sidebar-1')) : ?>
        <aside class="sidebar">
            <?php dynamic_sidebar('sidebar-1'); ?>
        </aside>
    <?php endif; ?>
</div>

<?php endif; ?>

<?php
get_footer();

