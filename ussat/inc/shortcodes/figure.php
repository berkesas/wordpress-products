<?php

// functions.php
function ussat_figure_shortcode($atts, $content = null)
{
    // Default attributes
    $atts = shortcode_atts(
        array(
            'image' => '',
            'caption' => '',
            'alt' => '',
            'class' => '',
            'width' => '',
            'height' => ''
        ),
        $atts,
        'figure'
    );

    $width = $atts['width'] ? 'width=' . $atts['width'] : '';
    $height = $atts['height'] ? 'height=' . $atts['height'] : '';
    $alt = $atts['alt'] ? 'alt=' . $atts['alt'] : '';

    $image = $atts['image'] ? '<img class="figure-image" src="' . $atts['image'] . '" ' . $alt . ' ' . $width . ' ' . $height . '/>' : '';
    $caption = $atts['caption'] ? '<figcaption class="figure-caption">' . $atts['caption'] . '</figcaption>' : '';

    // Default Tailwind classes for card
    $classes = 'figure' . ' ' . sanitize_html_class($atts['class'], '');

    return '
    <figure class="' . esc_attr($classes) . '">
        ' . $image . $caption . '
    </figure>';
}

add_shortcode('figure', 'ussat_figure_shortcode');

