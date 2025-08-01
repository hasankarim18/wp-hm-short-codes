<?php

class HMSC_AMIN_PAGE
{
    public function __construct()
    {
        add_action('admin_menu', [$this, 'add_admin_page']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_scripts']);


    }

    public function add_admin_page()
    {
        add_menu_page(
            'HM Short Codes',
            'HM Short Codes',
            'manage_options',
            'hm-short',
            [$this, 'render_admin_page'],
            'dashicons-admin-settings',
            100

        );
    }

    public function enqueue_admin_scripts()
    {
        wp_enqueue_style(
            'hm-admin-style',
            HMSC_PATH . 'short-codes/assets/admin-styles.css',
            [],
            '1.0',
            'all'
        );
        wp_enqueue_script(
            'hm-admin-script',
            HMSC_PATH . 'short-codes/assets/admin.js',
            [],
            '',
        );
    }

    public function render_admin_page()
    {
        ob_start();
        ?>

        <div class="wrap">
            <div class="shortcode_wrap">
                <h2>HM Short Codes</h2>
                <div class="hm-sc-table_wrap">
                    <table class="hm-sc-table">
                        <thead>
                            <tr>
                                <th>Shortcode</th>
                                <th>Purpose</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $shortcodes = [
                                ['[hm_hello_world type="default" /]', 'Avail able types are "default" "info", "danger", "success", "warning"'],
                                ['[hm_hello_world type="default"] Your content here [/hm_hello_world]', 'DAvail able types are "default" "info", "danger", "success", "warning"'],
                            ];

                            foreach ($shortcodes as $sc) {
                                echo '<tr>';
                                echo '<td><code>' . esc_html($sc[0]) . '</code></td>';
                                echo '<td>' . esc_html($sc[1]) . '</td>';
                                echo '<td><button class="hm-copy-btn" data-copy="' . esc_attr($sc[0]) . '">Copy</button></td>';
                                echo '</tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>



            <div></div>
        </div>

        <?php echo ob_get_clean();

    }


}



new HMSC_AMIN_PAGE();