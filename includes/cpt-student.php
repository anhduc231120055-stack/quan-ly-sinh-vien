<?php

function sm_register_student_cpt() {
    $labels = array(
        'name'               => 'Sinh vien',
        'singular_name'      => 'Sinh vien',
        'menu_name'          => 'Sinh vien',
        'add_new'            => 'Them moi',
        'add_new_item'       => 'Them sinh vien',
        'edit_item'          => 'Sua sinh vien',
        'new_item'           => 'Sinh vien moi',
        'view_item'          => 'Xem sinh vien',
        'search_items'       => 'Tim sinh vien',
        'not_found'          => 'Khong tim thay sinh vien',
        'not_found_in_trash' => 'Khong co sinh vien trong thung rac',
    );

    register_post_type(
        'student',
        array(
            'labels'       => $labels,
            'public'       => true,
            'has_archive'  => true,
            'menu_icon'    => 'dashicons-welcome-learn-more',
            'supports'     => array('title', 'editor'),
            'show_in_rest' => true,
        )
    );
}

add_action('init', 'sm_register_student_cpt');
