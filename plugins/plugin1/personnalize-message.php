<?php
/**
 * Plugin Name: Personnalize Message
 * Description: Personnalisation du message de bienvenue dans l'admin WordPress
 * Version: 1.0
 * Author: Votre nom
 */

// Empêche l'accès direct au fichier
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// Ajouter une page de paramètres dans le menu réglages
function pm_add_settings_page() {
    add_options_page(
        __('Personnalize Message Settings', 'personnalize-message'), // Titre de la page
        __('Personnalize Message', 'personnalize-message'), // Titre du menu
        'manage_options', // Capacité requise
        'pm-settings', // Slug de la page
        'pm_render_settings_page' // Fonction de rappel pour afficher le contenu
    );
}
add_action('admin_menu', 'pm_add_settings_page');

// Afficher le contenu de la page de paramètres
function pm_render_settings_page() {
    ?>
    <div class="wrap">
        <h1><?php _e('Personnalize Message Settings', 'personnalize-message'); ?></h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('pm_settings_group'); // Paramètres de sécurité
            do_settings_sections('pm-settings'); // Affiche les sections et les champs
            submit_button(); // Bouton de soumission
            ?>
        </form>
    </div>
    <?php
}

// Initialiser les paramètres du plugin
function pm_initialize_settings() {
    register_setting(
        'pm_settings_group', // Groupe de paramètres
        'pm_welcome_message' // Nom de l'option
    );

    add_settings_section(
        'pm_main_section', // ID de la section
        __('Main Settings', 'personnalize-message'), // Titre de la section
        'pm_main_section_callback', // Fonction de rappel pour afficher la description
        'pm-settings' // Page sur laquelle afficher la section
    );

    add_settings_field(
        'pm_welcome_message', // ID du champ
        __('Welcome Message', 'personnalize-message'), // Titre du champ
        'pm_welcome_message_callback', // Fonction de rappel pour afficher le champ
        'pm-settings', // Page sur laquelle afficher le champ
        'pm_main_section' // Section dans laquelle afficher le champ
    );
}
add_action('admin_init', 'pm_initialize_settings');

// Callback pour la section principale
function pm_main_section_callback() {
    echo '<p>' . __('Configure your welcome message below:', 'personnalize-message') . '</p>';
}

// Callback pour le champ de message
function pm_welcome_message_callback() {
    $message = get_option('pm_welcome_message', '');
    ?>
    <textarea name="pm_welcome_message" rows="5" cols="50" class="large-text"><?php echo esc_textarea($message); ?></textarea>
    <p class="description"><?php _e('Enter your custom welcome message here.', 'personnalize-message'); ?></p>
    <?php
}

// Fonction pour afficher le message (shortcode)
function pm_render_message_field() {
    $message = get_option('pm_welcome_message');
    if (!empty($message)) {
        return "<p>" . esc_html($message) . "</p>";
    } else {
        return "<p>" . __('No message set.', 'personnalize-message') . "</p>";
    }
}
add_shortcode('pm_display_message', 'pm_render_message_field');
