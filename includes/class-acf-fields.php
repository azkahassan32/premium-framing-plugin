<?php

if (!defined('ABSPATH')) {
    exit;
}

class PFP_ACF_Fields {

    public function __construct() {
        add_action('acf/init', [$this, 'register_acf_fields']);
    }

    public function register_acf_fields() {

        if (!function_exists('acf_add_local_field_group')) {
            return;
        }

        acf_add_local_field_group([
            'key' => 'group_frames_dimensions',
            'title' => 'Frame Dimensions',
            'fields' => [
                [
                    'key' => 'field_frame_height',
                    'label' => 'Height',
                    'name' => 'height',
                    'type' => 'number',
                    'required' => 1,
                ],
                [
                    'key' => 'field_frame_width',
                    'label' => 'Width',
                    'name' => 'width',
                    'type' => 'number',
                    'required' => 1,
                ],
            ],
            'location' => [
                [
                    [
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'frames',
                    ],
                ],
            ],
        ]);
    }
}
