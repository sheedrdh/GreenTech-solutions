<?php
if (!defined('ABSPATH')) exit;

// Configuration du thème
function greentech_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array('height' => 100, 'width' => 400, 'flex-height' => true, 'flex-width' => true));
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    register_nav_menus(array('primary' => 'Menu Principal', 'footer' => 'Menu Footer'));
}
add_action('after_setup_theme', 'greentech_theme_setup');

// Styles
add_action('wp_enqueue_scripts', function() {
    wp_enqueue_style('greentech-style', get_stylesheet_uri(), array(), wp_get_theme()->get('Version'));
});

// Widgets
add_action('widgets_init', function() {
    foreach ([
        ['Sidebar Principale', 'sidebar-1', 'h3'],
        ['Widget Projets', 'projects-widget', 'h3'],
        ['Footer', 'footer-1', 'h4']
    ] as $s) {
        register_sidebar([
            'name' => $s[0],
            'id' => $s[1],
            'before_widget' => '<div class="widget %2$s">',
            'after_widget' => '</div>',
            'before_title' => "<{$s[2]} class='widget-title'>",
            'after_title' => "</{$s[2]}>"
        ]);
    }
});

// Filtres
add_filter('excerpt_length', fn() => 30);
add_filter('excerpt_more', fn() => '...');
add_filter('body_class', fn($c) => !is_singular() ? array_merge($c, ['hfeed']) : $c);
add_filter('widget_text', 'do_shortcode');

// Bandeau promotionnel
add_action('after_header', function() {
    if ($text = get_theme_mod('promo_banner_text')) echo esc_html($text);
});

