<?php


class StaticHelloWorld
{
    public function __construct()
    {
        add_shortcode('hm_hello_world', [$this, 'render']);
        add_action("wp_enqueue_scripts", [$this, "enqueue_scripts_and_styles"]);
    }

    public function render($atts, $content = null)
    {

        $atts = array_change_key_case((array) $atts, CASE_LOWER);
        $attributes = shortcode_atts([
            'type' => 'default',
        ], $atts);



        ob_start();
        ?>
        <div class="">
            <?php
            if (!empty(trim($content))) {
                ?>
                <h4 class="hm-box hm-box-<?php echo esc_attr($attributes['type']); ?>">
                    <?php echo do_shortcode(wp_kses_post($content)); ?> </h4>
                <?php
            } else {
                ?>
                <h4 class="hm-box hm-box-<?php echo esc_attr($attributes['type']); ?>">
                    <span> Hello world </span>
                    <span>
                        "<?php
                        echo esc_attr($attributes['type']); ?>"
                    </span>

                </h4>
                <?php
            }
            ?>

        </div>


        <?php return ob_get_clean();
    }


    public function enqueue_scripts_and_styles()
    {
        wp_enqueue_style('hm-shortcodes-style', HMSC_URL . 'short-codes/assets/front-end/front-end.css', [], '1.0.1', 'all');

    }

}


new StaticHelloWorld();