<?php
/**
 * Plugin Name: Admin Message Plugin
 * Description: Shows a custom message on the WordPress admin dashboard.
 * Version: 1.1
 * Author: Prem Parida
 */

// Function: render the admin notice
function prem_admin_custom_message() {
    echo '<div class="notice notice-success is-dismissible">
            <h1><strong>Welcome Prem!</strong> This is your custom admin message plugin.</h1>
          </div>';
}

// Hook: show the notice in admin area
add_action('admin_notices', 'prem_admin_custom_message');
