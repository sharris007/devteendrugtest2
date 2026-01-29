<?php //Request Toxicologist Consult form page on my account page

class My_Custom_My_Account_Download_Report_Endpoint {

	/**
	 * Custom endpoint name.
	 *
	 * @var string
	 */
	public static $endpoint = 'download-report';

	/**
	 * Plugin actions.
	 */
	public function __construct() {
		// Actions used to insert a new endpoint in the WordPress.
		add_action( 'init', array( $this, 'add_endpoints' ) );
		add_filter( 'query_vars', array( $this, 'add_query_vars' ), 0 );

		// Change the My Accout page title.
		add_filter( 'the_title', array( $this, 'endpoint_title' ) );

		add_action( 'template_redirect', array( $this, 'endpoint_content' ) );
		
	}
	

	/**
	 * Register new endpoint to use inside My Account page.
	 *
	 * @see https://developer.wordpress.org/reference/functions/add_rewrite_endpoint/
	 */
	public function add_endpoints() {
		add_rewrite_endpoint( self::$endpoint, EP_ROOT | EP_PAGES );
	}

	/**
	 * Add new query var.
	 *
	 * @param array $vars
	 * @return array
	 */
	public function add_query_vars( $vars ) {
		$vars[] = self::$endpoint;

		return $vars;
	}

	/**
	 * Set endpoint title.
	 *
	 * @param string $title
	 * @return string
	 */
	public function endpoint_title( $title ) {
		global $wp_query;

		$is_endpoint = isset( $wp_query->query_vars[ self::$endpoint ] );

		if ( $is_endpoint && ! is_admin() && is_main_query() && in_the_loop() && is_account_page() ) {
			// New page title.
			$title = __( 'Download Report', 'woocommerce' );

			remove_filter( 'the_title', array( $this, 'endpoint_title' ) );
		}

		return $title;
	}

	/**
	 * Endpoint HTML content.
	 */
	public function endpoint_content() {

		global $wp_query;
       	
       	
        if ( array_key_exists( self::$endpoint, $wp_query->query_vars ) && is_user_logged_in() ) {

        	$user = wp_get_current_user();


        	$post_id = get_query_var(self::$endpoint);
            $url = get_post_meta($post_id, '_drug_test_report', true);
            $filename = basename($url);

            //send notification 
			$mailer = new WC_Emails();

			$name = $user->user_login;
			//$to = $user->user_email;
			$subject = 'TDT Update - Report Downloaded'; 
			$innerSubject = 'Report Downloaded for Order # '.$post_id;
			$message = "Dear $name <br/>";
			$message .="<p>This confirms that you have downloaded the $filename.</p>";
			$message .= "<p>If you have questions pertaining to the report, please select the below link to schedule a telephone consultation with the toxicologist.</p>";
			
			$message .='<table width="100%" border="0" cellspacing="0" cellpadding="0">
						  <tr>
						    <td>
						      <div>
						        <!--[if mso]>
						          <v:roundrect xmlns:v="urn:schemas-microsoft-com:vml" xmlns:w="urn:schemas-microsoft-com:office:word" href="'.get_permalink( get_option('woocommerce_myaccount_page_id')).'toxicologist-consult/?order_id='.$post_id.'" style="height:36px;v-text-anchor:middle;width:250px;" arcsize="5%" strokecolor="#e80707" fillcolor="#e80707">
						            <w:anchorlock/>
						            <center style="color:#ffffff;font-family:Helvetica, Arial,sans-serif;font-size:16px;">Request Toxicologist Consult &raquo;</center>
						          </v:roundrect>
						        <![endif]-->
						        <a href="'.get_permalink( get_option('woocommerce_myaccount_page_id')).'toxicologist-consult/?order_id='.$post_id.'" style="background-color:#e80707;border:1px solid #e80707;border-radius:3px;color:#ffffff;display:inline-block;font-family:sans-serif;font-size:16px;line-height:44px;text-align:center;text-decoration:none;width:250px;-webkit-text-size-adjust:none;mso-hide:all;">Request Toxicologist Consult &raquo;</a>
						      </div>
						    </td>
						  </tr>						  
						</table>';
			$message .= '<p>To find treatment locations near you, click the button below and enter your address in the box above the map.</p>';
			$message .='<table width="100%" border="0" cellspacing="0" cellpadding="0">
						<tr>
						    <td>
						      <div>
						        <!--[if mso]>
						          <v:roundrect xmlns:v="urn:schemas-microsoft-com:vml" xmlns:w="urn:schemas-microsoft-com:office:word" href="https://findtreatment.samhsa.gov/locator" style="height:36px;v-text-anchor:middle;width:250px;" arcsize="5%" strokecolor="#e80707" fillcolor="#e80707">
						            <w:anchorlock/>
						            <center style="color:#ffffff;font-family:Helvetica, Arial,sans-serif;font-size:16px;">Find Treatment Location &raquo;</center>
						          </v:roundrect>
						        <![endif]-->
						        <a href="https://findtreatment.samhsa.gov/locator" style="background-color:#e80707;border:1px solid #e80707;border-radius:3px;color:#ffffff;display:inline-block;font-family:sans-serif;font-size:16px;line-height:44px;text-align:center;text-decoration:none;width:250px;-webkit-text-size-adjust:none;mso-hide:all;">Find Treatment Location &raquo;</a>
						      </div>
						    </td>
						  </tr>
					</table>';
			$message .='<p>We hope you find the list of treatment facilities helpful. The facilities listed are for informational purposes only and are not affiliated with nor recommended by <strong><span style="color: #000000;">TEEN</span><span style="color: #c60001;">DRUG</span><span style="color: #000000;">TEST</span></strong></p>';
			$message .="Thank you for using TEENDRUGTEST.<br>";
			$message .="Should you have further questions, please feel free to contact us."; 

			$mailer->send( $user->user_email, $subject, $mailer->wrap_message($innerSubject, $message ) );

			//send email to admin
			$admin = get_option('admin_email');
			$message = '<p>The following customer has downloaded Test Report</p>'. $message;
			$mailer->send( $admin, $subject, $mailer->wrap_message($innerSubject, $message ));

			add_post_meta($post_id, '_tdt_report_download_time', time().':'.$user->ID);
            
            if($url){
				$content = file_get_contents($url);
				header('Content-Transfer-Encoding: binary');  
				header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
				header('Accept-Ranges: bytes');  
				header('Content-Length: ' . strlen( $content ));  
				header('Content-Encoding: none');
				header('Content-Type: application/pdf');  
				header('Content-Disposition: attachment; filename=' . $filename);  
				header('Cache-Control: public, must-revalidate, max-age=0');
				header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');
				echo $content;
			}

			
            exit;
        }

	}

	/**
	 * Plugin install action.
	 * Flush rewrite rules to make our custom endpoint available.
	 */
	public static function install() {
		flush_rewrite_rules();
	}
}

new My_Custom_My_Account_Download_Report_Endpoint();

// Flush rewrite rules on plugin activation.
register_activation_hook( __FILE__, array( 'My_Custom_My_Account_Download_Report_Endpoint', 'install' ) );