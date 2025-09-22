<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Checkout extends CI_Controller {
  
	public function __construct() {
		parent::__construct();        
		$this->load->library('form_validation');
		$this->load->model(ADMIN_URL.'/common_model');  
		$this->load->model('/restaurant_model');      
		$this->load->model('/cart_model');         
		$this->load->model('/home_model');         
		$this->load->model('/checkout_model'); 
		/*$this->load->library('facebook');
		// Load google oauth library
        $this->load->library('google');*/
		if (empty($this->session->userdata('language_slug'))) {
			$data['lang'] = $this->common_model->getdefaultlang();
			$this->session->set_userdata('language_directory',$data['lang']->language_directory);
			$this->config->set_item('language', $data['lang']->language_directory);
			$this->session->set_userdata('language_slug',$data['lang']->language_slug);
  		}   
	}
	// index chechout page
	public function index()
	{
		/*checking if user has sign up from checkout page and unset session variable after redirect to checkout page.*/
		if($this->session->userdata('sign_up_from_checkout_page') && $this->session->userdata('sign_up_from_checkout_page') == 1){
			$this->session->unset_userdata('sign_up_from_checkout_page');
		}
		$this->session->set_userdata('is_guest_checkout',0);
		$data['current_page'] = 'Checkout';
		$data['page_title'] = $this->lang->line('title_checkout'). ' | ' . $this->lang->line('site_title');
		$cart_details = get_cookie('cart_details');
		$cart_restaurant = get_cookie('cart_restaurant');
		$data['restaurant_name'] = $this->common_model->getResNametoDisplay($cart_restaurant);
		$data['restaurant_order_mode'] = $this->common_model->get_restaurant_order_mode($cart_restaurant);
		$data['cart_details'] = $this->getCartItems($cart_details,$cart_restaurant);
		$default_currency = get_default_system_currency();
		if(!empty($default_currency)){
			$data['currency_symbol'] = $default_currency;
		}else{
			$data['currency_symbol'] = $this->common_model->getRestaurantCurrencySymbol($cart_restaurant);
		}

		//menu suggestion :: start
		$cart_items_array = array();
		foreach ($data['cart_details']['cart_items'] as $cartkey => $cartvalue) {
			array_push($cart_items_array, $cartvalue['menu_content_id']);
		} 
		$data['menu_item_suggestion'] = $this->checkout_model->getMenuSuggestionItems($cart_restaurant,$this->session->userdata('language_slug'),$cart_items_array);
		//menu suggestion :: end
		/*$this->db->select('OptionValue');
        $currency_id = $this->db->get_where('system_option',array('OptionSlug'=>'currency'))->first_row();
        $data['currency'] = $this->common_model->getCurrencySymbol($currency_id->OptionValue);*/
        //payment method :: start
        $data['paymentmethods'] = $this->checkout_model->getPaymentMethodSuggestion($cart_restaurant,$this->session->userdata('language_slug'));
		$lang_slug = $this->session->userdata('language_slug');
		foreach ($data['paymentmethods'] as $key => $value)
        {
			if($lang_slug == 'en'){
				$value->payment_name = $value->display_name_en;
			}
			if($lang_slug == 'fr'){
				$value->payment_name = $value->display_name_fr;
			}
			if($lang_slug == 'ar'){
				$value->payment_name = $value->display_name_ar;
			}
        }
        //payment method :: end
		//get System Option Data
        /*$this->db->select('OptionValue');
        $currency_id = $this->db->get_where('system_option',array('OptionSlug'=>'currency'))->first_row();
        $data['currency_symbol'] = $this->common_model->getCurrencySymbol($currency_id->OptionValue);*/
		//$data['currency_symbol'] = $this->common_model->getRestaurantCurrencySymbol($cart_restaurant);
		/*sales tax changes start*/
		$data['sales_tax'] = $this->checkout_model->getRestaurantTax($cart_restaurant);
		/*sales tax changes end*/
		$this->session->set_userdata('previous_url', current_url());
		if($this->input->post('submit_login_page') == "Login"){
			if($this->input->post('login_with')=="phone_number") {
				$this->form_validation->set_rules('login_phone_number', $this->lang->line('phone_number'), 'trim|required'); 
			}
			if($this->input->post('login_with')=="email") {
				$this->form_validation->set_rules('email_inp', $this->lang->line('email'), 'trim|required'); 
			}
	        $this->form_validation->set_rules('login_password', $this->lang->line('password'), 'trim|required');
	        if ($this->form_validation->run())
	        {  
	            $enc_pass = md5(SALT.trim($this->input->post('login_password')));
	            if($this->input->post('login_with')=="phone_number") {
		            $phone_number = trim($this->input->post('login_phone_number'));
		            $phone_code = trim($this->input->post('phone_code'));
		            
		            $this->db->where('phone_code',$phone_code);
		            $this->db->where('mobile_number',$phone_number);
					$this->db->where('password',$enc_pass);
					$this->db->where("(user_type='User')");
					$val = $this->db->get('users')->first_row();  
					if(!empty($val)) {
						/*if(empty($val->referral_code)) {
				            $referral_code = random_string('alnum', 8);
				            $update = array(
				                'referral_code'=>$referral_code
				            );
				            $this->common_model->updateData('users',$update,'entity_id',$val->entity_id);
				            
				            $this->db->where('phone_code',$phone_code);
		            		$this->db->where('mobile_number',$phone_number);
							$this->db->where('password',$enc_pass);
							$this->db->where("(user_type='User')");
							$val = $this->db->get('users')->first_row();
				        }*/       
						if($val->is_deleted=='1') {
							$this->session->set_userdata('login_with', 'phone_number');
							$data['loginError'] = $this->lang->line('delete_acc_validation');
						} else if($val->active=='1' && $val->status=='1') {
							$this->session->set_userdata(
								array(
								  'UserID' => $val->entity_id,
								  'userFirstname' => $val->first_name,                            
								  'userLastname' => $val->last_name,                            
								  'userEmail' => $val->email,
								  'userImage' => $val->image,
								  'userPhone' => $val->mobile_number,                            
								  // 'is_admin_login' => 0,                           
								  'is_user_login' => 1,
								  'UserType' => $val->user_type,
								  // 'package_id' => array(),
								)
							);
							// remember ME
							$cookie_name = "adminAuth";
							if($this->input->post('rememberMe')==1) {                    
								$this->input->set_cookie($cookie_name, 'usr='.$phone_number.'&phone_code='.$phone_code.'&hash='.trim($this->input->post('login_password')), 60*60*24*5); // 5 days
							} else {
								delete_cookie($cookie_name);
							}
							$this->session->set_userdata('login_with', '');
							redirect(base_url().'checkout');
						} else if($val->active=='0' || $val->active=='' || $val->status=='0') {       
							$this->session->set_userdata('login_with', 'phone_number');
							
							if($val->active=='0' || $val->active=='')
							{
								$this->session->set_userdata(
									array(
									  'UserID' => $val->entity_id,
									  'userFirstname' => $val->first_name,                            
									  'userLastname' => $val->last_name,                            
									  'userEmail' => $val->email,                                   
									  'userPhone' => $val->mobile_number,                                
									  'userImage' => $val->image,                            
									  'is_admin_login' => 0,                           
									  'is_user_login' => 0,
									  'UserType' => $val->user_type,
									  //'package_id' => array(),
									)
								);
								$data['enter_otp'] = 'no'; //'yes';
								$this->session->set_userdata('enter_otp', $data['enter_otp']);
								redirect(base_url().'checkout?frm_page='.$this->input->post('submit_login_page'));
								exit;
							}else{
								$data['enter_otp'] = 'no';
								$this->session->set_userdata('enter_otp', $data['enter_otp']);
								$this->session->set_userdata('facebook_user', 'no');
								$this->session->set_userdata('google_user', 'no');
								$this->db->select('OptionValue');                
						        $this->db->where('OptionSlug','Admin_Email_Address');        
						        $admin_email = $this->db->get('system_option')->first_row();
								$data['loginError'] = $this->lang->line('login_deactivedis').' '.$admin_email->OptionValue;
							}
						} else {
							$this->session->set_userdata('login_with', 'phone_number');
							$data['loginError'] = $this->lang->line('app_phone_login_error');
						}
					} else {
						$this->session->set_userdata('login_with', 'phone_number');
						$data['loginError'] = $this->lang->line('app_phone_login_error');
					}
				}elseif ($this->input->post('login_with')=="email") {
					$email = trim($this->input->post('email_inp'));

					$this->db->where('email',$email);
					$this->db->where('password',$enc_pass);
					$this->db->where("(user_type='User')");
					$val_by_email = $this->db->get('users')->first_row();

					if(!empty($val_by_email)) {       
						/*if(empty($val_by_email->referral_code)) {
				            $referral_code = random_string('alnum', 8);
				            $update = array(
				                'referral_code'=>$referral_code
				            );
				            $this->common_model->updateData('users',$update,'entity_id',$val_by_email->entity_id);
				            
				            $this->db->where('email',$email);
							$this->db->where('password',$enc_pass);
							$this->db->where("(user_type='User')");
							$val_by_email = $this->db->get('users')->first_row();
				        }*/
						if($val_by_email->is_deleted=='1') {
							$this->session->set_userdata('login_with', 'email');
							$data['loginError'] = $this->lang->line('delete_acc_validation');
						} else if($val_by_email->active=='1' && $val_by_email->status=='1') {
							$this->session->set_userdata(
								array(
								  'UserID' => $val_by_email->entity_id,
								  'userFirstname' => $val_by_email->first_name,                            
								  'userLastname' => $val_by_email->last_name,                            
								  'userEmail' => $val_by_email->email,
								  'userImage' => $val_by_email->image,
								  'userPhone' => $val_by_email->mobile_number,                            
								  // 'is_admin_login' => 0,                           
								  'is_user_login' => 1,
								  'UserType' => $val_by_email->user_type,
								  // 'package_id' => array(),
								)
							);
							// remember ME
							$cookie_name = "adminAuth";
							if($this->input->post('rememberMe')==1)
							{                    
								$this->input->set_cookie($cookie_name, 'usr='.$email.'&hash='.trim($this->input->post('login_password')), 60*60*24*5); // 5 days
							} 
							else 
							{
								delete_cookie($cookie_name);
							}
							$this->session->set_userdata('login_with', '');
							redirect(base_url().'checkout');
						} 
						else if($val_by_email->active=='0' || $val_by_email->active=='' || $val_by_email->status=='0')
						{       
							$this->session->set_userdata('login_with', 'email');
							if($val_by_email->active=='0' || $val_by_email->active=='')
							{
								$this->session->set_userdata(
									array(
									  'UserID' => $val_by_email->entity_id,
									  'userFirstname' => $val_by_email->first_name,                            
									  'userLastname' => $val_by_email->last_name,                            
									  'userEmail' => $val_by_email->email,                                   
									  'userPhone' => $val_by_email->mobile_number,                                
									  'userImage' => $val_by_email->image,                            
									  'is_admin_login' => 0,                           
									  'is_user_login' => 0,
									  'UserType' => $val_by_email->user_type,
									  //'package_id' => array(),
									)
								);
								$data['enter_otp'] = 'no'; //'yes';
								$this->session->set_userdata('enter_otp', $data['enter_otp']);
								redirect(base_url().'checkout?frm_page='.$this->input->post('submit_login_page'));
								exit;
							}else{
								$data['enter_otp'] = 'no';
								$this->session->set_userdata('enter_otp', $data['enter_otp']);
								$this->session->set_userdata('facebook_user', 'no');
								$this->session->set_userdata('google_user', 'no');
								$this->db->select('OptionValue');                
						        $this->db->where('OptionSlug','Admin_Email_Address');        
						        $admin_email = $this->db->get('system_option')->first_row();
								$data['loginError'] = $this->lang->line('login_deactivedis').' '.$admin_email->OptionValue;
							}
						} 
						else 
						{
							$this->session->set_userdata('login_with', 'email');
							$data['loginError'] = $this->lang->line('app_email_login_error');
						}
					} else {
						$this->session->set_userdata('login_with', 'email');
						$data['loginError'] = $this->lang->line('app_email_login_error');
					}
				}
				//$this->session->set_flashdata('error_MSG', $data['loginError']);
				$_SESSION['error_MSG'] = $data['loginError'];
				redirect(base_url().'checkout');
				exit;
	        }
			$data['page'] = "login";
		}
		if ($this->session->userdata('is_user_login') == 1) {
			/*$minimum_subtotal = $this->db->get_where('system_option',array('OptionSlug'=>'minimum_subtotal'))->first_row();
			$data['minimum_subtotal'] = $minimum_subtotal->OptionValue;*/
		}
		/*$data['google_login_url'] = $this->google->loginURL();
		$data['authURL'] =  $this->facebook->login_url();*/
	    $this->session->set_userdata(array('checkDelivery' => 'pickup','deliveryCharge' => 0));

	    //Code for user detail :: Start
	    $data['user_detail'] = array();
	    if($this->session->userdata('UserID'))
		{
			$data['user_detail'] = $this->checkout_model->getUsersDetail($this->session->userdata('UserID'));
		}
		//Code for user detail :: End
		$data['cart_restaurant'] = get_cookie('cart_restaurant');
		$this->load->view('checkout',$data);
	}
	// ajax checkout page for filters
	public function ajax_checkout()
	{
		$data['current_page'] = 'Checkout';
		$cart_details = get_cookie('cart_details');
		$arr_cart_details = json_decode($cart_details);
		$cart_restaurant = get_cookie('cart_restaurant');
		$data['restaurant_name'] = $this->common_model->getResNametoDisplay($cart_restaurant);
		if (!empty($this->input->post('entity_id')) && !empty($this->input->post('restaurant_id'))) {
			if ($this->input->post('action') == "plus") {
				$menukey = '';
				$arrayDetails = array();
				if ($cart_restaurant == $this->input->post('restaurant_id')) {
					if (!empty($arr_cart_details)) {
						foreach ($arr_cart_details as $ckey => $value) {
							if ($ckey == $this->input->post('cart_key')) {
								if((int)$value->quantity >= 999){
									$value->quantity = 999;
								} else {
									$value->quantity = $value->quantity + 1;
								}
								$menukey = $ckey;
							}
						}
					}
					if (!empty(json_decode($cart_details))) {
					 	foreach (json_decode($cart_details) as $key => $value) {
					 		if ($key == $menukey) {
								$cookie = array(
						            'menu_id'   => $value->menu_id,  
						            'quantity' => ($value->quantity)?(((int)$value->quantity>=999)?999:$value->quantity+1):1,
						            'addons'  => $value->addons,               
					            );
					 			$arrayDetails[] = $cookie;
				            }
				            else
				            {
				            	$oldcookie = $value;
					 			$arrayDetails[] = $oldcookie;
				            }
					 	}
					}
					$this->input->set_cookie('cart_details',json_encode($arrayDetails),60*60*24*1); // 1 day
		            $this->input->set_cookie('cart_restaurant',$this->input->post('restaurant_id'),60*60*24*1); // 1 day
				}
			}
			else if ($this->input->post('action') == "minus") {
				$menukey = '';
				$arrayDetails = array();
				if ($cart_restaurant == $this->input->post('restaurant_id')) {
					if (!empty($arr_cart_details)) {
						foreach ($arr_cart_details as $ckey => $value) {
							if ($ckey == $this->input->post('cart_key')) {
								$value->quantity = $value->quantity - 1;
								$menukey = $ckey;
							}
						}
					}
					if (!empty(json_decode($cart_details))) {
					 	foreach (json_decode($cart_details) as $key => $value) {
					 		if ($value->quantity > 1) {
						 		if ($key == $menukey) {
									$cookie = array(
							            'menu_id'   => $value->menu_id,  
							            'quantity' => ($value->quantity)?($value->quantity - 1):1,
							            'addons'  => $value->addons,               
						            );
						 			$arrayDetails[] = $cookie;
					            }
					            else
					            {
					            	$oldcookie = $value;
						 			$arrayDetails[] = $oldcookie;
					            }
					 		}
					 		else
					 		{
					 			if ($key != $menukey) {
					 				$oldcookie = $value;
						 			$arrayDetails[] = $oldcookie;
					 			}
					 		}
					 	}
					}
					$this->input->set_cookie('cart_details',json_encode($arrayDetails),60*60*24*1); // 1 day
					$cart_details = $this->getcookie('cart_details');
		            if (empty(json_decode($cart_details))) {
		            	delete_cookie('cart_details');
						delete_cookie('cart_restaurant');
					}
					else
					{
		            	$this->input->set_cookie('cart_restaurant',$this->input->post('restaurant_id'),60*60*24*1); // 1 day
					}
				}
			}
			else if (!$this->input->post('action')) {
				$menukey = '';
				$arrayDetails = array();
				if ($cart_restaurant == $this->input->post('restaurant_id')) {
					if (!empty($arr_cart_details)) {
						foreach ($arr_cart_details as $ckey => $value) {
							if ($ckey == $this->input->post('cart_key')) {
								if((int)$this->input->post('customQuantity') >= 999){
									$value->quantity = 999;
								} else {
									$value->quantity = $this->input->post('customQuantity');
								}
								$menukey = $ckey;
							}
						}
					}
					if (!empty(json_decode($cart_details))) {
					 	foreach (json_decode($cart_details) as $key => $value) {
					 		
						 		if ($key == $menukey) {
									$cookie = array(
							            'menu_id'   => $value->menu_id,  
							            'quantity' => ($value->quantity)?(((int)$this->input->post('customQuantity') >= 999)?999:$this->input->post('customQuantity')):1,
							            'addons'  => $value->addons,               
						            );
						 			$arrayDetails[] = $cookie;
					            }
					            else
					            {
					            	$oldcookie = $value;
						 			$arrayDetails[] = $oldcookie;
					            }
					 	}
					}
					$this->input->set_cookie('cart_details',json_encode($arrayDetails),60*60*24*1); // 1 day
					$cart_details = $this->getcookie('cart_details');
		            if (empty(json_decode($cart_details))) {
		            	delete_cookie('cart_details');
						delete_cookie('cart_restaurant');
					}
					else
					{
		            	$this->input->set_cookie('cart_restaurant',$this->input->post('restaurant_id'),60*60*24*1); // 1 day
					}
				}
			}
			else if ($this->input->post('action') == "remove" && $this->input->post('cart_key') != '') { 
				$arrayDetails = array();
				if (!empty(json_decode($cart_details))) {
				 	foreach (json_decode($cart_details) as $key => $value) {
				 		if ($key != $this->input->post('cart_key')) {
					 		$oldcookie = $value;
				 			$arrayDetails[] = $oldcookie;
				 		}
				 	}
				}
				$this->input->set_cookie('cart_details',json_encode($arrayDetails),60*60*24*1); // 1 day
				$cart_details = $this->getcookie('cart_details');
	            if (empty(json_decode($cart_details))) {
	            	delete_cookie('cart_details');
					delete_cookie('cart_restaurant');
				}
				else
				{
	            	$this->input->set_cookie('cart_restaurant',$this->input->post('restaurant_id'),60*60*24*1); // 1 day
				}
			} 
			$cart_details = $this->getcookie('cart_details');
			$cart_restaurant = $this->getcookie('cart_restaurant');
		}
		$data['cart_details'] = $this->getCartItems($cart_details,$cart_restaurant);
		$default_currency = get_default_system_currency();
		if(!empty($default_currency)){
			$data['currency_symbol'] = $default_currency;
		}else{
			$data['currency_symbol'] = $this->common_model->getRestaurantCurrencySymbol($cart_restaurant);
		}
		//get System Option Data
       /* $this->db->select('OptionValue');
        $currency_id = $this->db->get_where('system_option',array('OptionSlug'=>'currency'))->first_row();
        $data['currency_symbol'] = $this->common_model->getCurrencySymbol($currency_id->OptionValue);*/
		$data['order_mode'] = $this->session->userdata('order_mode');
		/* $data['reset_coupon_discount_on_item_change']  if Plus minus action done in cart item this will be set to true*/
		$data['reset_coupon_discount_on_item_change'] = TRUE;
		/*sales tax changes start*/
		$data['sales_tax'] = $this->checkout_model->getRestaurantTax($cart_restaurant);
		/*sales tax changes end*/
		$ajax_your_items = $this->load->view('ajax_your_items',$data,true);
		if ($this->session->userdata('is_user_login') == 1) {
			/*$minimum_subtotal = $this->db->get_where('system_option',array('OptionSlug'=>'minimum_subtotal'))->first_row();
			$data['minimum_subtotal'] = $minimum_subtotal->OptionValue;*/
		}
		$order_summary = $this->load->view('ajax_order_summary',$data,true);

		//menu suggestion :: start
		$cart_items_array = array();
		foreach ($data['cart_details']['cart_items'] as $cartkey => $cartvalue) {
			array_push($cart_items_array, $cartvalue['menu_content_id']);
		} 
		$data['menu_item_suggestion'] = $this->checkout_model->getMenuSuggestionItems($cart_restaurant,$this->session->userdata('language_slug'),$cart_items_array);
		$ajax_your_suggestion = $this->load->view('ajax_your_suggestion',$data,true);
		//menu suggestion :: end

		$array_view = array(
			'ajax_your_items'=>$ajax_your_items,
			'ajax_order_summary'=>$order_summary,
			'ajax_your_suggestion'=>$ajax_your_suggestion,
			'cart_total'=>$data['cart_details']['cart_total_price'],
		);
		echo json_encode($array_view); exit;
	}
	// get the recently added cookies
	public function getcookie($name) { 
	    $cookies = [];
	    $headers = headers_list(); 
	    foreach($headers as $key => $header) { 
	        if (strpos($header, 'Set-Cookie: ') === 0) {
	            $value = str_replace('&', urlencode('&'), substr($header, 12));
	            parse_str(current(explode(';', $value)), $pair);
	            $cookies = array_merge_recursive($cookies, $pair);
	        }
	    }
	    return $cookies[$name];
	}
	// get Cart items
	public function getCartItems($cart_details,$cart_restaurant){
		$cartItems = array();
		$cartTotalPrice = 0;
		if (!empty($cart_details)) {
			foreach (json_decode($cart_details) as $key => $value) { 
				$details = $this->restaurant_model->getMenuItem($value->menu_id,$cart_restaurant);
				if (!empty($details)) {
					if ($details[0]['items'][0]['is_customize'] == 1) {
						$addons_category_id = array_column($value->addons, 'addons_category_id');
						$add_onns_id = array_column($value->addons, 'add_onns_id');
						
						if (!empty($details[0]['items'][0]['addons_category_list'])) {
							foreach ($details[0]['items'][0]['addons_category_list'] as $key => $cat_value) {
								if (!in_array($cat_value['addons_category_id'], $addons_category_id)) {
									unset($details[0]['items'][0]['addons_category_list'][$key]);
								}
								else
								{
									if (!empty($cat_value['addons_list'])) {
										foreach ($cat_value['addons_list'] as $addkey => $add_value) {
											if (!in_array($add_value['add_ons_id'], $add_onns_id)) {
												unset($details[0]['items'][0]['addons_category_list'][$key]['addons_list'][$addkey]);
											}
										}
									}
								}
							}
						}
					}
					// getting subtotal
					if ($details[0]['items'][0]['is_customize'] == 1) 
					{	$subtotal = 0;
						if (!empty($details[0]['items'][0]['addons_category_list'])) {
							foreach ($details[0]['items'][0]['addons_category_list'] as $key => $cat_value) {
								if (!empty($cat_value['addons_list'])) {
									foreach ($cat_value['addons_list'] as $addkey => $add_value) {
										$subtotal = $subtotal + $add_value['add_ons_price'];
									}
								}
							}
							
							if($details[0]['items'][0]['offer_price']>0)
							{
								$subtotal = ($details[0]['items'][0]['offer_price'])? $subtotal + $details[0]['items'][0]['offer_price'] : $subtotal;
							}
							else
							{
								$subtotal = ($details[0]['items'][0]['price'])? $subtotal + $details[0]['items'][0]['price'] : $subtotal;
							}
						} else {
							if($details[0]['items'][0]['offer_price']>0)
							{
								$subtotal = ($details[0]['items'][0]['offer_price'])? $subtotal + $details[0]['items'][0]['offer_price'] : $subtotal;
							}
							else
							{
								$subtotal = ($details[0]['items'][0]['price'])? $subtotal + $details[0]['items'][0]['price'] : $subtotal;
							}
						}
					}
					else
					{	$subtotal = 0;
						if ($details[0]['items'][0]['is_deal'] == 1) {
							$price = ($details[0]['items'][0]['offer_price'])?$details[0]['items'][0]['offer_price']:(($details[0]['items'][0]['price'])?$details[0]['items'][0]['price']:0);
						}
						else
						{
							//$price = ($details[0]['items'][0]['price'])?$details[0]['items'][0]['price']:0;
							$price = ($details[0]['items'][0]['offer_price'])?$details[0]['items'][0]['offer_price']:(($details[0]['items'][0]['price'])?$details[0]['items'][0]['price']:0);
						}
						$subtotal = $subtotal + $price;
					}
					$cartTotalPrice = ($subtotal * $value->quantity) + $cartTotalPrice;
					$cartItems[] = array(
						'menu_id' => $details[0]['items'][0]['menu_id'],
						'menu_content_id'=>$details[0]['items'][0]['menu_content_id'],
						'restaurant_id' => $cart_restaurant,
						'name' => $details[0]['items'][0]['name'],
						'is_combo_item' => $details[0]['items'][0]['is_combo_item'],
						'menu_detail' => $details[0]['items'][0]['menu_detail'],
						'quantity' => $value->quantity,
						'is_customize' => $details[0]['items'][0]['is_customize'],
						'is_veg' => $details[0]['items'][0]['is_veg_food'],
						'is_deal' => $details[0]['items'][0]['is_deal'],
						'price' => $details[0]['items'][0]['price'],
						'offer_price' => $details[0]['items'][0]['offer_price'],
						'subtotal' => $subtotal,
						'totalPrice' => ($subtotal * $value->quantity),
						'cartTotalPrice' => $cartTotalPrice,
						'addons_category_list' => @$details[0]['items'][0]['addons_category_list'],
					);
				}
			}
		}
		$cart_details = array(
			'cart_items' => $cartItems,
			'cart_total_price' => $cartTotalPrice,
		);
		return $cart_details;
	}
	// get lat long from the address
	public function getAddressLatLng(){
		$latlong = array();
		if (!empty($this->input->post('entity_id'))) {
			$latlong = $this->checkout_model->getAddressLatLng($this->input->post('entity_id'));
		}
		echo json_encode($latlong);
	}
	// get the delivery charges
	public function getDeliveryCharges(){ 
		$check = '';
		if (!empty($this->input->post('action')) && $this->input->post('action') == "get") { 
			if (!empty($this->input->post('latitude')) && !empty($this->input->post('longitude'))) { 
				$cart_restaurant = get_cookie('cart_restaurant'); 
				$check = $this->checkGeoFence($this->input->post('latitude'),$this->input->post('longitude'),$price_charge = true,$cart_restaurant,$this->input->post('cart_total'));

				//get System Option Data
				$this->db->select('OptionValue');
				$min_order_amount = $this->db->get_where('system_option',array('OptionSlug'=>'min_order_amount'))->first_row();
				$min_order_amount = (float) $min_order_amount->OptionValue;
				 //cart_total
				if ($check['price_charge']) {
					//depends on subtotal and min order amount
					$additional_delivery_charge = ($check['additional_delivery_charge'])?$check['additional_delivery_charge']:0;
					//based on location
					$exist_delivery_charge = ($check['price_charge'])?$check['price_charge']:0;

					if($min_order_amount < $this->input->post('cart_total')) {
						$deliveryCharge = $exist_delivery_charge;
					} else {
						$deliveryCharge = $exist_delivery_charge + $additional_delivery_charge;
					}
					
					$this->session->set_userdata(array('checkDelivery' => 'available','deliveryCharge' => $deliveryCharge));
				}
				else
				{
					$this->session->set_userdata(array('checkDelivery' => 'notAvailable','deliveryCharge' => 0));
				}
			}
		}
		if (!empty($this->input->post('action')) && $this->input->post('action') == "remove") { 
			$check = 0;
			$this->session->set_userdata(array('checkDelivery' => 'pickup','deliveryCharge' => 0));
		}
		if ($check == '' || $check == 0) {
			$this->session->set_userdata(array('coupon_id' => '','coupon_applied' => 'no'));
		}
    	$cart_details = get_cookie('cart_details');
		$cart_restaurant = get_cookie('cart_restaurant');
		$data['restaurant_name'] = $this->common_model->getResNametoDisplay($cart_restaurant);
		$data['cart_details'] = $this->getCartItems($cart_details,$cart_restaurant);
		//get System Option Data
        /*$this->db->select('OptionValue');
        $currency_id = $this->db->get_where('system_option',array('OptionSlug'=>'currency'))->first_row();
        $data['currency_symbol'] = $this->common_model->getCurrencySymbol($currency_id->OptionValue);*/
		$default_currency = get_default_system_currency();
		if(!empty($default_currency)){
			$data['currency_symbol'] = $default_currency;
		}else{
			$data['currency_symbol'] = $this->common_model->getRestaurantCurrencySymbol($cart_restaurant);
		}
		$data['order_mode'] = $this->session->userdata('order_mode');
		/*sales tax changes start*/
		$data['sales_tax'] = $this->checkout_model->getRestaurantTax($cart_restaurant);
		/*sales tax changes end*/
		if ($this->session->userdata('is_user_login') == 1) {
			/*$minimum_subtotal = $this->db->get_where('system_option',array('OptionSlug'=>'minimum_subtotal'))->first_row();
			$data['minimum_subtotal'] = $minimum_subtotal->OptionValue;*/
		}
		$order_summary = $this->load->view('ajax_order_summary',$data,true);
		$array_view = array(
			'check'=>$check['price_charge'],
			'ajax_order_summary'=>$order_summary
		);
		echo json_encode($array_view);
	}
	// remove the delivery charges
	public function removeDeliveryOptions(){
		$this->session->set_userdata(array('checkDelivery' => 'pickup','deliveryCharge' => 0));		
    	$cart_details = get_cookie('cart_details');
		$cart_restaurant = get_cookie('cart_restaurant');
		$data['restaurant_name'] = $this->common_model->getResNametoDisplay($cart_restaurant);
		$data['cart_details'] = $this->getCartItems($cart_details,$cart_restaurant);
		//get System Option Data
        /*$this->db->select('OptionValue');
        $currency_id = $this->db->get_where('system_option',array('OptionSlug'=>'currency'))->first_row();
        $data['currency_symbol'] = $this->common_model->getCurrencySymbol($currency_id->OptionValue);*/
        $default_currency = get_default_system_currency();
		if(!empty($default_currency)){
			$data['currency_symbol'] = $default_currency;
		}else{
			$data['currency_symbol'] = $this->common_model->getRestaurantCurrencySymbol($cart_restaurant);
		}
		$data['order_mode'] = $this->session->userdata('order_mode');
		/*sales tax changes start*/
		$data['sales_tax'] = $this->checkout_model->getRestaurantTax($cart_restaurant);
		/*sales tax changes end*/
		if ($this->session->userdata('is_user_login') == 1) {
			/*$minimum_subtotal = $this->db->get_where('system_option',array('OptionSlug'=>'minimum_subtotal'))->first_row();
			$data['minimum_subtotal'] = $minimum_subtotal->OptionValue;*/
		}
		$this->load->view('ajax_order_summary',$data);
	}
    //check lat long exist in area
    public function checkGeoFence($latitude,$longitude,$price_charge,$restaurant_id,$cart_total)
    {
        $result = $this->checkout_model->checkGeoFence($restaurant_id,$cart_total); 
        $latlongs =  array($latitude,$longitude);
        if (!empty($result)) {
        	foreach ($result as $reskey => $resvalue) {
        		$coordinatesArr = array();
                if (!empty($resvalue->lat_long)) {
                    $lat_longs =  explode('~', $resvalue->lat_long);
                    foreach ($lat_longs as $key => $value) {
                        $val = str_replace(array('[',']'),array('',''),$value);
                        $coordinatesArr[] =  explode(',', $val);
                    }
                }
                $output = $this->checktestFence($latlongs, $coordinatesArr, $resvalue->price_charge, $resvalue->additional_delivery_charge);
                if(!empty($output['price_charge'])) {
                    return $output;
                    exit;
                }
            }
        }
        return $output;
    }
    // check geo fence area
    public function checkFence($point, $polygon, $price_charge, $additional_delivery_charge)
	{
	    if($polygon[0] != $polygon[count($polygon)-1])
	            $polygon[count($polygon)] = $polygon[0];
	    $j = 0;
	    $oddNodes = '';
	    $x = $point[1];
	    $y = $point[0];
	    $n = count($polygon);
	    for ($i = 0; $i < $n; $i++)
	    {
	        $j++;
	        if ($j == $n)
	        {
	            $j = 0;
	        }
	        if ((($polygon[$i][0] <= $y) && ($polygon[$j][0] >= $y)) || (($polygon[$j][0] <= $y) && ($polygon[$i][0] >=
	            $y)))
	        {
	            if ($polygon[$i][1] + ($y - $polygon[$i][0]) / ($polygon[$j][0] - $polygon[$i][0]) * ($polygon[$j][1] -
	                $polygon[$i][1]) < $x)
	            {
	                $oddNodes = 'true';
	            }
	        }
	    }
	    $oddNodes = ($oddNodes)?$price_charge:$oddNodes;
	    $price_arr = array('price_charge'=>$oddNodes ,'additional_delivery_charge'=>$additional_delivery_charge);
	    return $price_arr;
	}
	// get the coupons
    public function getCoupons(){
    	$html = '';
    	$User_ID = ($this->session->userdata('UserID'))?$this->session->userdata('UserID'):0;
    	$coupon_searchval = ($this->input->post('coupon_searchval'))?$this->input->post('coupon_searchval'):0;
    	$frmcoupon = ($this->input->post('frmcoupon'))?$this->input->post('frmcoupon'):'no';
    	$cart_restaurant = get_cookie('cart_restaurant');
    	if($frmcoupon=='no')
    	{
    		$this->session->set_userdata(array('coupon_id' => '','coupon_applied' => 'no'));
			$this->session->unset_userdata('coupon_type');
			$this->session->unset_userdata('coupon_amount');
			$this->session->unset_userdata('coupon_discount');
			$this->session->unset_userdata('coupon_name');
    	}
    	
    	if (!empty($this->input->post('subtotal')) && !empty($this->input->post('order_mode'))) {
    		$coupons = $this->checkout_model->getCouponsList($this->input->post('subtotal'),$cart_restaurant,$this->input->post('order_mode'),$User_ID,$coupon_searchval,$this->session->userdata('is_guest_checkout'));
    		$order_mode = "'".$this->input->post('order_mode')."'";

    		if (!empty($coupons)) {
    			$html = '<h4>'.$this->lang->line('available_offers').'</h4>';
    			foreach ($coupons as $key => $value) 
    			{
    				$applybtnval = ($this->session->userdata('coupon_id') && $this->session->userdata('coupon_id')==$value["coupon_id"])?$this->lang->line('applied'):$this->lang->line('apply');
    				$coupon_title = '';
    				//changes start
    				$coupon_title_str = strip_tags($value["description"]);
    				$coupon_title_str = rtrim(str_replace("&nbsp;", " ", $coupon_title_str));
    				//changes end
    				$coupon_title = substr($coupon_title_str,0, 50);
    				$coupon_title = (strlen($coupon_title_str)>50)?$coupon_title.'...':$coupon_title;
    				$coupon_detailbtn = (strlen($coupon_title_str)>50)?'<a href="#" id="show-hidden-menu'.$key.'" class="all-detail show-hidden-menu">'.$this->lang->line('view_more').'</a><a href="#" id="hhshow-hidden-menu'.$key.'" class="all-detail hhshow-hidden-menu" dataval="show-hidden-menu'.$key.'" style="display:none;">'.$this->lang->line('view_less').'</a>':'';    				
    				$coupon_description = $value["description"];

                	$html .= '<div class="coupon_detail_inner">
							<div class="coupon-head">
								<h2 class="coupon_title">'.$value["name"].'</h2>
								<button class="btn coupon_apply" value="'.$value["coupon_id"].'" onclick="getCouponDetails(this.value,'.$this->input->post('subtotal').','.$order_mode.')">'.$applybtnval.'</button>
							</div>
							<div class="coupon_description">
								<p><span class="spnshow-hidden-menu" id="spnshow-hidden-menu'.$key.'">'.$coupon_title.'</span>'.$coupon_detailbtn.'</p>
								<div class="hidden-menu" id="subshow-hidden-menu'.$key.'" style="display: none;">
									'.$coupon_description.'								
								</div>
							</div>
						</div>';    
                } 
    		}
    		else
    		{
    			$html = '<h5>'.$this->lang->line("no_coupons_available").'</h5>';
    			$this->session->set_userdata(array('coupon_id' => '','coupon_applied' => 'no'));
    		}
    	} 
    	$this->session->set_userdata(array('order_mode' => $this->input->post('order_mode')));
    	$cart_details = get_cookie('cart_details');
		$cart_restaurant = get_cookie('cart_restaurant');
		$data['restaurant_name'] = $this->common_model->getResNametoDisplay($cart_restaurant);
		$data['cart_details'] = $this->getCartItems($cart_details,$cart_restaurant);
		//get System Option Data
        /*$this->db->select('OptionValue');
        $currency_id = $this->db->get_where('system_option',array('OptionSlug'=>'currency'))->first_row();
        $data['currency_symbol'] = $this->common_model->getCurrencySymbol($currency_id->OptionValue);*/
        $default_currency = get_default_system_currency();
		if(!empty($default_currency)){
			$data['currency_symbol'] = $default_currency;
		}else{
			$data['currency_symbol'] = $this->common_model->getRestaurantCurrencySymbol($cart_restaurant);
		}
		$data['order_mode'] = $this->input->post('order_mode');
		/*sales tax changes start*/
		$data['sales_tax'] = $this->checkout_model->getRestaurantTax($cart_restaurant);
		/*sales tax changes end*/
		if ($this->session->userdata('is_user_login') == 1) {
			/*$minimum_subtotal = $this->db->get_where('system_option',array('OptionSlug'=>'minimum_subtotal'))->first_row();
			$data['minimum_subtotal'] = $minimum_subtotal->OptionValue;*/
		}
		$order_summary = $this->load->view('ajax_order_summary',$data,true);		
		$array_view = array(
			'html'=>$html,
			'ajax_order_summary'=>$order_summary
		);
		echo json_encode($array_view);
    }
    // add a coupon for a order
    public function addCoupon(){
		$data['page_title'] = $this->lang->line('add_coupon'). ' | ' . $this->lang->line('site_title');
    	if ((!empty($this->input->post('coupon_id')) || $this->session->userdata('coupon_id')) && !empty($this->input->post('subtotal')))
    	{
    		$coupon_idval = ($this->input->post('coupon_id'))?$this->input->post('coupon_id'):$this->session->userdata('coupon_id');
    		$this->session->set_userdata(array('coupon_id' => $coupon_idval,'coupon_applied' => 'yes'));
    		$check = $this->checkout_model->getCouponDetails($coupon_idval);
    		$status = 1;
    		if(!empty($check)){
                if($check->coupon_type == 'discount_on_cart'){
                    if($check->amount_type == 'Percentage'){
                        $discount = (($this->input->post('subtotal') * $check->amount)/100);
                       
                    }else if($check->amount_type == 'Amount'){
                        $discount = $check->amount;
                        
                    }
                    
                    $coupon_id = $check->entity_id;  
                    $coupon_type = $check->amount_type;
                    $coupon_amount = $check->amount;  
                    $coupon_discount = ($discount);
                    $name = $check->name;     
                }
                if($check->coupon_type == 'free_delivery'){
                   
                    $discount = $this->session->userdata('deliveryCharge');

                    $coupon_id = $check->entity_id;  
                    $coupon_type = $check->amount_type;
                    //$coupon_amount = $check->amount;  
                    $coupon_amount = $discount;
                    $coupon_discount = ($discount);
                    $name = $check->name;     
                }
                if($check->coupon_type == 'user_registration'){
                    $checkOrderCount = $this->checkout_model->checkUserCountCoupon($this->session->userdata('UserID'));
                    if($checkOrderCount > 0){
                        $status = 2;
                    }else{
                        if($check->amount_type == 'Percentage'){
                            $discount = (($this->input->post('subtotal') * $check->amount)/100);
                            
                        }else if($check->amount_type == 'Amount'){
                            $discount = $check->amount;
                        } 
                        $coupon_id = $check->entity_id;  
                        $coupon_type = $check->amount_type;
                        $coupon_amount = $check->amount;  
                        $coupon_discount = ($discount);
                        $name = $check->name;     
                    }
                }
            }
            if ($status == 1) {
	            $this->session->set_userdata(
	            	array(
		            	'coupon_id' => $coupon_id,
		            	'coupon_type' => $coupon_type,
		            	'coupon_amount' => $coupon_amount,
		            	'coupon_discount' => $coupon_discount,
		            	'coupon_name' => $name
	            	)
	            );
            }
            $checkamount = $this->checkout_model->checkCouponAmount($coupon_idval,$this->input->post('subtotal'));
    		if(!$checkamount){
    			$this->session->set_userdata(array('coupon_id' => '','coupon_applied' => 'no'));
	    		$this->session->unset_userdata('coupon_type');
	    		$this->session->unset_userdata('coupon_amount');
	    		$this->session->unset_userdata('coupon_discount');
	    		$this->session->unset_userdata('coupon_name');
    		}
    	}
    	else
    	{
    		$this->session->set_userdata(array('coupon_id' => '','coupon_applied' => 'no'));
    		$this->session->unset_userdata('coupon_type');
    		$this->session->unset_userdata('coupon_amount');
    		$this->session->unset_userdata('coupon_discount');
    		$this->session->unset_userdata('coupon_name');
    	}
    	$cart_details = get_cookie('cart_details');
		$cart_restaurant = get_cookie('cart_restaurant');
		$data['restaurant_name'] = $this->common_model->getResNametoDisplay($cart_restaurant);
		$data['cart_details'] = $this->getCartItems($cart_details,$cart_restaurant);
		//get System Option Data
        /*$this->db->select('OptionValue');
        $currency_id = $this->db->get_where('system_option',array('OptionSlug'=>'currency'))->first_row();
        $data['currency_symbol'] = $this->common_model->getCurrencySymbol($currency_id->OptionValue);*/
        $default_currency = get_default_system_currency();
		if(!empty($default_currency)){
			$data['currency_symbol'] = $default_currency;
		}else{
			$data['currency_symbol'] = $this->common_model->getRestaurantCurrencySymbol($cart_restaurant);
		}
		$data['order_mode'] = $this->input->post('order_mode');
		/*sales tax changes start*/
		$data['sales_tax'] = $this->checkout_model->getRestaurantTax($cart_restaurant);
		/*sales tax changes end*/
		if ($this->session->userdata('is_user_login') == 1) {
			/*$minimum_subtotal = $this->db->get_where('system_option',array('OptionSlug'=>'minimum_subtotal'))->first_row();
			$data['minimum_subtotal'] = $minimum_subtotal->OptionValue;*/
		}
    	$this->load->view('ajax_order_summary',$data);
    }
    //Code for remove coupon
    public function removeCouponOptions()
    {
    	$this->session->set_userdata(array('coupon_id' => '','coupon_applied' => 'no'));
		$this->session->unset_userdata('coupon_type');
		$this->session->unset_userdata('coupon_amount');
		$this->session->unset_userdata('coupon_discount');
		$this->session->unset_userdata('coupon_name');

    	$cart_details = get_cookie('cart_details');
		$cart_restaurant = get_cookie('cart_restaurant');
		$data['restaurant_name'] = $this->common_model->getResNametoDisplay($cart_restaurant);
		$data['cart_details'] = $this->getCartItems($cart_details,$cart_restaurant);
		//get System Option Data
        /*$this->db->select('OptionValue');
        $currency_id = $this->db->get_where('system_option',array('OptionSlug'=>'currency'))->first_row();
        $data['currency_symbol'] = $this->common_model->getCurrencySymbol($currency_id->OptionValue);*/
		$default_currency = get_default_system_currency();
		if(!empty($default_currency)){
			$data['currency_symbol'] = $default_currency;
		}else{
			$data['currency_symbol'] = $this->common_model->getRestaurantCurrencySymbol($cart_restaurant);
		}
		$data['order_mode'] = $this->input->post('order_mode');
		/*sales tax changes start*/
		$data['sales_tax'] = $this->checkout_model->getRestaurantTax($cart_restaurant);
		/*sales tax changes end*/
		if ($this->session->userdata('is_user_login') == 1) {
			/*$minimum_subtotal = $this->db->get_where('system_option',array('OptionSlug'=>'minimum_subtotal'))->first_row();
			$data['minimum_subtotal'] = $minimum_subtotal->OptionValue;*/
		}
    	$this->load->view('ajax_order_summary',$data);
    }
	//add order
    public function addOrder()
    {
		$data['page_title'] = $this->lang->line('add_order'). ' | ' . $this->lang->line('site_title');
    	$cart_details = get_cookie('cart_details');
		$cart_restaurant = get_cookie('cart_restaurant');
		$this->session->unset_userdata('order_id');
		$cart_item_details = $this->getCartItems($cart_details,$cart_restaurant);
    	if(($this->session->userdata('is_user_login') == 1 && !empty($this->session->userdata('UserID')) && !empty($cart_restaurant)) || ($this->session->userdata('is_guest_checkout')=='1' && !empty($cart_restaurant)))
    	{
            $restaurant_detail = $this->checkout_model->getRestaurantTax($cart_restaurant);
            if($restaurant_detail->timings['closing'] != 'Closed' && $restaurant_detail->enable_hours == '1' && $restaurant_detail->restaurant_status == '1' && $restaurant_detail->timings['off'] != 'close')
            {
            	$coupon_type = ($this->session->userdata('coupon_type')=='null' || empty($this->session->userdata('coupon_type')))?NULL:$this->session->userdata('coupon_type');

	    		$add_data = array(
	                'user_id'=> ($this->session->userdata('UserID'))?$this->session->userdata('UserID'):0,
	                'restaurant_id' => $cart_restaurant,
	                'address_id' => ($this->input->post('your_address'))?$this->input->post('your_address'):NULL,
	                'order_status' =>'placed',
	                'order_date' =>date('Y-m-d H:i:s'),
	                'created_date'=>date('Y-m-d H:i:s'),
	                'subtotal'=> ($this->input->post('subtotal'))?$this->input->post('subtotal'):0,
	                'tax_rate'=>$restaurant_detail->amount,
                	'tax_type'=>$restaurant_detail->amount_type,
	                'total_rate' => ($this->session->userdata('total_price'))?$this->session->userdata('total_price'):0.00,
	                'status'=>0,
	                'delivery_charge'=> ($this->session->userdata('deliveryCharge'))?$this->session->userdata('deliveryCharge'):NULL,
	                'extra_comment'=> ($this->input->post('extra_comment'))?$this->input->post('extra_comment'):'',
	                'payment_option'=> ($this->input->post('payment_option'))?$this->input->post('payment_option'):'',
	                'paid_status'=> 'paid'
	            ); 
	            if($restaurant_detail->is_service_fee_enable == '1'){
					$add_data['service_fee_type'] = $restaurant_detail->service_fee_type;
                	$add_data['service_fee'] = $restaurant_detail->service_fee;
				}
	            if ($this->session->userdata('coupon_applied') == "yes") {
	            	$add_data['coupon_id'] = ($this->session->userdata('coupon_id'))?$this->session->userdata('coupon_id'):NULL;
	            	$add_data['coupon_type'] = ($coupon_type)?$coupon_type:NULL;
	            	$add_data['coupon_amount'] = ($this->session->userdata('coupon_amount'))?$this->session->userdata('coupon_amount'):NULL;
	            	$add_data['coupon_discount'] = ($this->session->userdata('coupon_discount'))?$this->session->userdata('coupon_discount'):NULL;
	            	$add_data['coupon_name'] = ($this->session->userdata('coupon_name'))?$this->session->userdata('coupon_name'):'';
	            }
				if($this->input->post('choose_order')=='delivery'){
	                $add_data['order_delivery'] = 'Delivery';
	                $add_data['delivery_instructions'] = ($this->input->post('delivery_instructions')) ? $this->input->post('delivery_instructions') : '';
	            } else {
	                $add_data['order_delivery'] = 'PickUp';
	                $default_address = $this->common_model->getSingleRowMultipleWhere('user_address',array('user_entity_id'=>$this->session->userdata('UserID'),'is_main'=>1));
	                if (!empty($default_address)) {
	                	$add_data['address_id'] = $default_address->entity_id;
	                }
	            } 
	            /*if($this->input->post('payment_option') == 'CardOnline'){
					$add_data['payment_status'] = 'unpaid';
				}*/
	            $order_id = $this->common_model->addData('order_master',$add_data);
	            // get user details array
	            $user_detail = array();
		        if($this->session->userdata('is_guest_checkout')=='1'){
		        	$guest_form = array();
					parse_str($this->input->post('guest_form'), $guest_form);
					if($this->input->post('choose_order')!='delivery'){
						$user_detail = array(
			                'first_name'=>$guest_form['first_name'],
			                'last_name'=>$guest_form['last_name'],
			                'phone_code'=>$guest_form['phone_code'],
			                'phone_number'=>$guest_form['login_phone_number'],
			                'email'=>trim($guest_form['email_inp']),
			            );
					} else {
						$user_detail = array(
			                'first_name'=>$guest_form['first_name'],
			                'last_name'=>$guest_form['last_name'],
			                'phone_code'=>$guest_form['phone_code'],
			                'phone_number'=>$guest_form['login_phone_number'],
			                'email'=>trim($guest_form['email_inp']),
			                'address'=> $this->input->post('add_address'),
			                'landmark'=> $this->input->post('landmark'),
			                'city'=> $this->input->post('city'),
			                'latitude'=> $this->input->post('add_latitude'),
			                'longitude'=> $this->input->post('add_longitude'),
			            );
					}
		        } else {
		            if ($this->input->post('choose_order')=='delivery') {
			            if ($this->input->post('add_new_address') == "add_your_address" && !empty($this->input->post('your_address'))) {
				            $address = $this->checkout_model->getAddress($this->input->post('your_address'));
				            $user_detail = array(
				                'first_name'=>$this->session->userdata('userFirstname'),
				                'last_name'=>($this->session->userdata('userLastname'))?$this->session->userdata('userLastname'):'',
				                'address'=>($address)?$address->address:'',
				                'landmark'=>($address)?$address->landmark:'',
				                //'zipcode'=>($address)?$address->zipcode:'',
				                'city'=>($address)?$address->city:'',
				                'latitude'=>($address)?$address->latitude:'',
				                'longitude'=>($address)?$address->longitude:'',
				            );
			            }
			            else if ($this->input->post('add_new_address') == "add_new_address") {
			            	$add_address = array(
				                'address'=> $this->input->post('add_address'),
				                'landmark'=> $this->input->post('landmark'),
				                'latitude'=> $this->input->post('add_latitude'),
				                'longitude'=> $this->input->post('add_longitude'),
				                //'zipcode'=> $this->input->post('zipcode'),
				                'city'=> $this->input->post('city'),
				                'user_entity_id'=> $this->session->userdata('UserID')
				            );
				            $this->common_model->addData('user_address',$add_address);
				            $user_detail = array(
				                'first_name'=>$this->session->userdata('userFirstname'),
				                'last_name'=>($this->session->userdata('userLastname'))?$this->session->userdata('userLastname'):'',
				                'address'=> $this->input->post('add_address'),
				                'landmark'=> $this->input->post('landmark'),
				                //'zipcode'=> $this->input->post('zipcode'),
				                'city'=> $this->input->post('city'),
				                'latitude'=> $this->input->post('add_latitude'),
				                'longitude'=> $this->input->post('add_longitude'),
				            );
			            }
		            } else {
		            	if (!empty($add_data['address_id'])) {
			            	$address = $this->checkout_model->getAddress($add_data['address_id']);
			            	$user_detail = array(
			            		'first_name'=>$this->session->userdata('userFirstname'),
			                	'last_name'=>($this->session->userdata('userLastname'))?$this->session->userdata('userLastname'):'',
				                'address'=>($address)?$address->address:'',
				                'landmark'=>($address)?$address->landmark:'',
				                //'zipcode'=>($address)?$address->zipcode:'',
				                'city'=>($address)?$address->city:'',
				                'latitude'=>($address)?$address->latitude:'',
				                'longitude'=>($address)?$address->longitude:'',
				            );
			            } else {
			            	$user_detail = array(
				                'first_name'=>$this->session->userdata('userFirstname'),
				                'last_name'=>($this->session->userdata('userLastname'))?$this->session->userdata('userLastname'):'',
					        );
			            }
		            }
		        }
	            // get item details array
	            $add_item = array();
	            if (!empty($cart_details) && !empty($cart_item_details['cart_items'])) {
	            	foreach ($cart_item_details['cart_items'] as $key => $value) {
	            		$menu_content_id = $this->checkout_model->getMenuContentID($value['menu_id']);
						if($menu_content_id->is_combo_item == '1'){
							$new_item_name = $value['name'].'('.substr(str_replace("\r\n"," + ",$menu_content_id->menu_detail),0,-3).')';
						}else{
							$new_item_name = $value['name'];
						}
	            		if($value['is_customize'] == 1){
	            			$customization = array();
	                        foreach ($value['addons_category_list'] as $k => $val) {
	                            $customization[] = array(
	                                'addons_category_id'=>$val['addons_category_id'],
	                                'addons_category'=>$val['addons_category'],
	                                'addons_list'=>$val['addons_list']
	                            );
	                        }
	                        $add_item[] = array(
	                            "item_name"=>$value['name'],
	                            "menu_content_id"=>$menu_content_id->content_id,
	                            "item_id"=>$value['menu_id'],
	                            "qty_no"=>$value['quantity'],
	                            "rate"=>($value['price'])?$value['price']:'',
	                            "offer_price"=>($value['offer_price'])?$value['offer_price']:'',
	                            "order_id"=>$order_id,
	                            "is_customize"=>1,
	                           	"is_combo_item"=>0,
                                "combo_item_details" => '',
	                            "is_deal"=>$value['is_deal'],
	                            "subTotal"=>$value['subtotal'],
	                            "itemTotal"=>$value['totalPrice'],
	                            "order_flag"=>1,
	                            "addons_category_list"=>$customization
	                        );
	            		}
	            		else
	            		{
							$add_item[] = array(
								"item_name"=>$new_item_name,
								"menu_content_id"=>$menu_content_id->content_id,
								"item_id"=>$value['menu_id'],
								"qty_no"=>$value['quantity'],
								"rate"=>($value['price'])?$value['price']:'',
								"offer_price"=>($value['offer_price'])?$value['offer_price']:'',
								"order_id"=>$order_id,
								"is_customize"=>0,
								"is_combo_item"=>$menu_content_id->is_combo_item,
								"combo_item_details"=> ($menu_content_id->is_combo_item == '1') ? substr(str_replace("\r\n"," + ",$menu_content_id->menu_detail),0,-3) : '',
	                            "is_deal"=>$value['is_deal'],
	                            "subTotal"=>$value['subtotal'],
	                            "itemTotal"=>$value['totalPrice'],
	                            "order_flag"=>1
	                        );
	            		}
	            	}
	            }
	        } else {
	        	if($restaurant_detail->restaurant_status != "1" || $restaurant_detail->enable_hours != '1' || $restaurant_detail->timings['off'] == "close" ) {
					$arrdata = array('result'=> 'res_unavailable','show_message'=>$this->lang->line('resto_not_accepting_orders'),'oktxt'=>$this->lang->line('ok'),'order_id'=> '');
				} else {
					if($restaurant_detail->timings['closing'] == "Closed") {
						$arrdata = array('result'=> 'res_unavailable','show_message'=>$this->lang->line('restaurant_closemsg'),'oktxt'=>$this->lang->line('ok'),'order_id'=> '');
					} else {
						$arrdata = array('result'=> 'res_available','show_message'=>'','order_id'=> '');
					}
				}
	        	//$arrdata = array('result'=> 'res_closed','order_id'=> '');
        		echo json_encode($arrdata); exit;
	        }
    	}
    	if($this->session->userdata('is_guest_checkout')!='1'){
    		$logged_in_user = $this->common_model->getSingleRowMultipleWhere('users',array('entity_id'=>$this->session->userdata('UserID'),'status'=>1,'active'=>1));
    	}
    	$order_detail = array(
            'order_id'=>$order_id,
            'user_name'=>($this->session->userdata('is_guest_checkout')=='1') ?$guest_form['first_name'].' '.$guest_form['last_name']:$this->session->userdata('userFirstname').' '.$this->session->userdata('userLastname'),
            'user_mobile_number'=>($this->session->userdata('is_guest_checkout')=='1') ?$guest_form['phone_code'].$guest_form['login_phone_number']: $logged_in_user->phone_code.$logged_in_user->mobile_number,
            'user_detail' => serialize($user_detail),
            'item_detail' => serialize($add_item),
            'restaurant_detail' => serialize($restaurant_detail),
        );
        $this->common_model->addData('order_detail',$order_detail);
        //send order confirmation email to guest
        $language_slug = $this->session->userdata('language_slug');
        if($order_id && $this->session->userdata('is_guest_checkout')=='1'){
			$guest_email = ($guest_form['email_inp'])?trim($guest_form['email_inp']):NULL;
			if($guest_email){
				$guest_name = $guest_form['first_name'].' '.$guest_form['last_name'];
				$guest_order_total = ($this->session->userdata('total_price'))?$this->session->userdata('total_price'):0.00;
				$order_records_for_invoice = $this->checkout_model->getEditDetail($order_id);
	            $menu_item_for_invoice = $this->checkout_model->getInvoiceMenuItem($order_id);

	            $track_order_link = '';
	            if($this->input->post('choose_order')=='delivery'){
	            	$track_order_link = "<a href='".base_url().'order/guest_track_order/'.str_replace(array('+', '/', '='), array('-', '_', '~'), $this->encryption->encrypt($order_id))."' class='btn'>" . $this->lang->line('click_here') ."</a> ".$this->lang->line('to_track_order');
	            }

				$this->common_model->send_email_to_guest($guest_name, $restaurant_detail->name, $order_id, $guest_order_total, $guest_email, $language_slug, $order_records_for_invoice, $menu_item_for_invoice, $track_order_link);
			}
		}
		$verificationCode = random_string('alnum',25);
        $email_template = $this->db->get_where('email_template',array('email_slug'=>'order-receive-alert','language_slug'=>$language_slug,'status'=>1))->first_row();                    
       
        $this->db->select('OptionValue');
        $FromEmailID = $this->db->get_where('system_option',array('OptionSlug'=>'From_Email_Address'))->first_row();

        $this->db->select('OptionValue');
        $FromEmailName = $this->db->get_where('system_option',array('OptionSlug'=>'Email_From_Name'))->first_row();  
        if(!empty($email_template)){
            $this->load->library('email');  
            $config['charset'] = 'iso-8859-1';  
            $config['wordwrap'] = TRUE;  
            $config['mailtype'] = 'html';  
            $this->email->initialize($config);  
            $this->email->from($FromEmailID->OptionValue, $FromEmailName->OptionValue);  
            $this->email->to(trim($restaurant_detail->email)); 
            $this->email->subject($email_template->subject);  
            $this->email->message($email_template->message);  
            $this->email->send();
        }
        if ($order_id) {
			$this->session->unset_userdata('checkDelivery');
			$this->session->unset_userdata('deliveryCharge');
			$this->session->set_userdata(array('coupon_id' => '','coupon_applied' => 'no'));
			$this->session->unset_userdata('coupon_type');
			$this->session->unset_userdata('coupon_amount');
			$this->session->unset_userdata('coupon_discount');
			$this->session->unset_userdata('coupon_name');
			$this->session->set_userdata(array('order_id' => $order_id));
			$this->session->set_userdata('order_mode_frm_dropdown', '');
			delete_cookie('cart_details');
			delete_cookie('cart_restaurant');
        	if ($this->input->post('choose_order')=='delivery') {
        		if($this->session->userdata('is_guest_checkout')=='1') {
        			$order_id = "<a href = '".base_url()."' class = 'btn' >".$this->lang->line('continue')." ".$this->lang->line('ordering')."</a><a href='".base_url().'order/guest_track_order/'.str_replace(array('+', '/', '='), array('-', '_', '~'), $this->encryption->encrypt($order_id))."' class='btn'>" . $this->lang->line('track_order') ."</a>";
        		} else {
        			$order_id = "<a href='".base_url().'order/track_order/'.str_replace(array('+', '/', '='), array('-', '_', '~'), $this->encryption->encrypt($order_id))."' class='btn'>" . $this->lang->line('track_order') ."</a>";
        		}
        	}
        	else
        	{
        		if($this->session->userdata('is_guest_checkout')=='1') {
        			$order_id = "<a href = '".base_url()."' class = 'btn' >".$this->lang->line('continue')." ".$this->lang->line('ordering')."</a>";
        		} else {
        			$order_id = "<a href = '". base_url() .'myprofile' . "' class = 'btn' >" . $this->lang->line('view_details') ."</a>";
        		}
        	}
        	/*$earned_pointsmsg = '';
        	if($earned_points && $earned_points>0)
        	{
        		$earned_pointsmsg = ($this->session->userdata('is_guest_checkout')!='1')?"<p>".$this->lang->line('points_earned_from_order').": ".$earned_points."</p>":'';
        	}*/
        	$this->session->set_userdata('is_guest_checkout',0);
        	$arrdata = array(
        		'result' => 'success',
        		'order_id' => $order_id,
        		//'earned_points' => $earned_pointsmsg,
        		'payment_option' => $this->input->post('payment_option'),
        		'payment_status'=>'',
        		'paypal_btn' => ''
        	);

            if($this->input->post('payment_option') == 'stripe') {
                $update_data = array(              
                    'order_status' =>'placed',
                    'transaction_id'=>$this->input->post('paymentIntentId')
                );
                $this->common_model->updateData('order_master',$update_data,'entity_id',$this->session->userdata('order_id'));

                $arrdata = array('result'=> 'success','order_id'=> $order_id, 'payment_status'=>$this->input->post('paymentStatus'), 'payment_option'=>$this->input->post('payment_option'), 'paypal_btn'=>''); //'earned_points' => $earned_pointsmsg,
                
            }else if ($this->input->post('payment_option') == 'paypal') { 
            	$update_data = array(              
                    'order_status' =>'placed',
                    'transaction_id'=>$this->input->post('paypal_transaction_id')
                );
                $this->common_model->updateData('order_master',$update_data,'entity_id',$this->session->userdata('order_id'));

                $arrdata = array('result'=> 'success','order_id'=> $order_id, 'payment_status'=>$this->input->post('paymentStatus'), 'payment_option'=>$this->input->post('payment_option'), 'paypal_btn'=>'');//'earned_points' => $earned_pointsmsg,
            }else{
                $update_data = array(              
                    'order_status' =>'placed',
                );
                $this->common_model->updateData('order_master',$update_data,'entity_id',$this->session->userdata('order_id'));
            }
        	//Code for send the notification to the Branch admin :: Start :: 12-10-2020
	        $restuser_device = $this->checkout_model->getBranchAdminDevice($cart_restaurant);
	        if($restuser_device && trim($restuser_device->device_id)!='' && $restuser_device->notification == 1)
	        {
	            $branch_device_id = $restuser_device->device_id;
	            $languages = $this->db->select('*')->get_where('languages',array('language_slug'=>$restuser_device->language_slug))->first_row();
	            $this->lang->load('messages_lang', $languages->language_directory);
	            #prep the bundle
	            $fields = array();            
	            $message = sprintf($this->lang->line('push_new_order'),$this->session->userdata('order_id'));
	           
	            $fields['to'] = $restuser_device->device_id; // only one user to send push notification
	            $fields['notification'] = array ('body'  => $message,'sound'=>'default');
	            $fields['notification']['title'] = $this->lang->line('admin_app_name');
	            $fields['data'] = array ('screenType'=>'order','order_id'=>$this->session->userdata('order_id'));
	           
	            $headers = array (
	                'Authorization: key=' .FCM_KEY,
	                'Content-Type: application/json'
	            );
	            #Send Reponse To FireBase Server    
	            $ch = curl_init();
	            curl_setopt( $ch,CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send' );
	            curl_setopt( $ch,CURLOPT_POST, true );
	            curl_setopt( $ch,CURLOPT_HTTPHEADER, $headers );
	            curl_setopt( $ch,CURLOPT_RETURNTRANSFER, true );
	            curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, false );
	            curl_setopt( $ch,CURLOPT_POSTFIELDS, json_encode( $fields ) );
	            $result = curl_exec($ch);
	            curl_close($ch); 
	        }
	        //Code for send the notification to the Branch admin :: End :: 12-10-2020
	        //Code for send the notification to the Restaurant admin :: Start
            $restadmin_device = $this->checkout_model->getRestaurantAdminDevice($cart_restaurant);
            if($restadmin_device && trim($restadmin_device->device_id)!='' && $restadmin_device->notification == 1 && $restadmin_device->status == 1)
            {
                $languages_resadmin = $this->db->select('*')->get_where('languages',array('language_slug'=>$restadmin_device->language_slug))->first_row();
                $this->lang->load('messages_lang', $languages_resadmin->language_directory);
                #prep the bundle
                $fields = array();            
                $message = sprintf($this->lang->line('push_new_order'),$this->session->userdata('order_id'));
                
                $fields['to'] = $restadmin_device->device_id; // only one user to send push notification
                $fields['notification'] = array ('body'  => $message,'sound'=>'default');
                $fields['notification']['title'] = $this->lang->line('admin_app_name');
                $fields['data'] = array ('screenType'=>'order','order_id'=>$this->session->userdata('order_id'));
               
                $headers = array (
                    'Authorization: key=' .FCM_KEY,
                    'Content-Type: application/json'
                );
                #Send Reponse To FireBase Server    
                $ch = curl_init();
                curl_setopt( $ch,CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send' );
                curl_setopt( $ch,CURLOPT_POST, true );
                curl_setopt( $ch,CURLOPT_HTTPHEADER, $headers );
                curl_setopt( $ch,CURLOPT_RETURNTRANSFER, true );
                curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, false );
                curl_setopt( $ch,CURLOPT_POSTFIELDS, json_encode( $fields ) );
                $result = curl_exec($ch);                
                curl_close($ch); 
            }
            //Code for send the notification to the Restaurant admin :: End
        }
        else
        {
        	$arrdata = array('result'=> 'fail','order_id'=> '','payment_status'=>'','payment_option'=>$this->input->post('payment_option'),'paypal_btn'=>''); //'earned_points'=>'',
        }
        echo json_encode($arrdata);	
    }

	public function process(){
		$redirectStr = ''; 
		if(!empty($_GET['paymentID']) && !empty($_GET['token']) && !empty($_GET['payerID']) && !empty($_GET['pid']) ){ 
			// Include and initialize paypal class 
			require APPPATH . 'libraries/PaypalExpress.php';
			$paypal = new PaypalExpress; 
			// Get payment info from URL 
			$paymentID = $_GET['paymentID'];
			$token = $_GET['token'];
			$payerID = $_GET['payerID'];
			$productID = $_GET['pid'];
			// Validate transaction via PayPal API 
			$paymentCheck = $paypal->validate($paymentID, $token, $payerID, $productID); 
			// If the payment is valid and approved 
			if($paymentCheck && $paymentCheck->state == 'approved'){
				// Get the transaction data 
				$id = $paymentCheck->id;  //transaction id
				$state = $paymentCheck->state; // transaction status
				$payerFirstName = $paymentCheck->payer->payer_info->first_name; 
				$payerLastName = $paymentCheck->payer->payer_info->last_name; 
				$payerName = $payerFirstName.' '.$payerLastName; 
				$payerEmail = $paymentCheck->payer->payer_info->email; 
				$payerID = $paymentCheck->payer->payer_info->payer_id; 
				$payerCountryCode = $paymentCheck->payer->payer_info->country_code; 
				$paidAmount = $paymentCheck->transactions[0]->amount->details->subtotal; 
				$currency = $paymentCheck->transactions[0]->amount->currency; 

				// Get product details 
				$orderDetail = $this->checkout_model->getOrderRecords($this->session->userdata('order_id')); 
				// If payment price is valid 
				//if($orderDetail->total_rate >= $paidAmount){  //uncomment this on live

					// Insert transaction data in the database 
					/*$data = array( 
					'product_id' => $productID, 
					'transaction_id' => $id, 
					'payment_gross' => $paidAmount, 
					'currency_code' => $currency, 
					'payer_id' => $payerID, 
					'payer_name' => $payerName, 
					'payer_email' => $payerEmail, 
					'payer_country' => $payerCountryCode, 
					'payment_status' => $state 
				);*/
				$data = array( 
					// 'transaction_id' => $id,  
					'transaction_id' => $id,  
					'order_status' =>'placed',
				);
				echo json_encode($data);
				/*$this->common_model->updateData('order_master',$data,'entity_id',$this->session->userdata('order_id'));
				//} 
				$redirectStr = '?order_id='.$this->session->userdata('order_id').'&txn_id='.$id; 
				// Redirect after payment successful 
				redirect(base_url().'myprofile'.$redirectStr);*/
			}else{
				$redirectStr = '?order_id='.$this->session->userdata('order_id');
				$data = array( 
					'transaction_id' => $id,  
					'order_status' =>'unpaid',
				);
				$this->common_model->updateData('order_master',$data,'entity_id',$this->session->userdata('order_id'));
				// Redirect after payment failed 
				redirect(base_url().'myprofile'.$redirectStr);
			}
		}else{
			$redirectStr = '?order_id='.$this->session->userdata('order_id');
			// Redirect after payment failed/cancelled
			redirect(base_url().'checkout'.$redirectStr);
		}
	}

    public function create_intent(){
    	$stripe_info = stripe_details();
    	// Include the Stripe PHP bindings library 
        require APPPATH .'third_party/stripe-php/init.php'; 
        
        $stripe_api_key = ($stripe_info->enable_live_mode == '1') ? $stripe_info->live_secret_key:$stripe_info->test_secret_key;
        // Set API key 
        \Stripe\Stripe::setApiKey($stripe_api_key);

    	header('Content-Type: application/json');
		try {
			// retrieve JSON from POST body
			$json_str = file_get_contents('php://input');
			$json_obj = json_decode($json_str);
			$paymentIntent = \Stripe\PaymentIntent::create([
				'amount' => $json_obj->amount,
				'currency' => $json_obj->currency,
			]);
			$output = [
				'clientSecret' => $paymentIntent->client_secret,
			];
			echo json_encode($output);
		} catch (Error $e) {
		  http_response_code(500);
		  echo json_encode(['error' => $e->getMessage()]);
		}
    }
    //delivery zone issue :: start
    //test function to check a point in polygon
    public function checktestFence($latlongs, $coordinatesArr, $price_charge, $additional_delivery_charge){
        $oddNodes = '';
        $inside_polygon = $this->inside_polygon($latlongs, $coordinatesArr); //check 4 :: ray casting 
        if($inside_polygon == 1) {
            //check 3 :: start
            $polygon = $coordinatesArr;
            if($polygon[0] != $polygon[count($polygon)-1])
                $polygon[count($polygon)] = $polygon[0];
            
            $j = $i = 0;
            $x = $latlongs[1];
            $y = $latlongs[0];
            $n = count($polygon);
            
            for ($i = 0; $i < $n; $i++)
            {
                $j++;
                if ($j == $n)
                {
                    $j = 0;
                }
                if ((($polygon[$i][0] <= $y) && ($polygon[$j][0] >= $y)) || (($polygon[$j][0] <= $y) && ($polygon[$i][0] >=
                    $y)))
                {
                    if ($polygon[$i][1] + ($y - $polygon[$i][0]) / ($polygon[$j][0] - $polygon[$i][0]) * ($polygon[$j][1] -
                        $polygon[$i][1]) < $x)
                    {
                        $oddNodes = 'true';
                    }
                }
            }
            $oddNodes = ($oddNodes)?$price_charge:$oddNodes;
            $price_arr = array('price_charge'=>$oddNodes ,'additional_delivery_charge'=>$additional_delivery_charge);
            return $price_arr;
            //check 3 :: end
        }
        $oddNodes = ($oddNodes)?$price_charge:$oddNodes;
        $price_arr = array('price_charge'=>$oddNodes ,'additional_delivery_charge'=>$additional_delivery_charge);
        return $price_arr;
    }
    //ray casting algo :: to check if point is inside polygon (check 4)
    function inside_polygon($test_point, $points) {
        $p0 = end($points);
        $ctr = 0;
        foreach ( $points as $p1 ) {
    
            // there is a bug with this algorithm, when a point in "on" a vertex
            // in that case just add an epsilon
            if ($test_point[1] == $p0[1])
                $test_point[1]+=0.0000000001; #epsilon
        
            // ignore edges of constant latitude (yes, this is correct!)
            if ( $p0[1] != $p1[1] ) {
                // scale latitude of $test_point so that $p0 maps to 0 and $p1 to 1:
                $interp = ($test_point[1] - $p0[1]) / ($p1[1] - $p0[1]);
        
                // does the edge intersect the latitude of $test_point?
                // (note: use >= and < to avoid double-counting exact endpoint hits)
                if ( $interp >= 0 && $interp < 1 ) {
                    // longitude of the edge at the latitude of the test point:
                    // (could use fancy spherical interpolation here, but for small
                    // regions linear interpolation should be fine)
                    $long = $interp * $p1[0] + (1 - $interp) * $p0[0];
                    // is the intersection east of the test point?
                    if ( $long > $test_point[0] ) {
                        // if so, count it:
                        $ctr++;
        #echo "YES &$test_point[0],$test_point[1] ($p0[0],$p0[1])x($p1[0],$p1[1]) ; $interp,$long","\n";
                    }
                }
            }
            $p0 = $p1;
        }
        return ($ctr & 1);
    }
    //delivery zone issue :: end
    //guest checkout changes :: start
    public function checkout_as_guest() {
    	$this->session->set_userdata('is_guest_checkout',1);

    	$data['current_page'] = 'Checkout';
		$data['page_title'] = $this->lang->line('title_checkout'). ' | ' . $this->lang->line('site_title');
		$cart_details = get_cookie('cart_details');
		$cart_restaurant = get_cookie('cart_restaurant');
		$data['restaurant_name'] = $this->common_model->getResNametoDisplay($cart_restaurant);
		$data['restaurant_order_mode'] = $this->common_model->get_restaurant_order_mode($cart_restaurant);
		$data['cart_details'] = $this->getCartItems($cart_details,$cart_restaurant);
		$default_currency = get_default_system_currency();
		if(!empty($default_currency)){
			$data['currency_symbol'] = $default_currency;
		}else{
			$data['currency_symbol'] = $this->common_model->getRestaurantCurrencySymbol($cart_restaurant);
		}

		//menu suggestion :: start
		$cart_items_array = array();
		foreach ($data['cart_details']['cart_items'] as $cartkey => $cartvalue) {
			array_push($cart_items_array, $cartvalue['menu_content_id']);
		} 
		$data['menu_item_suggestion'] = $this->checkout_model->getMenuSuggestionItems($cart_restaurant,$this->session->userdata('language_slug'),$cart_items_array);
		//menu suggestion :: end
        //payment method :: start
        $data['paymentmethods'] = $this->checkout_model->getPaymentMethodSuggestion($cart_restaurant,$this->session->userdata('language_slug'));
		$lang_slug = $this->session->userdata('language_slug');
		$payment_slug = array_column($data['paymentmethods'],'payment_gateway_slug');
		foreach ($data['paymentmethods'] as $key => $value)
        {
			if($lang_slug == 'en'){
				$value->payment_name = $value->display_name_en;
			}
			if($lang_slug == 'fr'){
				$value->payment_name = $value->display_name_fr;
			}
			if($lang_slug == 'ar'){
				$value->payment_name = $value->display_name_ar;
			}
			/*if($value->payment_gateway_slug == 'cod'){
				unset($data['paymentmethods'][$key]);
			}*/
			if(in_array('stripe',$payment_slug) || in_array('paypal',$payment_slug) ) {
        		if($value->payment_gateway_slug == 'cod'){
					unset($data['paymentmethods'][$key]);
				}
	        }
        }
        /*sales tax changes start*/
		$data['sales_tax'] = $this->checkout_model->getRestaurantTax($cart_restaurant);
		/*sales tax changes end*/
		$this->session->set_userdata(array('checkDelivery' => 'pickup','deliveryCharge' => 0));
		//Code for user detail :: End
		/*$data['google_login_url'] = $this->google->loginURL();
		$data['authURL'] =  $this->facebook->login_url();*/
		$data['cart_restaurant'] = get_cookie('cart_restaurant');
		$this->load->view('checkout',$data);
    }
    //guest checkout changes :: end

    public function check_user_email(){
		$count = $this->db->where(array('email' => $this->input->post('user_email'),'user_type' => 'User'))->get('users')->num_rows();
		echo ($count > 0) ? $this->lang->line('guest_checkout_email_alredy_exist') : "true" ;
	}

	public function check_user_phone(){
		$count = $this->db->where(array('phone_code' => $this->input->post('user_phone_code'),'mobile_number' => $this->input->post('user_phone_number'),'user_type' => 'User'))->get('users')->num_rows();
		echo ($count > 0) ? $this->lang->line('guest_checkout_phone_alredy_exist') : "true" ;

	}
	public function checkoutItem_reload()
	{
	    $entity_id = ($this->input->post('entity_id'))?$this->input->post('entity_id'):0;
	    $restaurant_id = ($this->input->post('restaurant_id'))?$this->input->post('restaurant_id'):0;
		$this->session->unset_userdata('deliveryCharge');
	    $cart_details = get_cookie('cart_details');
	    $cart_restaurant = get_cookie('cart_restaurant');
	    $arr_cart_details = json_decode($cart_details);
	    $data['cart_details'] = $this->getCartItems($cart_details,$cart_restaurant);
	    $data['restaurant_data'] = $this->common_model->checkResForCart($cart_restaurant);
	    $data['current_page']='Checkout';
	    $ajax_your_items = $this->load->view('ajax_your_items',$data,true);
	    //menu suggestion :: start
		$cart_items_array = array();
		foreach ($data['cart_details']['cart_items'] as $cartkey => $cartvalue) {
			array_push($cart_items_array, $cartvalue['menu_content_id']);
		} 
		$data['menu_item_suggestion'] = $this->checkout_model->getMenuSuggestionItems($cart_restaurant,$this->session->userdata('language_slug'),$cart_items_array);
		$ajax_your_suggestion = $this->load->view('ajax_your_suggestion',$data,true);
		//menu suggestion :: end
		$default_currency = get_default_system_currency();
		if(!empty($default_currency)){
			$data['currency_symbol'] = $default_currency;
		}else{
			$data['currency_symbol'] = $this->common_model->getRestaurantCurrencySymbol($cart_restaurant);
		}
		$data['order_mode'] = $this->session->userdata('order_mode');
		/* $data['reset_coupon_discount_on_item_change']  if Plus minus action done in cart item this will be set to true*/
		$data['reset_coupon_discount_on_item_change'] = TRUE;
		/*sales tax changes start*/
		$data['sales_tax'] = $this->checkout_model->getRestaurantTax($cart_restaurant);
		/*sales tax changes end*/
		if ($this->session->userdata('is_user_login') == 1) {
			/*$minimum_subtotal = $this->db->get_where('system_option',array('OptionSlug'=>'minimum_subtotal'))->first_row();
			$data['minimum_subtotal'] = $minimum_subtotal->OptionValue;*/
		}
		$order_summary = $this->load->view('ajax_order_summary',$data,true);
	    $array_view = array(
	      'ajax_your_items'=>$ajax_your_items,
	      'ajax_your_suggestion'=>$ajax_your_suggestion,
	      'ajax_order_summary'=>$order_summary,
	      'cart_total'=>$data['cart_details']['cart_total_price'],
	    );
	    echo json_encode($array_view); exit;
	}
}
?>