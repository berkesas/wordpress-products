<?php

// functions.php
function ussat_card_shortcode($atts, $content = null)
{
    // Default attributes
    $atts = shortcode_atts(
        array(
            'title' => 'Default Title',
            'content' => $content ?: 'Default content goes here.',
            'class' => '', // extra classes from user
            'button' => '',
            'image' => '',
            'badge'=>'',
            'badge_color'=>'gray',
            'link'=>'#',
            'target'=>'_self'
        ),
        $atts,
        'card'
    );

    $image = $atts['image'] ? '<a href="'.$atts['link'].'" target="'.$atts['target'].'"><img class="radius-default" src="' . $atts['image'] . '" alt="" /></a>' : '';

    $badge = $atts['badge'] ? '<div class="mb-2"><span class="text-xs font-medium me-2 px-2.5 py-0.5 radius-default border border-'.$atts['badge_color'].'-200 bg-'.$atts['badge_color'].'-100 text-'.$atts['badge_color'].'-700 dark:bg-gray-700 dark:text-'.$atts['badge_color'].'-400">'.$atts['badge'].'</span></div>' : '';

    $button = $atts['button'] ? '<a href="'.$atts['link'].'" target="'.$atts['target'].'" class="btn-primary">
            ' . $atts['button'] . '
             <svg class="rtl:rotate-180 w-3.5 h-3.5 ms-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/>
            </svg>
        </a>' : '';

    // Default Tailwind classes for card
    $default_classes = $atts['image'] ? 'card':'card p-6';

    $body_classes = $atts['image'] ? 'flex flex-col p-5 flex-1':'flex flex-col flex-1';

    // Merge default + user classes
    $classes = $default_classes . ' ' . sanitize_html_class($atts['class'], '');


    // Return the card HTML
    return '
    <div class="' . esc_attr($classes) . '">
        ' . $image . '
        <div class="'.$body_classes.'">'.$badge.'<h3 class="card-title">' . esc_html($atts['title']) . '</h3>
        <div class="card-body">' . esc_html($atts['content']) . '</div>
        <div class="card-footer">' . $button . '</div>
    </div></div>';
}

add_shortcode('card', 'ussat_card_shortcode');

