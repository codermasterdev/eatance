<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
  
	public function __construct() {
		parent::__construct();        
		$this->load->library('form_validation');
		$this->load->model(ADMIN_URL.'/common_model');  
		$this->load->model('/home_model'); 
		/*// Load facebook oauth library
        $this->load->library('facebook');
        // Load google oauth library
        $this->load->library('google');*/
		if (empty($this->session->userdata('language_slug'))) {
			$data['lang'] = $this->common_model->getdefaultlang();
			$this->session->set_userdata('language_directory',$data['lang']->language_directory);
			$this->config->set_item('language', $data['lang']->language_directory);
			$this->session->set_userdata('language_slug',$data['lang']->language_slug);
  		}   
	}
	// get home page
	public function index()
	{ 
		$data['enter_otp'] = 'no';
		$this->session->set_userdata('enter_otp', $data['enter_otp']);
		$this->session->set_userdata('order_mode_frm_dropdown', '');
		$data['current_page'] = 'HomePage';
		$data['page_title'] = $this->lang->line('home_page'). ' | ' . $this->lang->line('site_title');
		$restaurants = $this->home_model->getRestaurants();
		//$data['restaurants'] = array_values($restaurants);
		$restaurant = array_values($restaurants);
		usort($restaurant, function($a, $b) {
    	return $b['timings']['closing'] > $a['timings']['closing'];
		});
		$data['restaurants'] = $restaurant;
		if (!empty($data['restaurants'])) {
			foreach ($data['restaurants'] as $key => $value) {
				$ratings = $this->home_model->getRestaurantReview($value['content_id']);
				$data['restaurants'][$key]['ratings'] = $ratings;
			}
		}
		$data['categories'] = $this->home_model->getAllCategories();
		$data['coupons'] = $this->home_model->getAllCoupons();
		$this->load->view('home_page',$data);
	}
	// frontend user login
	public function login()
	{
		$last_page_url = end(explode("/",$_SERVER['HTTP_REFERER']));
		if($last_page_url == 'checkout'){
			$this->session->set_userdata('sign_up_from_checkout_page', 1);
		}
		if ($this->session->userdata('is_user_login') == 1)
		{
			redirect(base_url().'myprofile');
		}
		$data['enter_otp'] = 'no';
		if(($this->input->get('frm_page')) && $this->input->get('frm_page')=='loginpage')
		{
			if($this->input->post('otp_verified') != 'yes'){
				$this->session->set_userdata('is_user_login', 1);
				redirect(base_url().'myprofile');	
			}			
		}
		else
		{
			$this->session->set_userdata('enter_otp', $data['enter_otp']);
		}		
    	$data['page_title'] = $this->lang->line('title_login').' | '. $this->lang->line('site_title');
    	if($this->input->post('submit_page') == "Login"){
    		if($this->input->post('login_with')=="phone_number") {
				$this->form_validation->set_rules('phone_number_inp', $this->lang->line('phone_number'), 'trim|required'); 
			}
			if($this->input->post('login_with')=="email") {
				$this->form_validation->set_rules('email_inp', $this->lang->line('email'), 'trim|required'); 
			}
	        $this->form_validation->set_rules('password', $this->lang->line('password'), 'trim|required');        
	        if ($this->form_validation->run()) {  
	        	$enc_pass = md5(SALT.trim($this->input->post('password')));
	        	if($this->input->post('login_with')=="phone_number") {
		            $phone_number = trim($this->input->post('phone_number_inp'));
		            $phone_code = trim($this->input->post('phone_code'));
		            
		            $this->db->where('phone_code',$phone_code);
		            $this->db->where('mobile_number',$phone_number);
					$this->db->where('password',$enc_pass);
					$this->db->where("(user_type='User')");
					$val = $this->db->get('users')->first_row();  
					if(!empty($val)) {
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
								  'userPhone' => $val->mobile_number,                                
								  'userImage' => $val->image,                            
								  //'is_admin_login' => 0,                           
								  'is_user_login' => 1,
								  'UserType' => $val->user_type,
								  //'package_id' => array(),
								)
							);
							// remember ME
							$cookie_name = "adminAuth";
							if($this->input->post('rememberMe')==1) {
								$this->input->set_cookie($cookie_name, 'usr='.$phone_number.'&phone_code='.$phone_code.'&hash='.trim($this->input->post('password')), 60*60*24*5); // 5 days
							} else {
								delete_cookie($cookie_name);
							}                
							$this->session->set_userdata('login_with', '');
							if($this->session->userdata('previous_url')) {
						        redirect($this->session->userdata('previous_url'));
						    } else {
						    	redirect(base_url().'myprofile');
						    }
						} else if($val->active=='0' || $val->active=='' || $val->status=='0')
						{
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
									  //'is_admin_login' => 0,                           
									  'is_user_login' => 0,
									  'UserType' => $val->user_type,
									  //'package_id' => array(),
									)
								);
								$data['enter_otp'] = 'no';         
								$this->session->set_userdata('enter_otp', $data['enter_otp']);
								$this->session->set_userdata('facebook_user', 'no');
								$this->session->set_userdata('google_user', 'no');
								//$data['loginError'] = $this->lang->line('front_login_deactivate');
								if($this->input->post('frm_page') && $this->input->post('frm_page')=='loginpage')
								{
									redirect(base_url().'home/login?frm_page='.$this->input->post('frm_page'));
									exit;
								}
								else
								{
									redirect(base_url().'home/registration');
									exit;
								}							
							} 
							else
							{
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
								  'userPhone' => $val_by_email->mobile_number,                                
								  'userImage' => $val_by_email->image,                            
								  //'is_admin_login' => 0,                           
								  'is_user_login' => 1,
								  'UserType' => $val_by_email->user_type,
								  //'package_id' => array(),
								)
							);
							// remember ME
							$cookie_name = "adminAuth";
							if($this->input->post('rememberMe')==1) {                    
								$this->input->set_cookie($cookie_name, 'usr='.$email.'&hash='.trim($this->input->post('password')), 60*60*24*5); // 5 days
							} else {
								delete_cookie($cookie_name);
							}                
							$this->session->set_userdata('login_with', '');
							if($this->session->userdata('previous_url')) {
						        redirect($this->session->userdata('previous_url'));
						    } else {
						    	redirect(base_url().'myprofile');
						    }
						} else if($val_by_email->active=='0' || $val_by_email->active=='' || $val_by_email->status=='0') {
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
									  //'is_admin_login' => 0,                           
									  'is_user_login' => 0,
									  'UserType' => $val_by_email->user_type,
									  //'package_id' => array(),
									)
								);
								$data['enter_otp'] = 'no';         
								$this->session->set_userdata('enter_otp', $data['enter_otp']);
								if($this->input->post('frm_page') && $this->input->post('frm_page')=='loginpage')
								{
									redirect(base_url().'home/login?frm_page='.$this->input->post('frm_page'));
									exit;
								}
								else
								{
									redirect(base_url().'home/registration');
									exit;
								}
							} else {
								$this->session->set_userdata('enter_otp', $data['enter_otp']);
								$this->session->set_userdata('facebook_user', 'no');
								$this->session->set_userdata('google_user', 'no');
								$this->db->select('OptionValue');                
						        $this->db->where('OptionSlug','Admin_Email_Address');        
						        $admin_email = $this->db->get('system_option')->first_row();
								$data['loginError'] = $this->lang->line('login_deactivedis').' '.$admin_email->OptionValue;
							}
						} else {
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
				redirect(base_url().'home/login');
				exit;
	        }
		}
		// Facebook authentication url 
	    /*$data['authURL'] =  $this->facebook->login_url();
	    $data['google_login_url'] = $this->google->loginURL();*/
		$data['current_page'] = 'Login';
		$this->load->view('login',$data);
	}
    /*
    * Server side validation check email exist
    */
	public function checkPhone($str){   
		$checkPhone = $this->home_model->checkPhone($str); 
		if($checkPhone>0){
			$this->form_validation->set_message('checkPhone', $this->lang->line('number_already_registered'));
			return FALSE;
		}
		else{
			return TRUE;
		}
	}
	/*
	* Server side validation check email exist
	*/
	public function checkEmail($str){    
		$checkEmail = $this->home_model->checkEmail($str);       
		if($checkEmail>0){
			$this->form_validation->set_message('checkEmail',$this->lang->line('user_email_exist_error_msg'));
			return FALSE;
		}
		else{
			return TRUE;
		}
	}
	// frontend user registration
	public function registration()
	{
		$last_page_url = end(explode("/",$_SERVER['HTTP_REFERER']));
		if($last_page_url == 'checkout'){
			$this->session->set_userdata('sign_up_from_checkout_page', 1);
		}
	    if($this->input->post('otp_verified') != 'yes') {
		    $data['page_title'] = $this->lang->line('title_registration').' | '.$this->lang->line('site_title');
			if($this->input->post('submit_page') == "Register"){
				$this->form_validation->set_rules('first_name', $this->lang->line('first_name'), 'trim|required');
        		$this->form_validation->set_rules('last_name', $this->lang->line('last_name'), 'trim|required'); 
				$this->form_validation->set_rules('phone_number', $this->lang->line('phone_number'), 'trim|required|callback_checkPhone');
				$this->form_validation->set_rules('email', $this->lang->line('email'), 'trim|required|callback_checkEmail'); 
		        $this->form_validation->set_rules('password', $this->lang->line('password'), 'trim|required|min_length[6]');        
		        if ($this->form_validation->run()) {   
		        	$phone_code = $this->input->post('phone_code');
                    /*if(!empty($phone_code))
                    {
                        if(!strstr($phone_code,"+"))
                        {
                            $phone_code = "+".$phone_code;
                        }
                    }*/
		        	$phncode = ($phone_code)?$phone_code:NULL;
		        	$checkRecords = $this->home_model->mobileCheck(trim($this->input->post('phone_number')),$phncode);
		        	$checkEmailRecords = $this->home_model->checkAllEmail(trim($this->input->post('email')));
		        	if($checkRecords == 0 && $checkEmailRecords==0)
		        	{
			            $first_name = ($this->input->post('first_name'))?trim($this->input->post('first_name')):NULL;
            			$last_name = ($this->input->post('last_name'))?trim($this->input->post('last_name')):NULL;
			            $email = ($this->input->post('email'))?trim($this->input->post('email')):NULL;
			            //$referral_code = random_string('alnum', 8);
		                $userData = array(
		                    "first_name"=>$first_name,
		                    "last_name"=>$last_name,
		                    "password"=>md5(SALT.$this->input->post('password')),
		                    "email"=>$email,
		                    "phone_code"=>$phncode,
		                    "mobile_number"=>trim($this->input->post('phone_number')),
		                    "user_type"=>"User",
		                    "status"=>1,
		                    "active"=>1, //0
		                    //'referral_code'=>$referral_code
		                ); 
		                if (!empty($_FILES['Image']['name']))
		                {
		                	$this->load->library('upload');
		                    $config['upload_path'] = './uploads/profile';
		                    $config['allowed_types'] = 'gif|jpg|png|jpeg';  
		                    $config['max_size'] = '5120'; //in KB    
		                    $config['encrypt_name'] = TRUE;               
		                    // create directory if not exists
		                    if (!@is_dir('uploads/profile')) {
		                    	@mkdir('./uploads/profile', 0777, TRUE);
		                    }
		                    $this->upload->initialize($config);                  
		                    if ($this->upload->do_upload('Image'))
		                    {
		                    	$img = $this->upload->data();

		                    	//Code for compress image :: Start
		                        $fileName = basename($img['file_name']);                   
		                        $imageUploadPath = './uploads/profile/'. $fileName; 
		                        $imageTemp = $_FILES["Image"]["tmp_name"];
		                        $compressedImage = $this->common_model->compressImage($imageTemp, $imageUploadPath); 
		                        //Code for compress image :: End

		                    	$userData['image'] = "profile/".$img['file_name']; 
		                    }
		                    else
		                    {
		                    	$data['Error'] = $this->upload->display_errors();
								$this->form_validation->set_message('upload_invalid_filetype', $this->lang->line('upload_invalid_file_type'));
								//$this->session->set_flashdata('myProfileMSGerror', $data['Error']); 
								$_SESSION['myProfileMSGerror'] = $data['Error'];
		                    }
		                }
	                	$entity_id = $this->common_model->addData('users',$userData);
			                
			            if ($entity_id) {
			            	$user_data = $this->common_model->getSingleRow('users','entity_id',$entity_id);
				            $this->session->set_userdata(
								array(
								  'UserID' => $user_data->entity_id,
								  'userFirstname' => $user_data->first_name,                            
								  'userLastname' => $user_data->last_name,                            
								  'userEmail' => $user_data->email,                                   
								  'userPhone' => $user_data->mobile_number,
								  'userImage' => $user_data->image,                            
								  //'is_admin_login' => 0,                           
								  'is_user_login' => 1, //0
								  'UserType' => $user_data->user_type,
								)
							);
					        $data['enter_otp'] = 'no'; //'yes';
					        $phone_codeval = ($this->input->post('phone_code'))?$this->input->post('phone_code'):'';
    	                    $this->session->set_userdata('enter_otp', $data['enter_otp']);
    	                    $this->session->set_userdata('phone_codeval', $phone_codeval); 
    		            	$data['success'] = $this->lang->line('registered_success');
    		            	//$this->session->set_flashdata('success_MSG', $data['success']);
    		            	$_SESSION['success_MSG'] = $data['success'];
    		            	if($this->session->userdata('sign_up_from_checkout_page') && $this->session->userdata('sign_up_from_checkout_page') == 1){
    		            		// redirect(base_url().'checkout');
    		            		redirect(base_url().'home/registration');
    		            	}else{
    		            		if($this->session->userdata('previous_url')) {
									// redirect($this->session->userdata('previous_url'));
									redirect(base_url().'home/registration');
								}
    		            		redirect(base_url().'myprofile');
    		            		//redirect(base_url().'home/registration');	
    		            	}
			            }
		        	} else {
		        		$data['error'] = $this->lang->line('front_registration_fail');
		        		//$this->session->set_flashdata('error_MSG', $data['error']);
		        		$_SESSION['error_MSG'] = $data['error'];
		        	}
		        	//if($data['error'] != $this->lang->line('wrong_referral_code')){
		        		redirect(base_url().'home/registration');
		        		exit;
		        	//}
		        }
		    }
		} else {
			$this->session->set_userdata('is_user_login', 1);
			if($this->session->userdata('previous_url')) {
		        redirect($this->session->userdata('previous_url'));
		    } else {
		    	redirect(base_url().'myprofile');
		    }
        }
	    // Facebook authentication url 
		/*$data['authURL'] =  $this->facebook->login_url();
		$data['google_login_url'] = $this->google->loginURL();*/
		$data['current_page'] = 'Registration';
		$this->load->view('registration',$data);
	}
	// user forgot password
	public function forgot_password(){ 
		if($this->input->post('forgot_submit_page') == "Submit"){ 
			$this->form_validation->set_rules('email_forgot', $this->lang->line('email'), 'trim|required|valid_email');      
	        if ($this->form_validation->run())
	        {   
	        	$checkRecord = $this->common_model->getRowsMultipleWhere('users', array('email'=>strtolower($this->input->post('email_forgot')),'user_type' => 'User','status'=>1));
	        	$arr['forgot_success'] = '';
	        	$arr['forgot_error'] = '';
		        if(!empty($checkRecord[0])) {
		        	if($checkRecord[0]->is_deleted == 1){
		        		$arr['forgot_error'] = $this->lang->line('acc_validation_forgt_pass');
		        	}else if($checkRecord[0]->active == 1){
		        		// confirmation link
			            if($this->input->post('email_forgot')){
			            	$language_slug = $this->session->userdata('language_slug');
			                $verificationCode = random_string('alnum', 20).$checkRecord[0]->entity_id.random_string('alnum', 5);

			                $confirmationLink = '<a href="'.base_url().'user/reset/'.$verificationCode.'/'.$language_slug.'" style="text-decoration:underline;" >'.$this->lang->line('here').'</a>';   
			                $email_template = $this->db->get_where('email_template',array('email_slug'=>'forgot-password','language_slug'=>$language_slug))->first_row();        
			                $arrayData = array('FirstName'=>$checkRecord[0]->first_name,'ForgotPasswordLink'=>$confirmationLink);
			                $EmailBody = generateEmailBody($email_template->message,$arrayData);

			                //get System Option Data
			                $this->db->select('OptionValue');
			                $FromEmailID = $this->db->get_where('system_option',array('OptionSlug'=>'From_Email_Address'))->first_row();

			                $this->db->select('OptionValue');
			                $FromEmailName = $this->db->get_where('system_option',array('OptionSlug'=>'Email_From_Name'))->first_row();
			              
			                $this->load->library('email');  
			                $config['charset'] = "utf-8";
			                $config['mailtype'] = "html";
			                $config['newline'] = "\r\n";      
			                $this->email->initialize($config);  
			                $this->email->from($FromEmailID->OptionValue, $FromEmailName->OptionValue);  
			                $this->email->to($this->input->post('email_forgot'));      
			                $this->email->subject($email_template->subject);  
			                $this->email->message($EmailBody);            
			                $this->email->send();

	                        // update verification code
			                $addata = array('email_verification_code'=>$verificationCode);
			                $this->common_model->updateData('users',$addata,'entity_id',$checkRecord[0]->entity_id);
			            }
		            	$arr['forgot_success'] = $this->lang->line('forgot_success');;
		        	} else {
		        		$this->db->select('OptionValue');                
				        $this->db->where('OptionSlug','Admin_Email_Address');        
				        $admin_email = $this->db->get('system_option')->first_row();
						$arr['forgot_error'] = $this->lang->line('login_deactivedis').' '.$admin_email->OptionValue;
						//$arr['forgot_error'] = $this->lang->line('front_login_deactivate');
		        	}
			            
		        } else {
		            $arr['forgot_error'] = $this->lang->line('email_not_exist');
		        }
	        }
	    }

	    echo json_encode($arr);
	}
	// user logout
	public function logout(){ 
        $this->session->unset_userdata('UserID');
        $this->session->unset_userdata('userFirstname');
        $this->session->unset_userdata('userLastname');
        $this->session->unset_userdata('userEmail');   
        $this->session->unset_userdata('userPhone'); 
        $this->session->unset_userdata('is_user_login'); 
        $this->session->unset_userdata('package_id');
        $this->session->unset_userdata('social_media_id');
        $this->session->unset_userdata('previous_url');  
        $this->session->set_userdata('order_mode_frm_dropdown', ''); 
        delete_cookie('cart_details');
		delete_cookie('cart_restaurant');          
        $this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate, no-transform, max-age=0, post-check=0, pre-check=0");
        $this->output->set_header("Pragma: no-cache");
    }
    // add lat long to session once if searched by user
    public function addLatLong(){
    	if(!empty($this->input->post('lat')) && !empty($this->input->post('long')) && !empty($this->input->post('address'))){
    		$this->session->set_userdata(
				array(
				  'searched_lat' => $this->input->post('lat'),
				  'searched_long' => $this->input->post('long'),  
				  'searched_address' => $this->input->post('address'),  
				)
			);
    	}
    }
	// get Popular Resturants
	public function getPopularResturants(){
		$data['page_title'] = $this->lang->line('popular_restaurants').' | '.$this->lang->line('site_title');
		$order_mode = ($this->input->post('order_mode'))?$this->input->post('order_mode'):'';
		if($order_mode != ''){
	      $this->session->set_userdata('order_mode_frm_dropdown', $order_mode);
	    } else {
	      $this->session->set_userdata('order_mode_frm_dropdown', '');
	    }
		$restaurants = $this->home_model->getRestaurants($order_mode);
		if (!empty($this->input->post('latitude')) && !empty($this->input->post('longitude'))) { 
			$address = $this->getAddress($this->input->post('latitude'),$this->input->post('longitude'));
			if (!empty($restaurants)) {
				foreach ($restaurants as $key => $value) {
					$distance = $this->getDistance($this->input->post('latitude'),$this->input->post('longitude'), $value['latitude'], $value['longitude']);
					$range = $this->common_model->getRange();
					$maximum_range = (float)$range[1]->OptionValue;
					$restaurants[$key]['distance'] = $distance;
					if ((int)$distance < $maximum_range) {
						$nearbyRestaurants[] = $restaurants[$key];
					}
				}
			}
			//distance sorting for home page
			array_multisort(array_column($nearbyRestaurants, "distance"), SORT_ASC, $nearbyRestaurants );
			
			if (!empty($nearbyRestaurants)) {
				foreach ($nearbyRestaurants as $key => $value) {
					$ratings = $this->home_model->getRestaurantReview($value['content_id']);
					$nearbyRestaurants[$key]['ratings'] = $ratings;
				}
				$nearbyRestaurant = array_values($nearbyRestaurants);
				usort($nearbyRestaurant, function($a, $b) {
    			return $b['timings']['closing'] > $a['timings']['closing'];
				});
			}
			$data['nearbyRestaurants'] = $nearbyRestaurant;
		}
		else
		{
			if (!empty($restaurants)) {
				foreach ($restaurants as $key => $value) {
					$ratings = $this->home_model->getRestaurantReview($value['content_id']);
					$restaurants[$key]['ratings'] = $ratings;
				}
				$restaurant = array_values($restaurants);
				usort($restaurant, function($a, $b) {
    			return $b['timings']['closing'] > $a['timings']['closing'];
				});
			}
			$data['nearbyRestaurants'] = $restaurant;
		}
		$this->load->view('popular_restaurants',$data);
	}
	// get user's address with lat long
	public function getUserAddress(){
		$this->session->set_userdata(
			array(
			  'latitude' => $this->input->post('latitude'),
			  'longitude' => $this->input->post('longitude'),
			)
		);
		$address = $this->getAddress($this->input->post('latitude'),$this->input->post('longitude'));
		echo json_encode($address);
	}
	// get distance between two pair of coordinates
	function getDistance($latitude1, $longitude1, $latitude2, $longitude2) {  
		$earth_radius = 3959;

		$dLat = deg2rad($latitude2 - $latitude1);  
		$dLon = deg2rad($longitude2 - $longitude1);  

		$a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($latitude1)) * cos(deg2rad($latitude2)) * sin($dLon/2) * sin($dLon/2);  
		$c = 2 * asin(sqrt($a));  
		$d = $earth_radius * $c;  
		return $d;  
	}
	// get address from lat long
	function getAddress($latitude,$longitude){ 
	    if(!empty($latitude) && !empty($longitude)){
	        //Send request and receive json data by address
	        $geocodeFromLatLong = file_get_contents('https://maps.googleapis.com/maps/api/geocode/json?latlng='.trim($latitude).','.trim($longitude).'&key='.google_key); 
	        $output = json_decode($geocodeFromLatLong);
	        $status = $output->status;
	        //Get address from json data
	        $address = ($status=="OK")?$output->results[1]->formatted_address:'';
	        //Return address of the given latitude and longitude
	        if(!empty($address)) {
	            return $address;
	        }
	        else
	        {
	            return false;
	        }
	    }
	    else
	    {
	        return false;   
	    }
	}
	// categories search
	public function quickCategorySearch(){
		$data['page_title'] = $this->lang->line('popular_restaurants').' | '.$this->lang->line('site_title');
		$restaurants = $this->home_model->searchRestaurants($this->input->post('category_id'),$this->input->post('order_mode'));
		if (!empty($restaurants)) {
			foreach ($restaurants as $key => $value) {
				$distance = $this->getDistance($this->session->userdata('latitude'),$this->session->userdata('longitude'), $value['latitude'], $value['longitude']);
				$range = $this->common_model->getRange();
				$maximum_range = (float)$range[1]->OptionValue;
				if ($distance < $maximum_range) {
					$nearbyRestaurants[] = $restaurants[$key];
				}
			}
		}
		if (!empty($nearbyRestaurants)) {
			foreach ($nearbyRestaurants as $key => $value) {
				$ratings = $this->home_model->getRestaurantReview($value['res_content_id']);
				$nearbyRestaurants[$key]['ratings'] = $ratings;
			}
		}
		usort($nearbyRestaurants, function($a, $b) {
        return $b['timings']['closing'] > $a['timings']['closing'];
        });
		$data['nearbyRestaurants'] = $nearbyRestaurants;
		$this->load->view('popular_restaurants',$data);
	}
	// function to get  the address
	function get_lat_long($address){
	    $address = str_replace(" ", "+", $address);
	    $json = file_get_contents("http://maps.google.com/maps/api/geocode/json?address=$address&sensor=false&region=$region");
	    $json = json_decode($json);
	    $lat = $json->{'results'}[0]->{'geometry'}->{'location'}->{'lat'};
	    $long = $json->{'results'}[0]->{'geometry'}->{'location'}->{'lng'};
	    $latlng = array('latitude'=>$lat,'longitude'=>$long);
	    return json_encode($latlng);
	}
	// get users notification
	public function getNotifications(){
		if (!empty($this->session->userdata('UserID'))) {
			$data['userUnreadNotifications'] = $this->common_model->getUsersNotification($this->session->userdata('UserID'),'unread');
			$reminder = $this->common_model->EventBookingReminderNoti();
			$table_reminder = $this->common_model->TableBookingReminderNoti();
			$currentDateTime = date("Y-m-d H:i:s");
			$newDateTime = date("Y-m-d H:i:s", strtotime("+2 hours")); 
			foreach ($reminder as $key => $value) {
				$hourdiff = round((strtotime($value['booking_date'] ) - strtotime($currentDateTime))/3600, 2);
				if($hourdiff <= 2 && $hourdiff>0)
				{
					$data['event_booking_reminder'][] = $value;
				}
			}
			foreach ($table_reminder as $key => $value) {
			 	$date_time = $value['booking_date']." ".$value['start_time'];
	            $hourdiff = round((strtotime($date_time ) - strtotime($currentDateTime))/3600, 1);
			 	if($hourdiff <= 2  && $hourdiff > 0)
			    {
			    	$data['table_booking_reminder'][] = $value;
			    }
			}
			$data['notification_count'] = (!empty($data['userUnreadNotifications']))?count($data['userUnreadNotifications']):0 + (!empty($data['event_booking_reminder']))?count($data['event_booking_reminder']):0 + (!empty($data['table_booking_reminder']))?count($data['table_booking_reminder']):0;
			$data['userNotifications'] = $this->common_model->getUsersNotification($this->session->userdata('UserID'));
			$this->load->view('ajax_notifications',$data);
		}
	}
	// get unread notifications
	public function unreadNotifications() { 
		if (!empty($this->session->userdata('UserID'))) { 
			$updateData = array(
				'view_status' => 1,
			);
			$this->common_model->updateData('user_order_notification',$updateData,'user_id',$this->session->userdata('UserID'));
			$this->common_model->updateData('user_event_notifications',$updateData,'user_id',$this->session->userdata('UserID'));
			$this->common_model->updateData('user_table_notifications',$updateData,'user_id',$this->session->userdata('UserID'));
			$data['userUnreadNotifications'] = $this->common_model->getUsersNotification($this->session->userdata('UserID'),'unread');
			$data['notification_count'] = (!empty($data['userUnreadNotifications']))?count($data['userUnreadNotifications']):0;
			$data['userNotifications'] = $this->common_model->getUsersNotification($this->session->userdata('UserID'));
		}
	}

	public function cookie()
	{
	    $data['page_title'] = $this->lang->line('cookie_policy'). ' | ' . $this->lang->line('site_title');
		$data['current_page'] = 'Cookie Policy'; 	   
		$language_slug = $this->session->userdata('language_slug');
		$data['cookie_policy'] = $this->common_model->getCmsPages($language_slug,'cookie-policy');
		  $this->load->view('cookie-policy',$data);
	}
}