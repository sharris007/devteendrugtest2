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
class Assigned_Toxicologist_List_Table extends WP_List_Table
{
    /**
     * [REQUIRED] You must declare constructor and give some basic params
     */
    function __construct()
    {
        global $status, $page;

        parent::__construct(array(
            'singular' => __( 'assigned-toxicologist', 'sage' ),
            'plural' => __( 'assigned-toxicologists', 'sage' ),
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
    
    function column_cb($item)
    {
        return sprintf(
            '<input type="checkbox" name="id[]" value="%s" />',
            $item['order_id']
        );
    } */
	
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
    function column_order_id($item){
        //return $item['order_id'];
	    $actions = array(
            'edit' => sprintf('<a href="post.php?post=%s&action=edit">%s</a>', $item['order_id'], __('Edit', 'sage')),
            //'delete' => sprintf('<a href="?page=%s&action=delete&id=%s">%s</a>', $_REQUEST['page'], $item->ID, __('Delete', 'sage')),
        );

        return sprintf('%s %s',
             	$item['order_id'],
            	$this->row_actions($actions)
        );
    }

		
	function column_first_name($item){
        return $item['first_name'];
    }
	
	function column_last_name($item){
        return $item['last_name'];
    }
	
	function column_email($item){
        return $item['email'];
    }
	
	function column_toxicologist_phone($item){
       return $item['toxicologist_phone'];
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
            //'cb' => '<input type="checkbox" />', //Render a checkbox instead of text
			//'ID'          => 'ID',
            'order_id' => __('Order', 'sage'),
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
            'order_id' => array('order_id', true),
            'first_name' => array('first_name', false),
            'last_name' => array('last_name', false),
			'email' => array('email', false),
        );
        return $sortable_columns;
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
        //$this->process_bulk_action();

        // will be used in pagination settings
        
        // prepare query params, as usual current page, order by and order direction
        $paged = isset($_REQUEST['paged']) ? max(0, intval($_REQUEST['paged']) - 1) : 0;
        $orderby = (isset($_REQUEST['orderby']) && in_array($_REQUEST['orderby'], array_keys($this->get_sortable_columns()))) ? $_REQUEST['orderby'] : 'ID';
        $order = (isset($_REQUEST['order']) && in_array($_REQUEST['order'], array('asc', 'desc'))) ? $_REQUEST['order'] : 'asc';

        // [REQUIRED] define $items array
        // notice that last argument is ARRAY_A, so we will retrieve array
        //$this->items = get_users( array( 'role'=>'toxicologist', 'orderby'=>$orderby, 'order'=>$order, 'offset'=>$paged ) );
		$args = array(
		   'post_type' => 'shop_order',
		   'meta_key'         => 'assigned_toxicologist',
		   'post_status' => array_keys( wc_get_order_statuses() ),
		   //'orderby'          => 'date',
		   //'order'            => 'DESC',
		   'posts_per_page' => -1,
		);
		$assigned_toxicologist_orders=get_posts($args);
		$row ='';
		$count =0;
		foreach($assigned_toxicologist_orders as $order){
			
			$order_id = $order->ID;
				$row[$count]['order_id'] = $order_id;
				
			$user_id = get_post_meta($order_id, 'assigned_toxicologist', true);
			$user_info = get_userdata($user_id);
				$row[$count]['user_id'] = $user_id;
				$row[$count]['first_name'] = get_user_meta($user_id, 'first_name',true);
				$row[$count]['last_name'] = get_user_meta($user_id, 'last_name',true);
				$row[$count]['email'] = $user_info->user_email;
				$row[$count]['toxicologist_phone'] = get_user_meta($user_id, 'toxicologist_phone',true);
				$count++;
			}
		usort( $row, array( &$this, 'usort_reorder' ) );
		$this->items = array_slice( $row, $paged, $per_page );
		$total_items = count( $row );
        // [REQUIRED] configure pagination
        $this->set_pagination_args(array(
            'total_items' => $total_items, // total items defined above
            'per_page' => $per_page, // per page constant defined at top of method
            'total_pages' => ceil($total_items / $per_page) // calculate pages count
        ));
		
		
		

		echo "<pre>";
		//print_r($row);
		echo "</pre>";
    }
function usort_reorder( $a, $b ) {
  // If no sort, default to title
  $orderby = ( ! empty( $_GET['orderby'] ) ) ? $_GET['orderby'] : 'order_id';
  // If no order, default to asc
  $order = ( ! empty($_GET['order'] ) ) ? $_GET['order'] : 'asc';
  // Determine sort order
  $result = strcmp( $a[$orderby], $b[$orderby] );
  // Send final sort direction to usort
  return ( $order === 'asc' ) ? $result : -$result;
}
}