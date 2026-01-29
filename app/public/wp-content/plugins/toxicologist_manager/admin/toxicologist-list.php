<?php
 // If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

if (!class_exists('WP_List_Table')) {
    require_once(ABSPATH . 'wp-admin/includes/class-wp-list-table.php');
}

/**
 * Custom_Table_Example_List_Table class that will display our custom table
 * records in nice table
 */
class Toxicologist_List_Table extends WP_List_Table
{
    /**
     * [REQUIRED] You must declare constructor and give some basic params
     */
    function __construct()
    {
        global $status, $page;

        parent::__construct(array(
            'singular' => __( 'toxicologist', 'sage' ),
            'plural' => __( 'toxicologists', 'sage' ),
			'ajax'     => false //should this table support ajax?
        ));
    }

    /**
     * [REQUIRED] this is a default column renderer
     *
     * @param $item - row (key, value array)
     * @param $column_name - string (key)
     * @return HTML
     */
    function column_default($item, $column_name)
    {
        return $item[$column_name];
    }
	
	/**
     * [REQUIRED] this is how checkbox column renders
     *
     * @param $item - row (key, value array)
     * @return HTML
     */
    function column_cb($item)
    {
        return sprintf(
            '<input type="checkbox" name="id[]" value="%s" />',
            $item->ID
        );
    }
	
	/*function column_Id($item){
        return $item->ID;
    }*/

    /**
     * [OPTIONAL] this is example, how to render specific column
     *
     * method name must be like this: "column_[column_name]"
     *
     * @param $item - row (key, value array)
     * @return HTML
     */
    function column_username($item){
       // return $item->user_login;
	    $actions = array(
            'edit' => sprintf('<a href="?page=toxicologist-form&id=%s">%s</a>', $item->ID, __('Edit', 'sage')),
            'delete' => sprintf('<a href="?page=%s&action=delete&id=%s">%s</a>', $_REQUEST['page'], $item->ID, __('Delete', 'sage')),
        );

        return sprintf('%s %s',
             	$item->user_login,
            	$this->row_actions($actions)
        );
    }

		
	function column_first_name($item){
        return get_user_meta($item->ID,'first_name',true);
    }
	
	function column_last_name($item){
        return get_user_meta($item->ID,'last_name',true);
    }
	
	function column_email($item){
        return $item->user_email;
    }
	
	function column_toxicologist_phone($item){
       return get_user_meta($item->ID,'toxicologist_phone',true);
    }
        

    /**
     * [REQUIRED] This method return columns to display in table
     * you can skip columns that you do not want to show
     * like content, or description
     *
     * @return array
     */
    function get_columns()
    {
        $columns = array(
            'cb' => '<input type="checkbox" />', //Render a checkbox instead of text
			//'ID'          => 'ID',
            'username' => __('User Name', 'sage'),
			'first_name' => __('First Name', 'sage'),
			'last_name' => __('Last Name', 'sage'),
            'email' => __('E-Mail', 'sage'),
            'toxicologist_phone' => __('Phone', 'sage'),
        );
        return $columns;
    }

    /**
     * [OPTIONAL] This method return columns that may be used to sort table
     * all strings in array - is column names
     * notice that true on name column means that its default sort
     *
     * @return array
     */
    function get_sortable_columns()
    {
        $sortable_columns = array(
			//'ID' => array('ID', true),
            'username' => array('username', true),
            'first_name' => array('first_name', false),
            'last_name' => array('last_name', false),
			'email' => array('email', false),
        );
        return $sortable_columns;
    }

    /**
     * [OPTIONAL] Return array of bult actions if has any
     *
     * @return array
     */
    function get_bulk_actions()
    {
        $actions = array(
            'delete' => 'Delete'
        );
        return $actions;
    }

    /**
     * [OPTIONAL] This method processes bulk actions
     * it can be outside of class
     * it can not use wp_redirect coz there is output already
     * in this example we are processing delete action
     * message about successful deletion will be shown on page in next part
     */
    function process_bulk_action()
    {
        global $wpdb;

        if ('delete' === $this->current_action()) {
            $ids = isset($_REQUEST['id']) ? $_REQUEST['id'] : array();
            if (is_array($ids)) $ids = implode(',', $ids);

            if (!empty($ids)) {
                $wpdb->query("DELETE FROM {$wpdb->prefix}users WHERE ID IN($ids)");
				$wpdb->query("DELETE FROM {$wpdb->prefix}usermeta WHERE user_id IN($ids)");
            }
        }
    }

    /**
     * [REQUIRED] This is the most important method
     *
     * It will get rows from database and prepare them to be showed in table
     */
    function prepare_items($per_page = 20, $page_number = 1)
    {
        $per_page = 20; // constant, how much records will be shown per page

        $columns = $this->get_columns();
        $hidden = array();
        $sortable = $this->get_sortable_columns();

        // here we configure table headers, defined in our methods
        $this->_column_headers = array($columns, $hidden, $sortable);

        // [OPTIONAL] process bulk action if any
        $this->process_bulk_action();

        // will be used in pagination settings
        
        // prepare query params, as usual current page, order by and order direction
        $paged = isset($_REQUEST['paged']) ? max(0, intval($_REQUEST['paged']) - 1) : 0;
        $orderby = (isset($_REQUEST['orderby']) && in_array($_REQUEST['orderby'], array_keys($this->get_sortable_columns()))) ? $_REQUEST['orderby'] : 'ID';
        $order = (isset($_REQUEST['order']) && in_array($_REQUEST['order'], array('asc', 'desc'))) ? $_REQUEST['order'] : 'asc';

        // [REQUIRED] define $items array
        // notice that last argument is ARRAY_A, so we will retrieve array
        $this->items = get_users( array( 'role'=>'toxicologist', 'orderby'=>$orderby, 'order'=>$order, 'offset'=>$paged ) );
		$total_items = count( $this->items );
        // [REQUIRED] configure pagination
        $this->set_pagination_args(array(
            'total_items' => $total_items, // total items defined above
            'per_page' => $per_page, // per page constant defined at top of method
            'total_pages' => ceil($total_items / $per_page) // calculate pages count
        ));
    }
}