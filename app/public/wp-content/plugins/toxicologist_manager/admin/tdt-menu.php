<?php
// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

class Toxicologist_Menu{
	
	function __construct() { 
	
		add_action( 'admin_menu', array( $this, 'toxicologist_admin_menu' ) );
		
	}
	

	function toxicologist_admin_menu(){
			add_menu_page( 'Toxicologist Manager', 'Toxicologist', 'manage_options', 'toxicologist', array( $this, 'show_toxicologist_list' ) );
			add_submenu_page('toxicologist','Add Toxicologist User', 'Add Users', 'manage_options', 'toxicologist-form', array( $this, 'add_new_toxicologist' ));
			add_submenu_page('toxicologist','Toxicologist Report', 'Toxicologist Report', 'manage_options', 'toxicologist-report', array( $this, 'show_assigned_toxicologist_list' ));
	}
	
	function show_toxicologist_list(){
		$table = new Toxicologist_List_Table();
		$table->prepare_items();
	
		$message = '';
		   // if ('delete' === $table->current_action()) {
			  //  $message = '<div class="updated below-h2" id="message"><p>' . sprintf(__('Items deleted: %d', 'custom_table_example'), count($_REQUEST['id'])) . '</p></div>';
		   // }
		?>
        <div class="wrap">
            <h2>
                <?php _e('Toxicologists', 'sage')?> 
                <a class="add-new-h2" href="<?php echo get_admin_url(get_current_blog_id(), 'admin.php?page=toxicologist-form');?>">
                    <?php _e('Add new', 'sage')?>
                </a>
            </h2>
            <?php echo $message; ?>
        
            <form id="toxicologist-table" method="GET">
                <input type="hidden" name="page" value="<?php echo $_REQUEST['page'] ?>"/>
                <?php
                $table->search_box('Search', 'app_rep_srch');
                $table->display(); 
				?>
            </form>
        
        </div>
		<?php
	}
	
