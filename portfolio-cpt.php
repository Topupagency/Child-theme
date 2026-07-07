<?php
/**
 * Portfolio Custom Post Type
 */
function topup_register_portfolio_cpt() {

    $labels = array(
        'name'               => 'Portfolio',
        'singular_name'      => 'Portfolio',
        'menu_name'          => 'Portfolio',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Portfolio',
        'edit_item'          => 'Edit Portfolio',
        'new_item'           => 'New Portfolio',
        'view_item'          => 'View Portfolio',
        'search_items'       => 'Search Portfolio',
        'not_found'          => 'No Portfolio Found',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-portfolio',

        'supports' => array(
            'title',
            'editor',
            'thumbnail'
        ),

        'has_archive'        => true,
        'rewrite' => array(
            'slug' => 'portfolio'
        ),

        'show_in_rest'       => true,

    );

    register_post_type(
        'portfolio',
        $args
    );

}

add_action(
    'init',
    'topup_register_portfolio_cpt'
);


/**
 * Portfolio Categories
 */

function topup_register_portfolio_categories() {

    $labels = array(
        'name'          => 'Portfolio Categories',
        'singular_name' => 'Portfolio Category',
    );

    register_taxonomy(
        'portfolio_category',

        'portfolio',

        array(

            'labels' => $labels,

            'hierarchical' => true,

            'show_ui' => true,

            'show_admin_column' => true,

            'rewrite' => array(
                'slug' => 'portfolio-category'
            ),

            'show_in_rest' => true,

        )

    );

}

add_action(
    'init',
    'topup_register_portfolio_categories'
);