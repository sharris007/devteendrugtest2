<?php
/**
 * Plugin Name: Toxicologist Manager
 * Description: This plugin would allow to manage the Toxicologist.
 * Version: 1.0.0
 * Author: SBI
 * License: GPL2
 */
 
// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}
define( 'TDT_ROOT', dirname(__FILE__) );
require_once TDT_ROOT.'/email/tdt-email.php';

class Toxicologist_Manager {

	/**
	 * Plugin version.
	 *
	 * @var string
	 */
	const VERSION = '1.0.0';

	/**
	 * Instance of this class.
	 *
	 * @var object
	 */
	protected static $instance = null;

	/**
	 * Initialize the plugin.
	 */
	private function __construct() {

		$this->site_include();	
		if( is_admin() ){
			$this->admin_include();
		}
	}
	
	/**
	 * Return an instance of this class.
	 *
	 * @return object A single instance of this class.
	 */
	public static function instance() {
		// If the single instance hasn't been set, set it now.
		if ( null == self::$instance ) {
			self::$instance = new self;
		}

		return self::$instance;
	}
	
	public static function add_roles_on_plugin_activation(){
			add_role( 'toxicologist', 'Toxicologist', array( 'read' => true, 'level_0' => true ) );
																																																		
	}
	
		
	/**
	* Include file for plugin admin
	*
	@return  void
	*/
	protected function admin_include(){
		require_once TDT_ROOT.'/email/tdt-email.php';
		require_once TDT_ROOT.'/admin/toxicologist-list.php';
		require_once TDT_ROOT.'/admin/tdt-menu.php';
		require_once TDT_ROOT.'/admin/select-toxicologist.php';	
		require_once TDT_ROOT.'/admin/assigned-toxicologist-report.php';
		require_once TDT_ROOT.'/admin/toxicologist-consult-form-meta.php';
		require_once TDT_ROOT.'/admin/customer-feedback-meta.php';
		require_once TDT_ROOT.'/admin/toxicologist-feedback-meta.php';
		require_once TDT_ROOT.'/admin/custom-test-offered.php';					
	}
	
	/**
	* Include file for plugin
	*
	@return  void
	*/
	protected function site_include(){
		require_once TDT_ROOT.'/toxicologist-consult.php';
		require_once TDT_ROOT.'/customer-feedback.php';
		require_once TDT_ROOT.'/toxicologist-consult-confirmation.php';
		require_once TDT_ROOT.'/toxicologist-consult-order.php';
		require_once TDT_ROOT.'/toxicologist-feedback.php';
		//require_once TDT_ROOT.'/client-intake-endpoint.php';
		require_once TDT_ROOT.'/cron/tdt-cron.php';
		require_once TDT_ROOT.'/woocommerce/woocommerce.php';
		require_once TDT_ROOT.'/donwload-report-endpoint.php';
	}
	
	public static function format_phone_us($phone) {
	  // note: making sure we have something
	  if(!isset($phone{3})) { return ''; }
	  // note: strip out everything but numbers 
	  $phone = preg_replace("/[^0-9]/", "", $phone);
	  $length = strlen($phone);
	  switch($length) {
	  case 7:
		return preg_replace("/([0-9]{3})([0-9]{4})/", "$1-$2", $phone);
	  break;
	  case 10:
	   return preg_replace("/([0-9]{3})([0-9]{3})([0-9]{4})/", "($1) $2-$3", $phone);
	  break;
	  case 11:
	  return preg_replace("/([0-9]{1})([0-9]{3})([0-9]{3})([0-9]{4})/", "$1($2) $3-$4", $phone);
	  break;
	  default:
		return $phone;
	  break;
	  }
	}
	
}
add_action( 'plugins_loaded', array( 'Toxicologist_Manager', 'instance' ), 10 );

register_activation_hook( __FILE__, array( 'Toxicologist_Manager', 'add_roles_on_plugin_activation' ) );