// Customizer
add_action('customize_register', function($wp_customize) {
    // Bandeau promotionnel
    $wp_customize->add_section('greentech_promo_section', ['title' => 'Bandeau Promotionnel', 'priority' => 30]);
    $wp_customize->add_setting('promo_banner_text', ['default' => '', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('promo_banner_text', ['label' => 'Texte du bandeau', 'section' => 'greentech_promo_section', 'type' => 'text']);

    // Section Hero
    $wp_customize->add_section('greentech_hero_section', ['title' => 'Section Hero', 'priority' => 31]);

    $hero = [
        ['hero_title', 'Titre Hero', 'text', "L'énergie verte pour votre entreprise"],
        ['hero_subtitle', 'Sous-titre Hero', 'textarea', 'Réduisez vos coûts énergétiques de 40% avec nos solutions écologiques sur-mesure'],
        ['hero_cta_text', 'Texte du bouton CTA', 'text', 'Demander un devis gratuit']
    ];

    foreach ($hero as $h) {
        $sanitize = $h[2] === 'textarea' ? 'sanitize_textarea_field' : 'sanitize_text_field';
        $wp_customize->add_setting($h[0], ['default' => $h[3], 'sanitize_callback' => $sanitize]);
        $wp_customize->add_control($h[0], ['label' => $h[1], 'section' => 'greentech_hero_section', 'type' => $h[2]]);
    }
});

/**
 * Widget Nos Derniers Projets
 */
class Latest_Projects_Widget extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'latest_projects_widget',
            __('Nos Derniers Projets', 'text-domain'),
            array(
                'description' => __('Affiche les derniers projets avec titre et description', 'text-domain'),
            )
        );
    }

    public function widget($args, $instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Nos Derniers Projets', 'text-domain');
        $number_of_posts = !empty($instance['number_of_posts']) ? absint($instance['number_of_posts']) : 3;
        $post_type = !empty($instance['post_type']) ? $instance['post_type'] : 'post';
        $show_excerpt = isset($instance['show_excerpt']) ? (bool) $instance['show_excerpt'] : true;
        $excerpt_length = !empty($instance['excerpt_length']) ? absint($instance['excerpt_length']) : 20;

        echo $args['before_widget'];

        if (!empty($title)) {
            echo $args['before_title'] . apply_filters('widget_title', $title) . $args['after_title'];
        }

        $query_args = array(
            'post_type'      => $post_type,
            'posts_per_page' => $number_of_posts,
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'DESC',
        );

        $projects_query = new WP_Query($query_args);

        if ($projects_query->have_posts()) : ?>
            <div class="latest-projects-widget">
                <?php while ($projects_query->have_posts()) : $projects_query->the_post(); ?>
                    <div class="project-item">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="project-thumbnail">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('medium'); ?>
                                </a>
                            </div>
                        <?php endif; ?>

                        <div class="project-content">
                            <h3 class="project-title">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h3>

                            <?php if ($show_excerpt) : ?>
                                <div class="project-description">
                                    <?php 
                                    if (has_excerpt()) {
                                        echo wp_trim_words(get_the_excerpt(), $excerpt_length, '...');
                                    } else {
                                        echo wp_trim_words(get_the_content(), $excerpt_length, '...');
                                    }
                                    ?>
                                </div>
                            <?php endif; ?>

                            <a href="<?php the_permalink(); ?>" class="project-link">
                                <?php _e('Voir le projet', 'text-domain'); ?> →
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php 
        else : 
            echo '<p>' . __('Aucun projet trouvé.', 'text-domain') . '</p>';
        endif;

        wp_reset_postdata();
        echo $args['after_widget'];
    }

    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Nos Derniers Projets', 'text-domain');
        $number_of_posts = !empty($instance['number_of_posts']) ? absint($instance['number_of_posts']) : 3;
        $post_type = !empty($instance['post_type']) ? $instance['post_type'] : 'post';
        $show_excerpt = isset($instance['show_excerpt']) ? (bool) $instance['show_excerpt'] : true;
        $excerpt_length = !empty($instance['excerpt_length']) ? absint($instance['excerpt_length']) : 20;
        ?>

        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>">
                <?php _e('Titre du widget:', 'text-domain'); ?>
            </label>
            <input class="widefat" 
                   id="<?php echo esc_attr($this->get_field_id('title')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('title')); ?>" 
                   type="text" 
                   value="<?php echo esc_attr($title); ?>">
        </p>

        <p>
            <label for="<?php echo esc_attr($this->get_field_id('number_of_posts')); ?>">
                <?php _e('Nombre de projets:', 'text-domain'); ?>
            </label>
            <input class="tiny-text" 
                   id="<?php echo esc_attr($this->get_field_id('number_of_posts')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('number_of_posts')); ?>" 
                   type="number" 
                   step="1" 
                   min="1" 
                   value="<?php echo esc_attr($number_of_posts); ?>" 
                   size="3">
        </p>

        <p>
            <label for="<?php echo esc_attr($this->get_field_id('post_type')); ?>">
                <?php _e('Type de publication:', 'text-domain'); ?>
            </label>
            <select class="widefat" 
                    id="<?php echo esc_attr($this->get_field_id('post_type')); ?>" 
                    name="<?php echo esc_attr($this->get_field_name('post_type')); ?>">
                <?php
                $post_types = get_post_types(array('public' => true), 'objects');
                foreach ($post_types as $pt) {
                    if ($pt->name !== 'attachment') {
                        printf(
                            '<option value="%s" %s>%s</option>',
                            esc_attr($pt->name),
                            selected($post_type, $pt->name, false),
                            esc_html($pt->label)
                        );
                    }
                }
                ?>
            </select>
        </p>

        <p>
            <input class="checkbox" 
                   type="checkbox" 
                   <?php checked($show_excerpt); ?> 
                   id="<?php echo esc_attr($this->get_field_id('show_excerpt')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('show_excerpt')); ?>">
            <label for="<?php echo esc_attr($this->get_field_id('show_excerpt')); ?>">
                <?php _e('Afficher la description', 'text-domain'); ?>
            </label>
        </p>

        <p>
            <label for="<?php echo esc_attr($this->get_field_id('excerpt_length')); ?>">
                <?php _e('Longueur description (mots):', 'text-domain'); ?>
            </label>
            <input class="tiny-text" 
                   id="<?php echo esc_attr($this->get_field_id('excerpt_length')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('excerpt_length')); ?>" 
                   type="number" 
                   step="1" 
                   min="5" 
                   value="<?php echo esc_attr($excerpt_length); ?>" 
                   size="3">
        </p>
        <?php
    }

    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? sanitize_text_field($new_instance['title']) : '';
        $instance['number_of_posts'] = (!empty($new_instance['number_of_posts'])) ? absint($new_instance['number_of_posts']) : 3;
        $instance['post_type'] = (!empty($new_instance['post_type'])) ? sanitize_text_field($new_instance['post_type']) : 'post';
        $instance['show_excerpt'] = (!empty($new_instance['show_excerpt'])) ? 1 : 0;
        $instance['excerpt_length'] = (!empty($new_instance['excerpt_length'])) ? absint($new_instance['excerpt_length']) : 20;

        return $instance;
    }
}

// Enregistrement du widget
function register_latest_projects_widget() {
    register_widget('Latest_Projects_Widget');
}
add_action('widgets_init', 'register_latest_projects_widget');



// TEST : Afficher les widgets enregistrés
add_action('admin_notices', function() {
    global $wp_widget_factory;
    echo '<div class="notice notice-info"><p>Widgets enregistrés : ';
    echo isset($wp_widget_factory->widgets['Latest_Projects_Widget']) ? '✅ Latest_Projects_Widget trouvé !' : '❌ Pas trouvé';
    echo '</p></div>';
});
