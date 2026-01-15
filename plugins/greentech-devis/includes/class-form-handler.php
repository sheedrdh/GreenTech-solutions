<?php
if (!defined('ABSPATH')) {
    exit;
}

class GreenTech_Form_Handler {
    
    public function __construct() {
        add_shortcode('greentech_devis', array($this, 'render_form'));
        add_action('wp_ajax_greentech_submit_devis', array($this, 'submit_devis'));
        add_action('wp_ajax_nopriv_greentech_submit_devis', array($this, 'submit_devis'));
    }
    
    public function render_form($atts) {
        $atts = shortcode_atts(array(
            'titre' => 'Demandez votre devis gratuit',
            'bouton' => 'Envoyer ma demande'
        ), $atts);
        
        ob_start();
        include GREENTECH_DEVIS_PLUGIN_DIR . 'templates/form-template.php';
        return ob_get_clean();
    }
    
    public function submit_devis() {
        // Vérification du nonce
        if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'greentech_devis_nonce')) {
            wp_send_json_error(array('message' => 'Erreur de sécurité.'));
            return;
        }
        
        // Validation des champs
        $errors = array();
        
        if (empty($_POST['nom'])) {
            $errors[] = 'Le nom est requis.';
        }
        
        if (empty($_POST['prenom'])) {
            $errors[] = 'Le prénom est requis.';
        }
        
        if (empty($_POST['email']) || !is_email($_POST['email'])) {
            $errors[] = 'Un email valide est requis.';
        }
        
        if (empty($_POST['telephone'])) {
            $errors[] = 'Le téléphone est requis.';
        }
        
        if (empty($_POST['service'])) {
            $errors[] = 'Veuillez sélectionner un service.';
        }
        
        if (empty($_POST['message'])) {
            $errors[] = 'Le message est requis.';
        }
        
        if (!empty($errors)) {
            wp_send_json_error(array('message' => implode('<br>', $errors)));
            return;
        }
        
        // Enregistrement en base de données
        $devis_id = GreenTech_Database::insert_devis($_POST);
        
        if ($devis_id) {
            // Envoi de l'email de notification
            $this->send_notification_email($_POST, $devis_id);
            
            // Envoi de l'email de confirmation au client
            $this->send_confirmation_email($_POST);
            
            wp_send_json_success(array(
                'message' => 'Votre demande a été envoyée avec succès ! Nous vous contacterons dans les plus brefs délais.'
            ));
        } else {
            wp_send_json_error(array(
                'message' => 'Une erreur est survenue. Veuillez réessayer.'
            ));
        }
    }
    
    private function send_notification_email($data, $devis_id) {
        $admin_email = get_option('admin_email');
        $subject = 'Nouvelle demande de devis #' . $devis_id;
        
        $message = "Nouvelle demande de devis reçue :\n\n";
        $message .= "ID: " . $devis_id . "\n";
        $message .= "Nom: " . $data['nom'] . "\n";
        $message .= "Prénom: " . $data['prenom'] . "\n";
        $message .= "Email: " . $data['email'] . "\n";
        $message .= "Téléphone: " . $data['telephone'] . "\n";
        $message .= "Entreprise: " . $data['entreprise'] . "\n";
        $message .= "Service: " . $data['service'] . "\n";
        $message .= "Budget: " . $data['budget'] . "\n";
        $message .= "Message: " . $data['message'] . "\n\n";
        $message .= "Voir dans l'administration: " . admin_url('admin.php?page=greentech-devis');
        
        $headers = array('Content-Type: text/plain; charset=UTF-8');
        
        wp_mail($admin_email, $subject, $message, $headers);
    }
    
    private function send_confirmation_email($data) {
        $subject = 'Confirmation de votre demande de devis - GreenTech';
        
        $message = "Bonjour " . $data['prenom'] . " " . $data['nom'] . ",\n\n";
        $message .= "Nous avons bien reçu votre demande de devis concernant : " . $data['service'] . "\n\n";
        $message .= "Notre équipe va l'étudier et vous contacter dans les plus brefs délais.\n\n";
        $message .= "Cordialement,\n";
        $message .= "L'équipe GreenTech";
        
        $headers = array('Content-Type: text/plain; charset=UTF-8');
        
        wp_mail($data['email'], $subject, $message, $headers);
    }
}
