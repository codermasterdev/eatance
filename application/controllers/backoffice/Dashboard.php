<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');
class Dashboard extends CI_Controller {
    public $controller_name = 'dashboard';    
    public function __construct() {
        parent::__construct();
        $this->load->library('form_validation');
		$this->load->model(ADMIN_URL.'/dashboard_model');
        if (!$this->session->userdata('is_admin_login')) {
            redirect(ADMIN_URL.'/home');
        }
    }
    public function index() {
        $arr['meta_title'] = $this->lang->line('title_admin_dashboard').' | '.$this->lang->line('site_title');   

        if (isset($_COOKIE['user_notifications'])) {
            if ($_COOKIE['user_notifications'] == $this->session->userdata('AdminUserID')) {
                if (isset($_COOKIE['accepted_notifications'])) {
                    $acceptedNotifications = json_decode($_COOKIE['accepted_notifications']);
                    foreach ($acceptedNotifications as $key => $value) {
                        $array_accepted[] = $value->alert_id;
                    }
                } 
            }
        }
        $getAllNotifications = $this->dashboard_model->getNotifications();  
        if (!empty($getAllNotifications)) {
            foreach ($getAllNotifications as $key => $value) {
                if (!empty($array_accepted)) {
                    if (in_array($value['alert_id'], $array_accepted)) {
                        unset($getAllNotifications[$key]);
                    }
                }
            }
        }
        $arr['Notifications'] = $getAllNotifications;


        if($this->input->post('submit_page') == "Submit")
        {            
            $this->form_validation->set_rules('user_id[]', $this->lang->line('users'), 'trim|required');
            $this->form_validation->set_rules('template_id', $this->lang->line('email_template'), 'trim|required');
            //check form validation using codeigniter
            if ($this->form_validation->run())
            {
                $lang_slug = $this->session->userdata('language_slug');
                $email_template = $this->db->get_where('email_template',array('entity_id'=>$this->input->post('template_id'),'language_slug'=>$lang_slug))->first_row();        
                //get System Option Data
                $this->db->select('OptionValue');
                $FromEmailID = $this->db->get_where('system_option',array('OptionSlug'=>'From_Email_Address'))->first_row();
                $this->db->select('OptionValue');
                $FromEmailName = $this->db->get_where('system_option',array('OptionSlug'=>'Email_From_Name'))->first_row();
                $template_details = $this->dashboard_model->getEmailTempateDetails($this->input->post('template_id'));
                if($template_details->email_slug == 'promotional-email') {
                    $EmailBody = generateEmailBody($email_template->message,array());
                }
                $user_id = $this->input->post('user_id');
                if(!empty($user_id)){
                    foreach ($user_id as $key => $value) {
                        $userDetail = $this->dashboard_model->getUserEmail($value);
                        if($template_details->email_slug == 'account-verified') {
                            $arrayData = array('FirstName'=>$userDetail->first_name); //user name
                            $EmailBody = generateEmailBody($email_template->message,$arrayData);
                        } 
                        else if($template_details->email_slug == 'change-status-alert') {
                            if($userDetail->status == 1){ // user status
                                $status = 'activated';
                            } else {
                                $status = 'deactivated';
                            }
                            $arrayData = array('FirstName'=>$userDetail->first_name,'Status'=>$status);
                            $EmailBody = generateEmailBody($email_template->message,$arrayData);
                        } 
                        else if($template_details->email_slug == 'contact-us') {
                            $arrayData = array('FirstName'=>$userDetail->first_name);
                            $EmailBody = generateEmailBody($email_template->message,$arrayData);
                        } 
                        else if($template_details->email_slug == 'forgot-password') {
                            $verificationCode = random_string('alnum', 20).$userDetail->user_id.random_string('alnum', 5);
                            //for user type = 'User' and 'Driver' and 'Agent'
                            if($userDetail->user_type == 'User' || $userDetail->user_type == 'Driver' || $userDetail->user_type == 'Agent'){
                                $confirmationLink = '<a href="'.base_url().'user/reset/'.$verificationCode.'/'.$lang_slug.'" style="text-decoration:underline;">'.$this->lang->line('here').'</a>';
                            } //for user type = 'Admin', 'Master admin' or 'Branch admin'
                            else if($userDetail->user_type == 'MasterAdmin' || $userDetail->user_type == 'Admin' || $userDetail->user_type == 'BranchAdmin') {
                                $confirmationLink = '<a href="'.base_url().ADMIN_URL.'/home/newpassword/'.$verificationCode.'" style="text-decoration:underline;">here</a>'; 
                            }
                            $addata = array('email_verification_code'=>$verificationCode);
                            $this->common_model->updateData('users',$addata,'entity_id',$userDetail->user_id);
                            $arrayData = array('FirstName'=>$userDetail->first_name,'ForgotPasswordLink'=>$confirmationLink);
                            $EmailBody = generateEmailBody($email_template->message,$arrayData);
                        }
                        $this->load->library('email');  
                        $config['charset'] = "utf-8";
                        $config['mailtype'] = "html";
                        $config['newline'] = "\r\n";      
                        $this->email->initialize($config);  
                        $this->email->from($FromEmailID->OptionValue, $FromEmailName->OptionValue);  
                        $this->email->to($userDetail->email);      
                        $this->email->subject($email_template->subject);  
                        $this->email->message($EmailBody);            
                        $this->email->send();
                        redirect(base_url().ADMIN_URL.'/dashboard');             
                    }
                }
            }
        }
        if($this->input->post('submit_notification') == "Submit") { 
            $this->form_validation->set_rules('notification_title', $this->lang->line('notifi_title'), 'trim|required');
            if ($this->form_validation->run())
            {
                $addNotificationData = array(                   
                    'notification_title'=>utf8_encode($this->input->post('notification_title')),                    
                    'notification_description' =>utf8_encode($this->input->post('notification_description')),
                    'created_by'=>$this->session->userdata("AdminUserID")
                );                                            
                $NotificationID = $this->dashboard_model->addData('notifications',$addNotificationData);
                
                $UserIds = $this->input->post('user_id_noti');
                $NotificationDetail = array();
                if($this->input->post('save') == 1){
                    for ($u=0; $u < count($UserIds); $u++) { 
                        $NotificationDetail[] = array('notification_id' => $NotificationID, 'user_id'=>$UserIds[$u]);
                    }                
                    $this->dashboard_model->addRecordBatch('notifications_users',$NotificationDetail);
                }
                // START Push Notification
                $DeviceIds = $this->dashboard_model->getUserDevices($UserIds);               
                $registrationIds = array_column($DeviceIds, 'device_id');
                $return = array_chunk($registrationIds,800);    
                foreach ($return as $key => $registrationId) {
                    #prep the bundle
                    $fields = array();            
                    if(is_array($registrationId) && count($registrationId) > 1){
                        $fields['registration_ids'] = $registrationId; // multiple user to send push notification
                    }else{
                        $fields['to'] = $registrationId[0]; // only one user to send push notification
                    }          
                    $fields['notification']['title'] = $this->input->post('notification_title');
                    $fields['notification']['body'] = $this->input->post('notification_description');
                    $fields['notification']['sound'] = 'default';
                    if($this->input->post('save') == 1){
                        $fields['data'] = array ('screenType'=>'noti');
                    }else{
                        $fields['data'] = array ('screenType'=>'noti');
                    }
                    $headers = array (
                        'Authorization: key=' . FCM_KEY,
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
               
                // END Push Notification                
                $_SESSION['NotificationMSG'] = $this->lang->line('success_add');
                redirect(base_url().ADMIN_URL.'/dashboard');           
            }
        }
        $arr['restaurantCount'] = $this->dashboard_model->getRestaurantCount(); 
        $arr['user'] = $this->dashboard_model->gettotalAccount(); 
        $arr['totalOrder'] = $this->dashboard_model->getOrderCount();
        $arr['restaurant'] = $this->dashboard_model->restaurant();
        $arr['orders'] = $this->dashboard_model->getLastOrders();
        $arr['count'] = $this->dashboard_model->getNotificationCount();
        $arr['template'] = $this->dashboard_model->getEmailTempate(); 
        if($arr['template']){
            foreach ($arr['template'] as $temp_key => $temp_value) {
                if($temp_value->email_slug != 'promotional-email' && $temp_value->email_slug != 'account-verified' && $temp_value->email_slug != 'change-status-alert' && $temp_value->email_slug != 'contact-us' && $temp_value->email_slug != 'forgot-password') {
                    unset($arr['template'][$temp_key]);
                }
            }
        }
        $arr['admin'] = $this->dashboard_model->getRestaurantAdmin();
        $arr['events'] = $this->dashboard_model->getLastEvents();
        $arr['coupons'] = $this->dashboard_model->getLastCoupons();
        //Graph related feature :: Start
        $arr['year'] = $this->dashboard_model->getYear(); 
        $arr['sale'] = $this->dashboard_model->getLifetimeSale(); 
        $arr['this_month'] = $this->dashboard_model->this_month(); 
        $arr['last_month'] = $this->dashboard_model->last_month();
        //Graph related feature :: End
        $this->load->view(ADMIN_URL.'/dashboard',$arr);
    }
    public function ajaxNotification(){
        $count = $this->dashboard_model->ajaxNotification();
        if($count->delivery_pickup_count == null){
           $count->delivery_pickup_count=0; 
        }
        if($count->dinein_count == null){
           $count->dinein_count=0; 
        }
        if($count->order_count == null){
           $count->order_count=0; 
        }
        if($count->event_count == null){
           $count->event_count=0; 
        }
        $notification = $this->common_model->is_notification_sound_enable();
        $count->notification_sound = $notification->notification_sound;
        echo json_encode($count); 
    }
    public function change_delivery_pickup_order_view_status(){
        $this->dashboard_model->change_delivery_pickup_order_view_status();
    }
    public function change_dinein_order_view_status(){
        $this->dashboard_model->change_dinein_order_view_status();
    }
    public function ajaxEventNotification(){
        $count = $this->dashboard_model->ajaxEventNotification();
        echo json_encode($count);   
    }
    public function changeEventStatus(){
        $this->dashboard_model->changeEventStatus();
    }
    // Graph bar start
    public function fetch_data()
    {
        $var = explode("-", $this->input->post('daterange'));
        $startdate = date('Y-m-d', strtotime($var[0]));
        $enddate = date('Y-m-d', strtotime($var[1]));
        $result = $this->dashboard_model->fetch_chart_data($startdate, $enddate);
        $length = count($result);
        $output = array();
        for($i=0; $i < $length ; $i++) {
        $dateObj   = DateTime::createFromFormat('Y-m-d H:i:s', $result[$i]['day']);
        $monthName = $dateObj->format('d-M');  
            $output[] = array(
                'day'  => $monthName,   
                'total' => $result[$i]['total']
            );
        }        
        echo json_encode($output);
    }
    // Graph bar end

    // user accepted the notification
    public function notification_accepted()
    {
      $allNotifications = $this->dashboard_model->getNotifications();
      if (!empty($allNotifications)) {
        foreach ($allNotifications as $key => $value) {
          $notificationData[] = array(                   
              'notification_id'=> $value['alert_id'],
              'UserID' => $this->session->userdata('AdminUserID'),
          ); 
        }
        setcookie("accepted_notifications", json_encode($notificationData), time() + (86400 * 30), "/"); 
        setcookie("user_notifications", $this->session->userdata('AdminUserID'), time() + (86400 * 30), "/");   
        echo 'success';  
      }
      else
      {
        echo 'fail';
      }
    }
    //update table booking view status
    public function changeTableBookingStatus(){
        $this->dashboard_model->changeTableBookingStatus();
    }
    public function is_notification_sound_enable(){
        $notification = $this->common_model->is_notification_sound_enable();
        $count = new \stdClass();
        $count->notification_sound = $notification->notification_sound;
        echo json_encode($count);
    }
}