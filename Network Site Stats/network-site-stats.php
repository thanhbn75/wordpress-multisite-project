<?php
/*
Plugin Name: Network Site Stats
Description: Thống kê các site trong WordPress Multisite
Version: 1.0
Author: Vũ Minh Thành
Network: true
*/

// Tạo menu trong Network Admin
add_action('network_admin_menu', function () {
    add_menu_page(
        'Network Site Stats',
        'Site Stats',
        'manage_network',
        'network-site-stats',
        'nss_render_page'
    );
});

// Render trang
function nss_render_page() {
    ?>
    <div class="wrap">
        <h1>Network Site Statistics</h1>
        <table border="1" cellpadding="10">
            <tr>
                <th>ID</th>
                <th>Site Name</th>
                <th>Post Count</th>
                <th>Latest Post Date</th>
            </tr>

            <?php
            $sites = get_sites();

            foreach ($sites as $site) {
                switch_to_blog($site->blog_id);

                // Lấy số bài viết
                $post_count = wp_count_posts()->publish;

                // Lấy bài mới nhất
                $latest_post = get_posts([
                    'numberposts' => 1
                ]);

                $latest_date = !empty($latest_post) 
                    ? $latest_post[0]->post_date 
                    : 'No posts';

                ?>
                <tr>
                    <td><?php echo $site->blog_id; ?></td>
                    <td><?php echo get_bloginfo('name'); ?></td>
                    <td><?php echo $post_count; ?></td>
                    <td><?php echo $latest_date; ?></td>
                </tr>
                <?php

                restore_current_blog();
            }
            ?>
        </table>
    </div>
    <?php
}