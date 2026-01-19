<?php

if (!defined('ABSPATH')) {
    exit;
}

class PFP_Frames_CPT {

    public function __construct() {
        add_action('init', [$this, 'register_frames_cpt']);
    }

    public function register_frames_cpt() {

        $labels = [
            'name'          => 'Frames',
            'singular_name' => 'Frame',
            'add_new_item'  => 'Add New Frame',
            'edit_item'     => 'Edit Frame',
        ];

        register_post_type('frames', [
            'labels'      => $labels,
            'public'      => true,
            'menu_icon'   => 'dashicons-art',
            'supports'    => ['title'],
            'show_in_rest'=> true,
        ]);
    }
}
