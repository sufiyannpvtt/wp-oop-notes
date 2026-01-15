<?php
/*
Plugin Name: WP OOP Notes
Description: Class-based WordPress plugin with shortcode and admin page.
Version: 1.0
Author: Mohammad Shadullah
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class WP_OOP_Notes {

    public function __construct() {
        add_action( 'init', [ $this, 'register_shortcode' ] );
        add_action( 'admin_menu', [ $this, 'register_admin_menu' ] );
    }

    /*-------------------------
     * Shortcode
     *-------------------------*/
    public function register_shortcode() {
        add_shortcode( 'oop_note', [ $this, 'render_note' ] );
    }

    public function render_note( $atts, $content = '' ) {
        $atts = shortcode_atts(
            [ 'title' => 'Note' ],
            $atts
        );

        ob_start(); ?>
        <div class="oop-note-box">
            <strong><?php echo esc_html( $atts['title'] ); ?></strong>
            <p><?php echo esc_html( $content ); ?></p>
        </div>
        <?php
        return ob_get_clean();
    }

    /*-------------------------
     * Admin Page
     *-------------------------*/
    public function register_admin_menu() {
        add_menu_page(
            'OOP Notes',
            'OOP Notes',
            'manage_options',
            'oop-notes',
            [ $this, 'render_admin_page' ],
            'dashicons-welcome-write-blog'
        );
    }

    public function render_admin_page() {
        echo '<div class="wrap">
                <h1>WP OOP Notes</h1>
                <p>This admin page is registered using a class-based WordPress plugin.</p>
              </div>';
    }
}

// Initialize plugin
new WP_OOP_Notes();
