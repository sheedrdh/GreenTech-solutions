<?php
if (!defined('ABSPATH')) {
    exit;
}

class GreenTech_Database {
    
    public static function create_table() {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'greentech_devis';
        $charset_collate = $wpdb->get_charset_collate();
        
        $sql = "CREATE TABLE IF NOT EXISTS $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            nom varchar(100) NOT NULL,
            prenom varchar(100) NOT NULL,
            email varchar(100) NOT NULL,
            telephone varchar(20) NOT NULL,
            entreprise varchar(200),
            service varchar(100) NOT NULL,
            message text NOT NULL,
            budget varchar(50),
            date_soumission datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            statut varchar(20) DEFAULT 'nouveau' NOT NULL,
            PRIMARY KEY  (id),
            KEY email (email),
            KEY statut (statut)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
        
        add_option('greentech_devis_db_version', '1.0');
    }
    
    public static function plugin_deactivate() {
        // Optionnel : nettoyer les options si nécessaire
        // Ne pas supprimer la table pour conserver les données
    }
    
    public static function insert_devis($data) {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'greentech_devis';
        
        $result = $wpdb->insert(
            $table_name,
            array(
                'nom' => sanitize_text_field($data['nom']),
                'prenom' => sanitize_text_field($data['prenom']),
                'email' => sanitize_email($data['email']),
                'telephone' => sanitize_text_field($data['telephone']),
                'entreprise' => sanitize_text_field($data['entreprise']),
                'service' => sanitize_text_field($data['service']),
                'message' => sanitize_textarea_field($data['message']),
                'budget' => sanitize_text_field($data['budget']),
                'statut' => 'nouveau'
            ),
            array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s')
        );
        
        return $result !== false ? $wpdb->insert_id : false;
    }
    
    public static function get_all_devis($limit = 100, $offset = 0, $statut = '') {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'greentech_devis';
        
        $where = '';
        if (!empty($statut)) {
            $where = $wpdb->prepare(" WHERE statut = %s", $statut);
        }
        
        $sql = "SELECT * FROM $table_name $where ORDER BY date_soumission DESC LIMIT %d OFFSET %d";
        
        return $wpdb->get_results($wpdb->prepare($sql, $limit, $offset));
    }
    
    public static function get_devis_count($statut = '') {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'greentech_devis';
        
        if (!empty($statut)) {
            return $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM $table_name WHERE statut = %s",
                $statut
            ));
        }
        
        return $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
    }
    
    public static function update_statut($id, $statut) {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'greentech_devis';
        
        return $wpdb->update(
            $table_name,
            array('statut' => $statut),
            array('id' => $id),
            array('%s'),
            array('%d')
        );
    }
    
    public static function delete_devis($id) {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'greentech_devis';
        
        return $wpdb->delete(
            $table_name,
            array('id' => $id),
            array('%d')
        );
    }
}
