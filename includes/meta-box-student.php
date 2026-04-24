<?php

function sm_get_student_majors() {
    return array(
        'CNTT'      => 'CNTT',
        'Kinh te'   => 'Kinh te',
        'Marketing' => 'Marketing',
    );
}

function sm_add_student_meta_box() {
    add_meta_box(
        'student_info_box',
        'Thong tin sinh vien',
        'sm_render_student_meta_box',
        'student',
        'normal',
        'high'
    );
}

add_action('add_meta_boxes', 'sm_add_student_meta_box');

function sm_render_student_meta_box($post) {
    wp_nonce_field('sm_save_student_info', 'sm_student_nonce');

    $mssv     = get_post_meta($post->ID, '_mssv', true);
    $lop      = get_post_meta($post->ID, '_lop', true);
    $ngaysinh = get_post_meta($post->ID, '_ngaysinh', true);
    $majors   = sm_get_student_majors();
    ?>

    <p>
        <label for="sm_mssv">MSSV:</label><br>
        <input type="text" id="sm_mssv" name="mssv" value="<?php echo esc_attr($mssv); ?>">
    </p>

    <p>
        <label for="sm_lop">Lop / Chuyen nganh:</label><br>
        <select id="sm_lop" name="lop">
            <option value="">-- Chon --</option>
            <?php foreach ($majors as $value => $label) : ?>
                <option value="<?php echo esc_attr($value); ?>" <?php selected($lop, $value); ?>>
                    <?php echo esc_html($label); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>

    <p>
        <label for="sm_ngaysinh">Ngay sinh:</label><br>
        <input type="date" id="sm_ngaysinh" name="ngaysinh" value="<?php echo esc_attr($ngaysinh); ?>">
    </p>

    <?php
}

function sm_save_student_meta_box($post_id) {
    if (!isset($_POST['sm_student_nonce'])) {
        return;
    }

    $nonce = sanitize_text_field(wp_unslash($_POST['sm_student_nonce']));
    if (!wp_verify_nonce($nonce, 'sm_save_student_info')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!isset($_POST['post_type']) || 'student' !== $_POST['post_type']) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $mssv     = isset($_POST['mssv']) ? sanitize_text_field(wp_unslash($_POST['mssv'])) : '';
    $lop      = isset($_POST['lop']) ? sanitize_text_field(wp_unslash($_POST['lop'])) : '';
    $ngaysinh = isset($_POST['ngaysinh']) ? sanitize_text_field(wp_unslash($_POST['ngaysinh'])) : '';
    $majors   = sm_get_student_majors();

    if (!array_key_exists($lop, $majors)) {
        $lop = '';
    }

    update_post_meta($post_id, '_mssv', $mssv);
    update_post_meta($post_id, '_lop', $lop);
    update_post_meta($post_id, '_ngaysinh', $ngaysinh);
}

add_action('save_post_student', 'sm_save_student_meta_box');
