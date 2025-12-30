<?php

function ussat_code_shortcode($atts, $content = null)
{
    $atts = shortcode_atts([
        'class' => '', // optional extra classes
    ], $atts, 'codeblock');

    if (empty($content))
        return '';

    // Wrap in a div with optional classes and escape content
    return '<div class="bg-gray-800 text-green-300 p-4 radius-default overflow-x-auto ' . esc_attr($atts['class']) . '">'
        . '<pre><code>' . $content . '</code></pre>'
        . '</div>';
}
add_shortcode('codeblock', 'ussat_code_shortcode');
