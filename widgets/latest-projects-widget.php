<?php
/**
 * Widget Nos Derniers Projets
 */
class Latest_Projects_Widget extends WP_Widget {

    /**
     * Constructeur du widget
     */
    public function __construct() {
        parent::__construct(
            'latest_projects_widget',
            __('Nos Derniers Projets', 'text-domain'),
            array(
                'description' => __('Affiche les derniers projets avec titre et description', 'text-domain'),
            )
        );
    }

    /**
     * Frontend du widget
     */
    public function widget($args, $instance) {
        // Récupération des paramètres
        $title = !empty($instance['title']) ? $instance['title'] : __('Nos Derniers Projets', 'text-domain');
        $number_of_posts = !empty($instance['number_of_posts']) ? absint($instance['number_of_posts']) : 3;
        $post_type = !empty($instance['post_type']) ? $instance['post_type'] : 'post';
        $show_excerpt = isset($instance['show_excerpt']) ? (bool) $instance['show_excerpt'] : true;
        $excerpt_length = !empty($instance['excerpt_length']) ? absint($instance['excerpt_length']) : 20;

        echo $args['before_widget'];

        if (!empty($title)) {
            echo $args['before_title'] . apply_filters('widget_title', $title) . $args['after_title'];
        }

        // Query pour récupérer les projets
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
                <?php wp_reset_postdata(); ?>
            </div>
        <?php else : ?>
            <p><?php _e('Aucun projet trouvé.', 'text-domain'); ?></p>
        <?php endif;

        echo $args['after_widget'];
    }

    /**
     * Formulaire d'administration du widget
     */
    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Nos Derniers Projets', 'text-domain');
        $number_of_posts = !empty($instance['number_of_posts']) ? absint($instance['number_of_posts']) : 3;
        $post_type = !empty($instance['post_type']) ? $instance['post_type'] : 'post';
        $show_excerpt = isset($instance['show_excerpt']) ? (bool) $instance['show_excerpt'] : true;
        $excerpt_length = !empty($instance['excerpt_length']) ? absint($instance['excerpt_length']) : 20;
        ?>
        
        <!-- Titre du widget -->
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>">
                <?php _e('Titre:', 'text-domain'); ?>
            </label>
            <input class="widefat" 
                   id="<?php echo esc_attr($this->get_field_id('title')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('title')); ?>" 
                   type="text" 
                   value="<?php echo esc_attr($title); ?>">
        </p>

        <!-- Nombre de projets -->
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('number_of_posts')); ?>">
                <?php _e('Nombre de projets à afficher:', 'text-domain'); ?>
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

        <!-- Type de publication -->
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('post_type')); ?>">
                <?php _e('Type de publication:', 'text-domain'); ?>
            </label>
            <select class="widefat" 
                    id="<?php echo esc_attr($this->get_field_id('post_type')); ?>" 
                    name="<?php echo esc_attr($this->get_field_name('post_type')); ?>">
                <?php
                $post_types = get_post_types(array('public' => true), 'objects');
                foreach ($post_types as $post_type_obj) :
                    if ($post_type_obj->name !== 'attachment') :
                ?>
                    <option value="<?php echo esc_attr($post_type_obj->name); ?>" 
                            <?php selected($post_type, $post_type_obj->name); ?>>
                        <?php echo esc_html($post_type_obj->label); ?>
                    </option>
                <?php 
                    endif;
                endforeach; 
                ?>
            </select>
        </p>

        <!-- Afficher l'extrait -->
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

        <!-- Longueur de l'extrait -->
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('excerpt_length')); ?>">
                <?php _e('Nombre de mots dans la description:', 'text-domain'); ?>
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

    /**
     * Sauvegarde des paramètres du widget
     */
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

/**
 * Enregistrement du widget
 */
function register_latest_projects_widget() {
    register_widget('Latest_Projects_Widget');
}
add_action('widgets_init', 'register_latest_projects_widget');
