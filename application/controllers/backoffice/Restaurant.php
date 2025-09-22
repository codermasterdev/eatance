<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Restaurant extends CI_Controller {
    public $controller_name = 'restaurant';
    public $prefix = '_re'; 
    public $menu_prefix = '_menu';
    public $package_prefix = '_pac';
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('is_admin_login')) {
            redirect(ADMIN_URL.'/home');
        }
        $this->load->library('form_validation');
        $this->load->model(ADMIN_URL.'/restaurant_model');
    }
    // view restaurant
    public function view(){
        $data['meta_title'] = $this->lang->line('manage_res').' | '.$this->lang->line('site_title');
        $data['Languages'] = $this->common_model->getLanguages();     
        $this->load->view(ADMIN_URL.'/restaurant',$data);
    }
    // add restaurant
    public function add(){
        $data['meta_title'] = $this->lang->line('title_admin_restaurantadd').' | '.$this->lang->line('site_title');
        //get System Option Data
        /*$this->db->select('OptionValue');
        $currency_id = $this->db->get_where('system_option',array('OptionSlug'=>'currency'))->first_row();*/
        if($this->input->post('submit_page') == "Submit")
        {   
            if($this->input->post('add_res_branch')=='res'){
                $this->form_validation->set_rules('res_name', $this->lang->line('res_name'), 'trim|required');
            }
            if($this->input->post('add_res_branch')=='branch'){
                $this->form_validation->set_rules('branch_name', $this->lang->line('branch_name'), 'trim|required');
                $this->form_validation->set_rules('branch_entity_id', $this->lang->line('add_res_branch'), 'trim|required');
            }
            if($this->session->userdata('AdminUserType') == 'MasterAdmin'){
                $this->form_validation->set_rules('restaurant_owner_id', $this->lang->line('restaurant_owner'), 'trim|required|numeric');
            }
            $this->form_validation->set_rules('currency_id', $this->lang->line('currency'), 'trim|required');
            $this->form_validation->set_rules('phone_number', $this->lang->line('phone_number'), 'trim'); //|callback_checkExist
            $this->form_validation->set_rules('email', $this->lang->line('email'), 'trim|valid_email|callback_checkEmailExist');
            // $this->form_validation->set_rules('branch_admin_id', $this->lang->line('branch_admin'), 'trim|required|numeric');
            // $this->form_validation->set_rules('no_of_table', $this->lang->line('no_of_table'), 'trim|required');
            $this->form_validation->set_rules('address', $this->lang->line('address'), 'trim|required');
            $this->form_validation->set_rules('about_restaurant', $this->lang->line('about_restaurant'), 'trim|required');
            $this->form_validation->set_rules('latitude', $this->lang->line('latitude'), 'trim|required');
            $this->form_validation->set_rules('longitude', $this->lang->line('longitude'), 'trim|required');
            $this->form_validation->set_rules('state', $this->lang->line('state'), 'trim|required');
            $this->form_validation->set_rules('country', $this->lang->line('country'), 'trim|required');
            $this->form_validation->set_rules('city',$this->lang->line('city'), 'trim|required');
            //$this->form_validation->set_rules('zipcode', $this->lang->line('zipcode'), 'trim|required');
            $this->form_validation->set_rules('amount_type', $this->lang->line('tax_amount'), 'trim|required');
            $this->form_validation->set_rules('amount', $this->lang->line('amount'), 'trim|required');
            // $this->form_validation->set_rules('enable_hours', $this->lang->line('enable_hours'), 'trim|required');
            // service fee changes start
            $this->form_validation->set_rules('is_service_fee_enable',$this->input->post('is_service_fee_enable'), 'trim|required');
            if($this->input->post('is_service_fee_enable') && $this->input->post('is_service_fee_enable') == '1'){
                $this->form_validation->set_rules('service_fee_type',$this->lang->line('service_fee_type'), 'trim|required');
                $this->form_validation->set_rules('service_fee',$this->lang->line('service_fee'), 'trim|required');
            }
            // service fee changes end
            //print receipt changes :: start
            if($this->input->post('is_printer_available') && $this->input->post('is_printer_available') == '1'){
                $this->form_validation->set_rules('printer_paper_height',$this->lang->line('printer_paper_height'), 'trim|required');
                $this->form_validation->set_rules('printer_paper_width',$this->lang->line('printer_paper_width'), 'trim|required');
            }
            //print receipt changes :: end
            $this->form_validation->set_rules('contractual_commission',$this->lang->line('contractual_commission'), 'trim|required|max_length[5]');
            $this->form_validation->set_rules('order_mode[]', $this->lang->line('order_mode'), 'trim|required|in_list[Delivery,PickUp]');

            if($this->input->post('allow_event_booking') && $this->input->post('allow_event_booking') == '1'){
                $this->form_validation->set_rules('capacity', $this->lang->line('event_booking_capacity'), 'trim|required');
                $this->form_validation->set_rules('event_online_availability',$this->lang->line('event_online_availability'), 'trim|required');
                $this->form_validation->set_rules('event_minimum_capacity',$this->lang->line('event_minimum_capacity'), 'trim|required');
            }
            if($this->input->post('enable_table_booking') && $this->input->post('enable_table_booking') == '1'){
                $this->form_validation->set_rules('table_booking_capacity',$this->lang->line('table_booking_capacity'), 'trim|required');
                $this->form_validation->set_rules('table_online_availability',$this->lang->line('table_online_availability'), 'trim|required');
                $this->form_validation->set_rules('table_minimum_capacity',$this->lang->line('table_minimum_capacity'), 'trim|required');
                $this->form_validation->set_rules('allowed_days_table',$this->lang->line('allowed_days_table'), 'trim|required');
            }
            //check form validation using codeigniter
            if ($this->form_validation->run())
            {  
                if($this->input->post('add_res_branch')=='res'){
                    $name = $this->input->post('res_name');
                    $content_type = 'restaurant';
                } elseif($this->input->post('add_res_branch')=='branch'){
                    $name = $this->input->post('branch_name');
                    $content_type = 'branch';
                }
                if(!$this->input->post('content_id')){
                    //ADD DATA IN CONTENT SECTION
                    $add_content = array(
                      'content_type'=>$content_type,  //$this->uri->segment('2'),
                      'created_by'=>$this->session->userdata("AdminUserID"),  
                      'created_date'=>date('Y-m-d H:i:s')                      
                    );
                    $ContentID = $this->restaurant_model->addData('content_general',$add_content);
                    $restaurant_slug = slugify($name,'restaurant','restaurant_slug');
                }else{                    
                    $ContentID = $this->input->post('content_id');
                    $slug = $this->restaurant_model->getRestaurantSlug($this->input->post('content_id'));
                    $restaurant_slug = $slug->restaurant_slug;
                }
                $add_data = array(
                    'name'=>$name,
                    'restaurant_slug'=>$restaurant_slug,
                    'currency_id' =>$this->input->post('currency_id'),
                    //'currency_id' =>$this->input->post('currency_id'),
                    'phone_code' =>$this->input->post('phone_code'),
                    'phone_number' =>$this->input->post('phone_number'),
                    'email' =>$this->input->post('email'),
                    // 'no_of_table' =>$this->input->post('no_of_table'),
                    // 'no_of_hall' =>$this->input->post('no_of_hall'),
                    // 'hall_capacity' =>$this->input->post('hall_capacity'),
                    'amount_type'=>$this->input->post("amount_type"),
                    'amount'=>$this->input->post("amount"),
                    'is_service_fee_enable'=>$this->input->post("is_service_fee_enable"),
                    //'enable_hours'=>$this->input->post("enable_hours"),
                    'is_printer_available'=>$this->input->post("is_printer_available"),
                    'enable_hours'=>1,
                    'status'=>1,
                    'content_id'=>$ContentID,
                    'language_slug'=>$this->uri->segment('4'),
                    'created_by' => $this->session->userdata('AdminUserID'),
                    'food_type'=> implode(',', $this->input->post("food_type")),
                    'driver_commission'=>$this->input->post('driver_commission'),
                    'contractual_commission'=>$this->input->post('contractual_commission'),
                    'about_restaurant'=>$this->input->post('about_restaurant')
                );
                if(!$this->input->post('content_id')){
                    $add_data['branch_entity_id'] = ($this->input->post('branch_entity_id'))?$this->input->post('branch_entity_id'):0;
                    $add_data['capacity'] = ($this->input->post('capacity'))?$this->input->post('capacity'):NULL;
                    $add_data['order_mode'] = implode(',', $this->input->post('order_mode'));
                    $add_data['allow_event_booking']=($this->input->post("allow_event_booking"))?$this->input->post("allow_event_booking"):0;
                    $add_data['event_online_availability']=($this->input->post("event_online_availability"))?$this->input->post("event_online_availability"):NULL;
                    $add_data['event_minimum_capacity']=($this->input->post("event_minimum_capacity"))?$this->input->post("event_minimum_capacity"):NULL;
                    $add_data['enable_table_booking']=($this->input->post("enable_table_booking"))?$this->input->post("enable_table_booking"):0;
                    $add_data['table_booking_capacity']=($this->input->post("table_booking_capacity"))?$this->input->post("table_booking_capacity"):NULL;
                    $add_data['table_online_availability']=($this->input->post("table_online_availability"))?$this->input->post("table_online_availability"):NULL;
                    $add_data['table_minimum_capacity']=($this->input->post("table_minimum_capacity"))?$this->input->post("table_minimum_capacity"):NULL;
                    $add_data['allowed_days_table']=($this->input->post("allowed_days_table"))?$this->input->post("allowed_days_table"):NULL;
                } else {
                    $add_content_based_data = array(
                        'capacity' => ($this->input->post('capacity'))?$this->input->post('capacity'):NULL,
                        'branch_entity_id'=>($this->input->post('branch_entity_id'))?$this->input->post('branch_entity_id'):0,
                        'order_mode' => implode(',', $this->input->post('order_mode')),
                        'allow_event_booking'=>($this->input->post("allow_event_booking"))?$this->input->post("allow_event_booking"):0,
                        'event_online_availability'=>($this->input->post("event_online_availability"))?$this->input->post("event_online_availability"):NULL,
                        'event_minimum_capacity'=>($this->input->post("event_minimum_capacity"))?$this->input->post("event_minimum_capacity"):NULL,
                        'enable_table_booking'=>($this->input->post("enable_table_booking"))?$this->input->post("enable_table_booking"):0,
                        'table_booking_capacity'=>($this->input->post("table_booking_capacity"))?$this->input->post("table_booking_capacity"):NULL,
                        'table_online_availability'=>($this->input->post("table_online_availability"))?$this->input->post("table_online_availability"):NULL,
                        'table_minimum_capacity'=>($this->input->post("table_minimum_capacity"))?$this->input->post("table_minimum_capacity"):NULL,
                        'allowed_days_table'=>($this->input->post("allowed_days_table"))?$this->input->post("allowed_days_table"):NULL,
                    );
                }
                if($this->session->userdata('AdminUserType') == 'MasterAdmin'){
                    if(!$this->input->post('content_id')){
                        $add_data['restaurant_owner_id'] = $this->input->post('restaurant_owner_id');
                        $add_data['branch_admin_id'] = ($this->input->post('branch_admin_id'))?$this->input->post('branch_admin_id'):NULL;
                    } else {
                        $add_content_based_data['restaurant_owner_id'] = $this->input->post('restaurant_owner_id');
                        $add_content_based_data['branch_admin_id'] = ($this->input->post('branch_admin_id'))?$this->input->post('branch_admin_id'):NULL;
                    }
                }
                if($this->session->userdata('AdminUserType') == 'Admin'){
                    if(!$this->input->post('content_id')){
                        $add_data['restaurant_owner_id'] = $this->session->userdata('AdminUserID');
                        $add_data['branch_admin_id'] = ($this->input->post('branch_admin_id'))?$this->input->post('branch_admin_id'):NULL;
                    } else {
                        $add_content_based_data['restaurant_owner_id'] = $this->session->userdata('AdminUserID');
                        $add_content_based_data['branch_admin_id'] = ($this->input->post('branch_admin_id'))?$this->input->post('branch_admin_id'):NULL;
                    }
                }
                if($this->input->post('is_service_fee_enable') && $this->input->post('is_service_fee_enable') == '1')
                {
                    $add_data['service_fee_type'] = $this->input->post("service_fee_type");
                    $add_data['service_fee'] = $this->input->post("service_fee");
                }
                //print receipt changes :: start
                if($this->input->post('is_printer_available') && $this->input->post('is_printer_available') == '1'){
                    $add_data['printer_paper_height'] = $this->input->post("printer_paper_height");
                    $add_data['printer_paper_width'] = $this->input->post("printer_paper_width");
                }
                //print receipt changes :: end
                if(!empty($this->input->post('timings'))){
                    $timingsArr = $this->input->post('timings');
                    $newTimingArr = array();
                    foreach($timingsArr as $key=>$value) {
                        if(!empty($value['off']) && (empty($value['open']) && empty($value['close']))) {
                            $newTimingArr[$key]['open'] = '';
                            $newTimingArr[$key]['close'] = '';
                            $newTimingArr[$key]['off'] = '0';
                        } else {
                            if(!empty($value['open']) && !empty($value['close'])) {
                                $newTimingArr[$key]['open'] = $this->common_model->setZonebaseTime($value['open']);
                                $newTimingArr[$key]['close'] = $this->common_model->setZonebaseTime($value['close']);
                                $newTimingArr[$key]['off'] = '1';
                            } else {
                                $newTimingArr[$key]['open'] = '';
                                $newTimingArr[$key]['close'] = '';
                                $newTimingArr[$key]['off'] = '0';
                            }
                        }
                    }
                    if(!$this->input->post('content_id')){
                        $add_data['timings'] = serialize($newTimingArr); 
                    } else {
                        $add_content_based_data['timings'] = serialize($newTimingArr); 
                    }
                }                                        
                if (!empty($_FILES['Image']['name']))
                {
                    $this->load->library('upload');
                    $config['upload_path'] = './uploads/restaurant';
                    $config['allowed_types'] = 'gif|jpg|png|jpeg';  
                    $config['max_size'] = '500'; //in KB    
                    $config['encrypt_name'] = TRUE;               
                    // create directory if not exists
                    if (!@is_dir('uploads/restaurant')) {
                      @mkdir('./uploads/restaurant', 0777, TRUE);
                    }
                    $this->upload->initialize($config);                  
                    if ($this->upload->do_upload('Image'))
                    {
                      $img = $this->upload->data();

                      //Code for compress image :: Start
                      $fileName = basename($img['file_name']);                   
                      $imageUploadPath = './uploads/restaurant/'. $fileName; 
                      $imageTemp = $_FILES["Image"]["tmp_name"];
                      $compressedImage = $this->common_model->compressImage($imageTemp, $imageUploadPath); 
                      //Code for compress image :: End

                      $add_data['image'] = "restaurant/".$img['file_name'];    
                    }
                    else
                    {
                      $data['Error'] = $this->upload->display_errors();
                      $this->form_validation->set_message('upload_invalid_filetype', $this->lang->line('upload_invalid_file_type'));
                    }
                }
                $entity_id = '';
                if(empty($data['Error'])){
                    $entity_id = $this->restaurant_model->addData('restaurant',$add_data);
                    if(!empty($add_content_based_data)){
                        $this->restaurant_model->updateData($add_content_based_data,'restaurant','content_id',$ContentID);
                    }
                     //for address
                    $add_data = array(
                        'resto_entity_id'=>$entity_id,
                        'address' =>$this->input->post('address'),
                        'latitude' =>$this->input->post('latitude'),
                        'longitude'=>$this->input->post("longitude"),
                        'state'=>$this->input->post("state"),
                        'country'=>$this->input->post("country"),
                        'city'=>$this->input->post("city"),
                        //'zipcode'=>$this->input->post("zipcode"),
                        'content_id'=>$ContentID,
                        'language_slug'=>$this->uri->segment('4'),
                    );
                    $this->restaurant_model->addData('restaurant_address',$add_data);

                    //New code adde to assign branch admin :: Start :: 09-10-2020
                    $branch_admin_id = ($this->input->post('branch_admin_id') != '')?$this->input->post('branch_admin_id'):'';
                    if(intval($branch_admin_id)>0)
                    {
                        $owner_Arr = array(
                            'restaurant_content_id'=>$ContentID,
                            'branch_admin_id'=>$branch_admin_id
                        );
                        $this->restaurant_model->addData('restaurant_branch_map',$owner_Arr);
                    }                    
                    //New code adde to assign branch admin :: End :: 09-10-2020

                    if($this->session->userdata('adminemail')){
                        $this->db->select('OptionValue');
                        $FromEmailID = $this->db->get_where('system_option',array('OptionSlug'=>'From_Email_Address'))->first_row();

                        $this->db->select('OptionValue');
                        $FromEmailName = $this->db->get_where('system_option',array('OptionSlug'=>'Email_From_Name'))->first_row();
                        $this->db->select('subject,message');
                        $Emaildata = $this->db->get_where('email_template',array('email_slug'=>'new-restaurant-alert','language_slug'=>$this->session->userdata('language_slug'),'status'=>1))->first_row();

                        $arrayData = array('FirstName'=>$this->session->userdata('adminFirstname'),'restaurant_name'=>$name);
                        $EmailBody = generateEmailBody($Emaildata->message,$arrayData);  
                        if(!empty($EmailBody)){     
                            $this->load->library('email');  
                            $config['charset'] = 'iso-8859-1';  
                            $config['wordwrap'] = TRUE;  
                            $config['mailtype'] = 'html';  
                            $this->email->initialize($config);  
                            $this->email->from($FromEmailID->OptionValue, $FromEmailName->OptionValue);  
                            $this->email->to(trim($this->session->userdata('adminemail'))); 
                            $this->email->subject($Emaildata->subject);  
                            $this->email->message($EmailBody);  
                            $this->email->send();
                        } 
                    }
                    //get restaurant ans set in session
                    $restaurant = $this->common_model->getRestaurantinSession('restaurant',$this->session->userdata('AdminUserID'));
                    if(!empty($restaurant))
                    {
                        $restaurant = array_column($restaurant, 'entity_id');
                        $this->session->set_userdata('restaurant',$restaurant);
                    }
                    $_SESSION['page_MSG'] = $this->lang->line('success_add');
                    redirect(base_url().ADMIN_URL.'/'.$this->controller_name.'/view');             
                }
                   
            }
        } elseif($this->input->post('submit_page') == "Save") {   
            if($this->input->post('add_res_branch')=='res'){
                $this->form_validation->set_rules('res_name', $this->lang->line('res_name'), 'trim|required');
            }
            if($this->input->post('add_res_branch')=='branch'){
                $this->form_validation->set_rules('branch_name', $this->lang->line('branch_name'), 'trim|required');
                $this->form_validation->set_rules('branch_entity_id', $this->lang->line('add_res_branch'), 'trim|required');
            }
            if($this->session->userdata('AdminUserType') == 'MasterAdmin'){
                $this->form_validation->set_rules('restaurant_owner_id', $this->lang->line('restaurant_owner'), 'trim|required|numeric');
            }
            $this->form_validation->set_rules('currency_id', $this->lang->line('currency'), 'trim|required');
            $this->form_validation->set_rules('phone_number', $this->lang->line('phone_number'), 'trim'); //|callback_checkExist
            $this->form_validation->set_rules('email', $this->lang->line('email'), 'trim|valid_email|callback_checkEmailExist');
            // $this->form_validation->set_rules('branch_admin_id', $this->lang->line('restaurant_admin'), 'trim|required|numeric');
            // $this->form_validation->set_rules('no_of_table', $this->lang->line('no_of_table'), 'trim|required');
            $this->form_validation->set_rules('address', $this->lang->line('address'), 'trim|required');
            $this->form_validation->set_rules('about_restaurant', $this->lang->line('about_restaurant'), 'trim|required');
            $this->form_validation->set_rules('latitude', $this->lang->line('latitude'), 'trim|required');
            $this->form_validation->set_rules('longitude', $this->lang->line('longitude'), 'trim|required');
            $this->form_validation->set_rules('state', $this->lang->line('state'), 'trim|required');
            $this->form_validation->set_rules('country', $this->lang->line('country'), 'trim|required');
            $this->form_validation->set_rules('city',$this->lang->line('city'), 'trim|required');
            //$this->form_validation->set_rules('zipcode', $this->lang->line('zipcode'), 'trim|required');
            $this->form_validation->set_rules('amount_type', $this->lang->line('tax_amount'), 'trim|required');
            $this->form_validation->set_rules('amount', $this->lang->line('amount'), 'trim|required');
            // $this->form_validation->set_rules('enable_hours', $this->lang->line('enable_hours'), 'trim|required');
            // service fee changes start
            $this->form_validation->set_rules('is_service_fee_enable',$this->input->post('is_service_fee_enable'), 'trim|required');
            if($this->input->post('is_service_fee_enable') && $this->input->post('is_service_fee_enable') == '1'){
                $this->form_validation->set_rules('service_fee_type',$this->lang->line('service_fee_type'), 'trim|required');
                $this->form_validation->set_rules('service_fee',$this->lang->line('service_fee'), 'trim|required');
            }
            // service fee changes end
            //print receipt changes :: start
            if($this->input->post('is_printer_available') && $this->input->post('is_printer_available') == '1'){
                $this->form_validation->set_rules('printer_paper_height',$this->lang->line('printer_paper_height'), 'trim|required');
                $this->form_validation->set_rules('printer_paper_width',$this->lang->line('printer_paper_width'), 'trim|required');
            }
            //print receipt changes :: end
            $this->form_validation->set_rules('contractual_commission',$this->lang->line('contractual_commission'), 'trim|required|max_length[5]');
            $this->form_validation->set_rules('order_mode[]', $this->lang->line('order_mode'), 'trim|required|in_list[Delivery,PickUp]');

            if($this->input->post('allow_event_booking') && $this->input->post('allow_event_booking') == '1'){
                $this->form_validation->set_rules('capacity', $this->lang->line('event_booking_capacity'), 'trim|required');
                $this->form_validation->set_rules('event_online_availability',$this->lang->line('event_online_availability'), 'trim|required');
                $this->form_validation->set_rules('event_minimum_capacity',$this->lang->line('event_minimum_capacity'), 'trim|required');
            }
            if($this->input->post('enable_table_booking') && $this->input->post('enable_table_booking') == '1'){
                $this->form_validation->set_rules('table_booking_capacity',$this->lang->line('table_booking_capacity'), 'trim|required');
                $this->form_validation->set_rules('table_online_availability',$this->lang->line('table_online_availability'), 'trim|required');
                $this->form_validation->set_rules('table_minimum_capacity',$this->lang->line('table_minimum_capacity'), 'trim|required');
                $this->form_validation->set_rules('allowed_days_table',$this->lang->line('allowed_days_table'), 'trim|required');
            }
            //check form validation using codeigniter
            if ($this->form_validation->run())
            {  
                if($this->input->post('add_res_branch')=='res'){
                    $name = $this->input->post('res_name');
                    $content_type = 'restaurant';
                } elseif($this->input->post('add_res_branch')=='branch'){
                    $name = $this->input->post('branch_name');
                    $content_type = 'branch';
                }
                if(!$this->input->post('content_id')){
                    //ADD DATA IN CONTENT SECTION
                    $add_content = array(
                      'content_type'=>$content_type,  //$this->uri->segment('2'),
                      'created_by'=>$this->session->userdata("AdminUserID"),  
                      'created_date'=>date('Y-m-d H:i:s')                      
                    );
                    $ContentID = $this->restaurant_model->addData('content_general',$add_content);
                    $restaurant_slug = slugify($name,'restaurant','restaurant_slug');
                }else{                    
                    $ContentID = $this->input->post('content_id');
                    $slug = $this->restaurant_model->getRestaurantSlug($this->input->post('content_id'));
                    $restaurant_slug = $slug->restaurant_slug;
                }
                $add_data = array(                  
                    'name'=>$name,
                    'restaurant_slug'=>$restaurant_slug,
                    // 'currency_id' =>$currency_id->OptionValue,
                    'currency_id' =>$this->input->post('currency_id'),
                    'phone_code' =>$this->input->post('phone_code'),
                    'phone_number' =>$this->input->post('phone_number'),
                    'email' =>$this->input->post('email'),
                    // 'no_of_table' =>$this->input->post('no_of_table'),
                    // 'no_of_hall' =>$this->input->post('no_of_hall'),
                    // 'hall_capacity' =>$this->input->post('hall_capacity'),
                    'amount_type'=>$this->input->post("amount_type"),
                    'amount'=>$this->input->post("amount"),
                    'is_service_fee_enable'=>$this->input->post("is_service_fee_enable"),
                    //'enable_hours'=>$this->input->post("enable_hours"),
                    'is_printer_available'=>$this->input->post("is_printer_available"),
                    'enable_hours'=>0,
                    'status'=>0,
                    'content_id'=>$ContentID,
                    'language_slug'=>$this->uri->segment('4'),
                    'created_by' => $this->session->userdata('AdminUserID'),
                    'food_type'=> implode(',', $this->input->post("food_type")),
                    'driver_commission'=>$this->input->post('driver_commission'),
                    'contractual_commission'=>$this->input->post('contractual_commission'),
                    'about_restaurant'=>$this->input->post('about_restaurant')
                );
                if(!$this->input->post('content_id')){
                    $add_data['branch_entity_id'] = ($this->input->post('branch_entity_id'))?$this->input->post('branch_entity_id'):0;
                    $add_data['capacity'] = ($this->input->post('capacity'))?$this->input->post('capacity'):NULL;
                    $add_data['order_mode'] = implode(',', $this->input->post('order_mode'));
                    $add_data['allow_event_booking']=($this->input->post("allow_event_booking"))?$this->input->post("allow_event_booking"):0;
                    $add_data['event_online_availability']=($this->input->post("event_online_availability"))?$this->input->post("event_online_availability"):NULL;
                    $add_data['event_minimum_capacity']=($this->input->post("event_minimum_capacity"))?$this->input->post("event_minimum_capacity"):NULL;
                    $add_data['enable_table_booking']=($this->input->post("enable_table_booking"))?$this->input->post("enable_table_booking"):0;
                    $add_data['table_booking_capacity']=($this->input->post("table_booking_capacity"))?$this->input->post("table_booking_capacity"):NULL;
                    $add_data['table_online_availability']=($this->input->post("table_online_availability"))?$this->input->post("table_online_availability"):NULL;
                    $add_data['table_minimum_capacity']=($this->input->post("table_minimum_capacity"))?$this->input->post("table_minimum_capacity"):NULL;
                    $add_data['allowed_days_table']=($this->input->post("allowed_days_table"))?$this->input->post("allowed_days_table"):NULL;
                } else {
                    $add_content_based_data = array(
                        'capacity' => ($this->input->post('capacity'))?$this->input->post('capacity'):NULL,
                        'branch_entity_id'=>($this->input->post('branch_entity_id'))?$this->input->post('branch_entity_id'):0,
                        'order_mode' => implode(',', $this->input->post('order_mode')),
                        'allow_event_booking'=>($this->input->post("allow_event_booking"))?$this->input->post("allow_event_booking"):0,
                        'event_online_availability'=>($this->input->post("event_online_availability"))?$this->input->post("event_online_availability"):NULL,
                        'event_minimum_capacity'=>($this->input->post("event_minimum_capacity"))?$this->input->post("event_minimum_capacity"):NULL,
                        'enable_table_booking'=>($this->input->post("enable_table_booking"))?$this->input->post("enable_table_booking"):0,
                        'table_booking_capacity'=>($this->input->post("table_booking_capacity"))?$this->input->post("table_booking_capacity"):NULL,
                        'table_online_availability'=>($this->input->post("table_online_availability"))?$this->input->post("table_online_availability"):NULL,
                        'table_minimum_capacity'=>($this->input->post("table_minimum_capacity"))?$this->input->post("table_minimum_capacity"):NULL,
                        'allowed_days_table'=>($this->input->post("allowed_days_table"))?$this->input->post("allowed_days_table"):NULL,
                    );
                }
                if($this->session->userdata('AdminUserType') == 'MasterAdmin'){
                    if(!$this->input->post('content_id')){
                        $add_data['restaurant_owner_id'] = $this->input->post('restaurant_owner_id');
                        $add_data['branch_admin_id'] = ($this->input->post('branch_admin_id'))?$this->input->post('branch_admin_id'):NULL;
                    } else {
                        $add_content_based_data['restaurant_owner_id'] = $this->input->post('restaurant_owner_id');
                        $add_content_based_data['branch_admin_id'] = ($this->input->post('branch_admin_id'))?$this->input->post('branch_admin_id'):NULL;
                    }
                }
                if($this->session->userdata('AdminUserType') == 'Admin'){
                    if(!$this->input->post('content_id')){
                        $add_data['restaurant_owner_id'] = $this->session->userdata('AdminUserID');
                        $add_data['branch_admin_id'] = ($this->input->post('branch_admin_id'))?$this->input->post('branch_admin_id'):NULL;
                    } else {
                        $add_content_based_data['restaurant_owner_id'] = $this->session->userdata('AdminUserID');
                        $add_content_based_data['branch_admin_id'] = ($this->input->post('branch_admin_id'))?$this->input->post('branch_admin_id'):NULL;
                    }
                }
                if($this->input->post('is_service_fee_enable') && $this->input->post('is_service_fee_enable') == '1')
                {
                    $add_data['service_fee_type'] = $this->input->post("service_fee_type");
                    $add_data['service_fee'] = $this->input->post("service_fee");
                }
                //print receipt changes :: start
                if($this->input->post('is_printer_available') && $this->input->post('is_printer_available') == '1'){
                    $add_data['printer_paper_height'] = $this->input->post("printer_paper_height");
                    $add_data['printer_paper_width'] = $this->input->post("printer_paper_width");
                }
                //print receipt changes :: end
                if(!empty($this->input->post('timings'))){
                    $timingsArr = $this->input->post('timings');
                    $newTimingArr = array();
                    foreach($timingsArr as $key=>$value) {
                        if(!empty($value['off']) && (empty($value['open']) && empty($value['close']))) {
                            $newTimingArr[$key]['open'] = '';
                            $newTimingArr[$key]['close'] = '';
                            $newTimingArr[$key]['off'] = '0';
                        } else {
                            if(!empty($value['open']) && !empty($value['close'])) {
                                $newTimingArr[$key]['open'] = $this->common_model->setZonebaseTime($value['open']);
                                $newTimingArr[$key]['close'] = $this->common_model->setZonebaseTime($value['close']);
                                $newTimingArr[$key]['off'] = '1';
                            } else {
                                $newTimingArr[$key]['open'] = '';
                                $newTimingArr[$key]['close'] = '';
                                $newTimingArr[$key]['off'] = '0';
                            }
                        }
                    }
                    if(!$this->input->post('content_id')){
                        $add_data['timings'] = serialize($newTimingArr); 
                    } else {
                        $add_content_based_data['timings'] = serialize($newTimingArr); 
                    }
                }
                if (!empty($_FILES['Image']['name']))
                {
                    $this->load->library('upload');
                    $config['upload_path'] = './uploads/restaurant';
                    $config['allowed_types'] = 'gif|jpg|png|jpeg';  
                    $config['max_size'] = '500'; //in KB    
                    $config['encrypt_name'] = TRUE;               
                    // create directory if not exists
                    if (!@is_dir('uploads/restaurant')) {
                      @mkdir('./uploads/restaurant', 0777, TRUE);
                    }
                    $this->upload->initialize($config);                  
                    if ($this->upload->do_upload('Image'))
                    {
                      $img = $this->upload->data();

                      //Code for compress image :: Start
                      $fileName = basename($img['file_name']);                   
                      $imageUploadPath = './uploads/restaurant/'. $fileName; 
                      $imageTemp = $_FILES["Image"]["tmp_name"];
                      $compressedImage = $this->common_model->compressImage($imageTemp, $imageUploadPath); 
                      //Code for compress image :: End

                      $add_data['image'] = "restaurant/".$img['file_name'];    
                    }
                    else
                    {
                      $data['Error'] = $this->upload->display_errors();
                      $this->form_validation->set_message('upload_invalid_filetype', $this->lang->line('upload_invalid_file_type'));
                    }
                }
                $entity_id = '';
                if(empty($data['Error'])){
                    $entity_id = $this->restaurant_model->addData('restaurant',$add_data);
                    if(!empty($add_content_based_data)){
                        $this->restaurant_model->updateData($add_content_based_data,'restaurant','content_id',$ContentID);
                    }
                     //for address
                    $add_data = array(
                        'resto_entity_id'=>$entity_id,
                        'address' =>$this->input->post('address'),
                        'latitude' =>$this->input->post('latitude'),
                        'longitude'=>$this->input->post("longitude"),
                        'state'=>$this->input->post("state"),
                        'country'=>$this->input->post("country"),
                        'city'=>$this->input->post("city"),
                        //'zipcode'=>$this->input->post("zipcode"),
                        'content_id'=>$ContentID,
                        'language_slug'=>$this->uri->segment('4'),
                    );
                    $this->restaurant_model->addData('restaurant_address',$add_data);

                    //New code adde to assign branch admin :: Start :: 09-10-2020
                    $branch_admin_id = ($this->input->post('branch_admin_id') != '')?$this->input->post('branch_admin_id'):'';
                    if(intval($branch_admin_id)>0)
                    {
                        $owner_Arr = array(
                            'restaurant_content_id'=>$ContentID,
                            'branch_admin_id'=>$branch_admin_id
                        );
                        $this->restaurant_model->addData('restaurant_branch_map',$owner_Arr);
                    }                    
                    //New code adde to assign branch admin :: End :: 09-10-2020

                    if($this->session->userdata('adminemail')){
                        $this->db->select('OptionValue');
                        $FromEmailID = $this->db->get_where('system_option',array('OptionSlug'=>'From_Email_Address'))->first_row();

                        $this->db->select('OptionValue');
                        $FromEmailName = $this->db->get_where('system_option',array('OptionSlug'=>'Email_From_Name'))->first_row();
                        $this->db->select('subject,message');
                        $Emaildata = $this->db->get_where('email_template',array('email_slug'=>'new-restaurant-alert','language_slug'=>$this->session->userdata('language_slug'),'status'=>1))->first_row();

                        $arrayData = array('FirstName'=>$this->session->userdata('adminFirstname'),'restaurant_name'=>$name);
                        $EmailBody = generateEmailBody($Emaildata->message,$arrayData);  
                        if(!empty($EmailBody)){     
                            $this->load->library('email');  
                            $config['charset'] = 'iso-8859-1';  
                            $config['wordwrap'] = TRUE;  
                            $config['mailtype'] = 'html';  
                            $this->email->initialize($config);  
                            $this->email->from($FromEmailID->OptionValue, $FromEmailName->OptionValue);
                            $this->email->to(trim($this->session->userdata('adminemail'))); 
                            $this->email->subject($Emaildata->subject);  
                            $this->email->message($EmailBody);  
                            $this->email->send();
                        } 
                    }
                    //get restaurant ans set in session
                    $restaurant = $this->common_model->getRestaurantinSession('restaurant',$this->session->userdata('AdminUserID'));
                    if(!empty($restaurant))
                    {
                        $restaurant = array_column($restaurant, 'entity_id');
                        $this->session->set_userdata('restaurant',$restaurant);
                    }
                    $_SESSION['page_MSG'] = $this->lang->line('success_add');
                    redirect(base_url().ADMIN_URL.'/'.$this->controller_name.'/view');             
                }
                   
            }
        }

        $data['branchadmin'] = $this->restaurant_model->get_brachadmin($this->session->userdata('AdminUserID'));
        $data['restaurant_admins'] = $this->restaurant_model->get_restaurant_admins($this->session->userdata('AdminUserID'));
        $data['currencies'] = $this->common_model->getCountriesCurrency();
        if (!empty($this->uri->segment('5'))) {
            $getRestaurantCurrency = $this->common_model->getRestaurantCurrency($this->uri->segment('5'));
            $data['res_currency_id'] = $getRestaurantCurrency->currency_id;
        }
        $language_slug = ($this->uri->segment(4))?$this->uri->segment(4):$this->session->userdata('language_slug');
        $data['restaurant'] = $this->restaurant_model->getRestaurantData('restaurant',$language_slug);
        $data['food_typearr'] = $this->restaurant_model->getFoodType('food_type',$language_slug);
        $this->load->view(ADMIN_URL.'/restaurant_add',$data);
    }
    // edit restaurant
    public function edit(){
        $data['meta_title'] = $this->lang->line('title_admin_restaurantedit').' | '.$this->lang->line('site_title');
        if($this->input->post('submit_page') == "Submit")
        {   
            if($this->input->post('add_res_branch')=='res'){
                $this->form_validation->set_rules('res_name', $this->lang->line('res_name'), 'trim|required');
            }
            if($this->input->post('add_res_branch')=='branch'){
                $this->form_validation->set_rules('branch_name', $this->lang->line('branch_name'), 'trim|required');
                $this->form_validation->set_rules('branch_entity_id', $this->lang->line('add_res_branch'), 'trim|required');
            }
            if($this->session->userdata('AdminUserType') == 'MasterAdmin' || $this->session->userdata('AdminUserType') == 'Admin'){
                // $this->form_validation->set_rules('branch_admin_id', $this->lang->line('restaurant_admin'), 'trim|required|numeric');
            }
            if($this->session->userdata('AdminUserType') == 'MasterAdmin'){
                $this->form_validation->set_rules('restaurant_owner_id', $this->lang->line('restaurant_owner'), 'trim|required|numeric');
            }
            $this->form_validation->set_rules('currency_id', $this->lang->line('currency'), 'trim|required');
            $this->form_validation->set_rules('phone_number', $this->lang->line('phone_number'), 'trim'); //|callback_checkExist
            $this->form_validation->set_rules('email', $this->lang->line('email'), 'trim|valid_email|callback_checkEmailExist');
            /*$this->form_validation->set_rules('branch_admin_id', $this->lang->line('restaurant_admin'), 'trim|required|numeric');*/
            // $this->form_validation->set_rules('no_of_table', $this->lang->line('no_of_table'), 'trim|required');
            $this->form_validation->set_rules('address', $this->lang->line('address'), 'trim|required');
            $this->form_validation->set_rules('about_restaurant', $this->lang->line('about_restaurant'), 'trim|required');
            $this->form_validation->set_rules('latitude', $this->lang->line('latitude'), 'trim|required');
            $this->form_validation->set_rules('longitude', $this->lang->line('longitude'), 'trim|required');
            $this->form_validation->set_rules('state', $this->lang->line('state'), 'trim|required');
            $this->form_validation->set_rules('country', $this->lang->line('country'), 'trim|required');
            $this->form_validation->set_rules('city',$this->lang->line('city'), 'trim|required');
            //$this->form_validation->set_rules('zipcode', $this->lang->line('zipcode'), 'trim|required');
            $this->form_validation->set_rules('amount_type', $this->lang->line('tax_amount'), 'trim|required');
            $this->form_validation->set_rules('amount', $this->lang->line('amount'), 'trim|required');
            // $this->form_validation->set_rules('enable_hours', $this->lang->line('enable_hours'), 'trim|required');
            // service fee changes start
            $this->form_validation->set_rules('is_service_fee_enable',$this->input->post('is_service_fee_enable'), 'trim|required');
            if($this->input->post('is_service_fee_enable') && $this->input->post('is_service_fee_enable') == '1'){
                $this->form_validation->set_rules('service_fee_type',$this->lang->line('service_fee_type'), 'trim|required');
                $this->form_validation->set_rules('service_fee',$this->lang->line('service_fee'), 'trim|required');
            }
            // service fee changes end
            //print receipt changes :: start
            if($this->input->post('is_printer_available') && $this->input->post('is_printer_available') == '1'){
                $this->form_validation->set_rules('printer_paper_height',$this->lang->line('printer_paper_height'), 'trim|required');
                $this->form_validation->set_rules('printer_paper_width',$this->lang->line('printer_paper_width'), 'trim|required');
            }
            //print receipt changes :: end
            $this->form_validation->set_rules('contractual_commission',$this->lang->line('contractual_commission'), 'trim|required|max_length[5]');
            $this->form_validation->set_rules('order_mode[]', $this->lang->line('order_mode'), 'trim|required|in_list[Delivery,PickUp]');

            if($this->input->post('allow_event_booking') && $this->input->post('allow_event_booking') == '1'){
                $this->form_validation->set_rules('capacity', $this->lang->line('event_booking_capacity'), 'trim|required');
                $this->form_validation->set_rules('event_online_availability',$this->lang->line('event_online_availability'), 'trim|required');
                $this->form_validation->set_rules('event_minimum_capacity',$this->lang->line('event_minimum_capacity'), 'trim|required');
            }
            if($this->input->post('enable_table_booking') && $this->input->post('enable_table_booking') == '1'){
                $this->form_validation->set_rules('table_booking_capacity',$this->lang->line('table_booking_capacity'), 'trim|required');
                $this->form_validation->set_rules('table_online_availability',$this->lang->line('table_online_availability'), 'trim|required');
                $this->form_validation->set_rules('table_minimum_capacity',$this->lang->line('table_minimum_capacity'), 'trim|required');
                $this->form_validation->set_rules('allowed_days_table',$this->lang->line('allowed_days_table'), 'trim|required');
            }
            //check form validation using codeigniter
            if ($this->form_validation->run())
            {  
                if($this->input->post('add_res_branch')=='res'){
                    $name = $this->input->post('res_name');
                    $content_type = 'restaurant';
                    $branch_entity_id = 0;
                } elseif($this->input->post('add_res_branch')=='branch'){
                    $name = $this->input->post('branch_name');
                    $content_type = 'branch';
                    $branch_entity_id = ($this->input->post('branch_entity_id'))?$this->input->post('branch_entity_id'):0;
                }

                $content_id = $this->restaurant_model->getContentId($this->input->post('entity_id'),'restaurant');
                //edit content type in Content General
                $edit_content = array(
                  'content_type'=>$content_type,  //$this->uri->segment('2'),
                  'updated_by'=>$this->session->userdata("AdminUserID"),  
                  'updated_date'=>date('Y-m-d H:i:s')                      
                );
                $ContentID = $this->restaurant_model->updateData($edit_content,'content_general','content_general_id',$content_id->content_id);

                $slug = $this->restaurant_model->getRestaurantSlug($this->input->post('content_id'));
                if (!empty($slug->restaurant_slug)) { 
                    $restaurant_slug = $slug->restaurant_slug;
                }
                else
                {
                    $restaurant_slug = slugify($name,'restaurant','restaurant_slug','content_id',$content_id->content_id);
                }
                $edit_data = array(                  
                    'name'=>$name, //$this->input->post('name'),
                    'restaurant_slug'=>$restaurant_slug,
                    'currency_id' =>$this->input->post('currency_id'),
                    'phone_code' =>$this->input->post('phone_code'),
                    'phone_number' =>$this->input->post('phone_number'),
                    'email' =>$this->input->post('email'),
                    // 'no_of_table' =>$this->input->post('no_of_table'),
                    // 'no_of_hall' =>$this->input->post('no_of_hall'),
                    // 'hall_capacity' =>$this->input->post('hall_capacity'),
                    'amount_type'=>$this->input->post("amount_type"),
                    'amount'=>$this->input->post("amount"),
                    'is_service_fee_enable'=>$this->input->post("is_service_fee_enable"),
                    'is_printer_available'=>$this->input->post("is_printer_available"),
                    //'enable_hours'=>$this->input->post("enable_hours"),
                    'status'=>1,
                    'updated_by' => $this->session->userdata('AdminUserID'),
                    'updated_date'=>date('Y-m-d H:i:s'),
                    'food_type'=> implode(',', $this->input->post("food_type")),
                    'driver_commission'=>$this->input->post('driver_commission'),
                    'contractual_commission'=>$this->input->post('contractual_commission'),
                    'about_restaurant'=>$this->input->post('about_restaurant')
                ); 
                if(!$content_id->content_id){
                    $edit_data['branch_entity_id'] = $branch_entity_id;
                    $edit_data['capacity'] = ($this->input->post('capacity'))?$this->input->post('capacity'):NULL;
                    $edit_data['order_mode'] = implode(',', $this->input->post('order_mode'));
                    $edit_data['allow_event_booking']=($this->input->post("allow_event_booking"))?$this->input->post("allow_event_booking"):0;
                    $edit_data['event_online_availability']=($this->input->post("event_online_availability"))?$this->input->post("event_online_availability"):NULL;
                    $edit_data['event_minimum_capacity']=($this->input->post("event_minimum_capacity"))?$this->input->post("event_minimum_capacity"):NULL;
                    $edit_data['enable_table_booking']=($this->input->post("enable_table_booking"))?$this->input->post("enable_table_booking"):0;
                    $edit_data['table_booking_capacity']=($this->input->post("table_booking_capacity"))?$this->input->post("table_booking_capacity"):NULL;
                    $edit_data['table_online_availability']=($this->input->post("table_online_availability"))?$this->input->post("table_online_availability"):NULL;
                    $edit_data['table_minimum_capacity']=($this->input->post("table_minimum_capacity"))?$this->input->post("table_minimum_capacity"):NULL;
                    $edit_data['allowed_days_table']=($this->input->post("allowed_days_table"))?$this->input->post("allowed_days_table"):NULL;
                } else {
                    $edit_content_based_data = array(
                        'capacity' => ($this->input->post('capacity'))?$this->input->post('capacity'):NULL,
                        'branch_entity_id' =>$branch_entity_id,
                        'order_mode' => implode(',', $this->input->post('order_mode')),
                        'allow_event_booking'=>($this->input->post("allow_event_booking"))?$this->input->post("allow_event_booking"):0,
                        'event_online_availability'=>($this->input->post("event_online_availability"))?$this->input->post("event_online_availability"):NULL,
                        'event_minimum_capacity'=>($this->input->post("event_minimum_capacity"))?$this->input->post("event_minimum_capacity"):NULL,
                        'enable_table_booking'=>($this->input->post("enable_table_booking"))?$this->input->post("enable_table_booking"):0,
                        'table_booking_capacity'=>($this->input->post("table_booking_capacity"))?$this->input->post("table_booking_capacity"):NULL,
                        'table_online_availability'=>($this->input->post("table_online_availability"))?$this->input->post("table_online_availability"):NULL,
                        'table_minimum_capacity'=>($this->input->post("table_minimum_capacity"))?$this->input->post("table_minimum_capacity"):NULL,
                        'allowed_days_table'=>($this->input->post("allowed_days_table"))?$this->input->post("allowed_days_table"):NULL,
                    );
                }
                if($this->session->userdata('AdminUserType') == 'MasterAdmin'){
                    if(!$content_id->content_id){
                        $edit_data['restaurant_owner_id'] = $this->input->post('restaurant_owner_id');
                    } else {
                        $edit_content_based_data['restaurant_owner_id'] = $this->input->post('restaurant_owner_id');
                    }
                }
                if($this->session->userdata('AdminUserType') == 'MasterAdmin' || $this->session->userdata('AdminUserType') == 'Admin'){
                    if(!$content_id->content_id){
                        $edit_data['branch_admin_id'] = ($this->input->post('branch_admin_id'))?$this->input->post('branch_admin_id'):NULL;
                    } else {
                        $edit_content_based_data['branch_admin_id'] = ($this->input->post('branch_admin_id'))?$this->input->post('branch_admin_id'):NULL;
                    }
                }
                if($this->input->post('is_service_fee_enable') && $this->input->post('is_service_fee_enable') == '1')
                {
                    $edit_data['service_fee_type'] = $this->input->post("service_fee_type");
                    $edit_data['service_fee'] = $this->input->post("service_fee");
                }
                //print receipt changes :: start
                if($this->input->post('is_printer_available') && $this->input->post('is_printer_available') == '1'){
                    $edit_data['printer_paper_height'] = $this->input->post("printer_paper_height");
                    $edit_data['printer_paper_width'] = $this->input->post("printer_paper_width");
                }
                //print receipt changes :: end
                if(!empty($this->input->post('timings'))){
                    $timingsArr = $this->input->post('timings');
                    $newTimingArr = array();
                    foreach($timingsArr as $key=>$value) {
                        if(!empty($value['off']) && (empty($value['open']) && empty($value['close']))) {
                            $newTimingArr[$key]['open'] = '';
                            $newTimingArr[$key]['close'] = '';
                            $newTimingArr[$key]['off'] = '0';
                        } else {
                            if(!empty($value['open']) && !empty($value['close'])) {
                                $newTimingArr[$key]['open'] = $this->common_model->setZonebaseTime($value['open']);
                                $newTimingArr[$key]['close'] = $this->common_model->setZonebaseTime($value['close']);
                                $newTimingArr[$key]['off'] = '1';
                            } else {
                                $newTimingArr[$key]['open'] = '';
                                $newTimingArr[$key]['close'] = '';
                                $newTimingArr[$key]['off'] = '0';
                            }
                        }
                    }
                    if(!$content_id->content_id){
                        $edit_data['timings'] = serialize($newTimingArr); 
                    } else {
                        $edit_content_based_data['timings'] = serialize($newTimingArr); 
                    }
                }
                
                if (!empty($_FILES['Image']['name']))
                {
                    $this->load->library('upload');
                    $config['upload_path'] = './uploads/restaurant';
                    $config['allowed_types'] = 'gif|jpg|png|jpeg';  
                    $config['max_size'] = '500'; //in KB    
                    $config['encrypt_name'] = TRUE;               
                    // create directory if not exists
                    if (!@is_dir('uploads/restaurant')) {
                      @mkdir('./uploads/restaurant', 0777, TRUE);
                    }
                    $this->upload->initialize($config);                  
                    if ($this->upload->do_upload('Image'))
                    {
                      $img = $this->upload->data();

                      //Code for compress image :: Start
                      $fileName = basename($img['file_name']);                   
                      $imageUploadPath = './uploads/restaurant/'. $fileName; 
                      $imageTemp = $_FILES["Image"]["tmp_name"];
                      $compressedImage = $this->common_model->compressImage($imageTemp, $imageUploadPath); 
                      //Code for compress image :: End

                      $edit_data['image'] = "restaurant/".$img['file_name'];   
                      if($this->input->post('uploaded_image')){
                        @unlink(FCPATH.'uploads/'.$this->input->post('uploaded_image'));
                      }  
                    }
                    else
                    {
                      $data['Error'] = $this->upload->display_errors();
                      $this->form_validation->set_message('upload_invalid_filetype', $this->lang->line('upload_invalid_file_type'));
                    }
                }
                if(empty($data['Error']))
                {
                    //New code adde to assign branch admin :: Start :: 09-10-2020
                    $branch_admin_id = ($this->input->post('branch_admin_id') != '')?$this->input->post('branch_admin_id'):'';
                    if(intval($branch_admin_id)>0)
                    {
                        $branch_adminchk = $this->restaurant_model->getBrachAdminDetail($this->input->post('content_id'));
                        $owner_Arr = array(
                            'restaurant_content_id'=>$this->input->post('content_id'),
                            'branch_admin_id'=>$branch_admin_id
                        );
                        if($branch_adminchk && !empty($branch_adminchk))
                        {
                            $this->restaurant_model->updateData($owner_Arr,'restaurant_branch_map','restaurant_content_id',$this->input->post('content_id'));
                        }
                        else
                        {
                            $this->restaurant_model->addData('restaurant_branch_map',$owner_Arr);
                        }
                    }
                    //New code adde to assign branch admin :: End :: 09-10-2020

                    $this->restaurant_model->updateData($edit_data,'restaurant','entity_id',$this->input->post('entity_id'));
                    if(!empty($edit_content_based_data)){
                        $this->restaurant_model->updateData($edit_content_based_data,'restaurant','content_id',$content_id->content_id);
                    }
                     //for address
                    $edit_data = array(
                        'resto_entity_id'=>$this->input->post('entity_id'),
                        'address' =>$this->input->post('address'),
                        'latitude' =>$this->input->post('latitude'),
                        'longitude'=>$this->input->post("longitude"),
                        'state'=>$this->input->post("state"),
                        'country'=>$this->input->post("country"),
                        'city'=>$this->input->post("city"),
                        //'zipcode'=>$this->input->post("zipcode"),
                    );
                    $this->restaurant_model->updateData($edit_data,'restaurant_address','resto_entity_id',$this->input->post('entity_id'));
                    if($this->session->userdata('adminemail')){
                        $this->db->select('OptionValue');
                        $FromEmailID = $this->db->get_where('system_option',array('OptionSlug'=>'From_Email_Address'))->first_row();

                        $this->db->select('OptionValue');
                        $FromEmailName = $this->db->get_where('system_option',array('OptionSlug'=>'Email_From_Name'))->first_row();
                        $this->db->select('subject,message');
                        $Emaildata = $this->db->get_where('email_template',array('email_slug'=>'restaurant-details-update-alert','language_slug'=>$this->session->userdata('language_slug'),'status'=>1))->first_row();
                        $arrayData = array('FirstName'=>$this->session->userdata('adminFirstname'),'restaurant_name'=>$name);
                        $EmailBody = generateEmailBody($Emaildata->message,$arrayData);  
                        if(!empty($EmailBody)){     
                            $this->load->library('email');  
                            $config['charset'] = 'iso-8859-1';  
                            $config['wordwrap'] = TRUE;  
                            $config['mailtype'] = 'html';  
                            $this->email->initialize($config);  
                            $this->email->from($FromEmailID->OptionValue, $FromEmailName->OptionValue);
                            $this->email->to(trim($this->session->userdata('adminemail'))); 
                            $this->email->subject($Emaildata->subject);  
                            $this->email->message($EmailBody);  
                            $this->email->send();
                        } 
                    }
                    $_SESSION['page_MSG'] = $this->lang->line('success_update');
                    redirect(base_url().ADMIN_URL.'/'.$this->controller_name.'/view');           
                }
                     
            }
        } 
        $entity_id = ($this->uri->segment('5'))?$this->encryption->decrypt(str_replace(array('-', '_', '~'), array('+', '/', '='), $this->uri->segment(5))):$this->input->post('entity_id');

        //Code for timming array base on utc time :: Start
        $language_slug = ($this->uri->segment(4))?$this->uri->segment(4):$this->session->userdata('language_slug');
        $edit_records = $this->restaurant_model->getEditDetail('restaurant',$entity_id,$language_slug);
        $timingsarr = unserialize($edit_records->timings);       
        $newTimingArr = array();
        foreach($timingsarr as $key=>$value)
        {
            if(!empty($value['open']) && !empty($value['close']))
            {
                $newTimingArr[$key]['open'] = $this->common_model->setZonebaseTimeforEdit($value['open']);
                $newTimingArr[$key]['close'] = $this->common_model->setZonebaseTimeforEdit($value['close']);
                $newTimingArr[$key]['off'] = '1';
            }
            else
            {
                $newTimingArr[$key]['open'] = '';
                $newTimingArr[$key]['close'] = '';
                $newTimingArr[$key]['off'] = '0';
            }            
        }
        $edit_records->timings= serialize($newTimingArr);
        //Code for timming array base on utc time :: End
        
        $data['edit_records'] = $edit_records;
        $data['currencies'] = $this->common_model->getCountriesCurrency();
        $data['branchadmin'] = $this->restaurant_model->get_brachadmin($this->session->userdata('AdminUserID'));
        $data['restaurant_admins'] = $this->restaurant_model->get_restaurant_admins($this->session->userdata('AdminUserID'));
        $data['branch_adminval'] = $this->restaurant_model->getBrachAdminDetail($data['edit_records']->content_id);
        $data['restaurant'] = $this->restaurant_model->getRestaurantData('restaurant',$language_slug,$entity_id);
        $data['food_typearr'] = $this->restaurant_model->getFoodType('food_type',$language_slug);
        $this->load->view(ADMIN_URL.'/restaurant_add',$data);
    }
    // call for ajax data
    public function ajaxview() {
        $displayLength = ($this->input->post('iDisplayLength') != '')?intval($this->input->post('iDisplayLength')):'';
        $displayStart = ($this->input->post('iDisplayStart') != '')?intval($this->input->post('iDisplayStart')):'';
        $sEcho = ($this->input->post('sEcho'))?intval($this->input->post('sEcho')):'';
        $sortCol = ($this->input->post('iSortCol_0'))?intval($this->input->post('iSortCol_0')):'';
        $sortOrder = ($this->input->post('sSortDir_0'))?$this->input->post('sSortDir_0'):'ASC';
        
        $sortfields = array(1=>'name',2=>'status',3=>'enable_hours',4=>'created_date');
        $sortFieldName = '';
        if(array_key_exists($sortCol, $sortfields))
        {
            $sortFieldName = $sortfields[$sortCol];
        }
        //Get Recored from model
        $grid_data = $this->restaurant_model->getGridList($sortFieldName,$sortOrder,$displayStart,$displayLength);

        $Languages = $this->common_model->getLanguages();        
        $totalRecords = $grid_data['total'];        
        $records = array();
        $records["aaData"] = array(); 
        $cnt = 0;
        $nCount = ($displayStart != '')?$displayStart+1:1;
        foreach ($grid_data['data'] as $key => $value) {

            //Code for allow add/edit/delete permission :: Start
            $btndisable_master = (Disabled_HideButton($value['is_masterdata'],'yes')=='1')?'disabled':'';                    
            //Code for allow add/edit/delete permission :: End

            $deleteName = getModuleTilte($value['translations']);
            $msgDelete = "'".sprintf($this->lang->line('delete_module_admin_common'),$deleteName)."'";
            $edit_active_access = '<button onclick="deleteAll('.$value['content_id'].','.$msgDelete.','.$value['is_masterdata'].')" '.$btndisable_master.' title="'.$this->lang->line('delete').'" class="delete btn btn-sm danger-btn margin-bottom red"><i class="fa fa-trash"></i></button>';
            $edit_active_access .= '<button onclick="disableAll('.$value['content_id'].','.$value['status'].','.$value['is_masterdata'].')" '.$btndisable_master.' title="'.($value['status']?$this->lang->line('inactive'):$this->lang->line('active')).'" class="delete btn btn-sm danger-btn margin-bottom"><i class="fa fa-'.($value['status']?'ban':'check').'"></i></button>';
            $online_offline = '<a style="cursor:pointer;" '.$btndisable_master.' onclick="onOffDetails('.$value['content_id'].','.$value['enable_hours'].','.$value['is_masterdata'].')"  title="'.($value['enable_hours'] ? $this->lang->line('offline'):$this->lang->line('online')).'"><i class="fa fa-toggle-'.($value['enable_hours'] ? 'on' : 'off').'" style="font-size: 25px;vertical-align: middle;color: green;"></i> </a>';

            if($this->session->userdata('AdminUserType') == 'MasterAdmin' || $this->session->userdata('AdminUserType') == 'Admin'){
                $records["aaData"][] = array(
                    '<input type="checkbox" name="ids[]" '.$btndisable_master.' value="'.$value["content_id"].'">',
                    $nCount,
                    ($value['status'] == 1)?$this->lang->line('active'):$this->lang->line('inactive'),
                    ($value['enable_hours'] == 1)?$this->lang->line('online'):$this->lang->line('offline'),
                    ($this->session->userdata('AdminUserType') == 'MasterAdmin' || $this->session->userdata('AdminUserType') == 'Admin') ? $edit_active_access.$online_offline : $online_offline
                );
            }
            else{
                $records["aaData"][] = array(
                    $nCount,
                    ($value['status'] == 1)?$this->lang->line('active'):$this->lang->line('inactive'),
                    ($value['enable_hours'] == 1)?$this->lang->line('online'):$this->lang->line('offline'),
                    ($this->session->userdata('AdminUserType') == 'MasterAdmin' || $this->session->userdata('AdminUserType') == 'Admin') ? $edit_active_access.$online_offline : $online_offline
                );   
            }
            $cusLan = array();
            foreach ($Languages as $lang) { 
                if(array_key_exists($lang->language_slug,$value['translations'])){
                    if($this->session->userdata('AdminUserType') == 'MasterAdmin' || $this->session->userdata('AdminUserType') == 'Admin'){
                        $cusLan[] = '<a href="'.base_url().ADMIN_URL.'/'.$this->controller_name.'/edit/'.$lang->language_slug.'/'.str_replace(array('+', '/', '='), array('-', '_', '~'), $this->encryption->encrypt($value['translations'][$lang->language_slug]['translation_id'])).'" title="'.$this->lang->line('click_edit').'"><i class="fa fa-edit"></i> </a> ( '.$value['translations'][$lang->language_slug]['name'].' )';
                    }else{
                        $cusLan[] = '<a href="'.base_url().ADMIN_URL.'/'.$this->controller_name.'/edit/'.$lang->language_slug.'/'.str_replace(array('+', '/', '='), array('-', '_', '~'), $this->encryption->encrypt($value['translations'][$lang->language_slug]['translation_id'])).'" title="'.$this->lang->line('click_edit').'"><i class="fa fa-edit"></i> </a> ( '.$value['translations'][$lang->language_slug]['name'].' )';
                    }
                }else{
                    $cusLan[] = ($this->session->userdata('AdminUserType') == 'MasterAdmin' || $this->session->userdata('AdminUserType') == 'Admin') ? '<a href="'.base_url().ADMIN_URL.'/'.$this->controller_name.'/add/'.$lang->language_slug.'/'.$value['content_id'].'" title="'.$this->lang->line('click_add').'"><i class="fa fa-plus"></i></a>' : '';
                }                    
            }
            // added to specific position
            if($this->session->userdata('AdminUserType') == 'MasterAdmin' || $this->session->userdata('AdminUserType') == 'Admin'){
                array_splice( $records["aaData"][$cnt], 2, 0, $cusLan);
            }
            else{
              array_splice( $records["aaData"][$cnt], 1, 0, $cusLan);  
            }
            $cnt++;
            $nCount++;
        }        
        $records["sEcho"] = $sEcho;
        $records["iTotalRecords"] = $totalRecords;
        $records["iTotalDisplayRecords"] = $totalRecords;
        echo json_encode($records);
    }
    //Update status for Single
    // method to change restaurant status
    public function ajaxDisable() {
        $entity_id = ($this->input->post('entity_id') != '')?$this->input->post('entity_id'):'';
        if($entity_id != ''){
            $this->restaurant_model->UpdatedStatus($this->input->post('tblname'),$entity_id,$this->input->post('status'));
        }
    }
    // method for deleting a restaurant
    public function ajaxDelete()
    {
        //New code added as per requested :: 09-10-2020 :: Start
        $content_id = ($this->input->post('content_id') != '')?$this->input->post('content_id'):'';
        if(intval($content_id)>0)
        {
            $this->restaurant_model->ajaxDeleteMapdata('restaurant_branch_map',$content_id);
        }
        //New code added as per requested :: 09-10-2020 :: End
        $entity_id = ($this->input->post('entity_id') != '')?$this->input->post('entity_id'):'';
        $this->restaurant_model->ajaxDelete($this->input->post('tblname'),$this->input->post('content_id'),$entity_id);
    }
    public function ajaxDeleteAll()
    {
        $content_id = ($this->input->post('content_id') != '')?$this->input->post('content_id'):'';
        $this->restaurant_model->ajaxDeleteMapdata('restaurant_branch_map',$content_id);//Added on 13-10-2020
        $this->restaurant_model->ajaxDeleteAll($this->input->post('tblname'),$content_id);
        $_SESSION['page_MSG'] = $this->lang->line('success_delete');
    }
    // view restaurant menu
    public function view_menu(){
        $data['meta_title'] = $this->lang->line('manage_res_menu').' | '.$this->lang->line('site_title');
        $data['Languages'] = $this->common_model->getLanguages();
        $data['restaurant'] = $this->restaurant_model->getListData('restaurant',$this->session->userdata('language_slug'));
        $this->load->view(ADMIN_URL.'/restaurant_menu',$data);
    }
    //add menu
    public function add_menu(){
        $data['meta_title'] = $this->lang->line('title_admin_restaurantadd').' '.$this->lang->line('menu').' | '.$this->lang->line('site_title');
        if($this->input->post('submit_page') == "Submit")
        {
            $this->form_validation->set_rules('name', $this->lang->line('name'), 'trim|required');
            $this->form_validation->set_rules('restaurant_id', $this->lang->line('restaurant').' '.$this->lang->line('name'), 'trim|required');
            $this->form_validation->set_rules('category_id', $this->lang->line('category'), 'trim|required');
            $this->form_validation->set_rules('price', $this->lang->line('price'), 'trim|required');
            $this->form_validation->set_rules('menu_detail', $this->lang->line('detail'), 'trim|required');
            //$this->form_validation->set_rules('recipe_detail', $this->lang->line('recipe_detail'), 'trim|required');
            $this->form_validation->set_rules('recipe_time', $this->lang->line('recipe_time'), 'trim|required');
            $this->form_validation->set_rules('availability[]', $this->lang->line('availability'), 'trim|required');
            //check form validation using codeigniter
            if ($this->form_validation->run())
            {  
                if(!empty($this->input->post('content_id')))
                {
                    $ContentID = $this->input->post('content_id');
                    $slug = $this->restaurant_model->getItemSlug($this->input->post('content_id'));
                    $item_slug = $slug->item_slug;
                }
                else
                {   
                    //ADD DATA IN CONTENT SECTION
                    $add_content = array(
                      'content_type'=>'menu',
                      'created_by'=>$this->session->userdata("AdminUserID"),  
                      'created_date'=>date('Y-m-d H:i:s')                      
                    );
                    $ContentID = $this->restaurant_model->addData('content_general',$add_content);
                    $item_slug = slugify($this->input->post('name'),'restaurant_menu_item','item_slug');               
                }
                $add_data = array(                  
                    'name'=>$this->input->post('name'),
                    'item_slug'=>$item_slug,
                    'restaurant_id' =>$this->input->post('restaurant_id'),
                    'category_id' =>$this->input->post('category_id'),
                    'price' =>($this->input->post('price'))?$this->input->post('price'):NULL,
                    'menu_detail' =>$this->input->post('menu_detail'),
                    'ingredients' =>$this->input->post('ingredients'),
                    'recipe_time'=>$this->input->post('recipe_time'),
                    'popular_item' =>($this->input->post('popular_item'))?$this->input->post('popular_item'):'0',
                    'availability'=>implode(',', $this->input->post("availability")),
                    'status'=>1,
                    'content_id'=>$ContentID,
                    'language_slug'=>$this->uri->segment('4'),
                    'created_by' => $this->session->userdata('AdminUserID'),
                    'food_type'=>$this->input->post("food_type"),
                    'check_add_ons'=>($this->input->post('check_add_ons'))?$this->input->post('check_add_ons'):0,
                    'sku' =>$this->input->post('sku')
                ); 
                $add_content_data = array('price' => ($this->input->post('price'))?$this->input->post('price'):NULL );
                if (!empty($_FILES['Image']['name']))
                {
                    $this->load->library('upload');
                    $config['upload_path'] = './uploads/menu';
                    $config['allowed_types'] = 'gif|jpg|png|jpeg';  
                    $config['max_size'] = '500'; //in KB    
                    $config['encrypt_name'] = TRUE;               
                    // create directory if not exists
                    if (!@is_dir('uploads/menu')) {
                      @mkdir('./uploads/menu', 0777, TRUE);
                    }
                    $this->upload->initialize($config);                  
                    if ($this->upload->do_upload('Image'))
                    {
                      $img = $this->upload->data();

                      //Code for compress image :: Start
                      $fileName = basename($img['file_name']);                   
                      $imageUploadPath = './uploads/menu/'. $fileName; 
                      $imageTemp = $_FILES["Image"]["tmp_name"];
                      $compressedImage = $this->common_model->compressImage($imageTemp, $imageUploadPath); 
                      //Code for compress image :: End

                      $add_data['image'] = "menu/".$img['file_name'];   
                    }
                    else
                    {
                      $data['Error'] = $this->upload->display_errors();
                      $this->form_validation->set_message('upload_invalid_filetype', $this->lang->line('upload_invalid_file_type'));
                    }
                }
                if(empty($data['Error'])){
                    $menu_id = $this->restaurant_model->addData('restaurant_menu_item',$add_data);
                    if($this->input->post('check_add_ons') == 1){
                        if(!empty($this->input->post('add_ons_list'))){
                            $addons = array();
                            foreach ($this->input->post('add_ons_list') as $key => $value) {
                                foreach ($value as $k => $val) {
                                    if($val['add_ons_name'] != '' && $val['add_ons_price'] != ''){
                                        $addons[] = array(
                                            'menu_id'=>$menu_id,
                                            'category_id'=>$key,
                                            'add_ons_name'=>$val['add_ons_name'],
                                            'add_ons_price'=>$val['add_ons_price'],
                                            'is_multiple'=>($this->input->post('is_multiple')[$key])?$this->input->post('is_multiple')[$key]:0,
                                            'mandatory'=>($this->input->post('mandatory')[$key])?$this->input->post('mandatory')[$key]:0,
                                            'display_limit'=>($this->input->post('display_limit_value')[$key])
                                        );
                                    }
                                }
                            }
                        }
                        $this->restaurant_model->inserBatch('add_ons_master',$addons);
                    }
                    $recipe_content_id = ($this->input->post('recipe') != '')?$this->input->post('recipe'):'';

                    if(intval($recipe_content_id)>0){
                        $rest_menu_recipe_map = array();
                        //foreach ($menu_entity_id as $key => $value) {
                            $rest_menu_recipe_map[] = array(
                                'menu_content_id'=>$ContentID,
                                'recipe_content_id'=>$recipe_content_id
                            );
                        //}
                    $map_id = $this->restaurant_model->insertBatch('restaurant_menu_recipe_map',$rest_menu_recipe_map,$ContentID);
                    
                    }
                    //updating price for other restaurants with same content id
                    $this->restaurant_model->updateData($add_content_data,'restaurant_menu_item','content_id',$ContentID);
                    $_SESSION['page_MSG'] = $this->lang->line('success_add');
                    redirect(base_url().ADMIN_URL.'/'.$this->controller_name.'/view_menu');               
                }                                        
                 
            }
        }
        $language_slug = ($this->uri->segment(4))?$this->uri->segment(4):$this->session->userdata('language_slug');
        $data['restaurant'] = $this->restaurant_model->getListData('restaurant',$language_slug);
        $data['category'] = $this->restaurant_model->getCategoryListData($language_slug);
        $data['addons_category'] = $this->restaurant_model->getAddonListData($language_slug);
        $data['recipe_list'] = $this->restaurant_model->getRecipe('recipe',$language_slug);
        $data['food_typearr'] = $this->restaurant_model->getFoodType('food_type',$language_slug);
        $this->load->view(ADMIN_URL.'/restaurant_menu_add',$data);
    }
    //edit menu
    public function edit_menu()
    {
        $data['meta_title'] = $this->lang->line('title_admin_restaurantedit').' '.$this->lang->line('menu').' | '.$this->lang->line('site_title');
        if($this->input->post('submit_page') == "Submit")
        {
            $this->form_validation->set_rules('name', $this->lang->line('name'), 'trim|required');
            $this->form_validation->set_rules('restaurant_id', $this->lang->line('restaurant').' '.$this->lang->line('name'), 'trim|required');
            $this->form_validation->set_rules('category_id', $this->lang->line('category'), 'trim|required');
            $this->form_validation->set_rules('price', $this->lang->line('price'), 'trim|required');
            $this->form_validation->set_rules('menu_detail', $this->lang->line('detail'), 'trim|required');
            //$this->form_validation->set_rules('recipe_detail', $this->lang->line('recipe_detail'), 'trim|required');
            $this->form_validation->set_rules('recipe_time', $this->lang->line('recipe_time'), 'trim|required');
            $this->form_validation->set_rules('availability[]', $this->lang->line('availability'), 'trim|required');
            //check form validation using codeigniter
            if ($this->form_validation->run())
            {  
                $content_id = $this->restaurant_model->getContentId($this->input->post('entity_id'),'restaurant_menu_item');
                $slug = $this->restaurant_model->getItemSlug($this->input->post('content_id'));
                if (!empty($slug->item_slug)) { 
                    $item_slug = $slug->item_slug;
                }
                else
                {
                    $item_slug = slugify($this->input->post('name'),'restaurant_menu_item','item_slug','content_id',$content_id->content_id);
                }
                $edit_data = array(                  
                    'name'=>$this->input->post('name'),
                    'item_slug'=>$item_slug,
                    'restaurant_id' =>$this->input->post('restaurant_id'),
                    'category_id' =>$this->input->post('category_id'),
                    'price' =>($this->input->post('price'))?$this->input->post('price'):NULL,
                    'menu_detail' =>$this->input->post('menu_detail'),
                    'ingredients' =>$this->input->post('ingredients'),
                    'recipe_time'=>$this->input->post('recipe_time'),
                    'popular_item' =>($this->input->post('popular_item'))?$this->input->post('popular_item'):'0',
                    'availability'=>implode(',', $this->input->post("availability")),
                    'updated_by' => $this->session->userdata('AdminUserID'),
                    'updated_date' => date('Y-m-d H:i:s'),
                    'food_type'=>$this->input->post("food_type"),
                    'check_add_ons'=>($this->input->post('check_add_ons'))?$this->input->post('check_add_ons'):0,
                    'sku' =>$this->input->post('sku')
                );
                $edit_content_data = array('price'=>($this->input->post('price'))?$this->input->post('price'):NULL);
                if (!empty($_FILES['Image']['name']))
                {
                    $this->load->library('upload');
                    $config['upload_path'] = './uploads/menu';
                    $config['allowed_types'] = 'gif|jpg|png|jpeg';  
                    $config['max_size'] = '500'; //in KB    
                    $config['encrypt_name'] = TRUE;               
                    // create directory if not exists
                    if (!@is_dir('uploads/menu')) {
                      @mkdir('./uploads/menu', 0777, TRUE);
                    }
                    $this->upload->initialize($config);                  
                    if ($this->upload->do_upload('Image'))
                    {
                      $img = $this->upload->data();

                      //Code for compress image :: Start
                      $fileName = basename($img['file_name']);                   
                      $imageUploadPath = './uploads/menu/'. $fileName; 
                      $imageTemp = $_FILES["Image"]["tmp_name"];
                      $compressedImage = $this->common_model->compressImage($imageTemp, $imageUploadPath); 
                      //Code for compress image :: End

                      $edit_data['image'] = "menu/".$img['file_name'];   
                      if($this->input->post('uploaded_image')){
                        @unlink(FCPATH.'uploads/'.$this->input->post('uploaded_image'));
                      } 
                    }
                    else
                    {
                      $data['Error'] = $this->upload->display_errors();
                      $this->form_validation->set_message('upload_invalid_filetype', $this->lang->line('upload_invalid_file_type'));
                    }
                }    
                if(empty($data['Error'])){                            
                    $this->restaurant_model->updateData($edit_data,'restaurant_menu_item','entity_id',$this->input->post('entity_id'));
                    $addons = array();
                    if($this->input->post('check_add_ons') == 1){
                        if(!empty($this->input->post('add_ons_list'))){
                            foreach ($this->input->post('add_ons_list') as $key => $value) {
                                if(in_array($key,$this->input->post('addons_category_id'))){
                                    foreach ($value as $k => $val) {
                                        if($val['add_ons_name'] != '' && $val['add_ons_price'] != ''){
                                            $addons[] = array(
                                                'menu_id'=>$this->input->post('entity_id'),
                                                'category_id'=>$key,
                                                'add_ons_name'=>$val['add_ons_name'],
                                                'add_ons_price'=>$val['add_ons_price'],
                                                'is_multiple'=>($this->input->post('is_multiple')[$key])?$this->input->post('is_multiple')[$key]:0,
                                                'mandatory'=>($this->input->post('mandatory')[$key])?$this->input->post('mandatory')[$key]:0,
                                                'display_limit'=>($this->input->post('display_limit_value')[$key])?($this->input->post('display_limit_value')[$key]):NULL
                                            );
                                        }
                                    }
                                }
                            }
                        }
                    }
                    $recipe_content_id = ($this->input->post('recipe') != '')?$this->input->post('recipe'):'';
                    if(intval($recipe_content_id)>0){
                        $rest_menu_recipe_map = array();
                            $rest_menu_recipe_map[] = array(
                                'menu_content_id'=>$this->input->post('content_id'),
                                'recipe_content_id'=>$recipe_content_id
                            );
                   $map_id = $this->restaurant_model->insertBatch('restaurant_menu_recipe_map',$rest_menu_recipe_map,$this->input->post('content_id'));
                    }
                    else{
                        $this->restaurant_model->DeleteMenuContent($this->input->post('content_id'));
                    }
                    $this->restaurant_model->deleteinsertBatch('add_ons_master',$addons,$this->input->post('entity_id'));
                    //updating price for other stores with same content id
                    $this->restaurant_model->updateData($edit_content_data,'restaurant_menu_item','content_id',$this->input->post('content_id'));
                    $_SESSION['page_MSG'] = $this->lang->line('success_update');
                    redirect(base_url().ADMIN_URL.'/'.$this->controller_name.'/view_menu');       
                }          
            }
        }
        $language_slug = ($this->uri->segment(4))?$this->uri->segment(4):$this->session->userdata('language_slug');
        $data['restaurant'] = $this->restaurant_model->getListData('restaurant',$language_slug);
        $data['category'] = $this->restaurant_model->getCategoryListData($language_slug);
        $entity_id = ($this->uri->segment('5'))?$this->encryption->decrypt(str_replace(array('-', '_', '~'), array('+', '/', '='), $this->uri->segment(5))):$this->input->post('entity_id');
        $data['edit_records'] = $this->restaurant_model->getEditDetail('restaurant_menu_item',$entity_id);
        $data['add_ons_detail'] = $this->restaurant_model->getAddonsDetail('add_ons_master',$entity_id);
        $data['addons_category'] = $this->restaurant_model->getAddonListData($language_slug);

        $data['recipe_list'] = $this->restaurant_model->getRecipe('recipe',$language_slug,$data['edit_records']->content_id);

        $data['recipe'] = $this->restaurant_model->getRecipeMenu($data['edit_records']->content_id);

        $data['food_typearr'] = $this->restaurant_model->getFoodType('food_type',$language_slug);
        $data['is_multiple_category'] = $this->restaurant_model->getIsMultipleCategory($entity_id);
        $data['mandatory_category'] = $this->restaurant_model->getMandatory($entity_id);
        $data['is_display_limit'] = $this->restaurant_model->getIsDisplayLimit($entity_id);
        $data['is_display_limit'] = $this->restaurant_model->getIsDisplayLimit($entity_id);
        $data['is_display_limit_value'] = $this->restaurant_model->getIsDisplayLimitValue($entity_id);
        $this->load->view(ADMIN_URL.'/restaurant_menu_add',$data);
    }
    // call for ajax data
    public function ajaxviewMenu() {
        $displayLength = ($this->input->post('iDisplayLength') != '')?intval($this->input->post('iDisplayLength')):'';
        $displayStart = ($this->input->post('iDisplayStart') != '')?intval($this->input->post('iDisplayStart')):'';
        $sEcho = ($this->input->post('sEcho'))?intval($this->input->post('sEcho')):'';
        $sortCol = ($this->input->post('iSortCol_0'))?intval($this->input->post('iSortCol_0')):'';
        $sortOrder = ($this->input->post('sSortDir_0'))?$this->input->post('sSortDir_0'):'ASC';
        $sortfields = array(
            4 => 'menu.price',
            5 => 'res.name',
            6 => 'menu.is_combo_item',
            7=>'menu.created_date'
        );
        $sortFieldName = '';
        if(array_key_exists($sortCol, $sortfields))
        {
            $sortFieldName = $sortfields[$sortCol];
        }
        //Get Recored from model
        $grid_data = $this->restaurant_model->getMenuGridList($sortFieldName,$sortOrder,$displayStart,$displayLength);
        $totalRecords = $grid_data['total'];        
        $records = array();
        $records["aaData"] = array(); 
        $nCount = ($displayStart != '')?$displayStart+1:1;
        $cnt = 0;
        $Languages = $this->common_model->getLanguages();
        $ItemDiscount = $this->common_model->getItemDiscount(array('status'=>1,'coupon_type'=>'discount_on_items'));
        //get System Option Data
        //$this->db->select('OptionValue');
        //$currency_id = $this->db->get_where('system_option',array('OptionSlug'=>'currency'))->first_row();
        //$currency_symbol = $this->common_model->getCurrencySymbol($currency_id->OptionValue)
        $default_currency = get_default_system_currency();
        foreach ($grid_data['data'] as $key => $value) {
            if(!empty($default_currency)){
                $currency_symbol = $default_currency;
            }else{
                $currency_symbol = $this->common_model->getCurrencySymbol($value['currency_id']);
            }
            $total = 0;
            //offer price start
            $offer_price = 0;
            if(!empty($ItemDiscount)) {
                foreach ($ItemDiscount as $cpnkey => $cpnvalue) {
                    if(!empty($cpnvalue['itemDetail'])) {
                        if(in_array($value['content_id'],$cpnvalue['itemDetail'])){
                            if($cpnvalue['max_amount'] <= $value['price']){ 
                                if($cpnvalue['amount_type'] == 'Percentage'){
                                    $offer_price = $value['price'] - (($value['price'] * $cpnvalue['amount'])/100);
                                }else if($cpnvalue['amount_type'] == 'Amount'){
                                    $offer_price = $value['price'] - $cpnvalue['amount'];
                                }
                            }
                        }
                    }
                }
            }

            //Code for allow add/edit/delete permission :: Start
            $btndisable_master = (Disabled_HideButton($value['is_masterdata'],'yes')=='1')?'disabled':'';                    
            //Code for allow add/edit/delete permission :: End
            
            $total = ($offer_price)?number_format($offer_price, 2):'';
            $deleteName = getModuleTilte($value['translations']);
            $msgDelete = "'".sprintf($this->lang->line('delete_module_admin_common'),$deleteName)."'";
            //offer price changes end
            $edit_active_access = '<button onclick="deleteAll('.$value['content_id'].','.$msgDelete.','.$value['is_masterdata'].')" '.$btndisable_master.' title="'.$this->lang->line('delete').'" class="delete btn btn-sm danger-btn margin-bottom red"><i class="fa fa-trash"></i></button>';
            $edit_active_access .='<button onclick="disableAll('.$value['content_id'].','.$value['status'].','.$value['is_masterdata'].')" '.$btndisable_master.' title="'.($value['status']?$this->lang->line('inactive'):$this->lang->line('active')).'" class="delete btn btn-sm danger-btn margin-bottom"><i class="fa fa-'.($value['status']?'ban':'check').'"></i></button>';
            $records["aaData"][] = array(
                '<input type="checkbox" name="ids[]" '.$btndisable_master.' value="'.$value["content_id"].'">',
                $nCount,
                //($value['check_add_ons'])?'Customized':currency_symboldisplay(number_format_unchanged_precision($value['price'],$currency_symbol->currency_code),$currency_symbol->currency_symbol),
                ($value['check_add_ons'])?currency_symboldisplay(number_format_unchanged_precision($value['price'],$currency_symbol->currency_code),$currency_symbol->currency_symbol).' (Customized)':currency_symboldisplay(number_format_unchanged_precision($value['price'],$currency_symbol->currency_code),$currency_symbol->currency_symbol),
                $value['rname'],
                ($value['is_combo_item'] == 1) ? $this->lang->line('yes') : $this->lang->line('no'),
                ($value['status'] == 1)?$this->lang->line('active'):$this->lang->line('inactive'),
                $edit_active_access
            ); 
            $cusLan = array();
            foreach ($Languages as $lang) { 
                if(array_key_exists($lang->language_slug,$value['translations'])){
                    if($value['is_combo_item'] == 1){
                        $cusLan[] = '<a href="'.base_url().ADMIN_URL.'/'.$this->controller_name.'/edit_combo_menu_item/'.$lang->language_slug.'/'.str_replace(array('+', '/', '='), array('-', '_', '~'), $this->encryption->encrypt($value['translations'][$lang->language_slug]['translation_id'])).'" title="'.$this->lang->line('click_edit').'"><i class="fa fa-edit"></i> </a>
                    
                        ( '.$value['translations'][$lang->language_slug]['name'].' )';
                    }else{
                        $cusLan[] = '<a href="'.base_url().ADMIN_URL.'/'.$this->controller_name.'/edit_menu/'.$lang->language_slug.'/'.str_replace(array('+', '/', '='), array('-', '_', '~'), $this->encryption->encrypt($value['translations'][$lang->language_slug]['translation_id'])).'" title="'.$this->lang->line('click_edit').'"><i class="fa fa-edit"></i> </a>
                    
                        ( '.$value['translations'][$lang->language_slug]['name'].' )';
                    }
                }else{
                    if($value['is_combo_item'] == 1){
                    $cusLan[] = '<a href="'.base_url().ADMIN_URL.'/'.$this->controller_name.'/add_combo_menu_item/'.$lang->language_slug.'/'.$value['content_id'].'" title="'.$this->lang->line('click_add').'"><i class="fa fa-plus"></i></a>';
                    }else{
                        $cusLan[] = '<a href="'.base_url().ADMIN_URL.'/'.$this->controller_name.'/add_menu/'.$lang->language_slug.'/'.$value['content_id'].'" title="'.$this->lang->line('click_add').'"><i class="fa fa-plus"></i></a>';
                    }
                }                    
            }
            // added to specific position
            array_splice( $records["aaData"][$cnt], 2, 0, $cusLan);
            $cnt++;
            $nCount++;
        }                
        $records["sEcho"] = $sEcho;
        $records["iTotalRecords"] = $totalRecords;
        $records["iTotalDisplayRecords"] = $totalRecords;
        echo json_encode($records);
    }
    //Update status for All
    public function ajaxDisableAll() {
        $content_id = ($this->input->post('content_id') != '')?$this->input->post('content_id'):'';
        if($content_id != ''){
            $this->restaurant_model->UpdatedStatusAll($this->input->post('tblname'),$content_id,$this->input->post('status'));
        }
    }
    //add package
    public function view_package(){
        $data['meta_title'] = $this->lang->line('event_package').' | '.$this->lang->line('site_title');
        $data['Languages'] = $this->common_model->getLanguages();
        $this->load->view(ADMIN_URL.'/restaurant_package',$data); 
    }
    //add package
    public function add_package(){
        $data['meta_title'] = $this->lang->line('title_admin_eventadd').' '.$this->lang->line('title_admin_restaurantPackage').' | '.$this->lang->line('site_title');
        if($this->input->post('submit_page') == "Submit")
        {
            $this->form_validation->set_rules('restaurant_id', $this->lang->line('restaurant').' '.$this->lang->line('name'), 'trim|required');
            $this->form_validation->set_rules('name', $this->lang->line('package').' '.$this->lang->line('name'), 'trim|required');
            $this->form_validation->set_rules('price', $this->lang->line('package').' '.$this->lang->line('price'), 'trim|required');
            $this->form_validation->set_rules('detail', $this->lang->line('package').' '.$this->lang->line('description'), 'trim|required');
            $this->form_validation->set_rules('availability[]', $this->lang->line('availability'), 'trim|required');
            //check form validation using codeigniter
            if ($this->form_validation->run())
            {  
                if(!$this->input->post('content_id')){
                    //ADD DATA IN CONTENT SECTION
                    $add_content = array(
                      'content_type'=>'package',
                      'created_by'=>$this->session->userdata("AdminUserID"),  
                      'created_date'=>date('Y-m-d H:i:s')                      
                    );
                    $ContentID = $this->restaurant_model->addData('content_general',$add_content);
                }else{                    
                    $ContentID = $this->input->post('content_id');
                }
                $add_data = array(                  
                    'name'=>$this->input->post('name'),
                    //'restaurant_id' =>$this->input->post('restaurant_id'),
                    //'price' =>($this->input->post('price'))?($this->input->post('price')):NULL,
                    'detail' =>$this->input->post('detail'),
                    'availability'=>implode(',', $this->input->post("availability")),
                    'content_id'=>$ContentID,
                    'language_slug'=>$this->uri->segment('4'),
                    'status'=>1,
                    'created_by' => $this->session->userdata('AdminUserID'),
                );
                if(!$this->input->post('content_id')){
                    $add_data['restaurant_id'] = $this->input->post('restaurant_id');
                    $add_data['price'] = $this->input->post('price');
                } else {
                    $add_content_based_data = array(
                        'restaurant_id' => $this->input->post('restaurant_id'),
                        'price' =>$this->input->post('price')
                    );
                }
                if (!empty($_FILES['Image']['name']))
                {
                    $this->load->library('upload');
                    $config['upload_path'] = './uploads/package';
                    $config['allowed_types'] = 'gif|jpg|png|jpeg';
                    $config['max_size'] = '500'; //in KB
                    $config['encrypt_name'] = TRUE;
                    // create directory if not exists
                    if (!@is_dir('uploads/package')) {
                      @mkdir('./uploads/package', 0777, TRUE);
                    }
                    $this->upload->initialize($config);
                    if ($this->upload->do_upload('Image'))
                    {
                      $img = $this->upload->data();

                      //Code for compress image :: Start
                      $fileName = basename($img['file_name']);                   
                      $imageUploadPath = './uploads/package/'. $fileName; 
                      $imageTemp = $_FILES["Image"]["tmp_name"];
                      $compressedImage = $this->common_model->compressImage($imageTemp, $imageUploadPath); 
                      //Code for compress image :: End

                      $add_data['image'] = "package/".$img['file_name'];
                    }
                    else
                    {
                      $data['Error'] = $this->upload->display_errors();
                      $this->form_validation->set_message('upload_invalid_filetype', $this->lang->line('upload_invalid_file_type'));
                    }
                }
                $this->restaurant_model->addData('restaurant_package',$add_data);
                if(!empty($add_content_based_data)){
                    $this->restaurant_model->updateData($add_content_based_data,'restaurant_package','content_id',$ContentID);
                }
                $_SESSION['page_MSG'] = $this->lang->line('success_add');
                redirect(base_url().ADMIN_URL.'/'.$this->controller_name.'/view_package');                 
            }
        }
        if($this->uri->segment(5)){
            $content_id = $this->uri->segment(5);
            $language_slug = "";
            $data['event_restaurant'] = $this->restaurant_model->getListforeventData('restaurant_package',$language_slug,$content_id);
        }
        $language_slug = ($this->uri->segment(4))?$this->uri->segment(4):$this->session->userdata('language_slug');
        $data['restaurant'] = $this->restaurant_model->getListforeventData('restaurant',$language_slug);
        $this->load->view(ADMIN_URL.'/restaurant_package_add',$data); 
    }
    //edit package
    public function edit_package(){
        $data['meta_title'] = $this->lang->line('title_admin_eventedit').' '.$this->lang->line('title_admin_restaurantPackage').' | '.$this->lang->line('site_title');
        if($this->input->post('submit_page') == "Submit")
        {
            $this->form_validation->set_rules('restaurant_id', $this->lang->line('restaurant').' '.$this->lang->line('name'), 'trim|required');
            $this->form_validation->set_rules('name', $this->lang->line('package').' '.$this->lang->line('name'), 'trim|required');
            $this->form_validation->set_rules('price', $this->lang->line('package').' '.$this->lang->line('price'), 'trim|required');
            $this->form_validation->set_rules('detail', $this->lang->line('package').' '.$this->lang->line('description'), 'trim|required');
            $this->form_validation->set_rules('availability[]', $this->lang->line('availability'), 'trim|required');
            //check form validation using codeigniter
            if ($this->form_validation->run())
            {
                $ContentID =  $this->input->post('content_id');  
                $edit_data = array(                  
                    'name'=>$this->input->post('name'),
                    //'restaurant_id' =>$this->input->post('restaurant_id'),
                    //'price' =>($this->input->post('price'))?($this->input->post('price')):NULL,
                    'detail' =>$this->input->post('detail'),
                    'availability'=>implode(',', $this->input->post("availability")),
                    'updated_by' => $this->session->userdata('AdminUserID'),
                    'updated_date'=>date('Y-m-d H:i:s'),
                );
                if(!$ContentID){
                    $edit_data['restaurant_id'] = $this->input->post('restaurant_id');
                    $edit_data['price'] = $this->input->post('price');
                } else {
                    $edit_content_based_data = array(
                        'restaurant_id' => $this->input->post('restaurant_id'),
                        'price' => $this->input->post('price')
                    );
                }
                if (!empty($_FILES['Image']['name']))
                {
                    $this->load->library('upload');
                    $config['upload_path'] = './uploads/package';
                    $config['allowed_types'] = 'gif|jpg|png|jpeg';  
                    $config['max_size'] = '500'; //in KB    
                    $config['encrypt_name'] = TRUE;               
                    // create directory if not exists
                    if (!@is_dir('uploads/package')) {
                      @mkdir('./uploads/package', 0777, TRUE);
                    }
                    $this->upload->initialize($config);                  
                    if ($this->upload->do_upload('Image'))
                    {
                      $img = $this->upload->data();

                      //Code for compress image :: Start
                      $fileName = basename($img['file_name']);                   
                      $imageUploadPath = './uploads/package/'. $fileName; 
                      $imageTemp = $_FILES["Image"]["tmp_name"];
                      $compressedImage = $this->common_model->compressImage($imageTemp, $imageUploadPath); 
                      //Code for compress image :: End

                      $edit_data['image'] = "package/".$img['file_name'];   
                      if($this->input->post('uploaded_image')){
                        @unlink(FCPATH.'uploads/'.$this->input->post('uploaded_image'));
                      }  
                    }
                    else
                    {
                      $data['Error'] = $this->upload->display_errors();
                      $this->form_validation->set_message('upload_invalid_filetype', $this->lang->line('upload_invalid_file_type'));
                    }
                }
                if(empty($data['Error']))
                {                                                
                    $this->restaurant_model->updateData($edit_data,'restaurant_package','entity_id',$this->input->post('entity_id'));
                    if(!empty($edit_content_based_data)){
                        $this->restaurant_model->updateData($edit_content_based_data,'restaurant_package','content_id',$ContentID);
                    }
                    $_SESSION['page_MSG'] = $this->lang->line('success_update');
                    redirect(base_url().ADMIN_URL.'/'.$this->controller_name.'/view_package');
                }                 
            }
        }
        $language_slug = ($this->uri->segment(4))?$this->uri->segment(4):$this->session->userdata('language_slug');
        $data['restaurant'] = $this->restaurant_model->getListforeventData('restaurant',$language_slug);
        $entity_id = ($this->uri->segment('5'))?$this->encryption->decrypt(str_replace(array('-', '_', '~'), array('+', '/', '='), $this->uri->segment(5))):$this->input->post('entity_id');
        $data['edit_records'] = $this->restaurant_model->getEditDetail('restaurant_package',$entity_id);
        $this->load->view(ADMIN_URL.'/restaurant_package_add',$data); 
    }
    // call for ajax data
    public function ajaxviewPackage() { 
        $displayLength = ($this->input->post('iDisplayLength') != '')?intval($this->input->post('iDisplayLength')):'';
        $displayStart = ($this->input->post('iDisplayStart') != '')?intval($this->input->post('iDisplayStart')):'';
        $sEcho = ($this->input->post('sEcho'))?intval($this->input->post('sEcho')):'';
        $sortCol = ($this->input->post('iSortCol_0'))?intval($this->input->post('iSortCol_0')):'';
        $sortOrder = ($this->input->post('sSortDir_0'))?$this->input->post('sSortDir_0'):'ASC';
        
        $sortfields = array(3=>'package.created_date',5=>'package.price',6=>'res.name',7=>'package.status');
        $sortFieldName = '';
        if(array_key_exists($sortCol, $sortfields))
        {
            $sortFieldName = $sortfields[$sortCol];
        }
        //Get Recored from model
        $grid_data = $this->restaurant_model->getPackageGridList($sortFieldName,$sortOrder,$displayStart,$displayLength);
        $totalRecords = $grid_data['total'];        
        $records = array();
        $records["aaData"] = array(); 
        $nCount = ($displayStart != '')?$displayStart+1:1;
        $cnt = 0;
        $Languages = $this->common_model->getLanguages();   
        //get System Option Data
        //$this->db->select('OptionValue');
        //$currency_id = $this->db->get_where('system_option',array('OptionSlug'=>'currency'))->first_row();
        // $currency_symbol = $this->common_model->getCurrencySymbol($currency_id->OptionValue);
        foreach ($grid_data['data'] as $key => $value)
        {
            //Code for allow add/edit/delete permission :: Start
            $btndisable_master = (Disabled_HideButton($value['is_masterdata'],'yes')=='1')?'disabled':'';                    
            //Code for allow add/edit/delete permission :: End

            $deleteName = getModuleTilte($value['translations']);
            $msgDelete = "'".sprintf($this->lang->line('delete_module_admin_common'),$deleteName)."'";
            $currency_symbol = $this->common_model->getCurrencySymbol($value['currency_id']);
            $edit_active_access = '<button '.$btndisable_master.' onclick="deleteAll('.$value['content_id'].','.$msgDelete.')"  title="'.$this->lang->line('delete').'" class="delete btn btn-sm danger-btn margin-bottom red"><i class="fa fa-trash"></i></button>';
            $edit_active_access .= '<button '.$btndisable_master.' onclick="disableAll('.$value['content_id'].','.$value['status'].')"  title="'.($value['status']?$this->lang->line('inactive'):$this->lang->line('active')).'" class="delete btn btn-sm danger-btn margin-bottom"><i class="fa fa-'.($value['status']?'ban':'check').'"></i></button>';
            $price = ($value['price'])? currency_symboldisplay(number_format_unchanged_precision($value['price'],@$currency_symbol->currency_code),@$currency_symbol->currency_symbol) :'';
            $records["aaData"][] = array(
                '<input type="checkbox" name="ids[]" '.$btndisable_master.' value="'.$value["content_id"].'">',
                $nCount,
                $price,
                $value['rname'],
                ($value['status'] == 1)?$this->lang->line('active'):$this->lang->line('inactive'),
                $edit_active_access
            ); 

            $cusLan = array();
            foreach ($Languages as $lang) { 
                if(array_key_exists($lang->language_slug,$value['translations'])){
                    $cusLan[] = '<a href="'.base_url().ADMIN_URL.'/'.$this->controller_name.'/edit_package/'.$lang->language_slug.'/'.str_replace(array('+', '/', '='), array('-', '_', '~'), $this->encryption->encrypt($value['translations'][$lang->language_slug]['translation_id'])).'" title="'.$this->lang->line('click_edit').'"><i class="fa fa-edit"></i> </a>                    
                    ( '.$value['translations'][$lang->language_slug]['name'].' )';
                }else{
                    $cusLan[] = '<a href="'.base_url().ADMIN_URL.'/'.$this->controller_name.'/add_package/'.$lang->language_slug.'/'.$value['content_id'].'" title="'.$this->lang->line('click_add').'"><i class="fa fa-plus"></i></a>';
                }                    
            }
            // added to specific position
            array_splice( $records["aaData"][$cnt], 2, 0, $cusLan);
            $cnt++;
            $nCount++;
        }               
        $records["sEcho"] = $sEcho;
        $records["iTotalRecords"] = $totalRecords;
        $records["iTotalDisplayRecords"] = $totalRecords;
        echo json_encode($records);
    }
    public function checkExist(){
        $phone_number = ($this->input->post('phone_number') != '')?$this->input->post('phone_number'):'';
        
        if($this->input->post('add_res_branch')=='res'){
            $name = $this->input->post('res_name');
        } elseif($this->input->post('add_res_branch')=='branch'){
            $name = $this->input->post('branch_name');
        }
        
        if($name){
            if($phone_number != ''){
                $check = $this->restaurant_model->checkExist($phone_number,$this->input->post('entity_id'),$this->input->post('content_id'));
                if($check > 0){
                    $this->form_validation->set_message('checkExist', $this->lang->line('phones_exist'));
                    return false;
                }
            } 
        }else{
            if($phone_number != ''){
                $check = $this->restaurant_model->checkExist($phone_number,$this->input->post('entity_id'),$this->input->post('content_id'));
                echo $check;
            } 
        }
       
    }
    public function checkEmailExist(){
        $email = ($this->input->post('email') != '')?$this->input->post('email'):'';

        if($this->input->post('add_res_branch')=='res'){
            $name = $this->input->post('res_name');
        } elseif($this->input->post('add_res_branch')=='branch'){
            $name = $this->input->post('branch_name');
        }
        
        if($name){
            if($email != ''){
                $check = $this->restaurant_model->checkEmailExist($email,$this->input->post('entity_id'),$this->input->post('content_id'));
                if($check > 0){
                    $this->form_validation->set_message('checkEmailExist', $this->lang->line('email_exist'));
                    return false;  
                }
            }
        }else{
            if($email != ''){
                $check = $this->restaurant_model->checkEmailExist($email,$this->input->post('entity_id'),$this->input->post('content_id'));
                echo $check;
            }  
        }
    }

    public function import_menu_status(){
        $data['meta_title'] = $this->lang->line('title_admin_restaurantMenu').' | '.$this->lang->line('site_title');
        $this->load->view(ADMIN_URL.'/import_menu_status',$data);
    }

    //import menu
    public function import_menu()
    {
        if($this->input->post('submit_page') == 'Submit')
        {
            if (!empty($this->session->userdata('import_data'))) {
                $this->session->unset_userdata('import_data');
            }
            $this->form_validation->set_rules('import_tax', $this->lang->line('menu_file'), 'trim|xss_clean');
            if ($this->form_validation->run()) 
            { 
                $test = $_FILES['import_tax']['name'];
                /*$this->load->library('old_excel');*/
                $this->load->library('excel');
                $this->load->library('upload');
                $config['upload_path'] = './uploads/menu_import';
                $config['allowed_types'] = 'xlsx|xls|csv'; 
                $config['encrypt_name'] = TRUE;         
                if (!@is_dir('uploads/menu_import')) {
                    @mkdir('./uploads/menu_import', 0777, TRUE);
                }
                $this->upload->initialize($config);
                // If upload failed, display error
                if (!$this->upload->do_upload('import_tax')) 
                {
                    $this->session->set_flashdata('Import_Error', $this->upload->display_errors());
                    redirect(ADMIN_URL.'/'.$this->controller_name.'/view_menu');
                } 
                else 
                {
                    $file_data = $this->upload->data();
                    $file_path =  './uploads/menu_import/'.$file_data['file_name'];
                    // Start excel read
                    if($file_data['file_ext'] == '.xlsx' || $file_data['file_ext'] == '.xls')
                    {
                        //read file from path
                        /*$objPHPExcel = PHPExcel_IOFactory::load($file_path);*/
                        $reader = $this->excel->load("Xlsx");
                        $reader->setReadDataOnly(true);
                        $reader->setReadEmptyCells(false);
                        $objPHPExcel = $reader->load($file_path);
                        foreach ($objPHPExcel->getActiveSheet()->getRowIterator() as $row) {
                            $cellIterator = $row->getCellIterator();
                            foreach ($cellIterator as $cell) {
                                $column = $cell->getColumn();
                                $row = $cell->getRow();
                                $data_value = (string) $cell->getValue();
                                if ($row == 2)
                                {
                                    $header[$row][$column] = $data_value;
                                } 
                                else if ($row > 2)
                                {
                                    $arr_data[$row][$column] = $data_value;
                                }
                            }
                        }
                        //get only the Cell Collection
                        /*
                        $cell_collection = $objPHPExcel->getActiveSheet()->getCellCollection();
                        foreach ($cell_collection as $cell)
                        {
                            $column = $objPHPExcel->getActiveSheet()->getCell($cell)->getColumn();
                            $row = $objPHPExcel->getActiveSheet()->getCell($cell)->getRow();
                            $data_value = (string)$objPHPExcel->getActiveSheet()->getCell($cell)->getValue();
                            //header will/should be in row 1 only. of course this can be modified to suit your need.
                            if ($row == 2)
                            {
                                $header[$row][$column] = $data_value;
                            } 
                            else if ($row > 2)
                            {
                                $arr_data[$row][$column] = $data_value;
                            }
                        }
                        */
                        $row = 2;
                        $d=2;
                        $Import = array();
                        
                        $menu_language_arr = array();
                        $content_id_arr = array();
                        $allowed_types = array('gif','jpg','png','jpeg');
                        $availabilityarr = array('breakfast','lunch','dinner'); 
                        for($rowcount=1; $rowcount<=count($arr_data); $rowcount++)
                        {
                            $d++;
                            $mandatoryColumnBlank = 1;
                            $add_data = array();
                            $getAddons = array();

                            // check for language
                            if (trim($arr_data[$d]['C']) != '') {
                                $add_data['language_slug'] = trim(strtolower($arr_data[$d]['C']));
                                $getAddons = $this->restaurant_model->getAddons(trim(strtolower($arr_data[$d]['C'])));
                            }
                            else
                            {
                                $mandatoryColumnBlank = 0;                                
                                $Import[$rowcount][] = $header[2]['C'].' is required.';
                            }

                            // check for restaurant
                            if (trim($arr_data[$d]['B']) != '' && trim(strtolower($arr_data[$d]['C'])) != '') {
                                $restaurant = $this->restaurant_model->getRestaurantId(trim($arr_data[$d]['B']),trim(strtolower($arr_data[$d]['C'])));
                                if (!empty($restaurant)) {
                                    $add_data['restaurant_id'] = $restaurant->entity_id;
                                }
                                else
                                {
                                    $mandatoryColumnBlank = 0;                                
                                    $Import[$rowcount][] = $header[2]['B'].' details not found';
                                }
                            }
                            else
                            {
                                $mandatoryColumnBlank = 0;                                
                                $Import[$rowcount][] = $header[2]['B'].' is required.';
                            }
                            //check for Category
                            if (trim($arr_data[$d]['D']) != '' && trim(strtolower($arr_data[$d]['C'])) != '') {
                                $category_inp = trim(urldecode(str_replace("%C2%A0"," ",urlencode($arr_data[$d]['D']))));
                                $category = $this->restaurant_model->getCategoryId(trim($category_inp),trim(strtolower($arr_data[$d]['C'])));
                                if (!empty($category)) {
                                    $add_data['category_id'] = $category->entity_id;
                                }
                                else
                                {
                                    $mandatoryColumnBlank = 0;                                
                                    $Import[$rowcount][] = $header[2]['D'].' details not found';
                                }
                            }
                            else
                            {
                                $mandatoryColumnBlank = 0;                                
                                $Import[$rowcount][] = $header[2]['D'].' is required.';
                            }

                            // check for name
                            $is_update = 'no';
                            if (trim($arr_data[$d]['E']) != '') {
                                $add_data['name'] = trim($arr_data[$d]['E']);
                                $add_data['item_slug'] = slugify(trim($arr_data[$d]['E']),'restaurant_menu_item','item_slug');
                                //New code added for update the value if exist
                                $chk_item = $this->restaurant_model->chkRestaurantMenuName(trim($arr_data[$d]['E']),trim(strtolower($arr_data[$d]['C'])));
                                if(!empty($chk_item))
                                {
                                    $is_update = 'yes';
                                }
                            }
                            else
                            {
                                $mandatoryColumnBlank = 0;                                
                                $Import[$rowcount][] = $header[2]['E'].' is required.';
                            }

                            // check for saku                            
                            if(trim($arr_data[$d]['F']) != '')
                            {
                                $add_data['sku'] = trim($arr_data[$d]['F']);
                            }
                            else
                            {
                                $mandatoryColumnBlank = 0;                                
                                $Import[$rowcount][] = $header[2]['F'].' is required.';
                            }

                            // check for price
                            //if(trim($arr_data[$d]['K']) != 'yes')
                            //{
                                if(trim($arr_data[$d]['G']) != '')
                                {
                                    if(is_float($arr_data[$d]['G'] + 0.00) && floatval($arr_data[$d]['G'] + 0.00)>0)
                                    {
                                        $add_data['price'] = trim($arr_data[$d]['G']);
                                    }
                                    else
                                    {
                                        $mandatoryColumnBlank = 0;                                
                                        $Import[$rowcount][] = 'Kindly fill the proper value of '.$header[2]['G'].' column';
                                    }
                                }
                                else
                                {
                                    $mandatoryColumnBlank = 0;                                
                                    $Import[$rowcount][] = $header[2]['G'].' is required.';
                                }
                            //}

                            // check for details
                            if (trim($arr_data[$d]['H']) != '') {
                                $add_data['menu_detail'] = trim($arr_data[$d]['H']);
                            }
                            else
                            {
                                $mandatoryColumnBlank = 0;                                
                                $Import[$rowcount][] = $header[2]['H'].' is required.';
                            }

                            //check for the image
                            if(!empty($arr_data[$d]['I']))
                            {
                                $url = trim($arr_data[$d]['I']);
                                /*$arrContextOptions=array(
                                    "ssl"=>array(
                                        "verify_peer"=>false,
                                        "verify_peer_name"=>false,
                                    ),
                                ); */
                                //$fdata = file_get_contents($url);
                                if(!empty($url))
                                {
                                    $ext = pathinfo($url, PATHINFO_EXTENSION);
                                    if(in_array(strtolower($ext), $allowed_types))
                                    {
                                        $random_string = random_string('alnum',12);
                                        $new = 'uploads/menu/'.$random_string.'.'.$ext;                                        
                                        //file_put_contents($new, $fdata);
                                        copy($url, $new);
                                        $add_data['image'] = 'menu/'.$random_string.'.'.$ext;
                                    }
                                    else
                                    {
                                        $mandatoryColumnBlank = 0;                                 
                                        $Import[$rowcount][] = 'Only JPG, JPEG, PNG & GIF files are allowed.';
                                    }
                                }
                                else
                                {
                                    $mandatoryColumnBlank = 0;       
                                    $Import[$rowcount][] = $header[2]['I'].' unable to locate image.';
                                }
                            }
                            /*else
                            {
                                $mandatoryColumnBlank = 0;                                
                                $Import[$rowcount][] = $header[2]['I'].' is required.'; 
                            }*/

                            //Average Meal Preparation Time (Minutes)
                            if (trim($arr_data[$d]['J']) != '') {
                                $add_data['recipe_time'] = trim($arr_data[$d]['J']);
                            }
                            else
                            {
                                $mandatoryColumnBlank = 0;                                
                                $Import[$rowcount][] = $header[2]['J'].' is required.';
                            }

                            // Ingredients
                            if (trim($arr_data[$d]['K']) != '') {
                                $add_data['ingredients'] = trim($arr_data[$d]['K']);
                            }
                            else
                            {
                                $mandatoryColumnBlank = 0;                                
                                $Import[$rowcount][] = $header[2]['K'].' is required.';
                            }

                            //check for popular_item
                            if (trim($arr_data[$d]['L']) != '') {
                                $add_data['popular_item'] = (trim($arr_data[$d]['L']) == "yes")?1:0;
                            }
                            else
                            {
                                $mandatoryColumnBlank = 0;                                
                                $Import[$rowcount][] = $header[2]['L'].' is required.';
                            }

                            //check for Food Type
                            if(trim($arr_data[$d]['M']) != '')
                            {
                                $foodtype_inp = trim(urldecode(str_replace("%C2%A0"," ",urlencode($arr_data[$d]['M']))));
                                $food_typeval = $this->restaurant_model->getFood_TypeId(trim($foodtype_inp),trim(strtolower($arr_data[$d]['C'])),$restaurant->entity_id);                                
                                if (!empty($food_typeval)) {
                                    $add_data['food_type'] = $food_typeval;
                                }
                                else
                                {
                                    $mandatoryColumnBlank = 0;                                
                                    $Import[$rowcount][] = $header[2]['M'].' details not found';
                                }
                            }
                            else
                            {
                                $mandatoryColumnBlank = 0;                                
                                $Import[$rowcount][] = $header[2]['M'].' is required.';
                            }

                            //menu availability :: start
                            if(trim($arr_data[$d]['N']) != '')
                            {
                                //Change in availability code :: Start
                                //$add_data['availability'] = str_replace(" ",",",trim($arr_data[$d]['N']));
                                $availabilitystrarr = array();
                                $availabilitytemp = str_replace(" ",",",trim($arr_data[$d]['N']));
                                if($availabilitytemp!='' && !empty($availabilitytemp))
                                {    
                                    $availabilitytemparr = explode(",",$availabilitytemp);

                                    foreach ($availabilitytemparr as $avbkey => $avbvalue)
                                    {
                                        if(in_array(strtolower($avbvalue), $availabilityarr))
                                        {
                                            $availabilitystrarr[] = ucfirst($avbvalue);
                                        }
                                    }
                                }
                                if(!empty($availabilitystrarr))
                                {
                                   $add_data['availability'] = implode(",",$availabilitystrarr); 
                                }
                                else
                                {
                                    $mandatoryColumnBlank = 0;                                
                                    $Import[$rowcount][] = 'Kindly fill the proper value of '.$header[2]['N'].' column';
                                }
                                //Change in availability code :: End
                            }
                            else
                            {
                                $mandatoryColumnBlank = 0;                                
                                $Import[$rowcount][] = $header[2]['N'].' is required.';
                            }
                            //menu availability :: end

                            //check for combo item :: Start
                            if(trim($arr_data[$d]['P']) != '')
                            {
                                $add_data['is_combo_item'] = (trim($arr_data[$d]['P']) == "yes")?1:0;
                            }
                            else
                            {
                                $mandatoryColumnBlank = 0;                                
                                $Import[$rowcount][] = $header[2]['P'].' is required.';
                            }

                            if(trim($arr_data[$d]['Q']) != '' && $add_data['is_combo_item'] == 1)
                            {
                                $add_data['menu_detail'] = trim(str_replace(",","\r\n",$arr_data[$d]['Q']));
                            }
                            else
                            {
                                if($add_data['is_combo_item'] == 1){
                                    $mandatoryColumnBlank = 0;                                
                                    $Import[$rowcount][] = $header[2]['Q'].' is required.';
                                }
                            }
                            //check for combo item :: End

                            $addons = array();
                            //check for check_add_ons
                            $addonsArray = array();
                            if (trim($arr_data[$d]['O']) != '' && $add_data['is_combo_item']=='no')
                            {
                                $add_data['check_add_ons'] = (trim($arr_data[$d]['O']) == "yes")?1:0;
                                $addonsArray = array_slice($header[2],17);
                                $addonsArray = array_filter($addonsArray);
                                $lang_addons = array();
                                if (!empty($addonsArray)) {
                                    foreach ($addonsArray as $arrkey => $arrvalue) {
                                        if (in_array(trim($arrvalue),$getAddons)) {
                                            $lang_addons[$arrkey] = $arrvalue;
                                        }
                                    }
                                    foreach ($lang_addons as $Akey => $Avalue) {  
                                        $category_id = $this->restaurant_model->getAddonsId(trim($Avalue),trim(strtolower($arr_data[$d]['C'])));
                                        if(in_array(trim($Avalue),$getAddons))
                                        {
                                            if(strpos(trim($arr_data[$d][$Akey]), '::'))
                                            {
                                                $add_ons = explode("::",trim($arr_data[$d][$Akey]));
                                                for ($i=0; $i < count($add_ons); $i++) { 
                                                    $addon[$i] = explode(",", $add_ons[$i]); 
                                                }
                                                for ($i=0; $i < count($addon); $i++) { 
                                                    $addons[] = array(
                                                        'category_id'=>$category_id->entity_id,
                                                        'add_ons_name'=> trim($addon[$i][1]),
                                                        'add_ons_price'=> trim($addon[$i][2]),
                                                        'is_multiple'=> (trim($addon[$i][0]) == "yes")?1:0
                                                    );
                                                }
                                            }
                                            else
                                            {
                                                $add_ons = explode(",",trim($arr_data[$d][$Akey]));
                                                if(!empty($add_ons) && !empty($add_ons[0]))
                                                {
                                                    $addons[] = array(
                                                        'category_id'=>$category_id->entity_id,
                                                        'add_ons_name'=> trim($add_ons[1]),
                                                        'add_ons_price'=> trim($add_ons[2]),
                                                        'is_multiple'=> (trim($add_ons[0]) == "yes")?1:0
                                                    );
                                                }
                                            }                                            
                                        }
                                        else
                                        { 
                                            $mandatoryColumnBlank = 0;                                
                                            $Import[$rowcount][] = trim($Avalue).', such Add ons category does not exists for now.';
                                        }
                                    }
                                } 
                            }
                            else
                            {
                                if ($add_data['is_combo_item']=='no')
                                {
                                    $mandatoryColumnBlank = 0;                                
                                    $Import[$rowcount][] = $header[2]['O'].' is required.'; 
                                }                                
                            }
                            if(empty($addons))
                            {
                                $add_data['check_add_ons']=0; 
                            } 

                            // add data to community_user_detail
                            if ($mandatoryColumnBlank == 1) {
                                // check for content id , if it is to be set same
                                //ADD DATA IN CONTENT SECTION
                                if($is_update=='no')
                                {
                                    if(trim($arr_data[$d]['A']) != '')
                                    {
                                        if (!empty($menu_language_arr)) {
                                            if (in_array($arr_data[$d]['A'], $menu_language_arr)) {
                                                //name exists in the lang name as before so get the content id to add same menu item
                                                $Dkey = '';
                                                foreach ($menu_language_arr as $mkey => $mvalue) {
                                                    if ($mvalue == $arr_data[$d]['A']) {
                                                        $Dkey = $mkey;
                                                    }
                                                }
                                                if ($Dkey != '') {
                                                    $ContentID = $content_id_arr[$Dkey];
                                                }
                                                else
                                                {
                                                    $add_content = array(
                                                      'content_type'=>'menu',
                                                      'created_by'=>$this->session->userdata("AdminUserID"),  
                                                      'created_date'=>date('Y-m-d H:i:s')                      
                                                    );
                                                    $ContentID = $this->restaurant_model->addData('content_general',$add_content);
                                                    $content_id_arr[$d] = $ContentID;
                                                }
                                            }
                                            else
                                            {
                                                $add_content = array(
                                                  'content_type'=>'menu',
                                                  'created_by'=>$this->session->userdata("AdminUserID"),  
                                                  'created_date'=>date('Y-m-d H:i:s')                      
                                                );
                                                $ContentID = $this->restaurant_model->addData('content_general',$add_content);
                                                $content_id_arr[$d] = $ContentID;
                                                $menu_language_arr[$d] = $arr_data[$d]['A'];
                                            }
                                        }
                                        else
                                        {
                                            $add_content = array(
                                              'content_type'=>'menu',
                                              'created_by'=>$this->session->userdata("AdminUserID"),  
                                              'created_date'=>date('Y-m-d H:i:s')                      
                                            );
                                            $ContentID = $this->restaurant_model->addData('content_general',$add_content);
                                            $content_id_arr[$d] = $ContentID;
                                            $menu_language_arr[$d] = $arr_data[$d]['A'];
                                        }                                        
                                    }

                                    $add_data['content_id'] = $ContentID; 
                                    $add_data['status']= 1;
                                    $add_data['created_by'] =  $this->session->userdata('AdminUserID');
                                    $menu_id = $this->restaurant_model->addData('restaurant_menu_item',$add_data);
                                    $status = "New Added";
                                }
                                else
                                {
                                    $ContentID = $chk_item->content_id;
                                    $add_data['content_id'] = $ContentID; 
                                    $menu_id = $chk_item->entity_id;
                                    $this->restaurant_model->updateData($add_data,'restaurant_menu_item','entity_id',$chk_item->entity_id);
                                    $status = "Updated";
                                }

                                if(!empty($addons))
                                {
                                    foreach ($addons as $key => $value)
                                    {
                                        $addons[$key]['menu_id'] = $menu_id;
                                    }
                                    if($is_update=='no')
                                    {
                                        $this->restaurant_model->inserBatch('add_ons_master',$addons);
                                    }
                                    else
                                    {
                                        $this->restaurant_model->deleteinsertBatch('add_ons_master',$addons,$menu_id);
                                    }                                   
                                }
                                $Import[$rowcount][] = $status;
                            }
                        }
                        $import_data['arr_data'] = $arr_data;
                        $import_data['header'] = $header;
                        $import_data['Import'] = $Import;
                        $import_data['restaurant'] = $this->restaurant_model->getRestaurantName($this->input->post('restaurant_id'));
                        $this->session->set_userdata('import_data', $import_data);
                        redirect(base_url().ADMIN_URL.'/restaurant/import_menu_status');
                    }
                }
            }
        }
        $data['Languages'] = $this->common_model->getLanguages();
        $data['restaurant'] = $this->restaurant_model->getListData('restaurant',$this->session->userdata('language_slug'));
        $this->load->view(ADMIN_URL.'/restaurant_menu',$data);
    }
    //to download sample files
    public function download_sample()
    {
        $this->load->helper('download');
        $arrContextOptions=array(
            "ssl"=>array(
                "verify_peer"=>false,
                "verify_peer_name"=>false,
            ),
        );
        $pth = file_get_contents(config_item('base_url')."uploads/menu_import/sample_menu_import.xlsx", false, stream_context_create($arrContextOptions));
        //$pth    =   file_get_contents(config_item('base_url')."uploads/menu_import/sample_menu_import.xlsx");
        $nme    =   "sample_menu_import.xlsx";
        force_download($nme, $pth);
        exit;
    }
    //get food type 
    public function getFoodType()
    {
        $entity_id = ($this->input->post('entity_id') != '')?$this->input->post('entity_id'):'';
        if (intval($entity_id)> 0)
        {
            $is_vegarr = $this->restaurant_model->getMenuType($entity_id);
            $is_vegrest = $is_vegarr->food_type;
            $is_vegres = explode(",", trim($is_vegrest));
        }
        $restaurant_id = ($this->input->post('restaurant_id') != '')?$this->input->post('restaurant_id'):'';
        $language_slug = ($this->input->post('language_slug'))?$this->input->post('language_slug'):$this->session->userdata('language_slug');
        $result =  $this->restaurant_model->getRestaurantFoodType($restaurant_id,$language_slug);

        $html = '<option value="">'.$this->lang->line('select').'</option>';
        foreach ($result as $key => $value) {
            $class_selected = '';
            if (!empty($is_vegres) && in_array($value->entity_id, $is_vegres)){
                $class_selected = 'selected';
            }
            $html .= '<option value="'.$value->entity_id.'" '.$class_selected.'>'.$value->name.'</option>';
        }
        echo $html;
    }
    public function activeDeactiveMultiRes(){
        $res_content_id = ($this->input->post('arrayData'))?$this->input->post('arrayData'):"";
        $flag = $this->input->post('flag');
        $tab = $this->input->post('tab');
        if($res_content_id){
            $content_id = explode(',', $res_content_id);
            if($tab == 'res'){
                $data = $this->common_model->activeDeactiveMulti($content_id,$flag,'restaurant',1);
            } elseif ($tab == 'menu') {
                $data = $this->common_model->activeDeactiveMulti($content_id,$flag,'restaurant_menu_item',1);
            } elseif ($tab == 'pkg') {
                $data = $this->common_model->activeDeactiveMulti($content_id,$flag,'restaurant_package',1);
            }
            
            echo json_encode($data);
        }
    }
    //New code for add food type from resturant section :: Start :: 01-02-2021
    public function Addfoodtype()
    {
        $language_slug = $this->input->post('language_slug');
        $name = ($this->input->post('name'))?trim($this->input->post('name')):'en';
        $restaurant_id = ($this->input->post('restaurant_id'))?trim($this->input->post('restaurant_id')):0;

        if($name!='')
        {
            //ADD DATA IN CONTENT SECTION
            $add_content = array(
              'content_type'=>'food_type',
              'created_by'=>$this->session->userdata("AdminUserID"),  
              'created_date'=>date('Y-m-d H:i:s')                      
            );
            $ContentID = $this->restaurant_model->addData('content_general',$add_content);
            $add_data = array(                   
                'name'=>$name,
                'is_veg'=>$this->input->post('is_veg'),
                'content_id'=>$ContentID,
                'language_slug'=>$language_slug,
                'status'=>1,
                'created_by' => $this->session->userdata('AdminUserID')
            );
            $this->restaurant_model->addData('food_type',$add_data);  
            $is_vegres = array();
            if($restaurant_id>0)
            {
                $is_vegarr = $this->restaurant_model->getAllfoodType($restaurant_id);
                $is_vegrest = $is_vegarr->food_type;
                $is_vegres = explode(",", trim($is_vegrest));
            }

            $result = $this->restaurant_model->getFoodType('food_type',$language_slug);

            $html = '<option>'.$this->lang->line('select').'</option>';
            foreach ($result as $key => $value)
            {
                 $class_selected = '';
                 if (!empty($is_vegres) && in_array($value->entity_id, $is_vegres)){
                     $class_selected = 'selected';
                 }
                $html .= '<option value="'.$value->entity_id.'" '.$class_selected.'>'.$value->name.'</option>';
            }
            echo $html;
        }
    }
    //New code for add food type from resturant section :: End :: 01-02-2021

    //add combo menu item
    public function add_combo_menu_item(){
        $data['meta_title'] = $this->lang->line('add_combo_item').' | '.$this->lang->line('site_title');
        if($this->input->post('submit_page') == "Submit")
        {
            $this->form_validation->set_rules('name', $this->lang->line('name'), 'trim|required');
            $this->form_validation->set_rules('restaurant_id', $this->lang->line('restaurant').' '.$this->lang->line('name'), 'trim|required');
            $this->form_validation->set_rules('category_id', $this->lang->line('category'), 'trim|required');
            $this->form_validation->set_rules('price', $this->lang->line('price'), 'trim|required');
            $this->form_validation->set_rules('recipe_time', $this->lang->line('recipe_time'), 'trim|required');
            $this->form_validation->set_rules('availability[]', $this->lang->line('availability'), 'trim|required');
            $this->form_validation->set_rules('item_list[]',$this->lang->line('combo_items'), 'trim|required');
            if ($this->form_validation->run())
            {  
                if(!empty($this->input->post('content_id')))
                {
                    $ContentID = $this->input->post('content_id');
                    $slug = $this->restaurant_model->getItemSlug($this->input->post('content_id'));
                    $item_slug = $slug->item_slug;
                }
                else
                {   
                    //ADD DATA IN CONTENT SECTION
                    $add_content = array(
                      'content_type'=>'menu',
                      'created_by'=>$this->session->userdata("AdminUserID"),  
                      'created_date'=>date('Y-m-d H:i:s')                      
                    );
                    $ContentID = $this->restaurant_model->addData('content_general',$add_content);
                    $item_slug = slugify($this->input->post('name'),'restaurant_menu_item','item_slug');               
                }
                $add_data = array(                  
                    'name' => $this->input->post('name'),
                    'item_slug' => $item_slug,
                    'restaurant_id' => $this->input->post('restaurant_id'),
                    'category_id' => $this->input->post('category_id'),
                    'price' => $this->input->post('price'),
                    'ingredients' => $this->input->post('ingredients'),
                    'recipe_time' => $this->input->post('recipe_time'),
                    'popular_item' => ($this->input->post('popular_item')) ? $this->input->post('popular_item') : '0',
                    'availability' => implode(',', $this->input->post("availability")),
                    'status' => 1,
                    'is_combo_item' => 1,
                    'content_id' => $ContentID,
                    'language_slug' => $this->uri->segment('4'),
                    'created_by' => $this->session->userdata('AdminUserID'),
                    'food_type' => $this->input->post("food_type"),
                    'check_add_ons' => ($this->input->post('check_add_ons')) ? $this->input->post('check_add_ons') : 0
                ); 
                $add_content_data = array('price' => ($this->input->post('price'))?$this->input->post('price'):NULL );
                if (!empty($_FILES['Image']['name']))
                {
                    $this->load->library('upload');
                    $config['upload_path'] = './uploads/menu';
                    $config['allowed_types'] = 'gif|jpg|png|jpeg';  
                    $config['max_size'] = '500'; //in KB    
                    $config['encrypt_name'] = TRUE;               
                    // create directory if not exists
                    if (!@is_dir('uploads/menu')) {
                      @mkdir('./uploads/menu', 0777, TRUE);
                    }
                    $this->upload->initialize($config);                  
                    if ($this->upload->do_upload('Image'))
                    {
                      $img = $this->upload->data();

                      //Code for compress image :: Start
                      $fileName = basename($img['file_name']);                   
                      $imageUploadPath = './uploads/menu/'. $fileName; 
                      $imageTemp = $_FILES["Image"]["tmp_name"];
                      $compressedImage = $this->common_model->compressImage($imageTemp, $imageUploadPath); 
                      //Code for compress image :: End

                      $add_data['image'] = "menu/".$img['file_name'];   
                    }
                    else
                    {
                      $data['Error'] = $this->upload->display_errors();
                      $this->form_validation->set_message('upload_invalid_filetype', $this->lang->line('upload_invalid_file_type'));
                    }
                }
                if(empty($data['Error'])){
                    if(!empty($this->input->post('item_list'))){
                        $add_data['menu_detail'] = '';
                        foreach ($this->input->post('item_list') as $key => $value) {
                            foreach ($value as $k => $val) {
                                if($val['item_name'] != ''){
                                    $add_data['menu_detail'] .= $val['item_name']."\r\n";
                                }
                            }
                        }
                    }
                    $menu_id = $this->restaurant_model->addData('restaurant_menu_item',$add_data);
                    //updating price for other restaurants with same content id
                    $this->restaurant_model->updateData($add_content_data,'restaurant_menu_item','content_id',$ContentID);
                    $_SESSION['page_MSG'] = $this->lang->line('success_add');
                    redirect(base_url().ADMIN_URL.'/'.$this->controller_name.'/view_menu');               
                }                                        
                 
            }
        }
        $language_slug = ($this->uri->segment(4))?$this->uri->segment(4):$this->session->userdata('language_slug');
        $data['restaurant'] = $this->restaurant_model->getListData('restaurant',$language_slug);
        $data['category'] = $this->restaurant_model->getCategoryListData($language_slug);
        $data['food_typearr'] = $this->restaurant_model->getFoodType('food_type',$language_slug);
        $data['language_slug'] = $language_slug;
        $this->load->view(ADMIN_URL.'/restaurant_combo_menu_item_add',$data);
    }

    //edit combo menu item
    public function edit_combo_menu_item()
    {
        $data['meta_title'] = $this->lang->line('edit').' '.$this->lang->line('combo_item').' | '.$this->lang->line('site_title');
        if($this->input->post('submit_page') == "Submit")
        {
            $this->form_validation->set_rules('name', $this->lang->line('name'), 'trim|required');
            $this->form_validation->set_rules('restaurant_id', $this->lang->line('restaurant').' '.$this->lang->line('name'), 'trim|required');
            $this->form_validation->set_rules('category_id', $this->lang->line('category'), 'trim|required');
            $this->form_validation->set_rules('price', $this->lang->line('price'), 'trim|required');
            $this->form_validation->set_rules('recipe_time', $this->lang->line('recipe_time'), 'trim|required');
            $this->form_validation->set_rules('availability[]', $this->lang->line('availability'), 'trim|required');
            $this->form_validation->set_rules('item_list[]',$this->lang->line('combo_items'), 'trim|required');
            //check form validation using codeigniter
            if ($this->form_validation->run())
            {  
                $content_id = $this->restaurant_model->getContentId($this->input->post('entity_id'),'restaurant_menu_item');
                $slug = $this->restaurant_model->getItemSlug($this->input->post('content_id'));
                if (!empty($slug->item_slug)) { 
                    $item_slug = $slug->item_slug;
                }
                else
                {
                    $item_slug = slugify($this->input->post('name'),'restaurant_menu_item','item_slug','content_id',$content_id->content_id);
                }
                $edit_data = array(                  
                    'name'=>$this->input->post('name'),
                    'item_slug'=>$item_slug,
                    'restaurant_id' =>$this->input->post('restaurant_id'),
                    'category_id' =>$this->input->post('category_id'),
                    'price' => $this->input->post('price'),
                    'ingredients' =>$this->input->post('ingredients'),
                    'recipe_time'=>$this->input->post('recipe_time'),
                    'popular_item' =>($this->input->post('popular_item'))?$this->input->post('popular_item'):'0',
                    'availability'=>implode(',', $this->input->post("availability")),
                    'updated_by' => $this->session->userdata('AdminUserID'),
                    'updated_date' => date('Y-m-d H:i:s'),
                    'food_type'=>$this->input->post("food_type"),
                    'check_add_ons'=>($this->input->post('check_add_ons'))?$this->input->post('check_add_ons'):0
                );
                $edit_content_data = array('price'=>($this->input->post('price'))?$this->input->post('price'):NULL);
                if (!empty($_FILES['Image']['name']))
                {
                    $this->load->library('upload');
                    $config['upload_path'] = './uploads/menu';
                    $config['allowed_types'] = 'gif|jpg|png|jpeg';  
                    $config['max_size'] = '500'; //in KB    
                    $config['encrypt_name'] = TRUE;               
                    // create directory if not exists
                    if (!@is_dir('uploads/menu')) {
                      @mkdir('./uploads/menu', 0777, TRUE);
                    }
                    $this->upload->initialize($config);                  
                    if ($this->upload->do_upload('Image'))
                    {
                      $img = $this->upload->data();

                      //Code for compress image :: Start
                      $fileName = basename($img['file_name']);                   
                      $imageUploadPath = './uploads/menu/'. $fileName; 
                      $imageTemp = $_FILES["Image"]["tmp_name"];
                      $compressedImage = $this->common_model->compressImage($imageTemp, $imageUploadPath); 
                      //Code for compress image :: End
                      
                      $edit_data['image'] = "menu/".$img['file_name'];   
                      if($this->input->post('uploaded_image')){
                        @unlink(FCPATH.'uploads/'.$this->input->post('uploaded_image'));
                      } 
                    }
                    else
                    {
                      $data['Error'] = $this->upload->display_errors();
                      $this->form_validation->set_message('upload_invalid_filetype', $this->lang->line('upload_invalid_file_type'));
                    }
                }    
                if(empty($data['Error'])){
                    if(!empty($this->input->post('item_list'))){
                        $edit_data['menu_detail'] = '';
                        foreach ($this->input->post('item_list') as $key => $value) {
                            foreach ($value as $k => $val) {
                                if($val['item_name'] != ''){
                                    $edit_data['menu_detail'] .= $val['item_name']."\r\n";
                                }
                            }
                        }
                    }
                    $this->restaurant_model->updateData($edit_data,'restaurant_menu_item','entity_id',$this->input->post('entity_id'));
                    //updating price for other stores with same content id
                    $this->restaurant_model->updateData($edit_content_data,'restaurant_menu_item','content_id',$this->input->post('content_id'));
                    $_SESSION['page_MSG'] = $this->lang->line('success_update');
                    redirect(base_url().ADMIN_URL.'/'.$this->controller_name.'/view_menu');       
                }          
            }
        }
        $language_slug = ($this->uri->segment(4))?$this->uri->segment(4):$this->session->userdata('language_slug');
        $data['restaurant'] = $this->restaurant_model->getListData('restaurant',$language_slug);
        $data['category'] = $this->restaurant_model->getCategoryListData($language_slug);
        $entity_id = ($this->uri->segment('5'))?$this->encryption->decrypt(str_replace(array('-', '_', '~'), array('+', '/', '='), $this->uri->segment(5))):$this->input->post('entity_id');
        $data['edit_records'] = $this->restaurant_model->getEditDetail('restaurant_menu_item',$entity_id);
        $data['food_typearr'] = $this->restaurant_model->getFoodType('food_type',$language_slug);
        $data['language_slug'] = $language_slug;
        $this->load->view(ADMIN_URL.'/restaurant_combo_menu_item_add',$data);
    }
    // menu suggestion start
    public function menu_item_suggestion(){
        $data['meta_title'] = $this->lang->line('manage_item_suggestion').' | '.$this->lang->line('site_title');
        $data['restaurant'] = $this->restaurant_model->get_active_restaurants();
        $this->load->view(ADMIN_URL.'/restaurant_menu_item_suggestion',$data);
    }
    public function get_menu_items(){
        $restaurant_id = $this->input->post('entity_id');
        $html = '';
        if(!empty($restaurant_id)){
            $res_content_id = $this->restaurant_model->getContentId($restaurant_id,'restaurant');
            //check if menu suggestion already added for this restaurant.
            $chk_menu_suggestion = $this->restaurant_model->check_menu_suggestion($res_content_id->content_id);
            $result =  $this->restaurant_model->get_restaurant_menu_items($restaurant_id);
            
            //if menu suggestion already added then,
            if(!empty($chk_menu_suggestion)){
                $chk_menu_suggestion = array_column($chk_menu_suggestion, "menu_content_id");
                if(!empty($result)){
                    foreach ($result as $key => $value) {
                        $selected = (in_array($value->content_id, $chk_menu_suggestion))?'selected':'';
                        $html .= "<option value='".$value->content_id."'".$selected." >".$value->name."</option>";
                    }
                }
            } else { 
                if(!empty($result)){
                    foreach ($result as $key => $value) {
                        $html .= '<option value='.$value->content_id.'>'.$value->name.'</option>';
                    }
                }
            }
        }
        echo $html;
    }
    public function add_menu_suggestion(){
        $data['meta_title'] = $this->lang->line('menu_item_suggestion').' | '.$this->lang->line('site_title');
        $data['restaurant'] = $this->restaurant_model->get_active_restaurants();

        if($this->input->post('submit_page') == "Submit") {   
            $this->form_validation->set_rules('restaurant_id', 'Restaurant', 'trim|required');
            //$this->form_validation->set_rules('item_id[]', 'Menu Item', 'trim|required');
            
            //check form validation using codeigniter
            if ($this->form_validation->run()) {
                $restaurant_id = $this->input->post('restaurant_id');
                $res_content_id = $this->restaurant_model->getContentId($restaurant_id,'restaurant');
                $item_id = $this->input->post('item_id');
                $add_suggestion = array();
                foreach ($item_id as $key => $value) {
                    $add_suggestion[] = array(
                        'restaurant_content_id'=>$res_content_id->content_id,
                        'menu_content_id'=>$value
                    );
                }
                //check if menu suggestion already added for this restaurant.
                $chk_menu_suggestion = $this->restaurant_model->check_menu_suggestion($res_content_id->content_id);
                if(!empty($chk_menu_suggestion)){
                    $map_id = $this->restaurant_model->deleteInsertMenuSuggestion($res_content_id->content_id,$add_suggestion);
                } else {
                    $map_id = $this->restaurant_model->deleteInsertMenuSuggestion('',$add_suggestion);
                }
                $_SESSION['page_MSG'] = $this->lang->line('success_add');
                redirect(base_url().ADMIN_URL.'/'.$this->controller_name.'/menu_item_suggestion');
            }
        }
        $this->load->view(ADMIN_URL.'/restaurant_menu_item_suggestion',$data);
    }
    // menu suggestion end
    //delete multiple menu
    public function DeleteMultiRes(){
        $store_content_id = ($this->input->post('arrayData'))?$this->input->post('arrayData'):"";
        if($store_content_id){
            $content_id = explode(',', $store_content_id);
            
            $data = $this->restaurant_model->deleteMultiMenu($content_id);
            echo json_encode($data);
        }
    }

    public function ajax_online_offline() {
        $content_id = ($this->input->post('content_id') != '')?$this->input->post('content_id'):'';
        if($content_id != ''){
            $this->restaurant_model->online_offline_all('restaurant',$content_id,$this->input->post('status'));
        }
    }
    public function fetchbranchAdmin() {
        $restaurant_owner_id = ($this->input->post('restaurant_owner_id') != '')?$this->input->post('restaurant_owner_id'):'';
        $html = '<option>'.$this->lang->line('select').'</option>';
        if($restaurant_owner_id!='')
        {
            $branchadmin = $this->restaurant_model->get_brachadmin($this->session->userdata('AdminUserID'),$restaurant_owner_id);           
            foreach ($branchadmin as $key => $value)
            {
                $html .= '<option value="'.$value->entity_id .'">'.$value->first_name.' '.$value->last_name.'</option>';
            }
        }        
        echo $html; exit;
    }
    public function EventPackagescript()
    {
        echo "Please contact to admin"; exit;
        $this->db->select('entity_id,restaurant_id');        
        $resdata = $this->db->get('restaurant_package')->result();

        if($resdata && !empty($resdata))
        {
            for($i=0;$i<count($resdata);$i++)
            {
                $this->db->select('entity_id,content_id');
                $this->db->where('entity_id',$resdata[$i]->restaurant_id);        
                $resultcont = $this->db->get('restaurant')->first_row();
                if($resultcont && !empty($resultcont))
                {
                    $updateData = array('restaurant_id'=>$resultcont->content_id); 
                    $this->restaurant_model->updateData($updateData,'restaurant_package','entity_id',$resdata[$i]->entity_id);
                }                
            }
        }
    }
}
?>