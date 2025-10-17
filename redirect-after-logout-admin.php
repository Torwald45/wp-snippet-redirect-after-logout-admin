<?php
/**
 * Redirect After Logout Admin
 * 
 * Automatically redirect users to homepage after logout.
 * 
 * @author      Torwald45
 * @link        https://github.com/Torwald45/wp-snippet-redirect-after-logout-admin
 * @license     GPL-2.0-or-later
 * @version     2.0.0
 */

add_action('wp_logout', 'torwald45_logout_redirect_home');

function torwald45_logout_redirect_home() {
    wp_redirect(home_url());
    exit();
}
