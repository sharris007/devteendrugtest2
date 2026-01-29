<?php
/*
    Plugin Name: TDT User Reviews
    Plugin URI: https://www.teendrugtest.net/
    Description: User Reviews on TDT Platform
    Author: TDT
    Author URI: https://www.teendrugtest.net/
    Version: 1.0.0
*/


// it inserts the entry in the admin menu
add_action('admin_menu', 'tdt_user_reviews_create_menu_entry');

// creating the menu entries
function tdt_user_reviews_create_menu_entry() {
	// adding the main manu entry
	add_menu_page('Toxicologist Feedback', 'Toxicologist Feedback', 'edit_posts', 'client-tdt-user-reviews', 'tdt_user_reviews_show_main_page', 'dashicons-universal-access-alt');
	// adding the sub menu entry
	add_submenu_page( 'client-tdt-user-reviews', 'Client Feedback', 'Client Feedback', 'edit_posts', 'tox-tdt-user-reviews', 'tdt_user_reviews_add_another_page' );
}

// function triggered in add_menu_page
function tdt_user_reviews_show_main_page() {
	include('main-page-tdt-user-reviews.php');
}

// function triggered in add_submenu_page
function tdt_user_reviews_add_another_page() {
	include('another-page-tdt-user-reviews.php');
}
