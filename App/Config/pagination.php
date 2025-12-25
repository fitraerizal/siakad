<?php
/**
 * Pagination Configuration
 */

return [
    // Items per page
    'per_page' => 10,
    
    // Default per page options
    'per_page_options' => [10, 25, 50, 100],
    
    // Query string parameter name
    'page_param' => 'page',
    'per_page_param' => 'per_page',
    
    // Pagination template
    'template' => 'default', // default, bootstrap, custom
    
    // Show first/last links
    'show_first_last' => true,
    
    // Show previous/next links
    'show_prev_next' => true,
    
    // Number of links to show before and after current page
    'num_links' => 2,
    
    // Text labels
    'first_text' => '&laquo; First',
    'last_text' => 'Last &raquo;',
    'prev_text' => '&lsaquo; Prev',
    'next_text' => 'Next &rsaquo;',
];

