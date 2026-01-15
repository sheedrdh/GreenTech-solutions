<?php
/**
 * Plugin Name: Personnalize Message
 * Description: A plugin to personalize welcome messages for users.
 * Version: 1.0
 * Author: Your Name
 */

//[nom-joli-]

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

function display_form() {
    ob_start(); ?>
    <?php
    wp_nonce_field('custom_form_nonce_action', 'custom_form_nonce_field');
    ?>
    
<form action="" method="post" class="custom-form">
    <p>
    <label for="user_name">Name:</label>
    <input type="text" id="user_name" name="user_name" required>
    </p>
    <P>
    <label for="user_email">Email:</label>
    <input type="email" id="user_email" name="user_email" required>
    </p>
    <P>
        <label for ="user_message">Message:</label>
        <textarea id="user_message" name="user_message" rows="4" cols="50" required></textarea>
    </P>

    <input type="submit" name="submit_form" value="Submit">




</form>
<?php
return ob_get_clean();
}
add_shortcode('custom_form', 'display_form');

// traitement du formulaire
function treatment_form() {
    if (isset($_POST['submit_form'])) {
 //verifie si la formaulaire est envoye
 //verifie le nonce pour la securite

        if (!isset($_POST['custom_form_nonce_field']) || !wp_verify_nonce($_POST['custom_form_nonce_field'], 'custom_form_nonce_action')) {
            echo 'Security check failed. Please try again.';
            return;
        }

        // Sanitize and validate form data
        $name = sanitize_text_field($_POST['user_name']);
        $email = sanitize_email($_POST['user_email']);
        $message = sanitize_textarea_field($_POST['user_message']);

        if (!is_email($email)) {
            echo 'Invalid email address. Please try again.';
            return;
        }

        // Process the form data (e.g., send an email, save to database, etc.)
        $to = get_option('admin_email');
        $subject = 'New Form Submission from ' . $name;
        $body = "Name: $name\nEmail: $email\nMessage:\n$message";
        $headers = array('Content-Type: text/plain; charset=UTF-8');

        wp_mail($to, $subject, $body, $headers);

        echo 'Thank you for your submission!';

    }
    echo '<p> Merci pour votre soumission !</p>';
    
}    
add_action('wp_head', 'treatment_form');