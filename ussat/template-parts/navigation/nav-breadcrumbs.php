<?php
/**
 * Custom Primary Navigation
 */

function my_hierarchical_breadcrumb() {
    // Start breadcrumb
    echo '<nav class="flex" aria-label="Breadcrumb">';
    echo '<ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">';
    echo '<li class="inline-flex items-center"><a href="' . home_url() . '" class="btn-link">Home</a></li>';

    if (is_front_page()) {
        // Nothing else
        echo '</ol></nav>';
        return;
    }

    // Separator
    $separator = ' <svg class="rtl:rotate-180 w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
        </svg> ';

    if (is_page()) {
        // For hierarchical pages
        global $post;
        if ($post->post_parent) {
            $ancestors = array_reverse(get_post_ancestors($post->ID));
            foreach ($ancestors as $ancestor_id) {
                echo $separator . '<div class="flex items-center"><li><a href="' . get_permalink($ancestor_id) . '" class="btn-link">' . get_the_title($ancestor_id) . '</a></div></li>';
            }
        }
        echo $separator . '<span class="font-semibold">' . get_the_title() . '</span>';
    } elseif (is_single()) {
        // For posts
        $categories = get_the_category();
        if ($categories) {
            $category = $categories[0]; // Main category
            $ancestors = get_ancestors($category->term_id, 'category');
            $ancestors = array_reverse($ancestors);
            foreach ($ancestors as $ancestor_id) {
                $ancestor = get_category($ancestor_id);
                echo $separator . '<a href="' . get_category_link($ancestor->term_id) . '" class="hover:underline">' . $ancestor->name . '</a>';
            }
            echo $separator . '<a href="' . get_category_link($category->term_id) . '" class="hover:underline">' . $category->name . '</a>';
        }
        echo $separator . '<span class="font-semibold">' . get_the_title() . '</span>';
    } elseif (is_category()) {
        // Category archive
        $category = get_queried_object();
        if ($category->parent) {
            $ancestors = array_reverse(get_ancestors($category->term_id, 'category'));
            foreach ($ancestors as $ancestor_id) {
                $ancestor = get_category($ancestor_id);
                echo $separator . '<a href="' . get_category_link($ancestor->term_id) . '" class="hover:underline">' . $ancestor->name . '</a>';
            }
        }
        echo $separator . '<span class="font-semibold">' . $category->name . '</span>';
    } elseif (is_tag()) {
        echo $separator . '<span class="font-semibold">Tag: ' . single_tag_title('', false) . '</span>';
    } elseif (is_author()) {
        echo $separator . '<span class="font-semibold">Author: ' . get_the_author() . '</span>';
    } elseif (is_search()) {
        echo $separator . '<span class="font-semibold">Search results for: ' . get_search_query() . '</span>';
    } elseif (is_archive()) {
        echo $separator . '<span class="font-semibold">';
        the_archive_title();
        echo '</span>';
    }

    echo '</ol></nav>';
}

my_hierarchical_breadcrumb();
?>