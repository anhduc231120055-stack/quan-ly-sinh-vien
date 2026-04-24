<?php

function sm_enqueue_student_styles() {
    wp_register_style(
        'sm-student-list',
        plugins_url('../assets/css/student-list.css', __FILE__),
        array(),
        '1.0'
    );
}

add_action('wp_enqueue_scripts', 'sm_enqueue_student_styles');

function sm_student_list_shortcode() {
    wp_enqueue_style('sm-student-list');

    $query = new WP_Query(
        array(
            'post_type'      => 'student',
            'posts_per_page' => -1,
            'orderby'        => 'title',
            'order'          => 'ASC',
        )
    );

    if (!$query->have_posts()) {
        wp_reset_postdata();

        return '<p>Chua co sinh vien nao.</p>';
    }

    $output  = '<table class="sm-student-table">';
    $output .= '<thead><tr>';
    $output .= '<th>STT</th>';
    $output .= '<th>MSSV</th>';
    $output .= '<th>Ho ten</th>';
    $output .= '<th>Lop</th>';
    $output .= '<th>Ngay sinh</th>';
    $output .= '</tr></thead><tbody>';

    $stt = 1;

    while ($query->have_posts()) {
        $query->the_post();

        $output .= '<tr>';
        $output .= '<td>' . esc_html($stt++) . '</td>';
        $output .= '<td>' . esc_html(get_post_meta(get_the_ID(), '_mssv', true)) . '</td>';
        $output .= '<td>' . esc_html(get_the_title()) . '</td>';
        $output .= '<td>' . esc_html(get_post_meta(get_the_ID(), '_lop', true)) . '</td>';
        $output .= '<td>' . esc_html(get_post_meta(get_the_ID(), '_ngaysinh', true)) . '</td>';
        $output .= '</tr>';
    }

    wp_reset_postdata();

    $output .= '</tbody></table>';

    return $output;
}

add_shortcode('danh_sach_sinh_vien', 'sm_student_list_shortcode');
