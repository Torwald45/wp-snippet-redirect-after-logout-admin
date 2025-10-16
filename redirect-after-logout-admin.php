<?php
/**
 * Redirect After Logout Admin
 * 
 * Automatically redirect users to homepage after logout.
 * 
 * @author      Torwald45
 * @link        https://github.com/Torwald45/wp-snippet-redirect-after-logout-admin
 * @license     GPL-2.0-or-later
 * @version     1.0.0
 */

add_action('wp_logout', 'torwald45_auto_redirect_after_logout');

function torwald45_auto_redirect_after_logout() {
    wp_redirect( home_url() );
    exit();
}
