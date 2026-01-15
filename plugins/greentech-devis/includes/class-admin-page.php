<?php
if (!defined('ABSPATH')) {
    exit;
}

class GreenTech_Admin_Page {
    
    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
        add_action('wp_ajax_greentech_update_statut', array($this, 'update_statut'));
        add_action('wp_ajax_greentech_delete_devis', array($this, 'delete_devis'));
    }
    
    public function add_admin_menu() {
        add_menu_page(
            'Demandes de Devis',
            'Devis GreenTech',
            'manage_options',
            'greentech-devis',
            array($this, 'render_admin_page'),
            'dashicons-clipboard',
            30
        );
    }
    
    public function enqueue_admin_assets($hook) {
        if ('toplevel_page_greentech-devis' !== $hook) {
            return;
        }
        
        wp_enqueue_style(
            'greentech-admin-style',
            GREENTECH_DEVIS_PLUGIN_URL . 'assets/css/admin-style.css',
            array(),
            GREENTECH_DEVIS_VERSION
        );
        
        wp_enqueue_script(
            'greentech-admin-script',
            GREENTECH_DEVIS_PLUGIN_URL . 'assets/js/admin-script.js',
            array('jquery'),
            GREENTECH_DEVIS_VERSION,
            true
        );
        
        wp_localize_script('greentech-admin-script', 'greentechAdmin', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('greentech_admin_nonce')
        ));
    }
    
    public function render_admin_page() {
        if (!current_user_can('manage_options')) {
            return;
        }
        
        $current_statut = isset($_GET['statut']) ? sanitize_text_field($_GET['statut']) : '';
        $paged = isset($_GET['paged']) ? absint($_GET['paged']) : 1;
        $per_page = 20;
        $offset = ($paged - 1) * $per_page;
        
        $devis_list = GreenTech_Database::get_all_devis($per_page, $offset, $current_statut);
        $total_items = GreenTech_Database::get_devis_count($current_statut);
        $total_pages = ceil($total_items / $per_page);
        
        $count_nouveau = GreenTech_Database::get_devis_count('nouveau');
        $count_en_cours = GreenTech_Database::get_devis_count('en_cours');
        $count_termine = GreenTech_Database::get_devis_count('termine');
        
        ?>
        <div class="wrap">
            <h1 class="wp-heading-inline">Demandes de Devis</h1>
            
            <ul class="subsubsub">
                <li>
                    <a href="?page=greentech-devis" class="<?php echo empty($current_statut) ? 'current' : ''; ?>">
                        Tous <span class="count">(<?php echo $total_items; ?>)</span>
                    </a> |
                </li>
                <li>
                    <a href="?page=greentech-devis&statut=nouveau" class="<?php echo $current_statut === 'nouveau' ? 'current' : ''; ?>">
                        Nouveau <span class="count">(<?php echo $count_nouveau; ?>)</span>
                    </a> |
                </li>
                <li>
                    <a href="?page=greentech-devis&statut=en_cours" class="<?php echo $current_statut === 'en_cours' ? 'current' : ''; ?>">
                        En cours <span class="count">(<?php echo $count_en_cours; ?>)</span>
                    </a> |
                </li>
                <li>
                    <a href="?page=greentech-devis&statut=termine" class="<?php echo $current_statut === 'termine' ? 'current' : ''; ?>">
                        Terminé <span class="count">(<?php echo $count_termine; ?>)</span>
                    </a>
                </li>
            </ul>
            
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom complet</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Service</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($devis_list)) : ?>
                        <tr>
                            <td colspan="8">Aucune demande de devis trouvée.</td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($devis_list as $devis) : ?>
                            <tr data-id="<?php echo $devis->id; ?>">
                                <td><strong>#<?php echo $devis->id; ?></strong></td>
                                <td>
                                    <?php echo esc_html($devis->prenom . ' ' . $devis->nom); ?>
                                    <?php if (!empty($devis->entreprise)) : ?>
                                        <br><small><?php echo esc_html($devis->entreprise); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><a href="mailto:<?php echo esc_attr($devis->email); ?>"><?php echo esc_html($devis->email); ?></a></td>
                                <td><a href="tel:<?php echo esc_attr($devis->telephone); ?>"><?php echo esc_html($devis->telephone); ?></a></td>
                                <td><?php echo esc_html($devis->service); ?></td>
                                <td><?php echo date_i18n('d/m/Y H:i', strtotime($devis->date_soumission)); ?></td>
                                <td>
                                    <select class="statut-select" data-id="<?php echo $devis->id; ?>">
                                        <option value="nouveau" <?php selected($devis->statut, 'nouveau'); ?>>Nouveau</option>
                                        <option value="en_cours" <?php selected($devis->statut, 'en_cours'); ?>>En cours</option>
                                        <option value="termine" <?php selected($devis->statut, 'termine'); ?>>Terminé</option>
                                    </select>
                                </td>
                                <td>
                                    <button class="button button-small view-details" data-id="<?php echo $devis->id; ?>">Détails</button>
                                    <button class="button button-small button-link-delete delete-devis" data-id="<?php echo $devis->id; ?>">Supprimer</button>
                                </td>
                            </tr>
                            <tr id="details-<?php echo $devis->id; ?>" class="devis-details" style="display:none;">
                                <td colspan="8">
                                    <div class="devis-details-content">
                                        <h3>Détails de la demande #<?php echo $devis->id; ?></h3>
                                        <p><strong>Budget :</strong> <?php echo esc_html($devis->budget ?: 'Non communiqué'); ?></p>
                                        <p><strong>Message :</strong></p>
                                        <p><?php echo nl2br(esc_html($devis->message)); ?></p>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <?php if ($total_pages > 1) : ?>
                <div class="tablenav">
                    <div class="tablenav-pages">
                        <?php
                        echo paginate_links(array(
                            'base' => add_query_arg('paged', '%#%'),
                            'format' => '',
                            'prev_text' => '&laquo;',
                            'next_text' => '&raquo;',
                            'total' => $total_pages,
                            'current' => $paged
                        ));
                        ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }
    
    public function update_statut() {
        check_ajax_referer('greentech_admin_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Permission refusée.'));
        }
        
        $id = isset($_POST['id']) ? absint($_POST['id']) : 0;
        $statut = isset($_POST['statut']) ? sanitize_text_field($_POST['statut']) : '';
        
        if ($id && in_array($statut, array('nouveau', 'en_cours', 'termine'))) {
            $result = GreenTech_Database::update_statut($id, $statut);
            
            if ($result !== false) {
                wp_send_json_success(array('message' => 'Statut mis à jour.'));
            }
        }
        
        wp_send_json_error(array('message' => 'Erreur lors de la mise à jour.'));
    }
    
    public function delete_devis() {
        check_ajax_referer('greentech_admin_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Permission refusée.'));
        }
        
        $id = isset($_POST['id']) ? absint($_POST['id']) : 0;
        
        if ($id) {
            $result = GreenTech_Database::delete_devis($id);
            
            if ($result !== false) {
                wp_send_json_success(array('message' => 'Demande supprimée.'));
            }
        }
        
        wp_send_json_error(array('message' => 'Erreur lors de la suppression.'));
    }
}
