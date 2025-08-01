<?php


class StaticHelloWorld
{
    public function __construct()
    {
        add_shortcode('hm_hello_world', [$this, 'render']);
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
                <h4> <?php echo wp_kses_post($content); ?> </h4>
                <?php
            } else {
                ?>
                <h4 style="color:red;">Hello world</h4>
                <?php
            }
            ?>

        </div>


        <?php return ob_get_clean();
    }
}


new StaticHelloWorld();