	function add_new_toxicologist(){
		
		$message = '';
		$notice = '';
	
		// this is default $item which will be used for new records
		$default = array(
			'id' => 0,
			'first_name' => '',		
			'last_name'=>'',
			'email' => '',
			'password'=>wp_generate_password(),
			'toxicologist_phone'=>'',
			'toxicologist_phone_ext'=>'',
			'toxicologist_phone_pin'=>'',
			'toxicologist_phone_password'=>''
		);

		// here we are verifying does this request is post back and have correct nonce
		if ( isset($_REQUEST['nonce']) && wp_verify_nonce($_REQUEST['nonce'], basename(__FILE__))) {
			// combine our default item with request params
			$item = shortcode_atts($default, $_REQUEST);
						
			// validate data, and if all ok save item to database
			// if id is zero insert otherwise update
			$item_valid = $this->vaidate_toxicologist($item);
			if ($item_valid === true) {
				if ($item['id'] == 0) {
					
					$user_login = explode( '@', $item['email'] );
					$user_name = $user_login[0];	
					
					$sanitized_user_login = sanitize_user($user_name);
					$count = 1;
					while(username_exists($sanitized_user_login)) {
						$sanitized_user_login = $sanitized_user_login.$count;
						$count++;
					}				
					$result = wp_insert_user( array( 
								'user_login'=> $sanitized_user_login, 
								'user_email'=>$item['email'], 
								'user_pass'=>$item['password'], 
								'role'=>'toxicologist' ));				
					$item['ID'] = $result;
					update_user_meta( $item['ID'], 'first_name', $item['first_name']);
					update_user_meta( $item['ID'], 'last_name', $item['last_name'] );
					update_user_meta( $item['ID'], 'toxicologist_phone', $item['toxicologist_phone']);
					update_user_meta( $item['ID'], 'toxicologist_phone_extension', $item['toxicologist_phone_ext'] );
					update_user_meta( $item['ID'], 'toxicologist_phone_pin', $item['toxicologist_phone_pin'] );
					update_user_meta( $item['ID'], 'toxicologist_phone_password', $item['toxicologist_phone_password'] );
					if ($result) {
						wp_new_tox_notification( $item['ID']);
						
						$message = __('Toxicologist successfully saved', 'sage');
					} else {
						$notice = __('There was an error while saving Toxicologist', 'sage');
					}
				} else {
					$result = wp_update_user(array( 
										'ID'=>$item['id'], 										
										'user_email'=>$item['email'] ));
					update_user_meta( $item['id'], 'first_name', $item['first_name']);
					update_user_meta( $item['id'], 'last_name', $item['last_name'] );
					update_user_meta( $item['id'], 'toxicologist_phone', $item['toxicologist_phone']);
					update_user_meta( $item['id'], 'toxicologist_phone_extension', $item['toxicologist_phone_ext'] );
					update_user_meta( $item['id'], 'toxicologist_phone_pin', $item['toxicologist_phone_pin'] );
					update_user_meta( $item['id'], 'toxicologist_phone_password', $item['toxicologist_phone_password'] );
					if ($result) {
						$message = __('Toxicologist was successfully updated', 'sage');
					} else {
						$notice = __('There was an error while updating Toxicologist record', 'sage');
					}
				}
			} else {
				// if $item_valid not true it contains error message(s)
				$notice = $item_valid;
			}
		}
		else {
			// if this is not post back we load item to edit or give new one to create
			$item = $default;
			if (isset($_REQUEST['id'])) {
				$result = get_user_by( 'ID', $_REQUEST['id']); 
				 $item = array(
					'id' => $result->ID,
					'first_name' => $result->first_name,		
					'last_name'=>$result->last_name,
					'email' => $result->user_email,
					'toxicologist_phone'=>$result->toxicologist_phone,
					'toxicologist_phone_ext'=>$result->toxicologist_phone_extension,
					'toxicologist_phone_pin'=>$result->toxicologist_phone_pin,
					'toxicologist_phone_password'=>$result->toxicologist_phone_password
				);
				//$item = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}users WHERE id = %d", $_REQUEST['id']), ARRAY_A);
				if (!$item) {
					$item = $default;
					$notice = __('Item not found', 'sage');
				}
			}
		}
		
		add_meta_box('toxicologist_form_meta_box', 'Toxicologist data', array( $this, 'display_toxicologist_form' ), 'toxicologist-form', 'normal', 'default');
		?>
		<div class="wrap">
            <h2>
                <?php _e('Toxicologist', 'toxicologist')?> 
                <a class="add-new-h2" href="<?php echo get_admin_url(get_current_blog_id(), 'admin.php?page=toxicologist');?>">
				<?php _e('&#x2190; back to list', 'sage')?>
                </a>
            </h2>

			<?php if (!empty($notice)): ?>
            	<div id="notice" class="error"><p><?php echo $notice ?></p></div>
            <?php endif;?>
            <?php if (!empty($message)): ?>
            	<div id="message" class="updated"><p><?php echo $message ?></p></div>
            <?php endif;?>

            <form id="form" method="POST">
                <input type="hidden" name="nonce" value="<?php echo wp_create_nonce(basename(__FILE__))?>"/>
                <?php /* NOTICE: here we storing id to determine will be item added or updated */ ?>
                <input type="hidden" name="id" value="<?php echo $item['id']; ?>"/>
        
                <div class="metabox-holder" id="poststuff">
                    <div id="post-body">
                        <div id="post-body-content">
                            <?php /* And here we call our custom meta box */ ?>
                            <?php do_meta_boxes('toxicologist-form', 'normal', $item); ?>
                            <input type="submit" value="<?php _e('Save', 'sage')?>" id="submit" class="button-primary" name="submit">
                        </div>
                    </div>
                </div>
            </form>
	</div>
    <?php
	}
	
