<?php

/**
 * Register custom post types here. 
 * 
 * For each post type, create a new instance of the POST_TYPE_NAME_Post_Type class.
 * The class is located in the includes/post-types/class-PLUGIN-NAME-post-types.php file.
 * The class takes two arguments:
 * - The post type name
 * - The arguments for the post type
 * 
 * The arguments are an array of key-value pairs.
 * 
 * @see https://developer.wordpress.org/reference/functions/register_post_type/ for more information on the arguments.
 * 
 * @since      1.0.0
 *
 * @package    PLUGIN-NAME
 * @subpackage PLUGIN-NAME/includes
 */


 /**
  * Example post type
  * 
  * Replace POST_TYPE_NAME with the name of the post type.
  * @since      1.0.0
  *
  * @package    PLUGIN-NAME
  * @subpackage PLUGIN-NAME/includes
  * @author     UF College of Education
  */
$post_type_name_post_type = new POST_TYPE_NAME_Post_Type('post_type_name',[
    // $args
    'labels' => [
        'name' => 'POST_TYPE_NAME',
        'singular_name' => 'POST_TYPE_NAME',
        'add_new_item' => 'Add New POST_TYPE_NAME',
        'edit_item' => 'Edit POST_TYPE_NAME',
        'new_item' => 'New POST_TYPE_NAME',
        'view_item' => 'View POST_TYPE_NAME',
        'search_items' => 'Search POST_TYPE_NAMES',
        'not_found' => 'No POST_TYPE_NAMES found',
        'not_found_in_trash' => 'No POST_TYPE_NAMES found in Trash',
    ],
    'description' => '',
    'public' => true,
    'publicly_queryable' => true,
    'show_ui' => true,
    'show_in_menu' => true,
    'capability_type' => 'post',    
    'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'custom-fields', 'author'],
    //'register_meta_box_cb' => '', // Set up callback for meta boxes to hold custom data'
]);