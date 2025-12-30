<?php

// functions.php
function ussat_carousel_shortcode($atts)
{
    // Default attributes
    $atts = shortcode_atts(
        array(
            'slides' => '',
            'mode' => 'slide',
            'duration' => '700'
        ),
        $atts,
        'carousel'
    );

    if (empty($atts['slides']))
        return '';

    // Convert string to array
    $slides_list = array_map('trim', explode(',', $atts['slides']));
    if (empty($slides_list))
        return '';

    $slides = '';
    $indicators = '';

    foreach ($slides_list as $index => $slide) {
        $item_number = $index + 1;
        $slides .= '<!-- Item ' . $item_number . ' -->' . PHP_EOL;
        $slides .= '<div class="hidden duration-' . $atts['duration'] . ' ease-in-out" data-carousel-item>' . PHP_EOL;
        $slides .= '    <img src="' . esc_url($slide) . '" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="Slide ' . $item_number . '">' . PHP_EOL;
        $slides .= '</div>' . PHP_EOL;
        $indicators .= '<button type="button" class="w-3 h-3 rounded-full" aria-current="true" aria-label="Slide ' . $item_number . '" data-carousel-slide-to="0"></button>';
    }


    // Return the card HTML
    return '
    <div id="default-carousel" class="relative w-full" data-carousel="' . $atts['mode'] . '">
    <!-- Carousel wrapper -->
    <div class="relative h-56 overflow-hidden radius-default md:h-96">
        ' . $slides . '
    </div>
    <!-- Slider indicators -->
    <div class="absolute z-30 flex -translate-x-1/2 bottom-5 left-1/2 space-x-3 rtl:space-x-reverse">
        ' . $indicators . '
    </div>
    <!-- Slider controls -->
    <button type="button" class="absolute top-0 start-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none" data-carousel-prev>
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 dark:bg-gray-800/30 group-hover:bg-white/50 dark:group-hover:bg-gray-800/60 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 group-focus:outline-none">
            <svg class="w-4 h-4 text-white dark:text-gray-800 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 1 1 5l4 4"/>
            </svg>
            <span class="sr-only">Previous</span>
        </span>
    </button>
    <button type="button" class="absolute top-0 end-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none" data-carousel-next>
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 dark:bg-gray-800/30 group-hover:bg-white/50 dark:group-hover:bg-gray-800/60 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 group-focus:outline-none">
            <svg class="w-4 h-4 text-white dark:text-gray-800 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
            </svg>
            <span class="sr-only">Next</span>
        </span>
    </button>
</div>
';
}

add_shortcode('carousel', 'ussat_carousel_shortcode');