	function display_toxicologist_form( $item ){
		?>
		<table cellspacing="2" cellpadding="5" style="width: 100%;" class="form-table">
			<tbody>
			<tr class="form-field">
				<th valign="top" scope="row">
					<label for="first_name"><?php _e('First Name', 'sage')?></label>
				</th>
				<td>
					<input id="first_name" name="first_name" type="text" style="width: 95%" value="<?php echo esc_attr($item['first_name'])?>"
						   size="50" class="code" placeholder="<?php _e('Your first name', 'sage')?>" required>
				</td>
			</tr>
			<tr class="form-field">
				<th valign="top" scope="row">
					<label for="name"><?php _e('Last Name', 'sage')?></label>
				</th>
				<td>
					<input id="last_name" name="last_name" type="text" style="width: 95%" value="<?php echo esc_attr($item['last_name'])?>"
						   size="50" class="code" placeholder="<?php _e('Your last name', 'sage')?>" required>
				</td>
			</tr>
			
			<tr class="form-field">
				<th valign="top" scope="row">
					<label for="email"><?php _e('E-Mail', 'sage')?></label>
				</th>
				<td>
					<input id="email" name="email" type="email" style="width: 95%" value="<?php echo esc_attr($item['email'])?>"
						   size="50" class="code" placeholder="<?php _e('Your E-Mail', 'sage')?>" required>
				</td>
			</tr>
			<tr class="form-field">
				<th valign="top" scope="row">
					<label for="name"><?php _e('Phone Number', 'sage')?></label>
				</th>
				<td>
					<input id="toxicologist_phone" name="toxicologist_phone" type="text" style="width: 95%" value="<?php echo esc_attr($item['toxicologist_phone'])?>"
						   size="50" class="code" placeholder="<?php _e('Your phone number', 'sage')?>" required>
				</td>
			</tr>
			<tr class="form-field">
				<th valign="top" scope="row">
					<label for="name"><?php _e('TDT Phone extension', 'sage')?></label>
				</th>
				<td>
					<input id="toxicologist_phone_ext" name="toxicologist_phone_ext" type="text" style="width: 95%" value="<?php echo esc_attr($item['toxicologist_phone_ext'])?>"
						   size="50" class="code" placeholder="<?php _e('Your TDT phone extension', 'sage')?>" required>
				</td>
			</tr>
			<tr class="form-field">
				<th valign="top" scope="row">
					<label for="name"><?php _e('TDT Phone PIN #', 'sage')?></label>
				</th>
				<td>
					<input id="toxicologist_phone_pin" name="toxicologist_phone_pin" type="text" style="width: 95%" value="<?php echo esc_attr($item['toxicologist_phone_pin'])?>"
						   size="50" class="code" placeholder="<?php _e('Your TDT pin', 'sage')?>" required>
				</td>
			</tr>
			<tr class="form-field">
				<th valign="top" scope="row">
					<label for="name"><?php _e('TDT Phone Password', 'sage')?></label>
				</th>
				<td>
					<input id="toxicologist_phone_password" name="toxicologist_phone_password" type="text" style="width: 95%" value="<?php echo esc_attr($item['toxicologist_phone_password'])?>"
						   size="50" class="code" placeholder="<?php _e('Your TDT phone password', 'sage')?>" required>
				</td>
			</tr>
			</tbody>
		</table>
		<?php	
	}

	function vaidate_toxicologist($item){
		$messages = array();
	
		if (empty($item['first_name'])) $messages[] = __('First Name is required', 'sage');
		if (empty($item['last_name'])) $messages[] = __('Last Name is required', 'sage');
		if (empty($item['email'])) $messages[] = __('E-Mail is required', 'sage');
		if (empty($item['toxicologist_phone'])) $messages[] = __('Phone Number is required', 'sage');
		if (empty($item['toxicologist_phone_ext'])) $messages[] = __('TDT Phone extension is required', 'sage');
		if (empty($item['toxicologist_phone_pin'])) $messages[] = __('TDT Phone PIN # is required', 'sage');
		if (empty($item['toxicologist_phone_password'])) $messages[] = __('TDT Phone Password is required', 'sage');
		
		if (!empty($item['email']) && !is_email($item['email'])) $messages[] = __('E-Mail is in wrong format', 'sage');
		$result = get_user_by( 'ID', $item['id'] );
		
		if( $item['email'] != $result->user_email ){
			if(email_exists($item['email'])) $messages[] = 'This email is already registered.<br>';
		}
		if (empty($messages)) return true;
		return implode('<br />', $messages);
	}
	
	function show_assigned_toxicologist_list(){
		$table = new Assigned_Toxicologist_List_Table();
		$table->prepare_items();
	
		$message = '';
		   // if ('delete' === $table->current_action()) {
			  //  $message = '<div class="updated below-h2" id="message"><p>' . sprintf(__('Items deleted: %d', 'custom_table_example'), count($_REQUEST['id'])) . '</p></div>';
		   // }
		?>
        <div class="wrap">
            <h2>
                <?php _e('Assigned Toxicologists', 'sage')?> 
            </h2>
            <?php echo $message; ?>
        
            <form id="assigned-toxicologist-table" method="GET">
                <input type="hidden" name="page" value="<?php echo $_REQUEST['page'] ?>"/>
                <?php
                $table->search_box('Search', 'app_rep_srch');
                $table->display(); 
				?>
            </form>
        
        </div>
		<?php
	}
		
}
new Toxicologist_Menu();