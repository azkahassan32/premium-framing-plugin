<?php

if (!defined('ABSPATH')) {
    exit;
}

class PFP_Admin_Notice {

    public function __construct() {
        add_action('admin_notices', [$this, 'show_notice']);
        add_action('admin_init', [$this, 'dismiss_notice']);
    }

    public function show_notice() {

        if (get_option('pfp_notice_dismissed')) {
            return;
        }

        ?>
        <div class="notice notice-success is-dismissible">
            <p><strong>Welcome to our premium framing plugin</strong></p>
        </div>
        <?php
    }

    public function dismiss_notice() {

        if (isset($_GET['dismiss_pfp_notice'])) {
            update_option('pfp_notice_dismissed', true);
        }
    }
}
