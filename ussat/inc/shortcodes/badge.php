<?php

// functions.php
function ussat_badge_shortcode($atts, $content = null)
{
    // Default attributes
    $atts = shortcode_atts(
        array(
            'content' => $content ?: 'Default content goes here.',
            'class' => '', // extra classes from user
            'color' => '',
            'icon' => ''
        ),
        $atts,
        'badge'
    );

    // Return the card HTML
    return '<span class="bg-'.$atts['color'].'-100 text-'.$atts['color'].'-800 text-xs font-medium me-2 px-2.5 py-0.5 radius-default dark:bg-gray-700 dark:text-'.$atts['color'].'-400 border border-'.$atts['color'].'-400">'.$atts['content'].'</span>';
}

add_shortcode('badge', 'ussat_badge_shortcode');

