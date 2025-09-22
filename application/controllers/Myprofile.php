<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Myprofile extends CI_Controller {
  
	public function __construct() {
		parent::__construct();      
        if (!$this->session->userdata('is_user_login')) {
            redirect('home');
        }  
		$this->load->library('form_validation');
		$this->load->model(ADMIN_URL.'/common_model');  
		$this->load->model('/home_model');     
		$this->load->model('/myprofile_model');    
	}
	// my profile index page
	public function index()
	{	
		$data['page_title'] = $this->lang->line('my_profile').' | '.$this->lang->line('site_title');
		$data['current_page'] = 'MyProfile';
		$data['selected_tab'] = ""; 
		
		/* mobilPay payment integration : start */
		//method 1
		$url = parse_url($_SERVER['REQUEST_URI']);
		parse_str($url['query'], $params);
		if(!empty($params['order_id'])) { 
			if($params['pay_status'] == 'confirmed/captured') {
				$data['payment'] = array(
	                'status'=>'paid',
	                'message'=>$params['error_msg'],
	                'order_id'=>$params['order_id'],
	                'order_delivery'=>$params['order_delivery'],
	                'pay_status'=>$params['pay_status'],
	            );
			} elseif($params['pay_status'] == 'pending' && ($params['error_msg']=='Transaction approved' || $params['error_msg']=='Tranzactia aprobata')){
				$data['payment'] = array(
	                'status'=>'paid',
	                'message'=>$params['error_msg'],
	                'order_id'=>$params['order_id'],
	                'order_delivery'=>$params['order_delivery'],
	                'pay_status'=>$params['pay_status'],
	                /*'earned_points' => $earned_points,*/
	            );
			}else {
				$data['payment'] = array(
	                'status'=>'paid',
	                'message'=>$params['error_msg'],
	                'order_id'=>$params['order_id'],
	                'order_delivery'=>$params['order_delivery'],
	                'pay_status'=>$params['pay_status'],
	                /*'earned_points' => $earned_points,*/
	            );
			}
		}
		/* mobilPay payment integration : end */
		
		if($this->input->post('submit_profile') == "Save"){ 
			$this->form_validation->set_rules('first_name', $this->lang->line('first_name'), 'trim|required'); 
			$this->form_validation->set_rules('phone_number', $this->lang->line('phone_number'), 'trim|required'); 
	        $this->form_validation->set_rules('email', $this->lang->line('email'), 'trim|required|min_length[6]'); 
		    if(!empty($this->input->post('password'))){
		        $this->form_validation->set_rules('password', $this->lang->line('title_newpassword'), 'trim|min_length[8]');
	            $this->form_validation->set_rules('confirm_password', $this->lang->line('confirm_pass'), 'trim|min_length[8]|matches[password]');       
	        }
	        if ($this->form_validation->run())
	        { 
	        	$updateUserData = array(                  
					'first_name' =>$this->input->post('first_name'),
					'last_name' =>$this->input->post('last_name'),                  
					'mobile_number' =>$this->input->post('phone_number'),                  
					'email' =>$this->input->post('email'),              
					'updated_by'=>$this->session->userdata("UserID"),
					'updated_date'=>date('Y-m-d H:i:s')
				);                 
				if (!empty($this->input->post('password')) && !empty($this->input->post('confirm_password'))) {
					$newEncryptPass  = md5(SALT.$this->input->post('password'));
					$updateUserData['password'] = $newEncryptPass;
				}   
                if (!empty($_FILES['image']['name']))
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
                    if ($this->upload->do_upload('image'))
                    {
                      $img = $this->upload->data();

                      //Code for compress image :: Start
                      $fileName = basename($img['file_name']);                   
                      $imageUploadPath = './uploads/profile/'. $fileName; 
                      $imageTemp = $_FILES["image"]["tmp_name"];
                      $compressedImage = $this->common_model->compressImage($imageTemp, $imageUploadPath); 
                      //Code for compress image :: End
                      
                      $updateUserData['image'] = "profile/".$img['file_name'];   
                      if($this->input->post('uploaded_image')){
                        @unlink(FCPATH.'uploads/'.$this->input->post('uploaded_image'));
                      }  
                    }
                    else
                    {
                      $data['Error'] = $this->upload->display_errors();
                      $this->form_validation->set_message('upload_invalid_filetype', $this->lang->line('upload_invalid_file_type'));
                      //$this->session->set_flashdata('myProfileMSGerror', $data['Error']); 
		        					$_SESSION['myProfileMSGerror'] = $data['Error'];
                    }
                }
                if(empty($data['Error'])){
					$affected_rows = $this->common_model->updateData('users',$updateUserData,'entity_id',$this->input->post('entity_id'));  
					if ($affected_rows) {
						/*
							Issue: When profile is updated without image session data displaying default image till user is logged in
							Solution: Set session data for user image if user has uploaded image in profile update.
							Updated On : 28/10/2020
						*/
						$userdata_array = [];
						$userdata_array["UserID"] = $this->input->post('entity_id');
						$userdata_array["userFirstname"] = $this->input->post('first_name');
						$userdata_array["userLastname"] = $this->input->post('last_name');
						$userdata_array["userEmail"] = $this->input->post('email');
						$userdata_array["userPhone"] = $this->input->post('phone_number');
						if (!empty($_FILES['image']['name']))
                		{
                			$userdata_array["userImage"] = $updateUserData['image'];
                		}
                		$this->session->set_userdata($userdata_array);
					}           
					//$this->session->set_flashdata('myProfileMSG', $this->lang->line('success_update')); 
					$_SESSION['myProfileMSG'] = $this->lang->line('success_update');
					echo 'success'; 
                }
	        }
	        else
	        {
	        	echo validation_errors();
	        }
	        exit;
		}
		$data['profile'] = $this->common_model->getSingleRow('users','entity_id',$this->session->userdata('UserID'));
		$data['addresses'] = $this->common_model->getMultipleRows('user_address','user_entity_id',$this->session->userdata('UserID'));
		$data['in_process_orders'] = $this->myprofile_model->getOrderDetail('process',$this->session->userdata('UserID'),'',order_count,1);
		$data['in_process_orders_count'] = $this->myprofile_model->getOrderCount('process',$this->session->userdata('UserID'),'');  
		if (!empty($data['in_process_orders'])) {
			foreach ($data['in_process_orders'] as $key => $value) {
				$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
				$data['in_process_orders'][$key]['ratings'] = $ratings;
			}
		}
		$reviewOrderId = $this->myprofile_model->getUserOrderReview($this->session->userdata('UserID'));
        $arrReviewOrderId = array();
        if(!empty($reviewOrderId)){
        	$arrReviewOrderId = array_column($reviewOrderId, 'order_id');
        }
        $data['arrReviewOrderId'] = $arrReviewOrderId;

	    $data['past_orders'] = $this->myprofile_model->getOrderDetail('past',$this->session->userdata('UserID'),'',order_count,1);    
    	$data['past_orders_count'] = $this->myprofile_model->getOrderCount('past',$this->session->userdata('UserID'),'');
	    if (!empty($data['past_orders'])) {
			foreach ($data['past_orders'] as $key => $value) {
				$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
				$data['past_orders'][$key]['ratings'] = $ratings;
				$total_orders = $this->myprofile_model->getTotalOrders($this->session->userdata('UserID'),$value['restaurant_id']);
				$total_reviews = $this->myprofile_model->getTotalReviews($this->session->userdata('UserID'),$value['res_content_id']);
				$data['past_orders'][$key]['remaining_reviews'] = $total_orders - $total_reviews;
			}
		} 
		// bookings tab data
		$data['upcoming_events'] = $this->myprofile_model->getBooking($this->session->userdata('UserID'),'upcoming');  
		$data['past_events'] = $this->myprofile_model->getBooking($this->session->userdata('UserID'),'past');  
		if (!empty($data['upcoming_events'])) {
			foreach ($data['upcoming_events'] as $key => $value) {
				$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
				$data['upcoming_events'][$key]['ratings'] = $ratings;
			}
		}
		if (!empty($data['past_events'])) {
			foreach ($data['past_events'] as $key => $value) {
				$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
				$data['past_events'][$key]['ratings'] = $ratings;
			}
		}
		// table bookings tab data
		$data['upcoming_tables'] = $this->myprofile_model->gettableBooking($this->session->userdata('UserID'),'upcoming');  
		$data['past_tables'] = $this->myprofile_model->gettableBooking($this->session->userdata('UserID'),'past');  
		if (!empty($data['upcoming_tables'])) {
			foreach ($data['upcoming_tables'] as $key => $value) {
				$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
				$data['upcoming_tables'][$key]['ratings'] = $ratings;
			}
		}
		if (!empty($data['past_tables'])) {
			foreach ($data['past_tables'] as $key => $value) {
				$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
				$data['past_tables'][$key]['ratings'] = $ratings;
			}
		}
		//get bookmarked res
		$data['users_bookmarks'] = $this->myprofile_model->getBookmarks($this->session->userdata('UserID'));
		if (!empty($data['users_bookmarks'])){
			foreach ($data['users_bookmarks'] as $key => $value){
				$ratings = $this->common_model->getRestaurantReview($value['content_id']);
				$data['users_bookmarks'][$key]['ratings'] = $ratings;
			}
		}
		// my addressess tab data
		$data['users_address'] = $this->myprofile_model->getAddress($this->session->userdata('UserID'));
		// my notifications tab data
		$data['users_notifications'] = $this->myprofile_model->getNotifications($this->session->userdata('UserID'));
		// cancel order timer 
		$data['cancel_order_timer'] = $this->db->get_where('system_option',array('OptionSlug'=>'cancel_order_timer'))->first_row();
		$this->load->view('myprofile',$data);
	}
	// get order details
	public function getOrderDetails(){
		$data['page_title'] = $this->lang->line('order_details').' | '.$this->lang->line('site_title');
		$order_details = array();
		if (!empty($this->input->post('order_id'))) {
			$data['order_details'] = $this->myprofile_model->getOrderDetail('','',$this->input->post('order_id'));
			if (!empty($data['order_details'])) {
				foreach ($data['order_details'] as $key => $value) {
					$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
					$data['order_details'][$key]['ratings'] = $ratings;
				}
			} 
		}
		$this->load->view('ajax_order_details',$data);
	}
	// getAllOrders ajax call
	public function getOrderHistory(){
		$data['page_title'] = $this->lang->line('order_history').' | '.$this->lang->line('site_title');
		$data['in_process_orders'] = $this->myprofile_model->getOrderDetail('process',$this->session->userdata('UserID'),'');  
		if (!empty($data['in_process_orders'])) {
			foreach ($data['in_process_orders'] as $key => $value) {
				$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
				$data['in_process_orders'][$key]['ratings'] = $ratings;
			}
		}
		$reviewOrderId = $this->myprofile_model->getUserOrderReview($this->session->userdata('UserID'));
        $arrReviewOrderId = array();
        if(!empty($reviewOrderId)){
        	$arrReviewOrderId = array_column($reviewOrderId, 'order_id');
        }
        $data['arrReviewOrderId'] = $arrReviewOrderId;

        $data['past_orders'] = $this->myprofile_model->getOrderDetail('past',$this->session->userdata('UserID'),'');
        if (!empty($data['past_orders'])) {
			foreach ($data['past_orders'] as $key => $value) {
				$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
				$data['past_orders'][$key]['ratings'] = $ratings;
			}
		} 
		$this->load->view('ajax_order_history',$data);
	}
	// get booking details
	public function getBookingDetails(){
		$data['page_title'] = $this->lang->line('booking_details').' | '.$this->lang->line('site_title');
		//get System Option Data
       /* $this->db->select('OptionValue');
        $currency_id = $this->db->get_where('system_option',array('OptionSlug'=>'currency'))->first_row();
        $data['currency_symbol'] = $this->common_model->getCurrencySymbol($currency_id->OptionValue);*/
		$booking_details = array();
		if (!empty($this->input->post('event_id'))) {
			$data['booking_details'] = $this->myprofile_model->getBooking($this->session->userdata('UserID'),'',$this->input->post('event_id'));
			if (!empty($data['booking_details'])) {
				foreach ($data['booking_details'] as $key => $value) {
					$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
					$data['booking_details'][$key]['ratings'] = $ratings;
				}
			} 
		}		
		$this->load->view('ajax_booking_details',$data);
	}
	// edit address
	public function getEditAddress(){
		if (!empty($this->input->post('address_id'))) {
			$data = $this->myprofile_model->getAddress($this->session->userdata('UserID'),$this->input->post('address_id'));  
		}
		echo json_encode($data[0]);
	}
	// view users bookings
	public function view_my_bookings()
    { 
		$data['page_title'] = $this->lang->line('my_bookings').' | '.$this->lang->line('site_title');
		$data['selected_tab'] = "bookings";   
		$data['profile'] = $this->common_model->getSingleRow('users','entity_id',$this->session->userdata('UserID'));
		$data['addresses'] = $this->common_model->getMultipleRows('user_address','user_entity_id',$this->session->userdata('UserID'));
		$data['in_process_orders'] = $this->myprofile_model->getOrderDetail('process',$this->session->userdata('UserID'),'');  
		if (!empty($data['in_process_orders'])) {
			foreach ($data['in_process_orders'] as $key => $value) {
				$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
				$data['in_process_orders'][$key]['ratings'] = $ratings;
			}
		}
		$reviewOrderId = $this->myprofile_model->getUserOrderReview($this->session->userdata('UserID'));
        $arrReviewOrderId = array();
        if(!empty($reviewOrderId)){
        	$arrReviewOrderId = array_column($reviewOrderId, 'order_id');
        }
        $data['arrReviewOrderId'] = $arrReviewOrderId;

        $data['past_orders'] = $this->myprofile_model->getOrderDetail('past',$this->session->userdata('UserID'),'');
        if (!empty($data['past_orders'])) {
			foreach ($data['past_orders'] as $key => $value) {
				$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
				$data['past_orders'][$key]['ratings'] = $ratings;
			}
		} 
		// bookings tab data
		$data['upcoming_events'] = $this->myprofile_model->getBooking($this->session->userdata('UserID'),'upcoming');  
		$data['past_events'] = $this->myprofile_model->getBooking($this->session->userdata('UserID'),'past');  
		if (!empty($data['upcoming_events'])) {
			foreach ($data['upcoming_events'] as $key => $value) {
				$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
				$data['upcoming_events'][$key]['ratings'] = $ratings;
			}
		}
		if (!empty($data['past_events'])) {
			foreach ($data['past_events'] as $key => $value) {
				$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
				$data['past_events'][$key]['ratings'] = $ratings;
			}
		}
		// table bookings tab data
		$data['upcoming_tables'] = $this->myprofile_model->gettableBooking($this->session->userdata('UserID'),'upcoming');  
		$data['past_tables'] = $this->myprofile_model->gettableBooking($this->session->userdata('UserID'),'past');  
		if (!empty($data['upcoming_tables'])) {
			foreach ($data['upcoming_tables'] as $key => $value) {
				$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
				$data['upcoming_tables'][$key]['ratings'] = $ratings;
			}
		}
		if (!empty($data['past_tables'])) {
			foreach ($data['past_tables'] as $key => $value) {
				$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
				$data['past_tables'][$key]['ratings'] = $ratings;
			}
		}
		// my notifications tab data
		$data['users_notifications'] = $this->myprofile_model->getNotifications($this->session->userdata('UserID'));
		//get bookmark res
		$data['users_bookmarks'] = $this->myprofile_model->getBookmarks($this->session->userdata('UserID'));
		if (!empty($data['users_bookmarks'])){
			foreach ($data['users_bookmarks'] as $key => $value){
				$ratings = $this->common_model->getRestaurantReview($value['content_id']);
				$data['users_bookmarks'][$key]['ratings'] = $ratings;
			}
		}
		// my addressess tab data
		$data['users_address'] = $this->myprofile_model->getAddress($this->session->userdata('UserID'));
		$this->load->view('myprofile',$data);
    }
    // view users addresses
	public function view_my_addresses()
    { 
		$data['page_title'] = $this->lang->line('my_addresses').' | '.$this->lang->line('site_title');
		$data['selected_tab'] = "addresses";  
		$data['profile'] = $this->common_model->getSingleRow('users','entity_id',$this->session->userdata('UserID'));
		$data['addresses'] = $this->common_model->getMultipleRows('user_address','user_entity_id',$this->session->userdata('UserID'));
		$data['in_process_orders'] = $this->myprofile_model->getOrderDetail('process',$this->session->userdata('UserID'),'');  
		if (!empty($data['in_process_orders'])) {
			foreach ($data['in_process_orders'] as $key => $value) {
				$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
				$data['in_process_orders'][$key]['ratings'] = $ratings;
			}
		}
		$reviewOrderId = $this->myprofile_model->getUserOrderReview($this->session->userdata('UserID'));
        $arrReviewOrderId = array();
        if(!empty($reviewOrderId)){
        	$arrReviewOrderId = array_column($reviewOrderId, 'order_id');
        }
        $data['arrReviewOrderId'] = $arrReviewOrderId;

        $data['past_orders'] = $this->myprofile_model->getOrderDetail('past',$this->session->userdata('UserID'),'');
        if (!empty($data['past_orders'])) {
			foreach ($data['past_orders'] as $key => $value) {
				$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
				$data['past_orders'][$key]['ratings'] = $ratings;
			}
		} 
		// bookings tab data
		$data['upcoming_events'] = $this->myprofile_model->getBooking($this->session->userdata('UserID'),'upcoming');  
		$data['past_events'] = $this->myprofile_model->getBooking($this->session->userdata('UserID'),'past');  
		if (!empty($data['upcoming_events'])) {
			foreach ($data['upcoming_events'] as $key => $value) {
				$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
				$data['upcoming_events'][$key]['ratings'] = $ratings;
			}
		}
		if (!empty($data['past_events'])) {
			foreach ($data['past_events'] as $key => $value) {
				$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
				$data['past_events'][$key]['ratings'] = $ratings;
			}
		}
		// table bookings tab data
		$data['upcoming_tables'] = $this->myprofile_model->gettableBooking($this->session->userdata('UserID'),'upcoming');  
		$data['past_tables'] = $this->myprofile_model->gettableBooking($this->session->userdata('UserID'),'past');  
		if (!empty($data['upcoming_tables'])) {
			foreach ($data['upcoming_tables'] as $key => $value) {
				$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
				$data['upcoming_tables'][$key]['ratings'] = $ratings;
			}
		}
		if (!empty($data['past_tables'])) {
			foreach ($data['past_tables'] as $key => $value) {
				$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
				$data['past_tables'][$key]['ratings'] = $ratings;
			}
		}
		// my notifications tab data
		$data['users_notifications'] = $this->myprofile_model->getNotifications($this->session->userdata('UserID'));
		//get bookmark res
		$data['users_bookmarks'] = $this->myprofile_model->getBookmarks($this->session->userdata('UserID'));
		if (!empty($data['users_bookmarks'])){
			foreach ($data['users_bookmarks'] as $key => $value){
				$ratings = $this->common_model->getRestaurantReview($value['content_id']);
				$data['users_bookmarks'][$key]['ratings'] = $ratings;
			}
		}
		// my addressess tab data
		$data['users_address'] = $this->myprofile_model->getAddress($this->session->userdata('UserID'));
		$this->load->view('myprofile',$data);
    }
	// add user's address
	public function addAddress(){ 
		$data['page_title'] = $this->lang->line('add_address').' | '.$this->lang->line('site_title');
		if($this->input->post('submit_address') != ""){ 
			$this->form_validation->set_rules('address_field', $this->lang->line('address'), 'trim|required');
			$this->form_validation->set_rules('landmark', $this->lang->line('landmark'), 'trim|required'); 
	        $this->form_validation->set_rules('latitude', $this->lang->line('latitude'), 'trim|required'); 
	        $this->form_validation->set_rules('longitude', $this->lang->line('longitude'), 'trim|required');
			//$this->form_validation->set_rules('zipcode', $this->lang->line('zipcode'), 'trim|required'); 
			$this->form_validation->set_rules('city', $this->lang->line('city'), 'trim|required');
			// $this->form_validation->set_rules('state', $this->lang->line('state'), 'trim|required');
			// $this->form_validation->set_rules('country', $this->lang->line('country'), 'trim|required'); 
            $this->form_validation->set_rules('user_entity_id', $this->lang->line('user'), 'trim|required');       
	        if ($this->form_validation->run())
	        { 
	        	$add_data = array(
	                'address'=>$this->input->post('address_field'),
	                'search_area'=>$this->input->post('add_address_area'),
	                'landmark'=>$this->input->post('landmark'),
	                'latitude'=>$this->input->post('latitude'),
	                'longitude'=>$this->input->post('longitude'),
	                //'zipcode'=>$this->input->post('zipcode'),
	                'city'=>$this->input->post('city'),
	                'state'=>$this->input->post('state'),
	                'country'=>$this->input->post('country'),
	                'user_entity_id'=>$this->input->post('user_entity_id')
	            );
				if (!empty($this->input->post('add_entity_id'))) 
				{
					$this->common_model->updateData('user_address',$add_data,'entity_id',$this->input->post('add_entity_id')); // edit address
					//$this->session->set_flashdata('myProfileMSG', $this->lang->line('success_update')); 
					$_SESSION['myProfileMSG'] = $this->lang->line('success_update');
				}
				else 
				{
					$address_id = $this->common_model->addData('user_address',$add_data); // add address
					//$this->session->set_flashdata('myProfileMSG', $this->lang->line('success_add')); 
					$_SESSION['myProfileMSG'] = $this->lang->line('success_add');
				}
				echo 'success';
				exit;
	        }
	        else
	        {
	        	echo validation_errors();
				exit;
	        }
		}
	}
	// delete Address
	public function ajaxDeleteAddress(){
		if (!empty($this->input->post('address_id'))) {
			$this->common_model->deleteData('user_address','entity_id',$this->input->post('address_id'));
		}
	}
	// set main address
	public function ajaxSetAddress(){
		if (!empty($this->input->post('address_id')) && !empty($this->session->userdata('UserID'))) {
			$updateData = array(
				'is_main' => 0 
			);
			$this->common_model->updateData('user_address',$updateData,'user_entity_id',$this->session->userdata('UserID'));
			$updateMainData = array(
				'is_main' => 1
			);
			$this->common_model->updateData('user_address',$updateMainData,'entity_id',$this->input->post('address_id'));
		}
	}
    /*
    * Server side validation check email exist
    */
	public function checkPhone($str){
		$UserID = $this->input->post('entity_id');      
		$checkPhone = $this->myprofile_model->checkPhone($str,$this->input->post('entity_id')); 
		if($checkPhone>0){
			$this->form_validation->set_message('checkPhone',$this->lang->line('number_already_registered'));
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
		$UserID = $this->input->post('entity_id');      
		$checkEmail = $this->myprofile_model->checkEmail($str,$this->input->post('entity_id'));       
		if($checkEmail>0){
			$this->form_validation->set_message('checkEmail','User have already registered with this email!');
			return FALSE;
		}
		else{
			return TRUE;
		}
	}
	// delete Address
	public function ajaxDeleteAccount(){
		if (!empty($this->input->post('user_id'))) {
			$is_deleted = $this->common_model->deleteAccount($this->input->post('user_id'));
		}
	}

	//re-order changes :: start
	public function getReOrderDetails(){
		$data['page_title'] = $this->lang->line('order_details').' | '.$this->lang->line('site_title');
		$order_details = array();
		if (!empty($this->input->post('order_id'))) {
			$data['order_details'] = $this->myprofile_model->getOrderDetail('','',$this->input->post('order_id'));
			if (!empty($data['order_details'])) {
				foreach ($data['order_details'] as $key => $value) {
					$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
					$data['order_details'][$key]['ratings'] = $ratings;
				}
			} 
		}
		$data1 = $data['order_details'][0]['items'];
		if(sizeof($data1)>1) {
			$data['is_multiple']=1;
		} else {
			$data['is_multiple']=0;
		}
		$this->load->view('ajax_reorder_details',$data);
	}
	//re-order changes :: end
	//cancel order changes :: start
	public function getCancelOrderReasons(){
		$data['page_title'] = $this->lang->line('cancel_order').' | '.$this->lang->line('site_title');
		$order_details = array();
		if (!empty($this->input->post('order_id'))) {
			$data['cancel_order_reasons'] = $this->myprofile_model->getCancelOrderReasons($this->input->post('order_id'));
			$data['order_id'] = $this->input->post('order_id');
		}
		$this->load->view('ajax_cancel_reason',$data);
	}
	public function OrderCancel(){
		$current_order_status = 0;
		$is_cancel_order = 'yes';
		$order_id = ($this->input->post('order_id'))?$this->input->post('order_id'):0;
		if($order_id && $order_id>0)
		{
			$current_order_status = $this->myprofile_model->getOrderstatusLast($order_id);
		}
		if($current_order_status=="placed") {
			$order_status = 'cancel';
			$order_id = $this->input->post('order_id');
			$user_id = $this->input->post('user_id');
			$reason = $this->input->post('reason');
			$this->db->set('order_status',$order_status)->where('entity_id',$order_id)->update('order_master');
			$this->db->set('cancel_reason',$reason)->where('entity_id',$order_id)->update('order_master');
	        $status_created_by ='Customer';
	        $addData = array(
	                'order_id'=>$order_id,
	                'order_status'=>$order_status,
	                'time'=>date('Y-m-d H:i:s'),
	                'status_created_by'=>$status_created_by
	            );
	        $order_id = $this->myprofile_model->addData('order_status',$addData);
	        $order_status = 'order_canceled';
	        $this->db->set('is_updateorder','0')->where('entity_id',$order_id)->update('order_detail');
	    } else {
	    	$is_cancel_order = 'no';
	    }
	    $array_view = array(
			'is_cancel_order'=>$is_cancel_order,
			'cancel_msg'=>($is_cancel_order == 'yes')?'':(($current_order_status=="rejected")?$this->lang->line('order_already_rejected'):$this->lang->line('order_already_accepted')),
			'oktxt'=>($is_cancel_order == 'yes')?'':$this->lang->line('ok'),
		);
		echo json_encode($array_view); exit;
	}
	//cancel order changes :: end
	// get table booking details
	public function getTableBookingDetails(){
		$data['page_title'] = $this->lang->line('booking_details').' | '.$this->lang->line('site_title');
		$booking_details = array();
		if (!empty($this->input->post('table_id'))) {
			$data['booking_details'] = $this->myprofile_model->gettableBooking($this->session->userdata('UserID'),'',$this->input->post('table_id'));
			if (!empty($data['booking_details'])) {
				foreach ($data['booking_details'] as $key => $value) {
					$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
					$data['booking_details'][$key]['ratings'] = $ratings;
				}
			} 
		}	
		$this->load->view('ajax_table_booking_details',$data);
	}
	// view users table bookings
	public function view_my_tablebookings()
    { 
		$data['page_title'] = $this->lang->line('table_bookings').' | '.$this->lang->line('site_title');
		$data['selected_tab'] = "table_bookings";   
		$data['profile'] = $this->common_model->getSingleRow('users','entity_id',$this->session->userdata('UserID'));
		$data['addresses'] = $this->common_model->getMultipleRows('user_address','user_entity_id',$this->session->userdata('UserID'));
		$data['in_process_orders'] = $this->myprofile_model->getOrderDetail('process',$this->session->userdata('UserID'),'');  
		if (!empty($data['in_process_orders'])) {
			foreach ($data['in_process_orders'] as $key => $value) {
				$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
				$data['in_process_orders'][$key]['ratings'] = $ratings;
			}
		}
		$reviewOrderId = $this->myprofile_model->getUserOrderReview($this->session->userdata('UserID'));
        $arrReviewOrderId = array();
        if(!empty($reviewOrderId)){
        	$arrReviewOrderId = array_column($reviewOrderId, 'order_id');
        }
        $data['arrReviewOrderId'] = $arrReviewOrderId;

        $data['past_orders'] = $this->myprofile_model->getOrderDetail('past',$this->session->userdata('UserID'),'');
        if (!empty($data['past_orders'])) {
			foreach ($data['past_orders'] as $key => $value) {
				$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
				$data['past_orders'][$key]['ratings'] = $ratings;
			}
		} 
		// bookings tab data
		$data['upcoming_events'] = $this->myprofile_model->getBooking($this->session->userdata('UserID'),'upcoming');  
		$data['past_events'] = $this->myprofile_model->getBooking($this->session->userdata('UserID'),'past');  
		if (!empty($data['upcoming_events'])) {
			foreach ($data['upcoming_events'] as $key => $value) {
				$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
				$data['upcoming_events'][$key]['ratings'] = $ratings;
			}
		}
		if (!empty($data['past_events'])) {
			foreach ($data['past_events'] as $key => $value) {
				$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
				$data['past_events'][$key]['ratings'] = $ratings;
			}
		}
		// table bookings tab data
		$data['upcoming_tables'] = $this->myprofile_model->gettableBooking($this->session->userdata('UserID'),'upcoming');  
		$data['past_tables'] = $this->myprofile_model->gettableBooking($this->session->userdata('UserID'),'past');  
		if (!empty($data['upcoming_tables'])) {
			foreach ($data['upcoming_tables'] as $key => $value) {
				$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
				$data['upcoming_tables'][$key]['ratings'] = $ratings;
			}
		}
		if (!empty($data['past_tables'])) {
			foreach ($data['past_tables'] as $key => $value) {
				$ratings = $this->common_model->getRestaurantReview($value['res_content_id']);
				$data['past_tables'][$key]['ratings'] = $ratings;
			}
		}
		// my notifications tab data
		$data['users_notifications'] = $this->myprofile_model->getNotifications($this->session->userdata('UserID'));
		//get bookmark res
		$data['users_bookmarks'] = $this->myprofile_model->getBookmarks($this->session->userdata('UserID'));
		if (!empty($data['users_bookmarks'])){
			foreach ($data['users_bookmarks'] as $key => $value){
				$ratings = $this->common_model->getRestaurantReview($value['content_id']);
				$data['users_bookmarks'][$key]['ratings'] = $ratings;
			}
		}
		// my addressess tab data
		$data['users_address'] = $this->myprofile_model->getAddress($this->session->userdata('UserID'));
		$this->load->view('myprofile',$data);
    }
    //New code for order pagination :: Start
	public function getOrderPagination() 
	{		
			$order_flag = $this->input->post('order_flag');
			$page_no = $this->input->post('page_no');
			$data_orders = $this->myprofile_model->getOrderDetail($order_flag,$this->session->userdata('UserID'),'',order_count,$page_no);    
	    $next_page_count = $this->myprofile_model->getOrderCount($order_flag,$this->session->userdata('UserID'),order_count,$page_no+1);

	    $html = '';
	    if(!empty($data_orders))
	    {
	    	$html = '<div class="row orders-box-row display-flex">';
				foreach ($data_orders as $key => $value)
				{
					$subtotal = 0;
          $delivery_charges = 0;
          $total = 0;
          $coupon_amount = 0;
          if (!empty($value['price'])) {
              foreach($value['price'] as $pkey => $pvalue){
                  if(isset($pvalue['label_key']) && $pvalue['label_key'] == "Sub Total") {
                    $subtotal = $pvalue['value'];
                  }
                  if(isset($pvalue['label_key']) && $pvalue['label_key'] == "Delivery Charge"){
                    $delivery_charges = $pvalue['value'];
                  }
                  if(isset($pvalue['label_key']) && $pvalue['label_key'] == "Coupon Amount"){
                    $coupon_amount = $pvalue['value'];
                  }
                  if(isset($pvalue['label_key']) && $pvalue['label_key'] == "Total"){
                    $total = $pvalue['value'];
                  }
              }
          }

					$ratings = $this->common_model->getRestaurantReview($value['restaurant_id']);
					$image = (file_exists(FCPATH.'uploads/'.$value['restaurant_image']) && $value['restaurant_image']!='') ?  image_url. $value['restaurant_image'] : default_icon_img;

					$staus_display = $this->lang->line($value['payment_status']);
					if($value['payment_status']=='paid' || $value['payment_status']== NULL)
					{
						$staus_display = $this->lang->line($value['order_status']);
					}

					$html .= '
					<div class="col-xl-6 col-lg-12">
            <div class="ordering-box-main">
                <div class="ordering-box-top">
                    <div class="ordering-box-img">
                        <div class="ordering-img">
                            <img src="'.$image.'">';
                            $rattingval = '';
                            if ($show_restaurant_reviews) { 
                             $rattingval = ($value['ratings'] > 0)?'<strong>'.$value['ratings'].'</strong>':'<strong class="newres">'. $this->lang->line("new") .'</strong>';
                            }

          $html .= $rattingval;           
          $html .= '</div>
                    </div>
                    <div class="ordering-box-text">
                        <h6>'.$value['restaurant_name'].'</h6>
                        <p>#'.$this->lang->line('orderid').' - '.$value['order_id'].'</p>
                        <strong>'.$this->lang->line('price').' : <span>'.currency_symboldisplay($total,$value['currency_symbol']).'</span></strong>
                    </div>
	                </div>
	                <div class="ordering-box-bottom">
	                    <span class="date-icon">'.date("d M Y", strtotime($value['order_date'])).'</span>
	                    <span class="relivered-icon">'.$staus_display.'</span>
	                    <div class="ordering-btn">
	                        <button class="btn" data-toggle="modal" onclick="order_details('.$value['order_id'].')">'.$this->lang->line('view_details').'</button>
	                    </div>
	                </div>
	            </div>
	        </div> 
					';
				}
				$html .= '</div>';
			}
			$resp_arr = array('order_html'=> $html,'next_page_count'=>$next_page_count);
			echo json_encode($resp_arr);
	}
	//New code for order pagination :: End
	public function removeBookmark(){
		$this->myprofile_model->removeBookmark($this->session->userdata('UserID'),$this->input->post('restaurant_id'));
	}
	public function ajaxNotification()
	{
		$html = '';
		$noti_id = ($this->input->post('noti_id'))?$this->input->post('noti_id'):0;
		$noti_title = '';
		if($noti_id && $noti_id>0)
		{
			$notifications = $this->myprofile_model->getNotificationsdtl($noti_id);
			$description = $notifications->notification_description;
			$noti_title = $notifications->notification_title;
			$html = str_replace("\n", '<br>', $description);				
		}	
		$arrResponse = array();
		$arrResponse['notification_title'] = $noti_title;
		$arrResponse['notification_description'] = $html;
		echo json_encode($arrResponse);
    }
    //Code for find the current order stauts :: Start
    public function getlatestOrderstaus()
		{
			$order_status = 0;
			$order_id = ($this->input->post('order_id'))?$this->input->post('order_id'):0;				
			if($order_id && $order_id>0)
			{
				$order_status = $this->myprofile_model->getOrderstatusLast($order_id);														
			}				
			echo $order_status; exit;
	  }
	  //Code for find the current order stauts :: End
}
?>
