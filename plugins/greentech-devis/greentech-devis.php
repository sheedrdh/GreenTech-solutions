<?php
/**
 * Plugin Name: GreenTech Devis
 * Plugin URI: https://votresite.com
 * Description: Formulaire de demande de devis pour GreenTech
 * Version: 1.0.0
 * Author: Votre Nom
 * Text Domain: greentech-devis
 */

if (!defined('ABSPATH')) {
    exit;
}

// Définir les constantes
define('GREENTECH_DEVIS_VERSION', '1.0.0');
define('GREENTECH_DEVIS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('GREENTECH_DEVIS_PLUGIN_URL', plugin_dir_url(__FILE__));

// Inclure les fichiers nécessaires
require_once GREENTECH_DEVIS_PLUGIN_DIR . 'includes/class-database.php';
require_once GREENTECH_DEVIS_PLUGIN_DIR . 'includes/class-form-handler.php';
require_once GREENTECH_DEVIS_PLUGIN_DIR . 'includes/class-admin-page.php';

// Activation du plugin
register_activation_hook(__FILE__, array('GreenTech_Database', 'create_table'));

// Désactivation du plugin
register_deactivation_hook(__FILE__, array('GreenTech_Database', 'plugin_deactivate'));

// Initialisation
add_action('plugins_loaded', 'greentech_devis_init');

function greentech_devis_init() {
    // Charger les classes
    new GreenTech_Form_Handler();
    
    if (is_admin()) {
        new GreenTech_Admin_Page();
    }
}

// Enregistrer les scripts et styles
add_action('wp_enqueue_scripts', 'greentech_enqueue_assets');

function greentech_enqueue_assets() {
    wp_enqueue_style(
        'greentech-devis-style',
        GREENTECH_DEVIS_PLUGIN_URL . 'assets/css/style.css',
        array(),
        GREENTECH_DEVIS_VERSION
    );
    
    wp_enqueue_script(
        'greentech-devis-script',
        GREENTECH_DEVIS_PLUGIN_URL . 'assets/js/script.js',
        array('jquery'),
        GREENTECH_DEVIS_VERSION,
        true
    );
    
    wp_localize_script('greentech-devis-script', 'greentechAjax', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('greentech_devis_nonce')
    ));
}
