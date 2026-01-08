<?php
/*
Plugin Name: Student Notice Board
Description: Simple plugin to add and display student notices.
Version: 1.0
Author: Sai Madhu Samyuktha
*/

if (!defined('ABSPATH')) exit;

function snb_add_menu() {
    add_menu_page(
        'Student Notices',
        'Student Notices',
        'manage_options',
        'student-notices',
        'snb_admin_page'
    );
}
add_action('admin_menu', 'snb_add_menu');

function snb_admin_page() {
    if (isset($_POST['snb_notice'])) {
        update_option('snb_notice', sanitize_textarea_field($_POST['snb_notice']));
        echo "<p><strong>Notice saved!</strong></p>";
    }

    $notice = get_option('snb_notice', '');
    ?>
    <div class="wrap">
        <h2>Student Notice Board</h2>
        <form method="post">
            <textarea name="snb_notice" rows="6" cols="50"><?php echo esc_textarea($notice); ?></textarea><br><br>
            <input type="submit" value="Save Notice" class="button button-primary">
        </form>
    </div>
    <?php
}

function snb_notice_shortcode() {
    $notice = get_option('snb_notice', '');
    return "<div class='snb-notice'>$notice</div>";
}
add_shortcode('student_notice', 'snb_notice_shortcode');

function snb_styles() {
    echo "<style>
        .snb-notice {
            padding: 15px;
            background: #f0f8ff;
            border-left: 5px solid #0073aa;
            margin: 20px 0;
        }
    </style>";
}
add_action('wp_head', 'snb_styles');
