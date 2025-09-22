<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
//error_reporting(-1);
// This can be removed if you use __autoload() in config.php OR use Modular Extensions
/** @noinspection PhpIncludeInspection */
require APPPATH . 'libraries/REST_Controller.php';
class Api extends REST_Controller {
    function __construct()
    {
        // Construct the parent class
        parent::__construct();
        $this->load->model('v1/api_model');
        $this->load->library('form_validation');
    }
    //common lang fucntion
    public function getLang($language_slug)
    {
        if($language_slug){
            $languages = $this->api_model->getLanguages($language_slug);
            $this->current_lang = $languages->language_slug;
            $this->lang->load('messages_lang', $languages->language_directory);
        } else {
            $default_lang = $this->common_model->getdefaultlang();
            $this->current_lang = $default_lang->language_slug;
            $this->lang->load('messages_lang', $default_lang->language_directory);
        }
    }
    // Registration API
    public function registration_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $first_name = $decrypted_data->FirstName;
            $last_name = $decrypted_data->LastName;
            $phone_number = $decrypted_data->PhoneNumber;
            $phone_code = $decrypted_data->phone_code;
            $email = strtolower($decrypted_data->Email);
            $password = $decrypted_data->Password;
            $firebase_token = $decrypted_data->firebase_token;
            $language_slug = $decrypted_data->language_slug;
            //$referral_code_post = $decrypted_data->referral_code;
        }else{
            $this->getLang($this->post('language_slug'));
            $first_name = $this->post('FirstName');
            $last_name = $this->post('LastName');
            $phone_number = $this->post('PhoneNumber');
            $phone_code = $this->post('phone_code');
            $email = strtolower($this->post('Email'));
            $password = $this->post('Password');
            $firebase_token = $this->post('firebase_token');
            $language_slug = $this->post('language_slug');
            //$referral_code_post = $this->post('referral_code');
        }
        $language_slug = ($language_slug)?$language_slug:$this->current_lang;
        if($first_name != "" && $last_name != "" && $phone_number != "" && $password != "" && $phone_code != "")
        {
            /*$checkRecord = $this->api_model->getRecord('users', 'mobile_number', $phone_number);
            $checkemail = $this->api_model->getRecord('users', 'email', $email);*/
            $checkRecord = (!empty($email)) ? $this->api_model->getUserRecord($phone_number,$email) : $this->api_model->getUserRecord($phone_number);
            if(empty($checkRecord))
            {   
                //$referral_code = random_string('alnum', 8);
                $addUser = array(
                    'mobile_number' => trim($phone_number),
                    'phone_code' => trim($phone_code),
                    'first_name' => trim($first_name),
                    'last_name' => trim($last_name),
                    'password' => md5(SALT.$password),
                    'user_type' => 'User',
                    'status' => 1,
                    'active'=>1,
                    //'referral_code'=>$referral_code
                );
                if(!empty($email)){
                    $addUser['email'] = trim($email);
                }
                if (!empty($_FILES['image']['name']))
                {
                    $this->load->library('upload');
                    $config['upload_path'] = './uploads/profile';
                    $config['allowed_types'] = 'jpg|png|jpeg';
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
                        $addUser['image'] = "profile/".$img['file_name'];
                    }
                    else
                    {
                        $data['Error'] = $this->upload->display_errors(); 
                        $this->form_validation->set_message('upload_invalid_filetype', $this->lang->line('upload_invalid_file_type'));
                    }
                }
                $UserID = $this->api_model->addRecord('users', $addUser);
                //send otp start 
                /*$this->common_model->generateOTP($UserID);
                $user_record = $this->api_model->getRecord('users','entity_id',$UserID);
                $sms = $user_record->user_otp.$this->lang->line('your_otp');
                $mobile_numberT = ($user_record->phone_code)?$user_record->phone_code:'+1';
                $mobile_numberT = $mobile_numberT.$user_record->mobile_number;
                //$sms_data = $this->common_model->sendSmsApi($mobile_numberT,$sms);
                if($user_record->email){
                    $this->common_model->sendVerifyOtpEmail($user_record->first_name,$user_record->email,$user_record->user_otp,$language_slug); //send email
                }*/
                //send otp end 
                $login = $this->api_model->getRegisterRecord('users', $UserID);
                if($UserID) {
                    if (!empty($firebase_token)) {
                        $data = array('device_id' => $firebase_token);
                        $this->api_model->updateUser('users', $data, 'entity_id', $UserID);
                    }
                    $image = (file_exists(FCPATH.'uploads/'.$login->image) && $login->image!='') ? image_url.$login->image : '';
                    $rating = $this->api_model->getRatings($login->entity_id);
                    $review = (!empty($rating))?$rating->rating:'';
                    $login_detail = array(
                        'FirstName'=>$login->first_name,
                        'LastName'=>$login->last_name ?? '',
                        'image'=>$image,
                        'PhoneNumber'=>$login->mobile_number,
                        'phone_code'=>$login->phone_code,
                        //'referral_code'=>$login->referral_code,
                        //'user_otp'=>$login->user_otp,
                        'UserID'=>$login->entity_id,
                        //'user_earning_points'=>$login->wallet,
                        'notification'=>$login->notification,
                        'rating'=>$review,
                        'Email'=>$login->email
                    );
                    if($this->post('isEncryptionActive') == TRUE) {
                        $response = array('User' => $login_detail,'active'=>false,'status'=>1,'message' => $this->lang->line('registration_success'));
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                    } else {
                        $this->response(['User' => $login_detail,'active'=>false,'status'=>1,'message' => $this->lang->line('registration_success')], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                    }
                } else {
                    if($this->post('isEncryptionActive') == TRUE) {
                        $response = array('status' => 0, 'message' => $this->lang->line('registration_fail'));
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                    } else {
                        $this->response(['status' => 0, 'message' => $this->lang->line('registration_fail')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
                    }                    
                }
            } else {
                if($this->post('isEncryptionActive') == TRUE) {
                    $response = array('status' => 0,'message' => $this->lang->line('user_exist'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                } else {
                    $this->response(['status' => 0,'message' => $this->lang->line('user_exist')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
                }                
            }
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => 0,'message' => $this->lang->line('regi_validation'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => 0,'message' => $this->lang->line('regi_validation')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }            
        }
    }
    // Login API
    public function login_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $phone_number = $decrypted_data->PhoneNumber;
            $password = $decrypted_data->Password;
            $firebase_token = $decrypted_data->firebase_token;
            $Email = $decrypted_data->Email;
            $phone_code = $decrypted_data->phone_code;
        }else{
            $this->getLang($this->post('language_slug'));
            $phone_number = $this->post('PhoneNumber');
            $password = $this->post('Password');
            $firebase_token = $this->post('firebase_token');
            $Email = $this->post('Email');
            $phone_code = $this->post('phone_code');
        }
        if($phone_number && $phone_code && $phone_code!='undefined') {
            $login = $this->api_model->getLogin($password, NULL, $phone_number, $phone_code);            
        } elseif ($Email) {
            $login = $this->api_model->getLogin($password, $Email, NULL);
        } 
        /*if(empty($login->referral_code) && !empty($login)) {
            $referral_code = random_string('alnum', 8);
            $update = array(
                'referral_code'=>$referral_code
            );
            $this->api_model->updateUser('users',$update,'entity_id',$login->entity_id);
            if($phone_number) {
                $login = $this->api_model->getLogin($password, NULL, $phone_number, $phone_code);
            } elseif ($Email) {
                $login = $this->api_model->getLogin($password, $Email, NULL);
            }
        }*/
        if(!empty($login)){
            if($login->is_deleted == 1){
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('user_id'=>$login->entity_id, 'PhoneNumber'=>$login->mobile_number, 'phone_code'=>$login->phone_code, 'status' => 0, 'is_deleted'=>1, 'message' => $this->lang->line('delete_acc_validation'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['user_id'=>$login->entity_id, 'PhoneNumber'=>$login->mobile_number, 'phone_code'=>$login->phone_code, 'status' => 0, 'is_deleted'=>1, 'message' => $this->lang->line('delete_acc_validation')], REST_Controller::HTTP_OK);
                }
            }
            if($login->status == 1){
                if (!empty($firebase_token)) {
                    $data = array('language_slug'=>$this->current_lang,'device_id'=>$firebase_token);
                } else {
                    $data = array('language_slug'=>$this->current_lang);
                }
                // update device
                //$image = ($login->image)?image_url.$login->image:'';
                $image = (file_exists(FCPATH.'uploads/'.$login->image) && $login->image!='') ? image_url.$login->image : '';               
                $this->api_model->updateUser('users',$data,'entity_id',$login->entity_id);
                //get rating
                $rating = $this->api_model->getRatings($login->entity_id);
                $review = (!empty($rating))?$rating->rating:'';
                
                //$login->wallet = ($login->wallet)?$login->wallet:0;
                $login_detail = array(
                    'FirstName'=>$login->first_name,
                    'LastName'=>$login->last_name ?? '',
                    'image'=>$image,
                    'PhoneNumber'=>$login->mobile_number,
                    'phone_code'=>$login->phone_code,
                    //'referral_code'=>$login->referral_code,
                    //'user_otp'=>$login->user_otp,
                    'UserID'=>$login->entity_id,
                    //'user_earning_points'=>$login->wallet,
                    'notification'=>$login->notification,
                    'rating'=>$review,
                    'Email'=>$login->email
                );
                $res_message = ($login->active == 1) ? $this->lang->line('login_success') : $this->lang->line('login_api_otp_resp');
                $is_user_active = ($login->active == 1) ? true : false;
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('login' => $login_detail,'status'=>1,'active'=>$is_user_active,'message' =>$res_message);
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['login' => $login_detail,'status'=>1,'active'=>$is_user_active,'message' =>$res_message], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
            }
            if ($login->status == 0) {
                $adminEmail = $this->api_model->getSystemOptoin('Admin_Email_Address');
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status' => 2,'message' => $this->lang->line('login_deactivedis').' '.$adminEmail->OptionValue,'email'=>$adminEmail->OptionValue);
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['status' => 2,'message' => $this->lang->line('login_deactivedis').' '.$adminEmail->OptionValue,'email'=>$adminEmail->OptionValue], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
            }
        }
        else
        {
            $emailexist = $this->api_model->getRecord('users','mobile_number',$PhoneNumber);
            //if($emailexist)
            if($phone_number)
            {
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status' => 0,'message' =>$this->lang->line('app_phone_login_error'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['status' => 0,'message' =>$this->lang->line('app_phone_login_error')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
                }
                
            }
            else
            {
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status' => 0,'message' => $this->lang->line('app_email_login_error'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['status' => 0,'message' => $this->lang->line('app_email_login_error')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
                }                
            }
        }        
    }
    //verify OTP
    /*public function verifyOTP_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $phone_number = $decrypted_data->PhoneNumber;
            $password = $decrypted_data->Password;
            $active = $decrypted_data->active;
            $otp = $decrypted_data->otp;
            $social_media_id = $decrypted_data->social_media_id;
            $phone_code = $decrypted_data->phone_code;
            $forPasswordRecovery = $decrypted_data->forPasswordRecovery;
        }else{
            $this->getLang($this->post('language_slug'));
            $phone_number = $this->post('PhoneNumber');
            $password = $this->post('Password');
            $active = $this->post('active');
            $otp = $this->post('otp');
            $social_media_id = $this->post('social_media_id');
            $phone_code = $this->post('phone_code');
            $forPasswordRecovery = $this->post('forPasswordRecovery');
        }
        if(!empty($social_media_id)) {
            $login = $this->api_model->checksocial($social_media_id);
        } else if($forPasswordRecovery == 1) {
            $login = $this->api_model->getLogin(NULL, NULL, $phone_number, $phone_code);
        } else {
            $login = $this->api_model->getLogin($password, NULL, $phone_number, $phone_code);
        }
        if(!empty($login)){
            if($active == 1){
                if(!empty($otp)){
                    $whereArray = array('user_otp'=>$otp,'mobile_number'=>$phone_number, 'phone_code'=>$phone_code);
                    $verify_otp = $this->api_model->getRecordMultipleWhere('users',$whereArray);
                    if(!empty($verify_otp)){
                        //otp is verified
                        $data = array('active' => 1);
                        $this->api_model->updateUser('users',$data,'entity_id',$login->entity_id);
                        //get rating
                        $rating = $this->api_model->getRatings($login->entity_id);
                        $review = (!empty($rating))?$rating->rating:'';
                        //$login->wallet = ($login->wallet)?$login->wallet:0;
                        $login_detail = array(
                            'FirstName' => $login->first_name,
                            'LastName' => $login->last_name ?? '',
                            'image' => (file_exists(FCPATH.'uploads/'.$login->image) && $login->image!='') ? image_url.$login->image : '',
                            'PhoneNumber' => $login->mobile_number,
                            'phone_code' => $login->phone_code,
                            //'referral_code' => $login->referral_code,
                            'user_otp' => $login->user_otp,
                            'UserID' => $login->entity_id,
                            //'user_earning_points' => $login->wallet,
                            'notification' => $login->notification,
                            'rating' => $review,
                            'Email' => $login->email
                        );
                        if($this->post('isEncryptionActive') == TRUE)
                        {
                            $response = array('login' => $login_detail,'active'=>true,'status'=>1,'message' => $this->lang->line('success'));
                            $encrypted_data = $this->common_model->encrypt_data($response);
                            $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                        }
                        else
                        {
                            $this->response(['login' => $login_detail,'active'=>true,'status'=>1,'message' => $this->lang->line('success')], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                        }
                    } else {
                        //wrong otp entered
                        if($this->post('isEncryptionActive') == TRUE) {
                            $response = array('status' => 0, 'active' => false, 'message' => $this->lang->line('wrong_otp'));
                            $encrypted_data = $this->common_model->encrypt_data($response);
                            $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                        } else {
                            $this->response(['status' => 0, 'active' => false, 'message' => $this->lang->line('wrong_otp')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
                        }
                    }
                } else {
                    //otp not entered
                    if($this->post('isEncryptionActive') == TRUE) {
                        $response = array('status' => 0, 'active' => false, 'message' => $this->lang->line('otp_empty'));
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                    } else {
                        $this->response(['status' => 0, 'active' => false, 'message' => $this->lang->line('otp_empty')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
                    }
                }
                
            }
            else
            {
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status' => 0,'active' => false,'message' => $this->lang->line('login_deactive'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['status' => 0,'active' => false,'message' => $this->lang->line('login_deactive')], REST_Controller::HTTP_OK);
                }                
            }
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => 0,'message' => $this->lang->line('not_found'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => 0,'message' => $this->lang->line('not_found')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }            
        }
    }*/
    //get homepage
    public function getHome_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $language_slug = $decrypted_data->language_slug;
            $isEvent = $decrypted_data->isEvent;
            $latitude = $decrypted_data->latitude;
            $longitude = $decrypted_data->longitude;
            $distance = $decrypted_data->distance;
            $itemSearch = $decrypted_data->itemSearch;
            $count = $decrypted_data->count;
            $page_no = $decrypted_data->page_no;
            $food = $decrypted_data->food;
            $rating = $decrypted_data->rating;
            $sortBy = $decrypted_data->sortBy;
            $category_id = $decrypted_data->category_id;
            $user_id = $decrypted_data->user_id;
            $user_timezone = $decrypted_data->user_timezone;
            $order_mode = $decrypted_data->orderMode;
        }
        else
        {
            $this->getLang($this->post('language_slug'));
            $language_slug = $this->post('language_slug');
            $isEvent = $this->post('isEvent');
            $latitude = $this->post('latitude');
            $longitude = $this->post('longitude');
            $distance = $this->post('distance');
            $itemSearch = $this->post('itemSearch');
            $count = $this->post('count');
            $page_no = $this->post('page_no');
            $food = $this->post('food');
            $rating = $this->post('rating');
            $sortBy = $this->post('sortBy');
            $category_id = $this->post('category_id');
            $user_id = $this->post('user_id');
            $user_timezone = $this->post('user_timezone');
            $order_mode = $this->post('orderMode');
        }
        $language_slug = ($language_slug) ? $language_slug : $this->current_lang;
        //wallet money changes
        /*if($user_id){
            $checktoken = $this->api_model->getRecordMultipleWhere('users', array('entity_id'=>$user_id));
            if($checktoken) {
                $current_wallet = $checktoken->wallet;
            } else {
                $current_wallet = '';
            }
        } else {
            $current_wallet = '';
        }*/
        $currency = $this->api_model->getSystemOptoin('currency');
        $currency_id = $currency->OptionValue;
        $currency_symbol = $this->api_model->getCurrencySymbol($currency_id);
        $min_order_amount = $this->api_model->getSystemOptoin('min_order_amount');
        $min_order_amount = $min_order_amount->OptionValue;        
        $enable_reviewarr = $this->api_model->getSystemOptoin('enable_review');
        $enable_review = $enable_reviewarr->OptionValue;
        $range = $this->api_model->getRange();
        if($isEvent == 1)
        {
            $latitude = ($latitude) ? $latitude : '';
            $longitude = ($longitude) ? $longitude : '';
            $distance = ($distance) ? $distance : $range[1]->OptionValue;
            $searchItem = ($itemSearch) ? $itemSearch : '';
            $restaurant = $this->api_model->getEventRestaurant($latitude,$longitude,$searchItem,$distance,$language_slug,$count,$page_no,$user_timezone);
            $slider = $this->api_model->getbanner();
            if(!empty($restaurant))
            {
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('date'=>date("Y-m-d g:i A"),
                        'restaurant'=>$restaurant['data'],
                        'total_restaurant'=>$restaurant['count'],
                        'slider'=>$slider,
                        'enable_review'=>$enable_review,
                        'status' => 1,
                        'message' => $this->lang->line('record_found'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response([
                        'date'=>date("Y-m-d g:i A"),
                        'restaurant'=>$restaurant['data'],
                        'total_restaurant'=>$restaurant['count'],
                        'slider'=>$slider,
                        'enable_review'=>$enable_review,
                        'status' => 1,
                        'message' => $this->lang->line('record_found')], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code 
                }
            }
            else
            {
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status' => 1,'message' => $this->lang->line('not_found'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['status' => 1,'message' => $this->lang->line('not_found')], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }                
            }  
        }
        else
        { // for home page
            if($latitude !="" && $longitude != "")
            {
                $distance = ($distance) ? $distance : $range[1]->OptionValue;
                $searchItem = ($itemSearch) ? $itemSearch : '';
                $sortBy = ($sortBy) ? $sortBy : 0;
                $category_id = ($category_id) ? $category_id : 0;
                $restaurant = $this->api_model->getHomeRestaurant($latitude,$longitude,$searchItem,$food,$rating,$distance,$language_slug,$count,$page_no,$sortBy,$category_id,$user_timezone,$order_mode);
                $slider = $this->api_model->getbanner();
                $category = $this->api_model->getcategory($language_slug);
                $StoreUrl = $this->api_model->getStoreUrl();
                $active_langs = $this->api_model->getActiveLanguages();
                $payment_details = array(
                    'use_sandbox'=>use_sandbox,
                    'SANDBOX_PAYPAL_URL_V1'=>SANDBOX_PAYPAL_URL_V1,
                    'SANDBOX_PAYPAL_URL_V2'=>SANDBOX_PAYPAL_URL_V2,
                    'SANDBOX_CLIENT_ID'=>SANDBOX_CLIENT_ID,
                    'SANDBOX_SECRET'=>SANDBOX_SECRET,
                    'LIVE_PAYPAL_URL_V1'=>LIVE_PAYPAL_URL_V1,
                    'LIVE_PAYPAL_URL_V2'=>LIVE_PAYPAL_URL_V2,
                    'LIVE_CLIENT_ID'=>LIVE_CLIENT_ID,
                    'LIVE_SECRET'=>LIVE_SECRET
                );
                $social_details = array(
                    'facebook' => facebook,
                    'twitter' => twitter,
                    'linkedin' => linkedin
                );
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array(
                        'date'=>date("Y-m-d g:i A"),
                        //'wallet_money'=>$current_wallet,
                        'currency'=>$currency_symbol->currency_symbol,
                        'restaurant'=>$restaurant['data'],
                        'slider'=>$slider,
                        'category'=>$category,
                        'minFilterDistance'=>$range[0]->OptionValue,
                        'maxFilterDistance'=>$range[1]->OptionValue,
                        'google_map_api_key'=>google_key,
                        'app_store_url'=>$StoreUrl[0]->OptionValue,
                        'play_store_url'=>$StoreUrl[1]->OptionValue,
                        'payment_details'=>$payment_details,
                        'social_details'=>$social_details,
                        'lanugages'=>$active_langs,
                        'minimum_order_amount'=>$min_order_amount,
                        'total_restaurant'=>$restaurant['count'],
                        'enable_review'=>$enable_review,
                        'status' => 1,
                        'message' => $this->lang->line('record_found'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response([
                        'date'=>date("Y-m-d g:i A"),
                        //'wallet_money'=>$current_wallet,
                        'currency'=>$currency_symbol->currency_symbol,
                        'restaurant'=>$restaurant['data'],
                        'slider'=>$slider,
                        'category'=>$category,
                        'minFilterDistance'=>$range[0]->OptionValue,
                        'maxFilterDistance'=>$range[1]->OptionValue,
                        'google_map_api_key'=>google_key,
                        'app_store_url'=>$StoreUrl[0]->OptionValue,
                        'play_store_url'=>$StoreUrl[1]->OptionValue,
                        'payment_details'=>$payment_details,
                        'social_details'=>$social_details,
                        'lanugages'=>$active_langs,
                        'minimum_order_amount'=>$min_order_amount,
                        'total_restaurant'=>$restaurant['count'],
                        'enable_review'=>$enable_review,
                        'status' => 1,
                        'message' => $this->lang->line('record_found')], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }                
            }
            else
            {
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status' => 0, 'message' => $this->lang->line('not_found'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['status' => 0, 'message' => $this->lang->line('not_found')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
                }                
            }
        }
    }
    //add review
    public function add_OrderReview_post(){
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE)
        {
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $rating = $decrypted_data->rating;
            $review = $decrypted_data->review;
            $restaurant_id = $decrypted_data->restaurant_id;
            $user_id = $decrypted_data->user_id;
            $driver_id = $decrypted_data->driver_id;
            $order_id = $decrypted_data->order_id;            
            $driver_rating = $decrypted_data->driver_rating;
            $driver_review = $decrypted_data->driver_review;
        } 
        else
        {
            $this->getLang($this->post('language_slug'));
            $rating = trim($this->post('rating'));
            $review = trim($this->post('review'));
            $restaurant_id = trim($this->post('restaurant_id'));
            $user_id = trim($this->post('user_id'));
            $driver_id = trim($this->post('driver_id'));
            $order_id = trim($this->post('order_id'));
            $driver_rating = trim($this->post('driver_rating'));
            $driver_review = trim($this->post('driver_review'));
        }
        
        $restaurant = $this->api_model->getRestaurantreviewId($restaurant_id);
        if(!empty($restaurant))
        {
            $resto_content_id = $this->api_model->getResContentId($restaurant_id);
            if(($rating != '' && $review != '') || ($driver_rating != '' && $driver_review != ''))
            {
                if($rating != '' && $review != '')
                {
                    $add_data = array(
                        'rating'=>trim($rating),
                        'review'=>utf8_encode($review),
                        'restaurant_id'=>$restaurant_id,
                        'user_id'=>$user_id,
                        'order_id' => ($order_id) ? $order_id : '',
                        'order_user_id'=>'0',                                            
                        'status'=>1,
                        'created_by' => $user_id,
                        'created_date'=>date('Y-m-d H:i:s'),
                        'restaurant_content_id'=>$resto_content_id
                    );
                    $this->api_model->addRecord('review', $add_data);
                }
                if($driver_rating != '' && $driver_review != '')
                {
                    $add_data = array(
                        'rating'=>trim($driver_rating),
                        'review'=>utf8_encode($driver_review),
                        'restaurant_id'=>$restaurant_id,
                        'user_id'=>$user_id,
                        'order_id' => ($order_id) ? $order_id : '',
                        'order_user_id'=>($driver_id)?$driver_id:'',                    
                        'status'=>1,
                        'created_date'=>date('Y-m-d H:i:s'),
                        'restaurant_content_id'=>$resto_content_id
                    );
                    $this->api_model->addRecord('review', $add_data);
                }
                
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array(
                        'status'=>1,'message' => $this->lang->line('success_add')
                    );
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['status'=>1,'message' => $this->lang->line('success_add')], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
            }
            else
            {
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array(
                        'status' => 0,
                        'message' =>  $this->lang->line('validation')
                    );
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response([
                        'status' => 0,
                        'message' =>  $this->lang->line('validation')
                    ], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
                }
            }
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array(
                    'status' => 0,
                    'message' => $this->lang->line('not_found')
                );
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response([
                    'status' => 0,
                    'message' => $this->lang->line('not_found')
                ], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code    
            }  
        }
    }
    public function addReview_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE)
        {
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $rating = $decrypted_data->rating;
            $review = $decrypted_data->review;
            $restaurant_id = $decrypted_data->restaurant_id;
            $user_id = $decrypted_data->user_id;            
        }
        else
        {
            $this->getLang($this->post('language_slug'));
            $rating = $this->post('rating');
            $review = $this->post('review');
            $restaurant_id = $this->post('restaurant_id');
            $user_id = $this->post('user_id');            
        }
        if($rating != '' && $review != '')
        {
            $resto_content_id = $this->api_model->getResContentId($restaurant_id);
            $add_data = array(
                'rating' => trim($rating),
                'review' => utf8_encode($review),
                'restaurant_id' => $restaurant_id,
                'user_id' => $user_id,                
                'status' => 1,
                'created_by' => $user_id,
                'created_date' => date('Y-m-d H:i:s'),
                'restaurant_content_id'=>$resto_content_id
            );
            $this->api_model->addRecord('review', $add_data);
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status'=>1,'message' => $this->lang->line('success_add'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status'=>1,'message' => $this->lang->line('success_add')], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }            
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => 0,'message' =>  $this->lang->line('validation'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => 0,'message' =>  $this->lang->line('validation')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }            
        }
    }    
    public function editProfile_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $user_id = $decrypted_data->user_id;
            $first_name = $decrypted_data->first_name;
            $last_name = $decrypted_data->last_name;
            $notification = $decrypted_data->notification;
            $email = $decrypted_data->Email;
        }else{
            $this->getLang($this->post('language_slug'));
            $user_id = $this->post('user_id');
            $first_name = $this->post('first_name');
            $last_name = $this->post('last_name');
            $notification = $this->post('notification');
            $email = $this->post('Email');
        }
        $tokenusr = $this->api_model->checkToken($user_id);
        if($tokenusr){
            $add_data = array(
                'first_name' => $first_name,
                'last_name' => $last_name,
                'notification' => $notification,
            );
            if(!empty($email)){
                //$checkemail = $this->api_model->getRecord('users', 'email', $email);
                $checkemail = $this->api_model->checkEmailExist($email,$user_id);
                if(empty($checkemail)){
                    $add_data['email'] = strtolower(trim($email));
                }else{
                    if($this->post('isEncryptionActive') == TRUE){
                        $response = array('status' => 0,'message' => $this->lang->line('email_exist'));
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
                    }else{
                        $this->response(['status' => 0,'message' => $this->lang->line('email_exist')], REST_Controller::HTTP_OK);
                    }
                }
            } else {
                $add_data['email'] = NULL;
            }
            if (!empty($_FILES['image']['name']))
            {
                $this->load->library('upload');
                $config['upload_path'] = './uploads/profile';
                $config['allowed_types'] = 'jpg|png|jpeg';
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
                    
                    $add_data['image'] = "profile/".$img['file_name'];
                    //delete old image
                    if($tokenusr->image){
                        @unlink(FCPATH.'uploads/'.$tokenusr->image);
                    }
                }
                else
                {
                    $data['Error'] = $this->upload->display_errors(); 
                    $this->form_validation->set_message('upload_invalid_filetype', $this->lang->line('upload_invalid_file_type'));
                }
            }
            $this->api_model->updateUser('users', $add_data, 'entity_id', $user_id);
            $token = $this->api_model->checkToken($user_id);
            //$token->wallet = ($token->wallet)?$token->wallet:0;
            $login_detail = array(
                'FirstName' => $token->first_name,
                'LastName' => $token->last_name ?? '',
                'image' => (file_exists(FCPATH.'uploads/'.$token->image) && $token->image!='') ? image_url.$token->image : '',
                'Email' => $token->email,
                'PhoneNumber' => $token->mobile_number,
                'phone_code' => $token->phone_code,
                //'referral_code'=>$token->referral_code,
                'UserID' => $token->entity_id,
                //'user_earning_points'=>$token->wallet,
                'notification' => $token->notification
            );
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('profile' => $login_detail, 'status' => 1,'message' => $this->lang->line('success_update'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['profile' => $login_detail, 'status' => 1,'message' => $this->lang->line('success_update')], REST_Controller::HTTP_OK); // OK (200)
            }
            
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => -1,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => -1,'message' => ''], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }            
        }
    }
    //package avalability
    public function checkBookingAvailability_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $booking_date = $decrypted_data->booking_date;
            $people = $decrypted_data->people;
            $restaurant_id = $decrypted_data->restaurant_id;
            $user_timezone = $decrypted_data->user_timezone;
        }else{
            $this->getLang($this->post('language_slug'));
            $booking_date = $this->post('booking_date');
            $people = $this->post('people');
            $restaurant_id = $this->post('restaurant_id');
            $user_timezone = $this->post('user_timezone');
        }
        if($booking_date != '' && $people != ''){
            $time = date('Y-m-d H:i:s',strtotime($booking_date));
            $date = date('Y-m-d H:i:s');
            $date = $this->common_model->getZonebaseCurrentTime($date,$user_timezone);
            if(date('Y-m-d', strtotime($booking_date)) == date('Y-m-d') && date($time) < date($date))
            {
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status'=>0,'message' => $this->lang->line('greater_than_current_time'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['status'=>0,'message' => $this->lang->line('greater_than_current_time')], REST_Controller::HTTP_OK); // OK      
                }                
            }
            else
            {
                $check = $this->api_model->getBookingAvailability($booking_date, $people, $restaurant_id,$user_timezone);
                date_default_timezone_set(default_timezone);//set default time zone
                if($check)
                {
                    if($check == 'booking_available'){
                        $status = 1;
                        $msg = $this->lang->line($check);
                    } else if($check == 'booking_not_available_time') {
                        $status = 0;
                        //$msg = sprintf($this->lang->line($check), $booking_date);
                        $msg = $this->lang->line($check);
                    } else if($check == 'restaurant_closed') {
                        $status = 0;
                        $msg = $this->lang->line($check);
                        //$msg = sprintf($this->lang->line($check), $booking_date);
                    } else if($check['msg'] == 'booking_not_available_capacity') {
                        $status = 0;
                        if($check['remaining_capacity']){
                            $msg = sprintf($this->lang->line($check['err_msg']), $check['remaining_capacity']);
                        } else {
                            $msg = $this->lang->line($check['err_msg']);
                        }
                    } else if($check['msg'] == 'min_capacity_validation') {
                        $status = 0;
                        $msg = sprintf($this->lang->line($check['err_msg']), $check['minimum_capacity']);
                    }
                    if($this->post('isEncryptionActive') == TRUE)
                    {
                        $response = array('status'=>$status,'message' => $msg);
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                    }
                    else
                    {
                        $this->response(['status'=>$status,'message' => $msg], REST_Controller::HTTP_OK); // OK  
                    }                    
                }
                else
                {
                    if($this->post('isEncryptionActive') == TRUE)
                    {
                        $response = array('status'=>0,'message' => $this->lang->line('booking_not_available'));
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                    }
                    else
                    {
                        $this->response(['status'=>0,'message' => $this->lang->line('booking_not_available')], REST_Controller::HTTP_OK); // OK  
                    }                    
                }  
            }
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => 0, 'message' => $this->lang->line('not_found'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => 0, 'message' => $this->lang->line('not_found')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }            
        }
    }
    //book event
    public function bookEvent_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $user_id = $decrypted_data->user_id;
            $booking_date = $decrypted_data->booking_date;
            $name = $decrypted_data->name;
            $people = $decrypted_data->people;
            $restaurant_id = $decrypted_data->restaurant_id;
            $package_id = $decrypted_data->package_id;
            $user_timezone = $decrypted_data->user_timezone;
            $additional_request = $decrypted_data->additional_request;
        }else{
            $this->getLang($this->post('language_slug'));
            $user_id = $this->post('user_id');
            $booking_date = $this->post('booking_date');
            $name = $this->post('name');
            $people = $this->post('people');
            $restaurant_id = $this->post('restaurant_id');
            $package_id = $this->post('package_id');
            $user_timezone = $this->post('user_timezone');
            $additional_request = $this->post('additional_request');
        }
        $tokenres = $this->api_model->checkToken($user_id);    
        if($tokenres){
                if($booking_date != '' && $people != '')
                {
                    $current_date_time = date('Y-m-d H:i:s');
                    $booking_date = $this->common_model->setZonebaseDateTime($booking_date,$user_timezone);
                    $resto_content_id = $this->api_model->getResContentId($restaurant_id);
                    $pkg_content_id = $this->api_model->getContentId($package_id,'restaurant_package');
                    $add_data = array(                   
                        'name' => $name,
                        'no_of_people' => $people,
                        'booking_date' => date('Y-m-d H:i:s',strtotime($booking_date)),
                        'restaurant_id' => $resto_content_id,
                        'user_id' => $user_id,
                        'package_id' => ($pkg_content_id->content_id)?$pkg_content_id->content_id:NULL,
                        'status' => 1,
                        'created_by' => $user_id,
                        'event_status' => 'pending',
                        'additional_request' => ($additional_request)?$additional_request:NULL,
                        'created_date'=>$current_date_time
                    ); 
                    $event_id = $this->api_model->addRecord('event',$add_data); 
                    $users = array(
                        'first_name' => $tokenres->first_name,
                        'last_name' => ($tokenres->last_name) ? $tokenres->last_name : ''
                    );
                    $taxdetail = $this->api_model->getRestaurantTax('restaurant', $restaurant_id, $flag="order");
                    $package = $this->api_model->getRecord('restaurant_package', 'entity_id', $package_id);
                    $package_detail = '';
                    if(!empty($package)){
                        $package_detail = array(
                            'package_price' => $package->price,
                            'package_name' => $package->name,
                            'package_detail' => $package->detail
                        );
                    }
                    $serialize_array = array(
                        'restaurant_detail' => (!empty($taxdetail)) ? serialize($taxdetail) : '',
                        'user_detail' => (!empty($users)) ? serialize($users) : '',
                        'package_detail' => (!empty($package_detail)) ? serialize($package_detail) : '',
                        'event_id' => $event_id
                    );
                    $this->api_model->addRecord('event_detail', $serialize_array); 
                    if($this->post('isEncryptionActive') == TRUE)
                    {
                        $response = array('status' => 1, 'message' => $this->lang->line('success_add'));
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                    }
                    else
                    {
                        $this->response(['status' => 1, 'message' => $this->lang->line('success_add')], REST_Controller::HTTP_OK); // OK  
                    }
                }
                else
                {
                    if($this->post('isEncryptionActive') == TRUE)
                    {
                        $response = array('status' => 0, 'message' => $this->lang->line('not_found'));
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                    }
                    else
                    {
                        $this->response(['status' => 0, 'message' => $this->lang->line('not_found')], REST_Controller::HTTP_OK); // OK  
                    }
                }
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => -1,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => -1,'message' => ''], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code   
            }            
        }    
    }
    //get booking
    public function getBooking_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $language_slug = $decrypted_data->language_slug;
            $user_id = $decrypted_data->user_id;
            $user_timezone = $decrypted_data->user_timezone;
        }else{
            $this->getLang($this->post('language_slug'));
            $language_slug = $this->post('language_slug');
            $user_id = $this->post('user_id');
            $user_timezone = $this->post('user_timezone');
        }
        $tokenres = $this->api_model->checkToken($user_id);
        $language_slug = ($language_slug)?$language_slug:$this->current_lang;
        if($tokenres){
            $data['table_booking'] = $this->api_model->getTableBooking($user_id,$language_slug,$user_timezone);
            $data['event_booking'] = $this->api_model->getBooking($user_id,$user_timezone);

            $result['upcoming'] = array_merge($data['event_booking']['upcoming'], $data['table_booking']['upcoming']);
            $result['past'] = array_merge($data['event_booking']['past'], $data['table_booking']['past']);

            usort($result['upcoming'], function($a, $b) {
                if (date('Y-m-d',strtotime($a['booking_date'])) == date('Y-m-d',strtotime($b['booking_date']))) return 0;
                return (date('Y-m-d',strtotime($a['booking_date'])) < date('Y-m-d',strtotime($b['booking_date'])))?-1:1;
            });
            usort($result['past'], function($c, $d) {
                if (date('Y-m-d',strtotime($c['booking_date'])) == date('Y-m-d',strtotime($d['booking_date']))) return 0;
                return (date('Y-m-d',strtotime($c['booking_date'])) < date('Y-m-d',strtotime($d['booking_date'])))?-1:1;
            });

            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('upcoming_booking' => $result['upcoming'], 'past_booking' => $result['past'], 'status' => 1, 'message' => $this->lang->line('record_found'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['upcoming_booking' => $result['upcoming'], 'past_booking' => $result['past'], 'status' => 1, 'message' => $this->lang->line('record_found')], REST_Controller::HTTP_OK); // OK
            }
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => -1,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => -1,'message' => ''], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }            
        }
    }
    //delete address
    public function deleteAddress_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $user_id = $decrypted_data->user_id;
            $address_id = $decrypted_data->address_id;
        }else{
            $this->getLang($this->post('language_slug'));
            $user_id = $this->post('user_id');
            $address_id = $this->post('address_id');
        }
        $tokenres = $this->api_model->checkToken($user_id);
        if($tokenres)
        {
            $this->api_model->deleteRecord('user_address', 'entity_id', $address_id);
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => 1, 'message' => $this->lang->line('record_deleted'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => 1, 'message' => $this->lang->line('record_deleted')], REST_Controller::HTTP_OK); // OK
            }            
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => -1,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => -1,'message' => ''], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }            
        }
    }
    //get recipe
    public function getRecipe_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $item_search = $decrypted_data->itemSearch;
            $food = $decrypted_data->food;
            $timing = $decrypted_data->timing;
            $latitude = $decrypted_data->latitude;
            $longitude = $decrypted_data->longitude;
            $count = $decrypted_data->count;
            $page_no = $decrypted_data->page_no;
        }else{
            $this->getLang($this->post('language_slug'));
            $item_search = $this->post('itemSearch');
            $food = $this->post('food');
            $timing = $this->post('timing');
            $latitude = $this->post('latitude');
            $longitude = $this->post('longitude');
            $count = $this->post('count');
            $page_no = $this->post('page_no');
        }
        $searchItem = ($item_search) ? $item_search : '';
        if($latitude != '' && $longitude != ''){
            $restaurant = $this->api_model->getHomeRestaurant($latitude, $longitude, $searchItem, $food, '', '', $this->current_lang, $count, $page_no);
            $restaurant_array = array();
            if(!empty($restaurant)){
                $restaurant_array = array_column($restaurant, 'restuarant_id');
            }
            $popular_item = $this->api_model->getRecipe($searchItem, $food, $timing, $this->current_lang, $restaurant_array);

            if($popular_item)
            {
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('items' => $popular_item, 'status' => 1, 'message' => $this->lang->line('record_found'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['items' => $popular_item, 'status' => 1, 'message' => $this->lang->line('record_found')], REST_Controller::HTTP_OK); // OK
                }
                
            }
            else
            {
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status' => 0, 'message' => $this->lang->line('not_found'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['status' => 0, 'message' => $this->lang->line('not_found')], REST_Controller::HTTP_OK); // OK
                }
            }
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => 0, 'message' => $this->lang->line('not_found'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => 0, 'message' => $this->lang->line('not_found')], REST_Controller::HTTP_OK); // OK
            }            
        }
    }
    //delete booking
    public function deleteBooking_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $user_id = $decrypted_data->user_id;
            $event_id = $decrypted_data->event_id;
        }else{
            $this->getLang($this->post('language_slug'));
            $user_id = $this->post('user_id');
            $event_id = $this->post('event_id');
        }
        $tokenres = $this->api_model->checkToken($user_id);
        if($tokenres){
            $this->api_model->deleteRecord('event', 'entity_id', $event_id);
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => 1, 'message' => $this->lang->line('record_deleted'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => 1, 'message' => $this->lang->line('record_deleted')], REST_Controller::HTTP_OK); // OK
            }            
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => -1,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => -1,'message' => ''], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }            
        }
    }
    //add address
    public function addAddress_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $user_id = $decrypted_data->user_id;
            $address_id = $decrypted_data->address_id;
            $address = $decrypted_data->address;
            $landmark = $decrypted_data->landmark;
            $latitude = $decrypted_data->latitude;
            $longitude = $decrypted_data->longitude;
            $zipcode = $decrypted_data->zipcode;
            $city = $decrypted_data->city;
            $state = $decrypted_data->state;
            $country = $decrypted_data->country;
            $is_main = ($decrypted_data->is_main)?$decrypted_data->is_main:0;
        }else{
            $this->getLang($this->post('language_slug'));
            $user_id = $this->post('user_id');
            $address_id = $this->post('address_id');
            $address = $this->post('address');
            $landmark = $this->post('landmark');
            $latitude = $this->post('latitude');
            $longitude = $this->post('longitude');
            $zipcode = $this->post('zipcode');
            $city = $this->post('city');
            $state = $this->post('state');
            $country = $this->post('country');
            $is_main = ($this->post('is_main'))?intval($this->post('is_main')):0;
        }
        $tokenres = $this->api_model->checkToken($user_id);
        if($tokenres)
        {
            //New code add as per requirement :: Start                
            if($is_main>0)
            {
                $is_maindata = array('is_main'=>0);
                $this->api_model->updateUser('user_address',$is_maindata,'user_entity_id',$user_id); 
            }
            //New code add as per requirement :: End
            $add_data = array(
                'address' => $address,
                'landmark' => $landmark,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'zipcode' => $zipcode,
                'city' => $city,
                'state'=>$state,
                'country'=>$country,
                'user_entity_id' => $user_id,
                'is_main' => $is_main
            );
            if($address_id){
                $this->api_model->updateUser('user_address', $add_data, 'entity_id', $address_id);
            }else{
                $address_id = $this->api_model->addRecord('user_address', $add_data);
            }
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('address_id' => $address_id, 'status' => 1, 'message' => $this->lang->line('record_found'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['address_id' => $address_id, 'status' => 1, 'message' => $this->lang->line('record_found')], REST_Controller::HTTP_OK); // OK
            }            
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => -1,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => -1,'message' => ''], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }            
        }
    }
    //get address
    public function getAddress_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $user_id = $decrypted_data->user_id;
            $showonly_main = $decrypted_data->showonly_main;
        }else{
            $this->getLang($this->post('language_slug'));
            $user_id = $this->post('user_id');
            $showonly_main = $this->post('showonly_main');
        }
        $tokenres = $this->api_model->checkToken($user_id);
        if($tokenres){
            $address = $this->api_model->getAddress('user_address', 'user_entity_id', $user_id,$showonly_main);
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('address' => $address, 'status' => 1, 'message' => $this->lang->line('success_add'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['address' => $address, 'status' => 1, 'message' => $this->lang->line('success_add')], REST_Controller::HTTP_OK); // OK
            }            
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => -1,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => -1,'message' => ''], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }           
        }
    }
    //change address
    public function changePassword_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $user_id = $decrypted_data->user_id;
            $old_password = $decrypted_data->old_password;
            $password = $decrypted_data->password;
            $confirm_password = $decrypted_data->confirm_password;
            $forPasswordRecovery = $decrypted_data->forPasswordRecovery;
        }
        else
        {
            $this->getLang($this->post('language_slug'));
            $user_id = $this->post('user_id');
            $old_password = $this->post('old_password');
            $password = $this->post('password');
            $confirm_password = $this->post('confirm_password');
            $forPasswordRecovery = $this->post('forPasswordRecovery');
        }
        $tokenres = $this->api_model->checkToken($user_id);
        if($tokenres){
            if($forPasswordRecovery == 1 || md5(SALT.$old_password) == $tokenres->password){
                if($confirm_password == $password){
                    $this->db->set('password',md5(SALT.$password));
                    $this->db->where('entity_id',$user_id);
                    $this->db->update('users');
                    if($this->post('isEncryptionActive') == TRUE)
                    {
                        $response = array('status' => 1, 'message' => $this->lang->line('success_password_change'));
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                    }
                    else
                    {
                        $this->response(['status' => 1, 'message' => $this->lang->line('success_password_change')], REST_Controller::HTTP_OK); // OK
                    }                    
                }
                else
                {
                    if($this->post('isEncryptionActive') == TRUE)
                    {
                        $response = array('status' => 0, 'message' => $this->lang->line('confirm_password'));
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                    }
                    else
                    {
                        $this->response(['status' => 0, 'message' => $this->lang->line('confirm_password')], REST_Controller::HTTP_OK); // OK
                    }                    
                }
            }
            else
            {
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status' => 0, 'message' => $this->lang->line('old_password'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['status' => 0, 'message' => $this->lang->line('old_password')], REST_Controller::HTTP_OK); // OK
                }
            }
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => -1,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => -1,'message' => ''], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }            
        }
    }
    //add order
    public function addOrder_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE)
        {
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $user_id = $decrypted_data->user_id;
            $transaction_id = $decrypted_data->transaction_id;
            $restaurant_id = $decrypted_data->restaurant_id;
            $address_id = $decrypted_data->address_id;
            $coupon_name = $decrypted_data->coupon_name;
            $coupon_id = $decrypted_data->coupon_id;
            $coupon_type = $decrypted_data->coupon_type;
            $coupon_amount = $decrypted_data->coupon_amount;
            $coupon_discount = $decrypted_data->coupon_discount;
            $subtotal = $decrypted_data->subtotal;
            $total_post = $decrypted_data->total;
            $delivery_charge = $decrypted_data->delivery_charge;
            $extra_comment = $decrypted_data->extra_comment;
            $delivery_instructions = $decrypted_data->delivery_instructions;
            $order_delivery = $decrypted_data->order_delivery;
            $order_date = $decrypted_data->order_date;
            $items = $decrypted_data->items;
            // $used_earning = $decrypted_data->debited_amount;
            // $is_wallet_applied = $decrypted_data->is_wallet_applied;
            // $wallet_balance = $decrypted_data->wallet_balance;
            $payment_option = $decrypted_data->payment_option;
            $table_id = $decrypted_data->table_id;
            $is_parcel_order = $decrypted_data->is_parcel_order;
            $order_id = $decrypted_data->order_id;
            $payment_option_post = $decrypted_data->payment_option;
            //$driver_tip = $decrypted_data->driver_tip;
            $user_timezone = $decrypted_data->user_timezone;
            $order_timestamp = $decrypted_data->order_timestamp;
            //requests for guest checkout
            $isLoggedIn = $decrypted_data->isLoggedIn;
            $first_name = $decrypted_data->first_name;
            $last_name = $decrypted_data->last_name;
            $phone_code = $decrypted_data->phone_code;
            $phone_number = $decrypted_data->phone_number;
            $email = $decrypted_data->email;
            $address_input = $decrypted_data->address_input;
            $landmark = $decrypted_data->landmark;
            $latitude = $decrypted_data->latitude;
            $longitude = $decrypted_data->longitude;
            $zipcode = $decrypted_data->zipcode;
            $city = $decrypted_data->city;
            $state = $decrypted_data->state;
            $country = $decrypted_data->country;
            $language_slug = $decrypted_data->language_slug;
        }
        else
        {
            $this->getLang($this->post('language_slug'));
            $user_id = $this->post('user_id');
            $transaction_id = $this->post('transaction_id');
            $restaurant_id = $this->post('restaurant_id');
            $address_id = $this->post('address_id');
            $coupon_name = $this->post('coupon_name');
            $coupon_id = $this->post('coupon_id');
            $coupon_type = $this->post('coupon_type');
            $coupon_amount = $this->post('coupon_amount');
            $coupon_discount = $this->post('coupon_discount');
            $subtotal = $this->post('subtotal');
            $total_post = $this->post('total');
            $delivery_charge = $this->post('delivery_charge');
            $extra_comment = $this->post('extra_comment');
            $delivery_instructions = $this->post('delivery_instructions');
            $order_delivery = $this->post('order_delivery');
            $order_date = $this->post('order_date');
            $items = $this->post('items');
            // $used_earning = $this->post('debited_amount');
            // $is_wallet_applied = $this->post('is_wallet_applied');
            // $wallet_balance = $this->post('wallet_balance');
            $payment_option = $this->post('payment_option');
            $table_id = $this->post('table_id');
            $is_parcel_order = $this->post('is_parcel_order');
            $order_id = $this->post('order_id');
            $payment_option_post = $this->post('payment_option');
            //$driver_tip = $this->post('driver_tip');
            $user_timezone = $this->post('user_timezone');
            $order_timestamp = $this->post('order_timestamp');
            //requests for guest checkout
            $isLoggedIn = $this->post('isLoggedIn');
            $first_name = $this->post('first_name');
            $last_name = $this->post('last_name');
            $phone_code = $this->post('phone_code');
            $phone_number = $this->post('phone_number');
            $email = $this->post('email');
            $address_input = $this->post('address_input');
            $landmark = $this->post('landmark');
            $latitude = $this->post('latitude');
            $longitude = $this->post('longitude');
            $zipcode = $this->post('zipcode');
            $city = $this->post('city');
            $state = $this->post('state');
            $country = $this->post('country');
            $language_slug = $this->post('language_slug');
        }
        $language_slug = ($language_slug)?$language_slug:$this->current_lang;
        if($isLoggedIn == 1) {
            $tokenres = $this->api_model->checkToken($user_id);
        } else {
            $tokenres = true;
            //validations on guest login
            if($first_name != "" && $phone_number != "" && $phone_code != "")
            {
                $tokenres = true;
                if($order_delivery == 'Delivery'){
                    if($address_input != "" && $latitude != "" && $longitude != "") {
                        $tokenres = true;
                    } else {
                        $tokenres = false;
                        if($this->post('isEncryptionActive') == TRUE)
                        {
                            $response = array('status' => 0,'message' => $this->lang->line('validation'));
                            $encrypted_data = $this->common_model->encrypt_data($response);
                            $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                        }
                        else
                        {
                            $this->response(['status' => 0,'message' => $this->lang->line('validation')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
                        }
                    }
                }
            } else {
                $tokenres = false;
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status' => 0,'message' => $this->lang->line('validation'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['status' => 0,'message' => $this->lang->line('validation')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
                }
            }
        }
        $coupon_amount = (empty($coupon_amount))?NULL:$coupon_amount;
        $coupon_id = ($coupon_id)?$coupon_id:NULL;
        $coupon_type = ($coupon_type=='null' || empty($coupon_type))?NULL:$coupon_type;
        $transaction_id = $transaction_id ? $transaction_id : '';

        //Code for check the restaturant open/close before order place :: Start
        $restaurantarr = $this->api_model->getRecordMultipleWhere('restaurant', array('entity_id' => $restaurant_id,'status' => 1));
        $restaurant_valid = 'na';
        if($restaurantarr && !empty($restaurantarr))
        {
            $restaurant_valid = $this->api_model->checkRestauranttime($restaurantarr->timings,$restaurantarr->enable_hours);
        }
        //Code for check the restaturant open/close before order place :: End
        if($tokenres)
        {
            if($restaurant_valid == 'yes')
            {
                $taxdetail = $this->api_model->getRestaurantTax('restaurant', $restaurant_id, $flag="order");
                $res_details = $this->api_model->getRestaurantForAddOrder('restaurant', $restaurant_id,$user_timezone);
                $total = 0;
                if($order_id)
                {
                    $old_order_master = $this->api_model->getRecord('order_master','entity_id',$order_id);
                    //$new_service_fee = $old_order_master->tax_rate + $taxdetail->amount;
                    $new_subtotal = $old_order_master->subtotal + $subtotal;
                    //$new_total_rate = $old_order_master->total_rate + $total_post;
                    //New updated code for tax calculation :: Start
                    $new_service_taxcal = 0;
                    $new_total_rate = $new_subtotal;
                    $new_service_tax = $taxdetail->amount;
                    if($taxdetail->amount_type == 'Percentage'){
                        $new_service_taxcal = round(($new_subtotal * $taxdetail->amount) / 100,2);
                    }else{
                        $new_service_taxcal = $taxdetail->amount; 
                    }
                    $new_total_rate = $new_subtotal + $new_service_taxcal;
                    //New updated code for tax calculation :: End
                    //New updated code for service fee calculation :: Start
                    $new_service_feecal = 0; $new_service_fee = 0;
                    if($taxdetail->is_service_fee_enable=='1')
                    {
                        $new_service_fee = $taxdetail->service_fee;
                        if($taxdetail->service_fee_type == 'Percentage'){
                            $new_service_feecal = round(($new_subtotal * $taxdetail->service_fee) / 100,2);
                        }else{
                            $new_service_feecal = $taxdetail->service_fee; 
                        }
                        $new_total_rate = $new_total_rate + $new_service_feecal;
                    }
                    //New updated code for service fee calculation :: End
                    
                    $update_data = array(              
                        'user_id' => $user_id,
                        'restaurant_id' => $restaurant_id,
                        'transaction_id' => $transaction_id,
                        'address_id' => $address_id,
                        'coupon_id' => $coupon_id,
                        'order_status' => 'placed',
                        'order_date' => $this->common_model->setZonebaseDateTime($order_date,$user_timezone),
                        'created_date' => date('Y-m-d H:i:s'),
                        'subtotal' => $new_subtotal,
                        'tax_rate' => $new_service_tax,
                        'tax_type' => $taxdetail->amount_type,
                        'service_fee' => $new_service_fee,
                        'service_fee_type' => $taxdetail->service_fee_type,
                        'coupon_type' => $coupon_type,
                        'coupon_amount' => ($coupon_amount) ? $coupon_amount : '',
                        'total_rate' => $new_total_rate,
                        'status' => 0,
                        'coupon_discount' => ($coupon_discount) ? $coupon_discount : '',
                        'delivery_charge' => ($delivery_charge) ? $delivery_charge : '',
                        'extra_comment' => $extra_comment,
                        'delivery_instructions' => $delivery_instructions,
                        'coupon_name' => $coupon_name,
                        'payment_option' => $payment_option_post,
                        'paid_status'=>($payment_option_post == 'paylater') ? 'unpaid' : 'paid'
                    );
                    if($table_id){
                        $update_data['table_id'] = $table_id;
                        $table_detail = $this->api_model->getRecord('table_master','entity_id',$table_id);
                        $taxdetail->table_number = $table_detail->table_number;
                    } 
                    if($order_delivery == 'Delivery')
                    {
                        $update_data['order_delivery'] = 'Delivery';
                    }
                    else if($order_delivery == 'DineIn')
                    {
                        $update_data['order_delivery'] = 'DineIn';
                        if($is_parcel_order == '1'){
                            $update_data['is_parcel_order'] = '1';
                        }
                    }
                    else
                    {
                        $update_data['order_delivery'] = 'PickUp';
                    }  
                    //to update existing order
                    $this->api_model->updateUser('order_master',$update_data,'entity_id',$order_id);
                    
                    //driver tip changes :: start
                    /*if($driver_tip && $driver_tip>0)
                    {
                        $update_tip = array(
                            'user_id'=>($user_id)?$user_id:0,
                            'tips_transaction_id'=>$transaction_id,
                            'amount'=>$driver_tip,
                            'date'=>date('Y-m-d H:i:s')
                        );
                        $this->api_model->updateUser('tips',$update_tip,'order_id',$order_id);
                    }*/
                    //driver tip changes :: end

                    //append new items in old item details
                    $old_order_detail = $this->api_model->getRecord('order_detail','order_id',$order_id);
                    $old_item = unserialize($old_order_detail->item_detail);
                    $order_flag = $old_item[count($old_item) - 1]['order_flag'] + 1;
                    $itemDetail = json_decode($items,true);
                    $new_item = array();
                
                    if(!empty($itemDetail)){
                        foreach ($itemDetail['items'] as $key => $value) {
                            $menu_content_id = $this->api_model->getMenuContentID($value['menu_id']);
                            $menu_ids[] = $menu_content_id->content_id;
                            if($menu_content_id->is_combo_item == '1'){
                                $new_item_name = $value['name'].'('.substr(str_replace("\r\n"," + ",$menu_content_id->menu_detail),0,-3).')';
                            }else{
                                $new_item_name = $value['name'];
                            }
                            if($value['is_customize'] == 1){
                                $customization = array();
                                foreach ($value['addons_category_list'] as $k => $val) {
                                    $addonscust = array();
                                    foreach ($val['addons_list'] as $m => $mn) {
                                        if($value['is_deal'] == 1){
                                            $addonscust[] = array(
                                                'add_ons_id'=>$mn['add_ons_id'],
                                                'add_ons_name'=>$mn['add_ons_name'],
                                            );
                                        }else{
                                            $addonscust[] = array(
                                                'add_ons_id'=>$mn['add_ons_id'],
                                                'add_ons_name'=>$mn['add_ons_name'],
                                                'add_ons_price'=>$mn['add_ons_price']
                                            );
                                        }
                                    }
                                    $customization[] = array(
                                        'addons_category_id'=>$val['addons_category_id'],
                                        'addons_category'=>$val['addons_category'],
                                        'addons_list'=>$addonscust
                                    );
                                }
                               
                                $new_item = array(
                                    "item_name"=>$value['name'],
                                    "menu_content_id"=>$menu_content_id->content_id,
                                    "item_id"=>$value['menu_id'],
                                    "qty_no"=>$value['quantity'],
                                    "comment"=>$value['comment'],
                                    "rate"=>($value['price'])?$value['price']:'',
                                    "offer_price"=>($value['offer_price'])?$value['offer_price']:'',
                                    "order_id"=>$order_id,
                                    "is_customize"=>1,
                                    "is_combo_item"=>0,
                                    "combo_item_details" => '',
                                    "is_deal"=>$value['is_deal'],
                                    "itemTotal"=>$value['itemTotal'],
                                    "order_flag"=>$order_flag,
                                    "addons_category_list"=>$customization
                                );
                                array_push($old_item, $new_item);
                            }else{
                                 $new_item = array(
                                    "item_name"=>$new_item_name,
                                    "menu_content_id"=>$menu_content_id->content_id,
                                    "item_id"=>$value['menu_id'],
                                    "qty_no"=>$value['quantity'],
                                    "comment"=>$value['comment'],
                                    "rate"=>($value['price'])?$value['price']:'',
                                    "offer_price"=>($value['offer_price'])?$value['offer_price']:'',
                                    "order_id"=>$order_id,
                                    "is_customize"=>0,
                                    "is_combo_item"=>$menu_content_id->is_combo_item,
                                    "combo_item_details"=> ($menu_content_id->is_combo_item == '1') ? substr(str_replace("\r\n"," + ",$menu_content_id->menu_detail),0,-3) : '',
                                    "itemTotal"=>$value['itemTotal'],
                                    "order_flag"=>$order_flag,
                                    "is_deal"=>$value['is_deal'],
                                );
                                array_push($old_item, $new_item);
                            } 
                        }   
                    }
                    
                    $address = $this->api_model->getAddress('user_address', 'entity_id', $address_id);
                    $user_detail = array(
                        'first_name'=>$tokenres->first_name,
                        'last_name'=>($tokenres->last_name)?$tokenres->last_name:'',
                        'address'=>($address)?$address[0]->address:'',
                        'landmark'=>($address)?$address[0]->landmark:'',
                        'zipcode'=>($address)?$address[0]->zipcode:'',
                        'city'=>($address)?$address[0]->city:'',
                        'latitude'=>($address)?$address[0]->latitude:'',
                        'longitude'=>($address)?$address[0]->longitude:'',
                    );
                    $order_detail = array(
                        //'order_id'=>$order_id,
                        'user_name'=>($isLoggedIn!='1') ? $first_name.' '.$last_name:$tokenres->first_name.' '.$tokenres->last_name,
                        'user_mobile_number'=>($isLoggedIn!='1') ? $phone_code.$phone_number: $tokenres->phone_code.$tokenres->mobile_number,
                        'user_detail' => serialize($user_detail),
                        'item_detail' => serialize($old_item),
                        'restaurant_detail' => serialize($taxdetail),
                        'is_updateorder' => '1'
                    );
                    $this->api_model->updateUser('order_detail',$order_detail,'order_id',$order_id);
                }
                else
                {
                    $add_data = array(
                        'user_id' => ($user_id)?$user_id:0,
                        'restaurant_id' => $restaurant_id,
                        'transaction_id' => $transaction_id,
                        'address_id' => ($address_id)?$address_id:NULL,
                        'coupon_id' => $coupon_id,
                        'order_status' => 'placed',
                        'order_date' => $this->common_model->setZonebaseDateTime($order_date,$user_timezone),
                        'created_date' => date('Y-m-d H:i:s'),
                        'subtotal' => $subtotal,
                        //'used_earning'=>($used_earning)?$used_earning:0,
                        'tax_rate' => $taxdetail->amount,
                        'tax_type' => $taxdetail->amount_type,
                        'service_fee' => ($taxdetail->is_service_fee_enable == '1' ) ? $taxdetail->service_fee : 0,
                        'service_fee_type' => ($taxdetail->is_service_fee_enable=='1') ? $taxdetail->service_fee_type : 0,
                        'coupon_type' => $coupon_type,
                        'coupon_amount' => $coupon_amount,
                        'total_rate' => $total_post,
                        'status' => 0,
                        'coupon_discount' => ($coupon_discount) ? $coupon_discount : NULL,
                        'delivery_charge' => ($delivery_charge) ? $delivery_charge : NULL,
                        'extra_comment' => $extra_comment,
                        'delivery_instructions' => $delivery_instructions,
                        'coupon_name' => $coupon_name,
                        'payment_option'=>$payment_option,
                        'payment_status'=>($payment_option == 'CardOnline')?'unpaid':NULL,                      
                        'paid_status'=>($payment_option == 'paylater') ? 'unpaid' : 'paid',
                        'order_timestamp'=>($order_timestamp)?$order_timestamp:NULL,
                    );
                    if($table_id){
                        $add_data['table_id'] = $table_id;
                        $table_detail = $this->api_model->getRecord('table_master','entity_id',$table_id);
                        $taxdetail->table_number = $table_detail->table_number;
                    }
                    if($order_delivery == 'Delivery')
                    {
                        $add_data['order_delivery'] = 'Delivery';
                    }
                    else if($order_delivery == 'DineIn')
                    {
                        $add_data['order_delivery'] = 'DineIn';
                        if($is_parcel_order == '1'){
                            $add_data['is_parcel_order'] = '1';
                        }
                    }
                    else
                    {
                        $add_data['order_delivery'] = 'PickUp';
                    }  
                    $order_id = $this->api_model->addRecord('order_master',$add_data);  
                    //driver tip changes :: start
                    /*if($driver_tip && $driver_tip>0)
                    {
                        $add_tip = array(
                            'order_id'=>$order_id,
                            'user_id'=>($user_id)?$user_id:0,
                            'tips_transaction_id'=>$transaction_id,
                            'amount'=>$driver_tip,
                            'date'=>date('Y-m-d H:i:s')
                        );
                        $tips_id = $this->api_model->addRecord('tips',$add_tip);
                    }*/
                    //driver tip changes :: end
                    //add items
                    $itemDetail = json_decode($items,true);
                    $add_item = array();
                
                    if(!empty($itemDetail)){
                        foreach ($itemDetail['items'] as $key => $value) {
                            $menu_content_id = $this->api_model->getMenuContentID($value['menu_id']);
                            $menu_ids[] = $menu_content_id->content_id;
                            if($menu_content_id->is_combo_item == '1'){
                                $new_item_name = $value['name'].'('.substr(str_replace("\r\n"," + ",$menu_content_id->menu_detail),0,-3).')';
                            }else{
                                $new_item_name = $value['name'];
                            }
                            if($value['is_customize'] == 1){
                                $customization = array();
                                foreach ($value['addons_category_list'] as $k => $val) {
                                    $addonscust = array();
                                    foreach ($val['addons_list'] as $m => $mn) {
                                        if($value['is_deal'] == 1){
                                            $addonscust[] = array(
                                                'add_ons_id'=>$mn['add_ons_id'],
                                                'add_ons_name'=>$mn['add_ons_name'],
                                            );
                                        }else{
                                            $addonscust[] = array(
                                                'add_ons_id'=>$mn['add_ons_id'],
                                                'add_ons_name'=>$mn['add_ons_name'],
                                                'add_ons_price'=>$mn['add_ons_price']
                                            );
                                        }
                                    }
                                    $customization[] = array(
                                        'addons_category_id'=>$val['addons_category_id'],
                                        'addons_category'=>$val['addons_category'],
                                        'addons_list'=>$addonscust
                                    );
                                }
                               
                                $add_item[] = array(
                                    "item_name"=>$value['name'],
                                    "menu_content_id"=>$menu_content_id->content_id,
                                    "item_id"=>$value['menu_id'],
                                    "qty_no"=>$value['quantity'],
                                    "comment"=>$value['comment'],
                                    "rate"=>($value['price'])?$value['price']:'',
                                    "offer_price"=>($value['offer_price'])?$value['offer_price']:'',
                                    "order_id"=>$order_id,
                                    "is_customize"=>1,
                                    "is_combo_item"=>0,
                                    "combo_item_details" => '',
                                    "is_deal"=>$value['is_deal'],
                                    "itemTotal"=>$value['itemTotal'],
                                    "order_flag"=>1,
                                    "addons_category_list"=>$customization
                                );
                            }else{
                                 $add_item[] = array(
                                    "item_name"=>$value['name'],
                                    "menu_content_id"=>$menu_content_id->content_id,
                                    "item_id"=>$value['menu_id'],
                                    "qty_no"=>$value['quantity'],
                                    "comment"=>$value['comment'],
                                    "rate"=>($value['price'])?$value['price']:'',
                                    "offer_price"=>($value['offer_price'])?$value['offer_price']:'',
                                    "order_id"=>$order_id,
                                    "is_customize"=>0,
                                    "is_combo_item"=>$menu_content_id->is_combo_item,
                                    "combo_item_details"=> ($menu_content_id->is_combo_item == '1') ? substr(str_replace("\r\n"," + ",$menu_content_id->menu_detail),0,-3) : '',
                                    "itemTotal"=>$value['itemTotal'],
                                    "order_flag"=>1,
                                    "is_deal"=>$value['is_deal'],
                                );
                            } 
                        }   
                    }
                    if($isLoggedIn == 1) {
                        $address = $this->api_model->getAddress('user_address', 'entity_id', $address_id);
                        $user_detail = array(
                            'first_name'=>$tokenres->first_name,
                            'last_name'=>($tokenres->last_name)?$tokenres->last_name:'',
                            'address'=>($address)?$address[0]->address:'',
                            'landmark'=>($address)?$address[0]->landmark:'',
                            'zipcode'=>($address)?$address[0]->zipcode:'',
                            'city'=>($address)?$address[0]->city:'',
                            'latitude'=>($address)?$address[0]->latitude:'',
                            'longitude'=>($address)?$address[0]->longitude:'',
                        );
                    } else {
                        $user_detail = array(
                            'first_name'=>$first_name,
                            'last_name'=>($last_name)?$last_name:'',
                            'phone_code'=>($phone_code)?$phone_code:'',
                            'phone_number'=>($phone_number)?$phone_number:'',
                            'email'=>($email)?trim($email):'',
                            'address'=>($address_input)?$address_input:'',
                            'landmark'=>($landmark)?$landmark:'',
                            'zipcode'=>($zipcode)?$zipcode:'',
                            'city'=>($city)?$city:'',
                            'latitude'=>($latitude)?$latitude:'',
                            'longitude'=>($longitude)?$longitude:'',
                        );
                    }
                    $order_detail = array(
                        'order_id'=>$order_id,
                        'user_name'=>($isLoggedIn!='1') ? $first_name.' '.$last_name:$tokenres->first_name.' '.$tokenres->last_name,
                        'user_mobile_number'=>($isLoggedIn!='1') ? $phone_code.$phone_number: $tokenres->phone_code.$tokenres->mobile_number,
                        'user_detail' => serialize($user_detail),
                        'item_detail' => serialize($add_item),
                        'restaurant_detail' => serialize($taxdetail),
                    );
                    $this->api_model->addRecord('order_detail',$order_detail);

                    if($isLoggedIn != 1 && $order_id){
                        $guest_email = ($email)?trim($email):'';
                        if($guest_email){
                            $guest_name = $first_name.' '.$last_name;
                            $order_records_for_invoice = $this->api_model->getEditDetail($order_id);
                            $menu_item_for_invoice = $this->api_model->getInvoiceMenuItem($order_id);
                            $track_order_link = '';
                            if($order_delivery == 'Delivery'){
                                $track_order_link = "<a href='".base_url().'order/guest_track_order/'.str_replace(array('+', '/', '='), array('-', '_', '~'), $this->encryption->encrypt($order_id))."' class='btn'>" . $this->lang->line('click_here') ."</a> ".$this->lang->line('to_track_order');
                            }

                            $this->common_model->send_email_to_guest($guest_name, $taxdetail->name, $order_id, $total_post,$guest_email, $language_slug, $order_records_for_invoice, $menu_item_for_invoice, $track_order_link,$user_timezone);
                        }
                    }
                }
                //Code for send the notification to the Branch admin :: Start :: 12-10-2020
                $restuser_device = $this->api_model->getBranchAdminDevice($restaurant_id);
                // if($restuser_device && trim($restuser_device->device_id)!='' && $restuser_device->notification == 1)
                if($restuser_device)
                {
                    for($nit=0;$nit<count($restuser_device);$nit++)
                    {
                        if($restuser_device && trim($restuser_device[$nit]->device_id)!='' && $restuser_device[$nit]->notification == 1 && $restuser_device[$nit]->status == 1)
                        {
                            $brancha_device_id = $restuser_device[$nit]->device_id;
                            $languages = $this->db->select('*')->get_where('languages',array('language_slug'=>$restuser_device[$nit]->language_slug))->first_row();
                            $this->lang->load('messages_lang', $languages->language_directory);
                            #prep the bundle
                            $fields = array();            
                            $message = sprintf($this->lang->line('push_new_order'),$order_id);
                            $fields['to'] = $restuser_device[$nit]->device_id; // only one user to send push notification
                            $fields['notification'] = array ('body'  => $message,'sound'=>'default');
                            $fields['notification']['title'] = $this->lang->line('admin_app_name');
                            $fields['data'] = array ('screenType'=>'order','order_id'=>$order_id);
                           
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
                    }
                }
                //Code for send the notification to the Branch admin :: End :: 12-10-2020

                //Code for send the notification to the Restaurant admin :: Start
                $restadmin_device = $this->api_model->getRestaurantAdminDevice($restaurant_id);
                if($restadmin_device && trim($restadmin_device->device_id)!='' && $restadmin_device->notification == 1 && $restadmin_device->status == 1)
                {
                    $brancha_device_id = $restadmin_device->device_id;
                    $languages = $this->db->select('*')->get_where('languages',array('language_slug'=>$restadmin_device->language_slug))->first_row();
                    $this->lang->load('messages_lang', $languages->language_directory);
                    #prep the bundle
                    $fields = array();            
                    $message = sprintf($this->lang->line('push_new_order'),$order_id);
                    $fields['to'] = $restadmin_device->device_id; // only one user to send push notification
                    $fields['notification'] = array ('body'  => $message,'sound'=>'default');
                    $fields['notification']['title'] = $this->lang->line('admin_app_name');
                    $fields['data'] = array ('screenType'=>'order','order_id'=>$order_id);
                   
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
            
                $languages = $this->db->select('*')->get_where('languages',array('language_slug'=>$language_slug))->first_row();
                $this->lang->load('messages_lang', $languages->language_directory);
                $order_status = 'placed';
                $message = $this->lang->line('success_add');
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('restaurant_detail'=>$taxdetail,'order_id'=>$order_id,'order_status'=>$order_status,'order_date'=>date('Y-m-d H:i:s',strtotime($order_date)),'status'=>1,'message' => $message); //'earned_wallet_money'=> $earned_points,'wallet_money'=>$userwallet,
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['restaurant_detail'=>$taxdetail,'order_id'=>$order_id,'order_status'=>$order_status,'order_date'=>date('Y-m-d H:i:s',strtotime($order_date)),'status'=>1,'message' => $message], REST_Controller::HTTP_OK); // 'earned_wallet_money'=> $earned_points,'wallet_money'=>$userwallet,
                }                
            }
            else
            {
                //Closed
                $message = $this->lang->line('restaurant_closemsg');
                if($restaurant_valid == 'na')
                {
                    //Deactivated
                    $message = $this->lang->line('restaurant_deactivemsg');
                }
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status' => 3,'message' => $message);
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['status' => 3,'message' => $message], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code  
                }                
            }    
                
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => -1,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => -1,'message' => ''], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code      
            }
        }  
    }
    //order detail
    public function orderListing_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $user_id = $decrypted_data->user_id;
            $count = $decrypted_data->count;
            $page_no = $decrypted_data->page_no;
            $language_slug = $decrypted_data->language_slug;
            $user_timezone = $decrypted_data->user_timezone;
        }else{
            $this->getLang($this->post('language_slug'));
            $user_id = $this->post('user_id');
            $count = $this->post('count');
            $page_no = $this->post('page_no');
            $language_slug = $this->post('language_slug');
            $user_timezone = $this->post('user_timezone');
        }
        $tokenres = $this->api_model->checkToken($user_id);
        $count = ($count) ? $count : 10;
        $page_no = ($page_no) ? $page_no : 1;
        if($tokenres){
            $result['in_process'] = $this->api_model->getOrderDetail('process', $user_id, $language_slug, $count, $page_no,$user_timezone);
            $result['past'] = $this->api_model->getOrderDetail('past', $user_id, $language_slug, $count, $page_no,$user_timezone);
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('in_process' => $result['in_process'], 'past' => $result['past'], 'status' => 1, 'message' => $this->lang->line('record_found'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['in_process' => $result['in_process'], 'past' => $result['past'], 'status' => 1, 'message' => $this->lang->line('record_found')], REST_Controller::HTTP_OK); // OK
            }            
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => -1,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => -1,'message' => ''], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }            
        }
    }    
    
    //get promocode list
    public function couponList_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $user_id = $decrypted_data->user_id;
            $subtotal = $decrypted_data->subtotal;
            $restaurant_id = $decrypted_data->restaurant_id;
            $order_delivery = $decrypted_data->order_delivery;
            $user_timezone = $decrypted_data->user_timezone;
            $isLoggedIn = $decrypted_data->isLoggedIn;
        }else{
            $this->getLang($this->post('language_slug'));
            $user_id = $this->post('user_id');
            $subtotal = $this->post('subtotal');
            $restaurant_id = $this->post('restaurant_id');
            $order_delivery = $this->post('order_delivery');
            $user_timezone = $this->post('user_timezone');
            $isLoggedIn = $this->post('isLoggedIn');
        }
        if($isLoggedIn == 1){
            $tokenres = $this->api_model->checkToken($user_id);
        } else {
            $tokenres = true;
        }
        if($tokenres)
        {
            $subtotal = $subtotal;
            $coupon = $this->api_model->getcouponList($subtotal, $restaurant_id, $order_delivery,$user_timezone, $user_id, $isLoggedIn); 
            if(!empty($coupon))
            {
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('coupon_list' => $coupon,
                    'status' => 1,
                    'message' => $this->lang->line('record_found'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response([
                        'coupon_list' => $coupon,
                        'status' => 1,
                        'message' => $this->lang->line('record_found')
                    ],  REST_Controller::HTTP_OK);
                }
                
            }
            else
            {
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status' => 0,'message' => $this->lang->line('promocode'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['status' => 0,'message' => $this->lang->line('promocode')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
                }                
            }
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => -1,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => -1,'message' => ''], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }            
        }  
    }
    //get notification list
    function getNotification_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $user_id = $decrypted_data->user_id;
            $count = $decrypted_data->count;
            $page_no = $decrypted_data->page_no;
        }else{
            $this->getLang($this->post('language_slug'));
            $user_id = $this->post('user_id');
            $count = $this->post('count');
            $page_no = $this->post('page_no');
        }
        $count = ($count) ? $count : 10;
        $page_no = ($page_no) ? $page_no : 1;
        $tokenres = $this->api_model->checkToken($user_id); 
        if($tokenres){
            $notification = $this->api_model->getNotification($user_id,$count,$page_no);
            if(!empty($notification))
            {
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('notification'=>$notification['result'],
                        'status' => 1,
                        'notificaion_count'=>$notification['count'],
                        'message' =>$this->lang->line('record_found'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response([
                        'notification'=>$notification['result'],
                        'status' => 1,
                        'notificaion_count'=>$notification['count'],
                        'message' =>$this->lang->line('record_found')
                    ],  REST_Controller::HTTP_OK);
                }
                
            }
            else
            {
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status' => 0,'message' => $this->lang->line('not_found'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['status' => 0,'message' => $this->lang->line('not_found')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
                }                
            } 
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => -1,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => -1,'message' => ''], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }            
        }
    }
    //check users order delivery
    public function checkServiceability_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $user_id = $decrypted_data->user_id;
            $order_delivery = $decrypted_data->order_delivery;
            $users_latitude = $decrypted_data->users_latitude;
            $users_longitude = $decrypted_data->users_longitude;
            $user_km = $decrypted_data->user_km;
            $driver_km = $decrypted_data->driver_km;
            $restaurant_id = $decrypted_data->restaurant_id;
            $isLoggedIn = $decrypted_data->isLoggedIn;
        }else{
            $this->getLang($this->post('language_slug'));
            $user_id = $this->post('user_id');
            $order_delivery = $this->post('order_delivery');
            $users_latitude = $this->post('users_latitude');
            $users_longitude = $this->post('users_longitude');
            $user_km = $this->post('user_km');
            $driver_km = $this->post('driver_km');
            $restaurant_id = $this->post('restaurant_id');
            $isLoggedIn = $this->post('isLoggedIn');
        }
        if($isLoggedIn == 1){
            $tokenres = $this->api_model->checkToken($user_id); 
        } else {
            $tokenres = true; 
        }
        if($tokenres){
            if($order_delivery == 'Delivery')
            {
                $range = $this->api_model->getRange();
                $user_km = ($user_km) ? $user_km : $range[1]->OptionValue;
                $driver_km = ($driver_km) ? $driver_km : '';
                /*check if delivery charge available : start*/
                $checkDeliveryCharge = $this->checkGeoFence($users_latitude,$users_longitude,$price_charge = true,$restaurant_id);
                if($checkDeliveryCharge['delivery_charge']){ 
                /*check if delivery charge available : end*/
                //$detail = $this->api_model->checkOrderDelivery($users_latitude, $users_longitude, $user_id, $restaurant_id, $request = '', $order_id = '', $user_km, $driver_km);
                //if($detail){
                    $restaurantAvail = $this->api_model->checkRestaurantAvailability($users_latitude, $users_longitude, $restaurant_id, $request = '', $order_id = '', $user_km, $driver_km);
                    if($restaurantAvail){
                        $resstatus = 1;
                        $message = $this->lang->line('delivery_available');
                    } else {
                        $resstatus = 0;
                        $message = $this->lang->line('restaurant_delivery_not_available');
                    }
                    if($this->post('isEncryptionActive') == TRUE) {
                        $response = array('status' => ($resstatus == 1) ? 1 : 0,
                        //'restaurant_status' => $resstatus, 
                        'message' => $message);
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                    } else {
                        $this->response([
                            'status' => ($resstatus == 1) ? 1 : 0,
                            //'restaurant_status' => $resstatus, 
                            'message' => $message
                        ], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
                    }                     
                } else {
                    if($this->post('isEncryptionActive') == TRUE)
                    {
                        $response = array('status' => 0,'message' => $this->lang->line('delivery_not_available'));
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                    }
                    else
                    {
                        $this->response(['status' => 0,'message' => $this->lang->line('delivery_not_available')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
                    }                    
                }
            }
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => -1,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => -1,'message' => ''], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }            
        }
    }
    //get driver location
    public function driverTracking_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $user_id = $decrypted_data->user_id;
            $order_id = $decrypted_data->order_id;
        }else{
            $this->getLang($this->post('language_slug'));
            $user_id = $this->post('user_id');
            $order_id = $this->post('order_id');
        }
        $tokenres = $this->api_model->checkToken($user_id); 
        if($tokenres){
            $detail = $this->api_model->getdriverTracking($order_id,$user_id);
            if($detail)
            {
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('detail'=>$detail,'status' => 1,'message' => $this->lang->line('record_found'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['detail'=>$detail,'status' => 1,'message' => $this->lang->line('record_found')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
                }                
            }
            else
            {
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status' => 0, 'message' => $this->lang->line('not_found'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['status' => 0, 'message' => $this->lang->line('not_found')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
                }
            }
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => -1,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => -1,'message' => ''], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }
        }
    }
    //check if order is delivered or not
    public function checkOrderDelivered_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $user_id = $decrypted_data->user_id;
            $order_id = $decrypted_data->order_id;
            $is_delivered = $decrypted_data->is_delivered;
        }else{
            $this->getLang($this->post('language_slug'));
            $user_id = $this->post('user_id');
            $order_id = $this->post('order_id');
            $is_delivered = $this->post('is_delivered');
        }
        $tokenres = $this->api_model->checkToken($user_id); 
        if($tokenres){
            if($is_delivered != 1){
                $this->db->set('order_status','pending')->where('entity_id', $order_id)->update('order_master');
                $add_data = array('order_id' => $order_id, 'order_status' => 'pending', 'time' => date('Y-m-d H:i:s'), 'status_created_by' => 'User');
                $this->api_model->addRecord('order_status', $add_data);
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status' => 1,'message' => $this->lang->line('success_update'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['status' => 1,'message' => $this->lang->line('success_update')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
                }
            }
            else
            {
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status' => 1,'message' => $this->lang->line('success_update'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['status' => 1,'message' => $this->lang->line('success_update')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
                }                
            }
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => -1,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => -1,'message' => ''], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }            
        }
    }
    //Logout USER
    public function logout_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $user_id = $decrypted_data->user_id;
        }else{
            $this->getLang($this->post('language_slug'));
            $user_id = $this->post('user_id');
        }
        $tokenres = $this->api_model->getRecord('users', 'entity_id', $user_id);
        if($tokenres){
            $data = array('device_id' => "");
            $this->api_model->updateUser('users',$data,'entity_id', $tokenres->entity_id);
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => 1,'message' => $this->lang->line('user_logout'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => 1,'message' => $this->lang->line('user_logout')], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }            
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => -1,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => -1,'message' => ''], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }            
        }
    }
    //check lat long exist in area
    /*public function checkGeoFence($latitude,$longitude,$price_charge,$restaurant_id)
    {
        $result = $this->api_model->checkGeoFence('delivery_charge','restaurant_id',$restaurant_id);
        $latlongs =  array($latitude,$longitude);
        $data = '';
        $oddNodes = false;
        $delivery_charge = '';
        foreach ($result as $key => $value) {
          
            $lat_longs = $value->lat_long;
            $lat_longs =  explode('~', $lat_longs);
            $polygon = array();
            foreach ($lat_longs as $key => $val) {
                if($val){
                    $val = str_replace(array('[',']'),array('',''),$val);
                    $polygon[] = explode(',', $val);
                }
            }
            if($polygon[0] != $polygon[count($polygon)-1])
                $polygon[count($polygon)] = $polygon[0];
            $j = 0;
            $x = $longitude;
            $y = $latitude;
            $n = count($polygon);
            for ( $i = 0; $i < $n; $i++)
            {
                $j++;
                if ($j == $n)
                {
                    $j = 0;
                }
                if ((($polygon[$i][0] < $y) && ($polygon[$j][0] >= $y)) || (($polygon[$j][0] < $y) && ($polygon[$i][0] >=$y)))
                {
                    if ($polygon[$i][1] + ($y - $polygon[$i][0]) / ($polygon[$j][0] - $polygon[$i][0]) * ($polygon[$j][1] -$polygon[$i][1]) < $x)
                    {
                        $oddNodes = true;
                        $delivery_charge = $value->price_charge;
                        $additional_delivery_charge = $value->additional_delivery_charge;
                    }
                }
            } 
        }
        $oddNodes = ($price_charge)?$delivery_charge:$oddNodes;
        $price_arr = array('delivery_charge'=> $oddNodes, 'additional_delivery_charge'=>$additional_delivery_charge);
        return $price_arr;
    }*/
    //get user lang
    public function changeUserLanguage_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $user_id = $decrypted_data->user_id;
            $language_slug = $decrypted_data->language_slug;
        }else{
            $this->getLang($this->post('language_slug'));
            $user_id = $this->post('user_id');
            $language_slug = $this->post('language_slug');
        }
        $language_slug = ($language_slug)?$language_slug:$this->current_lang;
        $tokenres = $this->api_model->checkToken($user_id); 
        if($tokenres){
            $data = array('language_slug' => $language_slug);
            $this->api_model->updateUser('users', $data, 'entity_id', $user_id);
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => 1,'message' => $this->lang->line('success_update'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => 1,'message' => $this->lang->line('success_update')], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }            
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => -1,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => -1,'message' => ''], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }            
        }
    }
     //change firebase token
    public function updateDeviceToken_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $user_id = $decrypted_data->user_id;
            $firebase_token = $decrypted_data->firebase_token;
        }else{
            $this->getLang($this->post('language_slug'));
            $user_id = $this->post('user_id');
            $firebase_token = $this->post('firebase_token');
        }
        $tokenres = $this->api_model->checkToken($user_id);
        if($tokenres && !empty($firebase_token)){
            $data = array('device_id' => $firebase_token);
            $this->api_model->updateUser('users', $data, 'entity_id', $user_id);
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => 1,'message' => $this->lang->line('success_update'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => 1,'message' => $this->lang->line('success_update')], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }            
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => -1,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => -1,'message' => ''], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }            
        }
    }
    public function getFoodType_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $language_slug = $decrypted_data->language_slug;
            $user_timezone = $decrypted_data->user_timezone;
        }else{
            $this->getLang($this->post('language_slug'));
            $language_slug = $this->post('language_slug');
            $user_timezone = $this->post('user_timezone');
        }
        $language_slug = ($language_slug)?$language_slug:$this->current_lang;
        $food_type = $this->api_model->getFoodType($language_slug);
        if(!empty($food_type))
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('food_type'=>$food_type,'status' => 1,'message' => $this->lang->line('record_found'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['food_type'=>$food_type,'status' => 1,'message' => $this->lang->line('record_found')], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }            
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => 0,'message' => $this->lang->line('not_found'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => 0,'message' => $this->lang->line('not_found')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }            
        }
    }
    public function getRestaurantRating_post(){
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $restaurant_id = $decrypted_data->restaurant_id;
            $user_timezone = $decrypted_data->user_timezone;
        }else{
            $this->getLang($this->post('language_slug'));
            $restaurant_id = $this->post('restaurant_id');
            $user_timezone = $this->post('user_timezone');
        }
        if($restaurant_id){
            $resto_content_id = $this->api_model->getResContentId($restaurant_id);
            $reviews = $this->api_model->getRestaurantReview($resto_content_id,$user_timezone);
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('reviews'=>$reviews,'status'=>1,'message' => $this->lang->line('found'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['reviews'=>$reviews,'status'=>1,'message' => $this->lang->line('found')], REST_Controller::HTTP_OK);
            }            
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => 0,'message' =>  $this->lang->line('not_found'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => 0,'message' =>  $this->lang->line('not_found')], REST_Controller::HTTP_OK);
            }            
        }
    }
    public function getRestaurantMenu_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $language_slug = $decrypted_data->language_slug;
            $restaurant_id = $decrypted_data->restaurant_id;
            $food = $decrypted_data->food;
            $price = $decrypted_data->price;
            $availability = $decrypted_data->availability;
            $user_timezone = $decrypted_data->user_timezone;
        }else{
            $this->getLang($this->post('language_slug'));
            $language_slug = $this->post('language_slug');
            $restaurant_id = $this->post('restaurant_id');
            $food = $this->post('food');
            $price = $this->post('price');
            $availability = $this->post('availability');
            $user_timezone = $this->post('user_timezone');
        }
        $language_slug = ($language_slug)?$language_slug:$this->current_lang;
        if($restaurant_id){
            $menu_item = $this->api_model->getMenuItem($restaurant_id, $food, $price, $language_slug, $popular = 0,$availability,$user_timezone,'0');
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('menu_item'=>$menu_item,'status'=>1,'message' => $this->lang->line('found'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['menu_item'=>$menu_item,'status'=>1,'message' => $this->lang->line('found')],REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }            
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => 0,'message' =>  $this->lang->line('not_found'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => 0,'message' =>  $this->lang->line('not_found')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }            
        }
    }
    public function getRestaurantDetail_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $language_slug = $decrypted_data->language_slug;
            $restaurant_id = $decrypted_data->restaurant_id;
            $food = $decrypted_data->food;
            $price = $decrypted_data->price;
            $content_id = $decrypted_data->content_id;
            $is_event = $decrypted_data->isEvent;
            $availability = $decrypted_data->availability;
            $user_timezone = $decrypted_data->user_timezone;
        }else{
            $this->getLang($this->post('language_slug'));
            $language_slug = $this->post('language_slug');
            $restaurant_id = $this->post('restaurant_id');
            $food = $this->post('food');
            $price = $this->post('price');
            $content_id = $this->post('content_id');
            $is_event = $this->post('isEvent');
            $availability = $this->post('availability');
            $user_timezone = $this->post('user_timezone');
        }
        $language_slug = ($language_slug)?$language_slug:$this->current_lang;
        if($restaurant_id){
            //get System Option Data
            $this->db->select('OptionValue');
            $enable_review = $this->db->get_where('system_option',array('OptionSlug'=>'enable_review'))->first_row();
            $show_restaurant_reviews = ($enable_review->OptionValue == '1')?true:false;
            $details = $this->api_model->getRestaurantDetail($content_id, $language_slug,$user_timezone);
            $popular_item = $this->api_model->getMenuItem($restaurant_id, $food, $price, $language_slug, $popular = 1,$availability,$user_timezone,'0');
            if($is_event == 1){
                $resto_content_id = $this->api_model->getResContentId($restaurant_id);
                $package = $this->api_model->getPackage($resto_content_id, $language_slug);
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('restaurant'=>$details,'package'=>$package,'show_restaurant_reviews'=>$show_restaurant_reviews,'table_booking_note'=> $this->lang->line('table_booking_note'),'status'=>1,'message' => $this->lang->line('found'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['restaurant'=>$details,'package'=>$package,'show_restaurant_reviews'=>$show_restaurant_reviews,'table_booking_note'=> $this->lang->line('table_booking_note'),'status'=>1,'message' => $this->lang->line('found')],REST_Controller::HTTP_OK);
                }
            }
            else
            {
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('restaurant'=>$details,'popular_item'=>$popular_item,'show_restaurant_reviews'=>$show_restaurant_reviews,'status'=>1,'message' => $this->lang->line('found'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['restaurant'=>$details,'popular_item'=>$popular_item,'show_restaurant_reviews'=>$show_restaurant_reviews,'status'=>1,'message' => $this->lang->line('found')],REST_Controller::HTTP_OK);
                }                
            }
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => 0,'message' =>  $this->lang->line('not_found'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => 0,'message' =>  $this->lang->line('not_found')], REST_Controller::HTTP_OK);
            }            
        }
    }
    //add to cart
    public function addtoCart_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $user_id = $decrypted_data->user_id;
            $restaurant_id_post = $decrypted_data->restaurant_id;
            $cart_id = $decrypted_data->cart_id;
            $coupon = $decrypted_data->coupon;
            $order_delivery = $decrypted_data->order_delivery;
            $latitude = $decrypted_data->latitude;
            $longitude = $decrypted_data->longitude;
            $items = $decrypted_data->items;
            // $earning_points = $decrypted_data->earning_points;
            // $is_wallet_applied = $decrypted_data->is_wallet_applied;
            $table_id = $decrypted_data->table_id;
            $language_slug = $decrypted_data->language_slug;
            //$driver_tip = $decrypted_data->driver_tip;
            $user_timezone = $decrypted_data->user_timezone;
            $isLoggedIn = $decrypted_data->isLoggedIn;
        }else{
            $this->getLang($this->post('language_slug'));
            $user_id = $this->post('user_id');
            $restaurant_id_post = $this->post('restaurant_id');
            $cart_id = $this->post('cart_id');
            $coupon = $this->post('coupon');
            $order_delivery = $this->post('order_delivery');
            $latitude = $this->post('latitude');
            $longitude = $this->post('longitude');
            $items = $this->post('items');
            // $earning_points = $this->post('earning_points');
            // $is_wallet_applied = $this->post('is_wallet_applied');
            $table_id = $this->post('table_id');
            $language_slug = $this->post('language_slug');
            //$driver_tip = $this->post('driver_tip');
            $user_timezone = $this->post('user_timezone');
            $isLoggedIn = $this->post('isLoggedIn');
        }
        //wallet money start
        /*if($user_id){
            $user_detail = $this->api_model->getRecord('users','entity_id',$user_id);
            $current_wallet_money =  $user_detail->wallet;
        } else {
            $current_wallet_money = 0;
        }*/
        //wallet money end
        if($isLoggedIn == 1){
            $tokenres = $this->api_model->checkToken($user_id);
        } else {
            $tokenres = true;
        }
        if($tokenres && !empty($restaurant_id_post))
        {
            $itemDetail = json_decode($items, true);
            $item = array();
            $subtotal = 0;
            $discount = 0;
            $total = 0;
            $cart_items_array = array();
            
            //Code for check the restaturant open/close before order place :: Start
            $restaurantarr = $this->api_model->getRecordMultipleWhere('restaurant', array('entity_id' => $restaurant_id_post,'status' => 1));
            $restaurant_valid = 'na';
            if($restaurantarr && !empty($restaurantarr))
            {
                $restaurant_valid = $this->api_model->checkRestauranttime($restaurantarr->timings,$restaurantarr->enable_hours);
            }
            //Code for check the restaturant open/close before order place :: End
            if($restaurant_valid == 'yes')
            { 
                $restaurant_id = $restaurantarr->entity_id;
                $taxdetail = $this->api_model->getRestaurantTax('restaurant',$restaurant_id,$flag='');
                $currencyDetails  = $this->api_model->getRestaurantCurrency($restaurant_id);
                //get System Option Data
               /* $this->db->select('OptionValue');
                $currency_id = $this->db->get_where('system_option',array('OptionSlug'=>'currency'))->first_row();
                $currencyDetails = $this->api_model->getCurrencySymbol($currency_id->OptionValue);*/

                if(!empty($itemDetail)){
                    foreach ($itemDetail['items'] as $key => $value)
                    {
                        //Code for find the content_id :: Start
                        $menu_content_id = $value['menu_content_id'];
                        if(!$value['menu_content_id'] || $value['menu_content_id']=='')
                        {
                            $menu_content_id = $this->api_model->getMenuContentID($value['menu_id']);
                            $menu_content_id = $menu_content_id ->content_id;                            
                        }
                        //Code for find the content_id :: End

                        array_push($cart_items_array, $menu_content_id);
                        $getMenuID = $this->api_model->getMenuID($this->current_lang,$menu_content_id);
                        if (!empty($getMenuID)) {
                            $data = $this->api_model->checkExist($getMenuID->entity_id);
                            if(!empty($data)){
                                //$image = ($data->image) ? image_url.$data->image : '';
                                $image = (file_exists(FCPATH.'uploads/'.$data->image) && $data->image!='') ? image_url.$data->image : '';
                                $itemTotal = 0;
                                $priceRate = ($value['offer_price']) ? $value['offer_price'] : $data->price;
                                $itemTotal = ($priceRate) ? $priceRate : 0;
                                if($value['is_customize'] == 1)
                                {
                                    $subtotal = ($priceRate) ? $subtotal + ($value['quantity'] * $priceRate) : $subtotal;
                                    $addons_not_available = 0;
                                    $customization = array();
                                    if(count($value['addons_category_list']) > 0){
                                        foreach ($value['addons_category_list'] as $k => $val) {
                                            $addonscust = array();
                                            if(count($val['addons_list']) > 0){
                                                foreach ($val['addons_list'] as $m => $mn) {
                                                   $add_ons_data = $this->api_model->getAddonsPrice($mn['add_ons_id']);
                                                    if($add_ons_data){
                                                        if($value['is_deal'] == 1){
                                                            $addonscust[] = array(
                                                                'add_ons_id'=>$mn['add_ons_id'],
                                                                'add_ons_name'=>$add_ons_data->add_ons_name,
                                                            );
                                                            $price = ($value['offer_price'])?$value['offer_price']:$data->price;
                                                            $subtotal = $subtotal + ($value['quantity'] * $price);
                                                        }else{
                                                            $addonscust[] = array(
                                                                'add_ons_id'=>$mn['add_ons_id'],
                                                                'add_ons_name'=>$add_ons_data->add_ons_name,
                                                                'add_ons_price'=>$add_ons_data->add_ons_price
                                                            );
                                                            $itemTotal += $add_ons_data->add_ons_price;
                                                            $subtotal = $subtotal + ($value['quantity'] * $add_ons_data->add_ons_price);
                                                        }
                                                    }
                                                }
                                            }
                                            $customization[] = array(
                                                'addons_category_id' => $val['addons_category_id'],
                                                'addons_category' => $val['addons_category'],
                                                'addons_list' => $addonscust
                                            );
                                        }
                                    }
                                    //re-order changes :: start
                                    //remove addons category if no addons id available in that.
                                    if (!empty($customization)) {
                                        foreach ($customization as $key => $cat_value) {
                                            if (empty($cat_value['addons_list'])) {
                                                unset($customization[$key]);
                                                $addons_not_available = 1;
                                                //$addons_not_available_gl = 1;
                                            }
                                        }
                                    }
                                    //re-order changes :: end
                                    if($addons_not_available != 1){
                                        if($itemTotal){
                                            $itemTotal = ($value['quantity'])?$value['quantity'] * $itemTotal:$itemTotal;
                                        }else{
                                            $itemTotal = ($priceRate && $value['quantity'])?$value['quantity'] * $priceRate:'';
                                        }
                                        $item[] = array(
                                            'name' => $data->name,
                                            'image' => $image,
                                            'menu_id' => $value['menu_id'],
                                            'menu_content_id' => $menu_content_id,
                                            'quantity' => $value['quantity'],
                                            'comment' => $value['comment'],
                                            'price' => $data->price,
                                            'offer_price' => ($value['offer_price'])?$value['offer_price']:'',
                                            'is_veg' => $data->is_veg,
                                            'food_type_id' => $value['food_type_id'],
                                            'food_type_name' => $value['food_type_name'],
                                            'is_customize' => 1,
                                            'is_combo_item' => 0,
                                            'combo_item_details' => '',
                                            'is_deal' => $value['is_deal'],
                                            'itemTotal' => $itemTotal,
                                            'addons_category_list' => $customization
                                        );
                                    } else {
                                        $subtotal = ($priceRate)?$subtotal - ($value['quantity'] * $priceRate) : $subtotal;
                                        $priceRate = 0;
                                        $itemTotal = 0;
                                    }
                                }else{
                                    $itemTotal = ($priceRate && $value['quantity'])?$value['quantity'] * $priceRate:'';
                                    $item[] = array(
                                        'name' => $data->name,
                                        'image' => $image,
                                        'menu_id' => $value['menu_id'],
                                        'menu_content_id' => $menu_content_id,
                                        'quantity' => $value['quantity'],
                                        'comment' => $value['comment'],
                                        'price' => $data->price,
                                        'offer_price' => ($value['offer_price'])?$value['offer_price']:'',
                                        'is_veg' => $data->is_veg,
                                        'food_type_id' => $value['food_type_id'],
                                        'food_type_name' => $value['food_type_name'],
                                        'is_customize' => 0,
                                        'is_combo_item' => $data->is_combo_item,
                                        'combo_item_details' => ($data->is_combo_item == '1') ? substr(str_replace("\r\n"," + ",$data->menu_detail),0,-3) : '',
                                        'itemTotal' => $itemTotal,
                                        'is_deal' => $value['is_deal']
                                    );
                                    $price = ($value['offer_price']) ? $value['offer_price'] : $data->price;
                                    $subtotal = $subtotal + ($value['quantity'] * $price);
                                } 
                            }
                        } else{
                            $itemDetail['items'][$key] = array();
                        }
                    }
                }
                $messsage =  $this->lang->line('record_found');
                $status = 1;
                $subtotalCal = $subtotal;
                $sub_plus_deliverycharge = $subtotal;
                $deliveryPrice = '';
                if($order_delivery == 'Delivery'){ 
                    //get System Option Data
                    $this->db->select('OptionValue');
                    $min_order_amount = $this->db->get_where('system_option',array('OptionSlug'=>'min_order_amount'))->first_row();
                    $min_order_amount = (float) $min_order_amount->OptionValue;
                    //check delivery charge available
                    $check = $this->checkGeoFence($latitude,$longitude,$price_charge = true,$restaurant_id);
                    if($check['delivery_charge']){ 
                        //depends on subtotal and min order amount
                        $additional_delivery_charge = ($check['additional_delivery_charge'])?$check['additional_delivery_charge']:0;
                        //based on location
                        $exist_delivery_charge = ($check['delivery_charge'])?$check['delivery_charge']:0;
                        if($subtotal >= $min_order_amount) {
                            $deliveryPrice = $exist_delivery_charge;
                        } else {
                            $deliveryPrice = $exist_delivery_charge + $additional_delivery_charge;
                        }
                        $total = $subtotal + $deliveryPrice;
                        $sub_plus_deliverycharge = $sub_plus_deliverycharge + $deliveryPrice;
                        //$deliveryPrice = $deliveryPrice;
                    }
                    else{
                        $total = $subtotal;
                    }
                }else{ 
                    $total = $subtotal;
                }
                //$min_redeem_point_order = $this->db->get_where('system_option',array('OptionSlug'=>'min_redeem_point'))->first_row();
                
                $coupon_id = $coupon_amount = $coupon_type = $name  = $isApply = $coupon_discount = '';
                if($coupon){
                    $check = $this->api_model->checkCoupon($coupon);
                    if(!empty($check))
                    {
                        $end_dateval = $this->common_model->getZonebaseCurrentTime($check->end_date,$user_timezone);
                        if(strtotime($end_dateval) > strtotime(date('Y-m-d H:i:s'))){
                            if($check->max_amount < $subtotal){ 
                                if($check->coupon_type == 'discount_on_cart'){
                                    if($check->amount_type == 'Percentage'){
                                        $discount = round(($subtotalCal * $check->amount)/100,2);
                                       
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
                                   
                                    $discount = $deliveryPrice;
                                    $coupon_id = $check->entity_id;  
                                    $coupon_type = $check->amount_type;
                                    //$coupon_amount = $check->amount;  
                                    $coupon_amount = ($discount);  
                                    $coupon_discount = ($discount);
                                    $name = $check->name;     
                                }
                                if($check->coupon_type == 'user_registration' && $user_id){
                                    $checkOrderCount = $this->api_model->checkUserCountCoupon($user_id);
                                    if($checkOrderCount > 0){
                                        $messsage = $this->lang->line('not_applied');
                                        $status = 2;
                                    }else{
                                        if($check->amount_type == 'Percentage'){
                                            $discount = round(($subtotalCal * $check->amount)/100,2);
                                            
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
                                if($check->coupon_type == 'dine_in')
                                {
                                    if($order_delivery=='DineIn')
                                    {
                                        if($check->amount_type == 'Percentage'){
                                            $discount = round(($subtotalCal * $check->amount)/100,2);
                                        }else if($check->amount_type == 'Amount'){
                                            $discount = $check->amount;
                                        } 
            
                                        $coupon_id = $check->entity_id;  
                                        $coupon_type = $check->amount_type;
                                        $coupon_amount = $check->amount;  
                                        $coupon_discount = abs($discount);
                                        $name = $check->name;
                                    }
                                    else
                                    {
                                        $messsage = $this->lang->line('coupon_not_found');
                                        $status = 2;
                                    }      
                                }
                            }else{
                                $messsage = $this->lang->line('not_applied');
                                $status = 2;
                            }
                        }else{
                            $messsage = $this->lang->line('coupon_expire');
                            $status = 2;
                        }
                    }else{
                        $messsage = $this->lang->line('coupon_not_found');
                        $status = 2;
                    }
                }
                $total = $total - $discount;
                // check the used and remaining earning points
                //$used_earning = 0;
                //$minimum_subtotal = $this->db->get_where('system_option',array('OptionSlug'=>'minimum_subtotal'))->first_row();
                //$flag = false;
                
                //Code for check the pending unpain order :: Start
                $unpaid_orders = '0';$taxpaid_orders = '0'; $tax_orderslabel = '0';
                if($user_id) {
                    $paid_statusarr = $this->api_model->getRecordpaidstatus($user_id,$restaurant_id);
                    $unpaid_ordersstatus = '0';
                    if($paid_statusarr && count($paid_statusarr)>0)
                    {
                        if($order_delivery=='DineIn')
                        {
                            $unpaid_ordersstatus = '1';
                            if($paid_statusarr[0]->restaurant_id!=$restaurant_id)
                            {
                                //$unpaid_orders = '1';
                            }
                            else
                            {
                                if($table_id==$paid_statusarr[0]->table_id)
                                {
                                    //$taxpaid_orders = '1';
                                    $tax_orderslabel = '1';
                                    $sub_plus_deliverycharge = $sub_plus_deliverycharge+$paid_statusarr[0]->subtotal; 
                                }                            
                            }
                        }
                        else
                        {
                            $unpaid_ordersstatus = '1';
                            $unpaid_orders = '1';
                            //$taxpaid_orders = '0';        
                        }
                    }
                }
                //Code for check the pending unpain order :: End
                $ordertax_label = '';
                if($tax_orderslabel=='1')
                {
                    $ordertax_label = $this->lang->line('ordertax_label');
                }
               //get tax
                $text_amount = 0; $new_service_fee = 0; 
                if($taxpaid_orders=='0')
                {
                    if($taxdetail->amount_type == 'Percentage'){
                        $text_amount = round(($subtotalCal * $taxdetail->amount) / 100,2);
                    }else{
                        $text_amount = $taxdetail->amount; 
                    }
                    $total = $total + $text_amount;
                    //New updated code for service fee calculation :: Start
                    if($taxdetail->is_service_fee_enable=='1')
                    {
                        if($taxdetail->service_fee_type == 'Percentage'){
                        $new_service_fee = round(($subtotalCal * $taxdetail->service_fee) / 100,2);
                        }else{
                            $new_service_fee = $taxdetail->service_fee; 
                        }
                        $total = $total + $new_service_fee;
                    }
                    //New updated code for service fee calculation :: End
                }
                //New updated code for service fee calculation :: Start
                $service_type = $service_percent_text = '';
                if($taxdetail->is_service_fee_enable=='1')
                {
                    $service_type = ($taxdetail->service_fee_type == 'Percentage')?'%':'';
                    if($language_slug == 'ar'){
                        $service_percent_text = ($taxdetail->service_fee_type == 'Percentage') ? ' ('.$service_type.$taxdetail->service_fee.')' : '';
                    }else{
                        $service_percent_text = ($taxdetail->service_fee_type == 'Percentage') ? ' ('.$taxdetail->service_fee.$service_type.')' : '';
                    }
                }                
                //New updated code for service fee calculation :: End                
                
                $type = ($taxdetail->amount_type == 'Percentage')?'%':'';
                if($language_slug == 'ar'){
                    $percent_text = ($taxdetail->amount_type == 'Percentage') ? ' ('.$type.$taxdetail->amount.')' : '';
                }else{
                    $percent_text = ($taxdetail->amount_type == 'Percentage') ? ' ('.$taxdetail->amount.$type.')' : '';
                }
                $discount = ($discount) ? array('label'=>$this->lang->line('discount'),'value'=>abs($discount),'label_key'=>"Discount") : '';
                //driver tip changes :: start
                /*if($driver_tip && $driver_tip>0)
                {
                    $total = $total + $driver_tip;
                }*/
                //driver tip changes :: end

                if($discount){
                    $priceArray = array(
                        array('label'=>$this->lang->line('sub_total'),'value'=>$subtotal,'label_key'=>"Sub Total"),
                        ($taxdetail->amount_type)?array('label'=>$this->lang->line('service_tax').$percent_text,'label2'=>$ordertax_label,'value'=>$text_amount,'label_key'=>'Service Tax'):'',
                        ($taxdetail->is_service_fee_enable=='1' && $taxdetail->service_fee)?array('label'=>$this->lang->line('service_fee').$service_percent_text,'label2'=>$ordertax_label,'value'=>$new_service_fee,'label_key'=>'Service Fee'):'',
                        $discount,
                        ($deliveryPrice) ? array('label'=>$this->lang->line('delivery_charge'),'value'=>$deliveryPrice,'label_key'=>"Delivery Charge") : '',
                    );
                    $isApply = true;
                }else{
                    $priceArray = array(
                        array('label'=>$this->lang->line('sub_total'),'value'=>$subtotal,'label_key'=>"Sub Total"),
                        ($taxdetail->amount_type)?array('label'=>$this->lang->line('service_tax').$percent_text,'label2'=>$ordertax_label,'value'=>$text_amount,'label_key'=>'Service Tax'):'',
                        ($taxdetail->is_service_fee_enable=='1' && $taxdetail->service_fee)?array('label'=>$this->lang->line('service_fee').$service_percent_text,'label2'=>$ordertax_label,'value'=>$new_service_fee,'label_key'=>'Service Fee'):'',
                        ($deliveryPrice) ? array('label'=>$this->lang->line('delivery_charge'),'value'=>$deliveryPrice,'label_key'=>"Delivery Charge") : '',
                    ); 
                }
                /*if($used_earning > 0){
                    $priceArray[] = $wallet_discount;
                }
                //driver tip changes :: start
                if($driver_tip) {
                    $driver_tiparr = array('label'=>$this->lang->line('driver_tip'),'value'=>$driver_tip,'label_key'=>'Driver Tip');
                    array_push($priceArray, $driver_tiparr);
                }*/
                //driver tip changes :: end
                $priceArray[] = array('label'=>$this->lang->line('total'),'value'=>$total,'label_key'=>"Total");
                $add_data = array(
                    'user_id'=>($user_id) ? $user_id : '',
                    'items'=> serialize($item),
                    'table_id'=> ($table_id)?$table_id:'',
                    'restaurant_id'=>($restaurant_id) ? $restaurant_id : ''
                );
                if($cart_id == ''){
                    $cart_id = $this->api_model->addRecord('cart_detail', $add_data);
                }else{
                    $this->api_model->updateUser('cart_detail',$add_data,'cart_id',$cart_id);
                }
                //Code for check the pending unpain order :: Start
                /*$unpaid_orders = '0';
                if($order_delivery=='DineIn')
                {
                    $paid_statusarr = $this->api_model->getRecordpaidstatus($user_id,$restaurant_id);
                    if($paid_statusarr && count($paid_statusarr)>0)
                    {
                        if($paid_statusarr[0]->restaurant_id!=$restaurant_id)
                        {
                            $unpaid_orders = '1';
                        }
                    }                    
                }
                else
                {
                    $unpaid_orders = '1';
                } */
                //Code for check the pending unpain order :: End
                /*menu suggestion changes : start 19feb2021*/
                $language_slug = ($language_slug) ? $language_slug : $this->current_lang;
                $menu_item_suggestion = $this->api_model->getMenuSuggestionItems($restaurant_id_post,$language_slug,$cart_items_array,$user_timezone);
                /*menu suggestion changes : end 19feb2021*/
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array(
                        'total' => $total,
                        'cart_id' => $cart_id,
                        'table_id'=>($table_id)?$table_id:'',
                        //'wallet_money'=>$current_wallet_money,
                        'items' => $item,
                        'price' => $priceArray,
                        'coupon_id' => $coupon_id,
                        'coupon_amount' => ($coupon_amount)?$coupon_amount:'',
                        'coupon_type' => $coupon_type,
                        'coupon_name' => $name,
                        'coupon_discount' => ($coupon_discount)?$coupon_discount:'',
                        'subtotal' => $subtotal,
                        'currency_code' => $currencyDetails->currency_code,
                        'currency_symbol' => $currencyDetails->currency_symbol,
                        'delivery_charge' => ($deliveryPrice)?$deliveryPrice:'',
                        //'driver_tip' => ($driver_tip)?$driver_tip:'',
                        //'driver_tiparr' => get_driver_tip_amount(),
                        'is_apply' => $isApply,
                        'status' => $status,
                        // 'minimum_subtotal'=>$minimum_subtotal->OptionValue,
                        // 'min_redeem_point_order'=>$min_redeem_point_order->OptionValue,
                        // 'is_redeem'=>$flag,
                        'pay_first'=>$taxdetail->pay_first,
                        'pay_later'=>$taxdetail->pay_later,
                        'unpaid_orders'=>$unpaid_orders,
                        'unpaid_orders_status'=>$unpaid_ordersstatus,
                        'menu_suggestion'=>$menu_item_suggestion,
                        'message' => $messsage);
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response([
                        'total' => $total,
                        'cart_id' => $cart_id,
                        'table_id'=>($table_id)?$table_id:'',
                        //'wallet_money'=>$current_wallet_money,
                        'items' => $item,
                        'price' => $priceArray,
                        'coupon_id' => $coupon_id,
                        'coupon_amount' => ($coupon_amount)?$coupon_amount:'',
                        'coupon_type' => $coupon_type,
                        'coupon_name' => $name,
                        'coupon_discount' => ($coupon_discount)?$coupon_discount:'',
                        'subtotal' => $subtotal,
                        'currency_code' => $currencyDetails->currency_code,
                        'currency_symbol' => $currencyDetails->currency_symbol,
                        'delivery_charge' => ($deliveryPrice)?$deliveryPrice:'',
                        //'driver_tip' => ($driver_tip)?$driver_tip:'',
                        //'driver_tiparr' => get_driver_tip_amount(),
                        'is_apply' => $isApply,
                        'status' => $status,
                        // 'minimum_subtotal'=>$minimum_subtotal->OptionValue,
                        // 'min_redeem_point_order'=>$min_redeem_point_order->OptionValue,
                        // 'is_redeem'=>$flag,
                        'pay_first'=>$taxdetail->pay_first,
                        'pay_later'=>$taxdetail->pay_later,
                        'unpaid_orders'=>$unpaid_orders,
                        'unpaid_orders_status'=>$unpaid_ordersstatus,
                        'menu_suggestion'=>$menu_item_suggestion,
                        'message' => $messsage], REST_Controller::HTTP_OK); // OK
                }                
            }
            else
            {
                //Closed
                $message = $this->lang->line('restaurant_closemsg');
                if($restaurant_valid == 'na')
                {
                    //Deactivated
                    $message = $this->lang->line('restaurant_deactivemsg');
                }
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status' => 3, 'message' => $message);
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['status' => 3, 'message' => $message], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code 
                }               
            }
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => -1,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => -1,'message' => ''], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code   
            }            
        }
    }
    //get recipe
    public function getRecipes_post()
    { 
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $language_slug = $decrypted_data->language_slug;
            $recipe_search = $decrypted_data->recipe_search;
            $timing = $decrypted_data->timing;
            $count = $decrypted_data->count;
            $page_no = $decrypted_data->page_no;
            $food = $decrypted_data->food;
            $user_timezone = $decrypted_data->user_timezone;
        }else{
            $this->getLang($this->post('language_slug'));
            $language_slug = $this->post('language_slug');
            $recipe_search = $this->post('recipe_search');
            $timing = $this->post('timing');
            $count = $this->post('count');
            $page_no = $this->post('page_no');
            $food = $this->post('food');
            $user_timezone = $this->post('user_timezone');
        }

        $language_slug = ($language_slug)?$language_slug:$this->current_lang;        
        $recipes = $this->api_model->get_recipes($recipe_search,$language_slug,$count,$page_no,$food,$timing,$user_timezone);
        
        if($recipes)
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('recipes'=>$recipes['data'],'total_recipes'=>$recipes['count'],'status'=>1,'message' => $this->lang->line('record_found'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['recipes'=>$recipes['data'],'total_recipes'=>$recipes['count'],'status'=>1,'message' => $this->lang->line('record_found')], REST_Controller::HTTP_OK); // OK
            }
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status'=>0,'message' => $this->lang->line('not_found'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status'=>0,'message' => $this->lang->line('not_found')], REST_Controller::HTTP_OK); // OK  
            }            
        }
    }
    //Code for table reservation :: Start :: 08-02-2021
    //Update Pending orders
    public function updatePendingOrder_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE)
        {
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $language_slug = $decrypted_data->language_slug;
            $user_id = $decrypted_data->user_id;
            $transaction_id = $decrypted_data->transaction_id;
            
            $order_id = $decrypted_data->order_id;
            $total_rate = $decrypted_data->total_rate;
            $coupon_id = $decrypted_data->coupon_id;
            $coupon_discount = $decrypted_data->coupon_discount;
            $coupon_name = $decrypted_data->coupon_name;
            $coupon_amount = $decrypted_data->coupon_amount;
            $coupon_type = $decrypted_data->coupon_type;
            $payment_option_post = $decrypted_data->payment_option;
        }
        else
        {
            $this->getLang($this->post('language_slug'));
            $language_slug = $this->post('language_slug');
            $user_id = $this->post('user_id');
            $transaction_id = $this->post('transaction_id');
            
            $order_id = $this->post('order_id'); 
            $total_rate = $this->post('total_rate');
            $coupon_id = $this->post('coupon_id');
            $coupon_discount = $this->post('coupon_discount');
            $coupon_name = $this->post('coupon_name');
            $coupon_amount = $this->post('coupon_amount');
            $coupon_type = $this->post('coupon_type');
            $payment_option_post = $this->post('payment_option');
        }
        $tokenres = $this->api_model->checkToken($user_id);
        if($tokenres) 
        {
            if($transaction_id || $user_id){
                $update_data = array(              
                    //'order_status' =>'placed', //Hide on 21-10-2020
                    'transaction_id'=>$transaction_id,
                    'paid_status'=>'paid',
                    'order_status' => 'complete',
                    'payment_option' => $payment_option_post
                );
                $this->api_model->updatePendingOrders($user_id,$update_data);
                $message = $this->lang->line('success_update');                
            }
            if($order_id && $coupon_discount) {
                $coupon_update = array(
                    'coupon_id'=>$coupon_id,
                    'coupon_name'=>$coupon_name,
                    'coupon_amount'=>$coupon_amount,
                    'coupon_type'=>$coupon_type,
                    'coupon_discount'=>$coupon_discount,
                    'total_rate'=>$total_rate
                );
                //update order - apply coupon
                $this->api_model->updateUser('order_master',$coupon_update,'entity_id',$order_id);
                $message = $this->lang->line('success_update');
            }
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => 1,'message' => $message);
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => 1,'message' => $message], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code 
            }
        }
        else
        {
            $message = $this->lang->line('unable_update');
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => 0,'message' => $message);
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => 0,'message' => $message], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }
        } 
    }
    //get all pay later orders
    public function getPayLaterOrders_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE)
        {
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $language_slug = $decrypted_data->language_slug;
            $user_id = $decrypted_data->user_id;
            $unpaid_orders = $decrypted_data->unpaid_orders;
            $user_timezone = $decrypted_data->user_timezone;
        }
        else
        {
            $this->getLang($this->post('language_slug'));
            $language_slug = $this->post('language_slug');
            $user_id = $this->post('user_id');
            $u_orders = $this->post('unpaid_orders');
            $user_timezone = $this->post('user_timezone');           
        }
        $unpaid_orders = explode(',', $u_orders);
        $tokenres = $this->api_model->checkToken($user_id);
        if($tokenres)
        {
            $result['in_process'] = $this->api_model->getUnpaidOrderDetail('process',$user_id,$unpaid_orders,$user_timezone);  
            $result['past'] = $this->api_model->getUnpaidOrderDetail('past',$user_id,$unpaid_orders,$user_timezone); 
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('in_process'=>$result['in_process'],'past'=>$result['past'],'status'=>1,'message' => $this->lang->line('record_found'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['in_process'=>$result['in_process'],'past'=>$result['past'],'status'=>1,'message' => $this->lang->line('record_found')], REST_Controller::HTTP_OK); // OK */
            }
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => -1,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => -1,'message' => ''], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }            
        }   
    }
    //request QR Code
    public function addRequestQR_post()
    {
        $ids = '';
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE)
        {
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $language_slug = $decrypted_data->language_slug;
            $user_id = $decrypted_data->user_id;
            $table_id = $decrypted_data->table_id;
            $latitude = $decrypted_data->latitude;
            $longitude = $decrypted_data->longitude;
        }
        else
        {
            $this->getLang($this->post('language_slug'));
            $language_slug = $this->post('language_slug');
            $user_id = $this->post('user_id');
            $table_id = $this->post('table_id');
            $latitude = $this->post('latitude');
            $longitude = $this->post('longitude');
        }
        $tokenres = $this->api_model->checkToken($user_id);
        if($tokenres)
        {    
            $qr_code_detail = $this->api_model->getRecordMultipleWhere('table_master',array('entity_id'=>$table_id,'status'=>1));
            if(!$qr_code_detail) 
            {
                $message = $this->lang->line('table_not_available');
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status'=>0,'message' => $message);
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['status'=>0,'message' => $message], REST_Controller::HTTP_OK); // OK */
                }                
            }
            //New code to check the table availability :: Start
            $chktbl_availability = $this->api_model->getRecordreserveTable($table_id,$qr_code_detail->resto_entity_id);
            if($chktbl_availability>0)
            {
                $message = $this->lang->line('table_reserved_available');
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status'=>0,'message' => $message);
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['status'=>0,'message' => $message], REST_Controller::HTTP_OK); // OK */
                } 
            }
            //New code to check the table availability :: End
            
            //New code addes as per required :: Start
            $this->db->select("entity_id, name");
            $this->db->where('language_slug',$language_slug);
            $this->db->where('status',1);
            $this->db->where('entity_id',$qr_code_detail->resto_entity_id);
            $rest_result =  $this->db->get('restaurant')->first_row();
            if(!$rest_result && empty($rest_result))
            {
                $message = $this->lang->line('table_not_available');
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status'=>0,'message' => $message);
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['status'=>0,'message' => $message], REST_Controller::HTTP_OK); // OK */
                } 
            }
            //New code addes as per required :: End
            $distance = $this->api_model->getDistance($latitude,$longitude,$qr_code_detail->resto_entity_id);
            //if distance is in 100 meters then accept 0.100
            // 1 KM
            if($distance->distance <= USER_NEAR_KM) {
                $add_data = array(              
                    'user_id'=>$user_id,
                    'table_master_id' => $qr_code_detail->entity_id,
                    'status' => 'approve'
                ); 
                $status = 'approve';
                $message = $this->lang->line('accept');
            } else {
                $add_data = array(              
                    'user_id'=>$user_id,
                    'table_master_id' => $qr_code_detail->entity_id,
                    'status' => 'reject'
                );
                $status = 'reject';
                $message = $this->lang->line('reject');
            }            
            
            /*$add_content = array(
                'content_type'=>'table',
                'created_by'=>$user_id, 
                'created_date'=>date('Y-m-d H:i:s')                      
            );
            
            $ContentID = $this->api_model->addRecord('content_general',$add_content);
            $add_data['content_id'] = $ContentID;*/
            
            $request_id = $this->api_model->addRecord('table_status',$add_data);  
            $restaurant = $this->api_model->getRecord('restaurant','entity_id',$qr_code_detail->resto_entity_id);  
            //Aded below line on 22-10-2020
            $restaurant_id = $qr_code_detail->resto_entity_id;            
            $unpaid_orders = $this->api_model->getunpaid_order($user_id);            
            //Change in below code :: 22-10-2020
            
            //Code for find the main restaurant name :: Start
            $restaurant_name = $restaurant->name;
            if($restaurant->branch_entity_id>0)
            {
                $this->db->select('entity_id');
                $this->db->where('restaurant.content_id',$restaurant->branch_entity_id);
                $this->db->where('restaurant.language_slug',$language_slug);
                $check_res_cnt = $this->db->get('restaurant')->num_rows();
                if($check_res_cnt>0){
                    $this->db->select("entity_id, name");
                    $this->db->where('language_slug',$language_slug);
                    $this->db->where('status',1);
                    $this->db->where('content_id',$restaurant->branch_entity_id);
                    $rest_result =  $this->db->get('restaurant')->first_row();
                    if($rest_result->name!='' && $rest_result)
                    {
                        $restaurant_name = $rest_result->name.' ('.$restaurant->name.')';
                    }
                }
            }
            //Code for find the main restaurant name :: End
            $id_arr = $date_arr = array();
            if(count($unpaid_orders)>0){
                $ids = implode(',',array_column($unpaid_orders, 'entity_id'));
                $idos = implode(',',array_column($unpaid_orders, 'restaurant_id'));
                $table_ids = implode(',',array_column($unpaid_orders, 'table_id'));
                $id_arr = explode(",",$idos);
                $table_id_arr = explode(",",$table_ids);
                $date_arr = explode(",",implode(',',array_column($unpaid_orders, 'order_datetemp')));
            }
            $allow_dinein = '1';
            if(!empty($id_arr))
            {
                if(in_array($restaurant_id, $id_arr) && in_array($table_id, $table_id_arr))
                {
                    //Code for date validation :: Start
                    $date_str = min($date_arr);
                    if($date_str==''){
                        $date_str = $date_arr[0];
                    }
                    $date1 = date('Y-m-d',$date_str);
                    $date2 = date('Y-m-d');
                    $date1=date_create($date1);
                    $date2=date_create($date2);
                    $diff=date_diff($date1,$date2);
                    $diffval = $diff->format("%a");
                    if($diffval>0){
                        $allow_dinein = '0';
                    }
                    //Code for date validation :: End
                }
                else
                {
                    $allow_dinein = '0';
                }
            }
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('request_status' => $status,
                    'table_id' => $qr_code_detail->entity_id,
                    'restuarant_id' => $qr_code_detail->resto_entity_id,
                    'restaurant_name' => $restaurant_name,
                    'content_id' => $restaurant->content_id,
                    'unpaid_orders' => $ids,
                    'allow_dinein' => $allow_dinein,
                    'status'=>1,
                    'message' => $message);
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response([
                    'request_status' => $status,
                    'table_id' => $qr_code_detail->entity_id,
                    'restuarant_id' => $qr_code_detail->resto_entity_id,
                    'restaurant_name' => $restaurant_name,
                    'content_id' => $restaurant->content_id,
                    'unpaid_orders' => $ids,
                    'allow_dinein' => $allow_dinein,
                    'status'=>1,
                    'message' => $message
                ], REST_Controller::HTTP_OK); // OK */
            }            
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => -1,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => -1,'message' => ''], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code      
            }            
        }  
    }
    //Code for table reservation :: End :: 08-02-2021
    //new api for dineIn orders
    public function getCurrentDineInOrders_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE)
        {
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $language_slug = $decrypted_data->language_slug;
            $user_id = $decrypted_data->user_id;
            $user_timezone = $decrypted_data->user_timezone;
        }
        else
        {
            $this->getLang($this->post('language_slug'));
            $language_slug = $this->post('language_slug');
            $user_id = $this->post('user_id');
            $user_timezone = $this->post('user_timezone');
        }
        $tokenres = $this->api_model->checkToken($user_id);
        if($tokenres) 
        {
            $dinein_details = $this->api_model->getDineInOrderDetail('dinein', $user_id, $language_slug,$user_timezone);
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('dineIn' => $dinein_details, 'status' => 1, 'message' => $this->lang->line('record_found'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['dineIn' => $dinein_details, 'status' => 1, 'message' => $this->lang->line('record_found')], REST_Controller::HTTP_OK); // OK 
            }
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => -1,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => -1,'message' => ''], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            } 
        } 
    }
    //new function to apply coupon for dine in orders
    public function applyCoupon_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $user_id = $decrypted_data->user_id;
            $coupon = $decrypted_data->coupon;
            $order_delivery = $decrypted_data->order_delivery;
            $subtotal = $decrypted_data->subtotal;
            $total = $decrypted_data->total;
            $language_slug = $decrypted_data->language_slug;
            //$wallet_amount = ($decrypted_data->wallet_amount)?$decrypted_data->wallet_amount:0;
        }else{
            $this->getLang($this->post('language_slug'));
            $user_id = $this->post('user_id');
            $coupon = $this->post('coupon');
            $order_delivery = $this->post('order_delivery');
            $subtotal = $this->post('subtotal');
            $total = $this->post('total');
            $language_slug = $this->post('language_slug');
            //$wallet_amount = ($this->post('wallet_amount'))?$this->post('wallet_amount'):0;
        } 
        $tokenres = $this->api_model->checkToken($user_id);
        if($tokenres) {
            $discount = 0;
            $coupon_id = $coupon_amount = $coupon_type = $name  = $isApply = $coupon_discount = '';
            if($coupon) {
                $check = $this->api_model->checkCoupon($coupon);                
                if(!empty($check))
                {
                    $subtotalval = $subtotal; //-$wallet_amount
                    if(strtotime($check->end_date) > strtotime(date('Y-m-d H:i:s'))) {
                        if($check->max_amount < $subtotalval) { 
                            if($check->coupon_type == 'discount_on_cart') {
                                if($check->amount_type == 'Percentage') {
                                    $discount = round(($subtotal * $check->amount)/100);
                                   
                                }else if($check->amount_type == 'Amount'){
                                    $discount = $check->amount;
                                }
                                $coupon_id = $check->entity_id;  
                                $coupon_type = $check->amount_type;
                                $coupon_amount = $check->amount;  
                                $coupon_discount = abs($discount);
                                $name = $check->name;    
                                $messsage = $this->lang->line('coupon_applied');
                                $status = 1; 
                            }else if($check->coupon_type == 'free_delivery'){
                                   
                                $discount = $deliveryPrice;
                                $coupon_id = $check->entity_id;  
                                $coupon_type = $check->amount_type;
                                $coupon_amount = abs($discount);  
                                $coupon_discount = abs($discount);
                                $name = $check->name;
                                $messsage = $this->lang->line('coupon_applied');
                                $status = 1;
                            }else if($check->coupon_type == 'user_registration') {
                                $checkOrderCount = $this->api_model->checkUserCountCoupon($user_id);
                                if($checkOrderCount > 0) {
                                    $messsage = $this->lang->line('not_applied');
                                    $status = 2;
                                } else {
                                    if($check->amount_type == 'Percentage'){
                                        $discount = round(($subtotal * $check->amount)/100);
                                        
                                    }else if($check->amount_type == 'Amount'){
                                        $discount = $check->amount;
                                    }
                                    $coupon_id = $check->entity_id;  
                                    $coupon_type = $check->amount_type;
                                    $coupon_amount = $check->amount;  
                                    $coupon_discount = abs($discount);
                                    $name = $check->name;  
                                    $messsage = $this->lang->line('coupon_applied');
                                    $status = 1;   
                                }
                            }else if($check->coupon_type == 'dine_in') {
                                if($order_delivery=='DineIn') {
                                    if($check->amount_type == 'Percentage') {
                                        $discount = round(($subtotal * $check->amount)/100);
                                    }else if($check->amount_type == 'Amount') {
                                        $discount = $check->amount;
                                    } 
                                    $coupon_id = $check->entity_id;  
                                    $coupon_type = $check->amount_type;
                                    $coupon_amount = $check->amount;  
                                    $coupon_discount = abs($discount);
                                    $name = $check->name;
                                    $messsage = $this->lang->line('coupon_applied');
                                    $status = 1;
                                } else {
                                    $messsage = $this->lang->line('coupon_not_found');
                                    $status = 2;
                                }      
                            }
                        } else {
                            $messsage = $this->lang->line('not_applied');
                            $status = 2;
                        }
                    } else {
                        $messsage = $this->lang->line('coupon_expire');
                        $status = 2;
                    }
                } else {
                    $messsage = $this->lang->line('coupon_not_found');
                    $status = 2;
                }
                $total = $total - $discount;
                if($this->post('isEncryptionActive') == TRUE) {
                    $response = array('coupon_id'=>$coupon_id,'coupon_type'=>$coupon_type,'coupon_amount'=>$coupon_amount,'coupon_discount'=>$coupon_discount,'coupon_name'=>$name,'subtotal'=>$subtotal,'total_rate'=>$total,'status' => $status,'message' => $messsage);
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                } else {
                    $this->response(['coupon_id'=>$coupon_id,'coupon_type'=>$coupon_type,'coupon_amount'=>$coupon_amount,'coupon_discount'=>$coupon_discount,'coupon_name'=>$name,'subtotal'=>$subtotal,'total_rate'=>$total,'status' => $status,'message' => $messsage], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code   
                }
            }
        } else {
            if($this->post('isEncryptionActive') == TRUE) {
                $response = array('status' => -1,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            } else {
                $this->response(['status' => -1,'message' => ''], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code   
            }
        }
    }
    //sendOTP
    /*public function sendOTP_post(){
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $user_id = $decrypted_data->user_id;
            $social_media_id = $decrypted_data->social_media_id;
            $phone_number = $decrypted_data->phone_number;
            $language_slug = $decrypted_data->language_slug;
        }else{
            $this->getLang($this->post('language_slug'));
            $user_id = $this->post('user_id');
            $social_media_id = $this->post('social_media_id');
            $phone_number = $this->post('phone_number');
            $language_slug = $this->post('language_slug');
        }
        $language_slug = ($language_slug)?$language_slug:$this->current_lang;
        if(!empty($social_media_id)) {
            $fb_user_update = array('mobile_number'=>$phone_number);
            $this->api_model->updateUser('users',$fb_user_update,'social_media_id',$social_media_id);
            $login = $this->api_model->checksocial($social_media_id);
            $user_id = $login->entity_id;
        }
        //send otp start 
        $this->common_model->generateOTP($user_id);
        $user_record = $this->api_model->getRecord('users','entity_id',$user_id);
        $sms = $user_record->user_otp.$this->lang->line('your_otp');
        $mobile_numberT = ($user_record->phone_code)?$user_record->phone_code:'+1';
        $mobile_numberT = $mobile_numberT.$user_record->mobile_number;
        //$sms_data = $this->common_model->sendSmsApi($mobile_numberT,$sms);
        if($user_record->email){
            $this->common_model->sendVerifyOtpEmail($user_record->first_name,$user_record->email,$user_record->user_otp,$language_slug); //send email
        }
        //send otp end 
        
        if($this->post('isEncryptionActive') == TRUE) {
            $response = array('OTP'=>$user_record->user_otp,'status' => 1,'message' => $this->lang->line('send_otp_response'));
            $encrypted_data = $this->common_model->encrypt_data($response);
            $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
        } else {
            $this->response(['OTP'=>$user_record->user_otp,'status' => 1,'message' => $this->lang->line('send_otp_response')], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
        }
    }*/
    //soft delete user account
    public function deleteAccount_post(){
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $user_id = $decrypted_data->user_id;
        }else{
            $this->getLang($this->post('language_slug'));
            $user_id = $this->post('user_id');
        }
        $this->api_model->deleteAccount($user_id); 
        
        if($this->post('isEncryptionActive') == TRUE) {
            $response = array('status' => 1,'message' => $this->lang->line('success_delete'));
            $encrypted_data = $this->common_model->encrypt_data($response);
            $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
        } else {
            $this->response(['status' => 1,'message' => $this->lang->line('success_delete')], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
        }
    }
    public function payment_method_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE)
        {
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $language_slug = $decrypted_data->language_slug;
            $user_id = $decrypted_data->user_id;
            $currency_code = $decrypted_data->currency_code;
            $is_dine_in = $decrypted_data->is_dine_in;
            $restaurant_id = $decrypted_data->restaurant_id;
            $isLoggedIn = $decrypted_data->isLoggedIn;
        }
        else
        {
            $this->getLang($this->post('language_slug'));
            $language_slug = $this->post('language_slug');
            $user_id = $this->post('user_id');
            $currency_code = $this->post('currency_code');
            $is_dine_in = $this->post('is_dine_in');
            $restaurant_id = $this->post('restaurant_id');
            $isLoggedIn = $this->post('isLoggedIn');
        }
        if($isLoggedIn == 1){
            $tokenusr = $this->api_model->checkToken($user_id);
        } else {
            $tokenusr = true;
        }
        if($tokenusr)
        {
            $Payment_method = [];
            $restaurant_data = $this->common_model->getSingleRow('restaurant','entity_id',$restaurant_id);
            if(!empty($restaurant_data) && $restaurant_data->content_id){
                $Payment_method = $this->api_model->getPaymentMethod($currency_code, $is_dine_in,$restaurant_data->content_id);
            }
            $order_mode = (!empty($restaurant_data) && $restaurant_data->order_mode) ? $restaurant_data->order_mode : '';
            if($isLoggedIn != 1){
                foreach ($Payment_method as $key => $value) {
                    if($value->payment_gateway_slug == 'cod'){
                        array_splice($Payment_method, $key, 1);
                    }
                }
            }
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('Payment_method'=>$Payment_method,'orderMode' => $order_mode,'status' => 1,'message' => $this->lang->line('record_found'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
            }
            else
            {
                $this->response(['Payment_method'=>$Payment_method,'orderMode' => $order_mode,'status' => 1,'message' => $this->lang->line('record_found')], REST_Controller::HTTP_OK);
            }
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => 0,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
            }
            else
            {
                $this->response(['status' => 0,'message' => ''], REST_Controller::HTTP_OK);
            }
        }
    }
    /*BEGIN::Stripe Payment Method*/
    public function createPaymentMethod_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $language_slug = ($decrypted_data->language_slug)?$decrypted_data->language_slug:$this->current_lang;
            $exp_month = $decrypted_data->exp_month;
            $exp_year = $decrypted_data->exp_year;
            $cvc = $decrypted_data->cvc;
            $card_number = $decrypted_data->card_number;
            $currency = $decrypted_data->currency;
            $amount = $decrypted_data->amount;       
        }
        else
        {
            $this->getLang($this->post('language_slug'));
            $language_slug = ($this->post('language_slug'))?$this->post('language_slug'):$this->current_lang;
            $exp_month = $this->post('exp_month');
            $exp_year = $this->post('exp_year');
            $cvc = $this->post('cvc');
            $card_number = $this->post('card_number');
            $currency = $this->post('currency');
            $amount = $this->post('amount');
        }
        //Code for Create a PaymentMethod :: Start
        $stripe_detail = $this->common_model->get_payment_method_detail('stripe');
        $stripe_secret_key = ($stripe_detail->enable_live_mode) ? $stripe_detail->live_secret_key : $stripe_detail->test_secret_key;
        $headers = array (
            'Authorization: Bearer '.$stripe_secret_key,
            'Content-type: application/x-www-form-urlencoded'
        );
        $fields['card'] = array('number' => $card_number, 'exp_month' => $exp_month,'exp_year' =>$exp_year,'cvc' => $cvc);
        $fields['type'] = 'card';
        $post = array();
        $this->http_build_query_for_curl($fields,$post);
        $ch = curl_init();
        curl_setopt( $ch,CURLOPT_URL, 'https://api.stripe.com/v1/payment_methods');
        curl_setopt( $ch,CURLOPT_POST, true );
        curl_setopt( $ch,CURLOPT_HTTPHEADER, $headers );
        curl_setopt( $ch,CURLOPT_RETURNTRANSFER, true );
        curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, false );
        curl_setopt( $ch,CURLOPT_POSTFIELDS, http_build_query($post));
        $result = curl_exec($ch);
        curl_close($ch);
        //Code for Create a PaymentMethod :: End
        $result_arr = json_decode($result,true);
        if(strpos($result,"error") && !empty($result_arr['error'])){
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array(
                    'stripe_response'=>$result_arr,
                    'status' => 1,
                    'message' => $this->lang->line('payment_error')
                );
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response([
                    'stripe_response'=>$result_arr,
                    'status' => 1,
                    'message' => $this->lang->line('payment_error')
                ], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }            
        }
        else
        {
            //Code for Create a PaymentIntent :: Start    
            $fields1 = array(
                'amount' => $amount,
                'currency' => $currency,
                'payment_method_types' => ['card']
            );
            $post1 = array();
            $this->http_build_query_for_curl($fields1,$post1);
           
            $ch1 = curl_init();
            curl_setopt( $ch1,CURLOPT_URL, 'https://api.stripe.com/v1/payment_intents');
            curl_setopt( $ch1,CURLOPT_POST, true );
            curl_setopt( $ch1,CURLOPT_HTTPHEADER, $headers );
            curl_setopt( $ch1,CURLOPT_RETURNTRANSFER, true );
            curl_setopt( $ch1,CURLOPT_SSL_VERIFYPEER, false );
            curl_setopt( $ch1,CURLOPT_POSTFIELDS, http_build_query($post1));
            $result1 = curl_exec($ch1);
            curl_close($ch1);
            //Code for Create a PaymentIntent :: End
            $result1_arr = json_decode($result1,true);
            if(strpos($result1,"error") && !empty($result1_arr['error'])){
                if($this->post('isEncryptionActive') == TRUE){
                    $response = array(
                        'stripe_response'=>$result1_arr,
                        'status' => 1,
                        'message' => $this->lang->line('payment_error'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }else{
                    $this->response([
                        'stripe_response'=>$result1_arr,
                        'status' => 1,
                        'message' => $this->lang->line('payment_error')
                    ], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
            }else{
                //Code for Confirm a PaymentIntent :: Start
                $trans_id = $result1_arr['id'];
                $payment_method = $result_arr['id'];                
                //$fields2 = array('return_url' => base_url(),'payment_method'=>'pm_card_visa');
                $fields2 = array('return_url' => base_url(),'payment_method'=>$payment_method);
                $post2 = array();
                $this->http_build_query_for_curl($fields2,$post2);
                $ch2 = curl_init();
                curl_setopt( $ch2,CURLOPT_URL, 'https://api.stripe.com/v1/payment_intents/'.$trans_id.'/confirm');
                curl_setopt( $ch2,CURLOPT_POST, true );
                curl_setopt( $ch2,CURLOPT_HTTPHEADER, $headers );
                curl_setopt( $ch2,CURLOPT_RETURNTRANSFER, true );
                curl_setopt( $ch2,CURLOPT_SSL_VERIFYPEER, false );
                curl_setopt( $ch2,CURLOPT_POSTFIELDS, http_build_query($post2));
                $result2 = curl_exec($ch2);
                curl_close($ch2);
                //Code for Confirm a PaymentIntent :: End
                $result2_arr = json_decode($result2,true);
                if(strpos($result2,"error") && !empty($result2_arr['error'])){
                    if($this->post('isEncryptionActive') == TRUE){
                        $response = array('stripe_response'=>$result2_arr,
                            'status' => 1,
                            'message' => $this->lang->line('payment_error'));
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
                    }else{
                        $this->response([
                            'stripe_response'=>$result2_arr,
                            'status' => 1,
                            'message' => $this->lang->line('payment_error')
                        ], REST_Controller::HTTP_OK);
                    }
                }else{
                    if($this->post('isEncryptionActive') == TRUE){
                        $response = array(
                            'stripe_response'=>$result2_arr,
                            'status' => 1,
                            'message' => $this->lang->line('success')
                        );
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
                    }else{
                        $this->response([
                            'stripe_response'=>$result2_arr,
                            'status' => 1,
                            'message' => $this->lang->line('success')
                        ], REST_Controller::HTTP_OK);
                    }
                }
            }
        }
    }
    //Code for Retrieve a PaymentIntent :: Start
    public function checkCardPayment_post()
    {        
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $language_slug = ($decrypted_data->language_slug)?$decrypted_data->language_slug:$this->current_lang;
            $trans_id = $decrypted_data->trans_id;
        }else{
            $this->getLang($this->post('language_slug'));
            $language_slug = ($this->post('language_slug'))?$this->post('language_slug'):$this->current_lang;
            $trans_id = $this->post('trans_id');            
        }        
        $stripe_detail = $this->common_model->get_payment_method_detail('stripe');
        $stripe_secret_key = ($stripe_detail->enable_live_mode) ? $stripe_detail->live_secret_key : $stripe_detail->test_secret_key;
        //Code for Create a PaymentMethod :: Start
        $headers = array (
            'Authorization: Bearer '.$stripe_secret_key,
            'Content-type: application/x-www-form-urlencoded'
        );
        $ch = curl_init();
        curl_setopt( $ch,CURLOPT_URL, 'https://api.stripe.com/v1/payment_intents/'.$trans_id);
        curl_setopt( $ch,CURLOPT_GET, true );
        curl_setopt( $ch,CURLOPT_HTTPHEADER, $headers );
        curl_setopt( $ch,CURLOPT_RETURNTRANSFER, true );
        curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, false );
        $result = curl_exec($ch);
        curl_close($ch);
        //Code for Create a PaymentMethod :: End
        $result_arr = json_decode($result,true);
        if(strpos($result,"error") && !empty($result_arr['error'])){
            if($this->post('isEncryptionActive') == TRUE){
                $response = array('stripe_response'=>$result_arr,
                    'status' => 1,
                    'message' => $this->lang->line('payment_error'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
            }else{
                $this->response([
                    'stripe_response'=>$result_arr,
                    'status' => 1,
                    'message' => $this->lang->line('payment_error')
                ], REST_Controller::HTTP_OK);
            }
        }else{
            if($this->post('isEncryptionActive') == TRUE){
                $response = array('stripe_response'=>$result_arr,
                    'status' => 1,
                    'message' => $this->lang->line('success'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
            }else{
                $this->response([
                    'stripe_response'=>$result_arr,
                    'status' => 1,
                    'message' => $this->lang->line('success')
                ], REST_Controller::HTTP_OK);
            }           
        }
    }
    //Code for Retrieve a PaymentIntent :: End
    public function http_build_query_for_curl( $arrays, &$new = array(), $prefix = null )
    {
        if(is_object($arrays)){
            $arrays = get_object_vars( $arrays );
        }
        foreach( $arrays AS $key => $value ){
            $k = isset($prefix)?$prefix.'['.$key.']':$key;
            if(is_array( $value ) OR is_object($value)){
                $this->http_build_query_for_curl($value,$new,$k);
            }
            else
            {
                $new[$k] = $value;
            }
        }
    }
    /*END::Stripe Payment Method*/
    /*BEGIN::Paypal Payment Method*/
    public function paypalAccessToken_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $language_slug = $decrypted_data->language_slug;
        }else{
            $this->getLang($this->post('language_slug'));
            $language_slug = $this->post('language_slug');
        }
        $paypal_detail = $this->common_model->get_payment_method_detail('paypal');
        if($paypal_detail->enable_live_mode){
            $paypal_client_id = $paypal_detail->live_client_id;
            $paypal_client_secret = $paypal_detail->live_client_secret;
            $paypal_url_v1 = LIVE_PAYPAL_URL_V1;
            $paypal_url_v2 = LIVE_PAYPAL_URL_V2;
        }else{
            $paypal_client_id = $paypal_detail->sandbox_client_id;
            $paypal_client_secret = $paypal_detail->sandbox_client_secret;
            $paypal_url_v1 = SANDBOX_PAYPAL_URL_V1;
            $paypal_url_v2 = SANDBOX_PAYPAL_URL_V2;
        }
        $basic_token = base64_encode($paypal_client_id.":".$paypal_client_secret);
        $headers = array (
            'Authorization: Basic '. $basic_token,
            'Content-Type: application/x-www-form-urlencoded'
        );
        #Send Reponse To FireBase Server
        $ch = curl_init();
        curl_setopt( $ch,CURLOPT_URL, $paypal_url_v1."oauth2/token" );
        curl_setopt( $ch,CURLOPT_POST, true );
        curl_setopt( $ch,CURLOPT_HTTPHEADER, $headers );
        curl_setopt( $ch,CURLOPT_RETURNTRANSFER, true );
        curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, false );
        curl_setopt( $ch,CURLOPT_POSTFIELDS, "grant_type=client_credentials");
        $result = curl_exec($ch);
        curl_close($ch);
        $result_arr = json_decode($result,true);
        if((strpos($result,"400") || strpos($result,"Bad Request")) && $result_arr['access_token']!=''){
            $result_arr['error'] = "error";
        }else{    
            $result_arr = json_decode($result,true);
        }
        if($result_arr['error']=='error'){
            if($this->post('isEncryptionActive') == TRUE){
                $response = array('status' => 0,'payment_details' => $result,'message' => $this->lang->line('payment_error'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
            }else{
                $this->response([
                    'status' => 0,
                    'payment_details' => $result,
                    'message' => $this->lang->line('payment_error')
                ], REST_Controller::HTTP_OK);
            }
        }else{
            $payment_details = array(
                'PAYPAL_URL'=>$paypal_url_v2,
                'access_token'=>$result_arr['access_token'],
                'token_type'=>$result_arr['token_type'],
                'expires_in'=>$result_arr['expires_in']
            );
            if($this->post('isEncryptionActive') == TRUE){
                $response = array('status' => 1,'payment_details' => $payment_details,'message' => $this->lang->line('success'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
            }else{
                $this->response(['status' => 1,'payment_details' => $payment_details,'message' => $this->lang->line('success')], REST_Controller::HTTP_OK);
            }
        }
    }
    /*END::Paypal Payment Method*/
    public function online_payment_post()
    {
        ini_set('display_errors', 0);
        ini_set('display_startup_errors', 0);
        error_reporting(0);
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $language_slug = $decrypted_data->language_slug;
            $user_id = $decrypted_data->user_id;
            $payment_method = $decrypted_data->payment_method;
            $order_id = $decrypted_data->order_id;
            $total = $decrypted_data->total;
            $currency = $decrypted_data->currency;
            $exp_month = $decrypted_data->exp_month;
            $exp_year = $decrypted_data->exp_year;
            $cvc = $decrypted_data->cvc;
            $card_number = $decrypted_data->card_number;
            $isLoggedIn = $decrypted_data->isLoggedIn;
        }
        else
        {
            $this->getLang($this->post('language_slug'));
            $language_slug = $this->post('language_slug');
            $user_id = $this->post('user_id');
            $payment_method = $this->post('payment_method');
            $order_id = $this->post('order_id');
            $total = $this->post('total');
            $currency = $this->post('currency');
            $exp_month = $this->post('exp_month');
            $exp_year = $this->post('exp_year');
            $cvc = $this->post('cvc');
            $card_number = $this->post('card_number');
            $isLoggedIn = $this->post('isLoggedIn');
        }
        if($isLoggedIn == 1){
            $tokenusr = $this->api_model->checkToken($user_id);
        } else {
            $tokenusr = true;
        }
        if($tokenusr)
        {
            // Code for Stripe Payment :: Start
            if(strtolower($payment_method) == 'stripe'){
                $stripe_detail = $this->common_model->get_payment_method_detail('stripe');
                $stripe_secret_key = ($stripe_detail->enable_live_mode) ? $stripe_detail->live_secret_key : $stripe_detail->test_secret_key;
                $headers = array (
                    'Authorization: Bearer '.$stripe_secret_key,
                    'Content-type: application/x-www-form-urlencoded'
                );
                $fields = array(
                    'type' => 'card',
                    'card' => [
                        'number' => $card_number,
                        'exp_month' => $exp_month,
                        'exp_year' => $exp_year,
                        'cvc' => $cvc 
                    ]
                );
                $post = array();
                $this->http_build_query_for_curl($fields,$post);    
                $stripe_card_details = $this->initiate_curl_call($headers, 'https://api.stripe.com/v1/payment_methods', $post);
                if(empty($stripe_card_details['error'])){
                    $fields1 = array(
                        'amount' => $total,
                        'currency' => $currency,
                        'payment_method_types' => ['card']
                    );
                    $post1 = array();
                    $this->http_build_query_for_curl($fields1,$post1);
                    $stripe_payment_initiate = $this->initiate_curl_call($headers, 'https://api.stripe.com/v1/payment_intents', $post1);
                    if(empty($stripe_payment_initiate['error'])){
                        $trans_id = $stripe_payment_initiate['id'];
                        $payment_method = $stripe_card_details['id'];
                        $fields2 = array('return_url' => base_url(),'payment_method'=>$payment_method);
                        $post2 = array();
                        $this->http_build_query_for_curl($fields2,$post2);
                        $stripe_payment_confirm = $this->initiate_curl_call($headers, 'https://api.stripe.com/v1/payment_intents/'.$trans_id.'/confirm', $post2);
                        if(empty($stripe_payment_confirm['error'])){
                            if($this->post('isEncryptionActive') == TRUE){
                                $response = array(
                                    'stripe_response'=>$stripe_payment_confirm,
                                    'status' => 1,
                                    'message' => $this->lang->line('success')
                                );
                                $encrypted_data = $this->common_model->encrypt_data($response);
                                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
                            }
                            else
                            {
                                $this->response([
                                    'stripe_response'=>$stripe_payment_confirm,
                                    'status' => 1,
                                    'message' => $this->lang->line('success')
                                ], REST_Controller::HTTP_OK);
                            }
                        }
                        else
                        {
                            if($this->post('isEncryptionActive') == TRUE){
                                $response = array('stripe_response'=>$stripe_payment_confirm,
                                    'status' => 1,
                                    'message' => $this->lang->line('payment_error'));
                                $encrypted_data = $this->common_model->encrypt_data($response);
                                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
                            }else{
                                $this->response([
                                    'stripe_response'=>$stripe_payment_confirm,
                                    'status' => 1,
                                    'message' => $this->lang->line('payment_error')
                                ], REST_Controller::HTTP_OK);
                            }
                        }
                    }else{
                        if($this->post('isEncryptionActive') == TRUE){
                            $response = array(
                                'stripe_response'=>$stripe_payment_initiate,
                                'status' => 1,
                                'message' => $this->lang->line('payment_error'));
                            $encrypted_data = $this->common_model->encrypt_data($response);
                            $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
                        }else{
                            $this->response([
                                'stripe_response'=>$stripe_payment_initiate,
                                'status' => 1,
                                'message' => $this->lang->line('payment_error')
                            ], REST_Controller::HTTP_OK);
                        }
                    }
                }else{
                    if($this->post('isEncryptionActive') == TRUE){
                        $response = array(
                            'stripe_response'=>$stripe_card_details,
                            'status' => 1,
                            'message' => $this->lang->line('payment_error')
                        );
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
                    }else{
                        $this->response([
                            'stripe_response'=>$stripe_card_details,
                            'status' => 1,
                            'message' => $this->lang->line('payment_error')
                        ], REST_Controller::HTTP_OK);
                    }
                }
            }else if(strtolower($payment_method) == 'paypal'){
                $paypal_detail = $this->common_model->get_payment_method_detail('paypal');
                if($paypal_detail->enable_live_mode){
                    $paypal_client_id = $paypal_detail->live_client_id;
                    $paypal_client_secret = $paypal_detail->live_client_secret;
                    $paypal_url_v1 = LIVE_PAYPAL_URL_V1;
                    $paypal_url_v2 = LIVE_PAYPAL_URL_V2;
                }else{
                    $paypal_client_id = $paypal_detail->sandbox_client_id;
                    $paypal_client_secret = $paypal_detail->sandbox_client_secret;
                    $paypal_url_v1 = SANDBOX_PAYPAL_URL_V1;
                    $paypal_url_v2 = SANDBOX_PAYPAL_URL_V2;
                }
                $basic_token = base64_encode($paypal_client_id.":".$paypal_client_secret);
                $headers = array (
                    'Authorization: Basic '. $basic_token,
                    'Content-Type: application/x-www-form-urlencoded'
                );
                $paypal_access_token = $this->initiate_curl_call($headers, $paypal_url_v1."oauth2/token", '', '', 'paypal');
                if(empty($paypal_access_token['error'])){
                    $payment_details = array(
                        'PAYPAL_URL'=>$paypal_url_v2,
                        'access_token'=>$paypal_access_token['access_token'],
                        'token_type'=>$paypal_access_token['token_type'],
                        'expires_in'=>$paypal_access_token['expires_in']
                    );
                    if($this->post('isEncryptionActive') == TRUE){
                        $response = array('status' => 1,'payment_details' => $payment_details,'message' => $this->lang->line('success'));
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
                    }else{
                        $this->response(['status' => 1,'payment_details' => $payment_details,'message' => $this->lang->line('success')], REST_Controller::HTTP_OK);
                    }
                }else{
                    if($this->post('isEncryptionActive') == TRUE){
                        $response = array('status' => 0,'payment_details' => $result,'message' => $this->lang->line('payment_error'));
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
                    }else{
                        $this->response([
                            'status' => 0,
                            'payment_details' => $result,
                            'message' => $this->lang->line('payment_error')
                        ], REST_Controller::HTTP_OK);
                    }
                }
            }else{
                // $this->api_model->deleteData('order_master','entity_id',$order_id);
                if($this->post('isEncryptionActive') == TRUE){
                    $response = array('status' => 0,'payment_details' => '','message' => $this->lang->line('payment_error'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
                }else{
                    $this->response(['status' => 0,'payment_details' => '','message' => $this->lang->line('payment_error')], REST_Controller::HTTP_OK);
                }
            }
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => -1,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
            }
            else
            {
                $this->response(['status' => -1,'message' => ''], REST_Controller::HTTP_OK);
            }
        }
        
    }
    //Curl code :: Start
    public function initiate_curl_call($headers = [], $CURLOPT_URL, $post_fields = [], $fields = [], $payment_method = '')
    {   
        $response_array = array();
        if(!empty($headers) && trim($CURLOPT_URL)!=''){
            $ch = curl_init();
            curl_setopt( $ch,CURLOPT_URL, $CURLOPT_URL);
            curl_setopt( $ch,CURLOPT_POST, true );
            curl_setopt( $ch,CURLOPT_HTTPHEADER, $headers );
            curl_setopt( $ch,CURLOPT_RETURNTRANSFER, true );
            curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, false );
            if(!empty($payment_method) && $payment_method == 'paypal'){
                curl_setopt( $ch,CURLOPT_POSTFIELDS, "grant_type=client_credentials");
            }
            if(!empty($fields)){
                curl_setopt( $ch,CURLOPT_POSTFIELDS, json_encode($fields));
            }
            if(!empty($post_fields)){
                curl_setopt( $ch,CURLOPT_POSTFIELDS, http_build_query($post_fields));
            }            
            $result = curl_exec($ch);
            curl_close($ch);
            $result = json_decode($result,true);            
            if(!empty($payment_method) && $payment_method == 'paypal'){
                if($result['error'] || $result['Bad Request'] || $result['access_token'] == '')
                {
                    $response_array['error'] = "error";
                }
                else{
                    $response_array = $result;
                }
            }else{
                if($result['error'] || $result['field_errors']){
                    $response_array['error'] = $result['error'];
                }else{
                    $response_array = $result;
                }
            }
        }
        return $response_array;
    }
    //delivery zone issue :: start
    //check lat long exist in area
    public function checkGeoFence($latitude,$longitude,$price_charge,$restaurant_id)
    {
        $this->db->select('entity_id,content_id');
        $this->db->where('entity_id',$restaurant_id);        
        $resultcont = $this->db->get('restaurant')->first_row();
        
        $result = $this->api_model->checkGeoFence('delivery_charge','restaurant_id',$resultcont->content_id);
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
                if(!empty($output['delivery_charge'])) {
                    return $output;
                    exit;
                }
            }
        }
        return $output;
    }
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
            $price_arr = array('delivery_charge'=>$oddNodes ,'additional_delivery_charge'=>$additional_delivery_charge);
            return $price_arr;
            //check 3 :: end
        }
        $oddNodes = ($oddNodes)?$price_charge:$oddNodes;
        $price_arr = array('delivery_charge'=>$oddNodes ,'additional_delivery_charge'=>$additional_delivery_charge);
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
    //cancel order :: start
    public function cancelOrder_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $language_slug = $decrypted_data->language_slug;
            $user_id = $decrypted_data->user_id;
            $order_id = $decrypted_data->order_id;
            $cancel_reason = $decrypted_data->cancel_reason;
            $other_reason = $decrypted_data->other_reason;
            $user_timezone = $decrypted_data->user_timezone;
        }else{
            $this->getLang($this->post('language_slug'));
            $language_slug = $this->post('language_slug');
            $user_id = $this->post('user_id');
            $order_id = $this->post('order_id');
            $cancel_reason = $this->input->post('cancel_reason');
            $other_reason = $this->input->post('other_reason');
            $user_timezone = $this->post('user_timezone');
        }
        $tokenres = $this->api_model->checkToken($user_id);
        $language_slug = ($language_slug) ? $language_slug : $this->current_lang;
        if($tokenres){
            $order_exist = $this->api_model->getRecord('order_master','entity_id',$order_id);
            $reason = ($cancel_reason)?$cancel_reason:(($other_reason)?$other_reason:'');

            if(!empty($order_exist) && $reason!='') {
                $order_status = 'cancel';
                $this->db->set('order_status',$order_status)->where('entity_id',$order_id)->update('order_master');
                $this->db->set('cancel_reason',$reason)->where('entity_id',$order_id)->update('order_master');

                $current_date = $this->common_model->setZonebaseDateTime(date('Y-m-d H:i:s'),$user_timezone);
                $status_created_by ='Customer';
                $addData = array(
                        'order_id'=>$order_id,
                        'order_status'=>$order_status,
                        'time'=>date('Y-m-d H:i:s',strtotime($current_date)),
                        'status_created_by'=>$status_created_by
                    );
                $order_detail_id = $this->api_model->addRecord('order_status',$addData);
                $order_status = 'order_canceled';
                $this->db->set('is_updateorder','0')->where('entity_id',$order_detail_id)->update('order_detail');
                //save other reason :: start
                if(!empty($other_reason)) {
                    $other_reason_content = array(
                        'content_type' => 'cancel_reject_reason',
                        'created_by' => $user_id,
                        'created_date' => date('Y-m-d H:i:s',strtotime($current_date))
                    );
                    $ContentID = $this->api_model->addRecord('content_general',$other_reason_content);
                    $other_reason_arr = array(
                        'reason' => $other_reason,
                        'reason_type' => 'cancel',
                        'user_type' => 'Customer',
                        'content_id' => $ContentID,
                        'status'=>0,
                        'language_slug' => $language_slug,
                        'created_by' => $user_id
                    );
                    $this->api_model->addRecord('cancel_reject_reasons',$other_reason_arr);
                }
                //save other reason :: end
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status' => 1,'message' => $this->lang->line('cancel_order_success_msg'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['status' => 1,'message' => $this->lang->line('cancel_order_success_msg')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
                }
            } else {
                if(empty($order_exist)) {
                    if($this->post('isEncryptionActive') == TRUE){
                        $response = array('status' => 0,'message' => $this->lang->line('not_found'));
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
                    }else{
                        $this->response(['status' => 0,'message' => $this->lang->line('not_found')], REST_Controller::HTTP_OK);
                    }
                } else {
                    if($this->post('isEncryptionActive') == TRUE){
                        $response = array('status' => 0,'message' => $this->lang->line('select_cancel_reason'));
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
                    }else{
                        $this->response(['status' => 0,'message' => $this->lang->line('select_cancel_reason')], REST_Controller::HTTP_OK);
                    }
                }
            }
        } else {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => -1,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => -1,'message' => ''], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }            
        }
    }
    //cancel order :: end

    /*Begin::FAQs API*/
    public function FAQs_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE)
        {
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $language_slug = $decrypted_data->language_slug;
        }
        else
        {
            $this->getLang($this->post('language_slug'));
            $language_slug = $this->post('language_slug');
        }
        $faq_data = $this->api_model->get_faq_list($language_slug);
        if($faq_data['data']){
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array(
                    'result'=>$faq_data['data'],
                    'total'=>$faq_data['count'],
                    'status' => 1,
                    'message' => $this->lang->line('record_found')
                );
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
            }else{
                $this->response([
                    'result'=>$faq_data['data'],
                    'total'=>$faq_data['count'],
                    'status' => 1,
                    'message' => $this->lang->line('record_found')
                ], REST_Controller::HTTP_OK);
            }
        }else{
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => 0,'message' => $this->lang->line('not_found'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => 0,'message' => $this->lang->line('not_found')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }            
        }
    }
    /*End::FAQs API*/
    //table reservation changes :: start
    //book table
    public function bookTable_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $user_id = $decrypted_data->user_id;
            $booking_date = $decrypted_data->booking_date;
            $start_time = $decrypted_data->start_time;
            $end_time = $decrypted_data->end_time;
            $user_name = $decrypted_data->user_name;
            $no_of_people = $decrypted_data->no_of_people;
            $restaurant_id = $decrypted_data->restaurant_id;
            $user_timezone = $decrypted_data->user_timezone;
            $additional_request = $decrypted_data->additional_request;
        }else{
            $this->getLang($this->post('language_slug'));
            $user_id = $this->post('user_id');
            $booking_date = $this->post('booking_date');
            $start_time = $this->post('start_time');
            $end_time = $this->post('end_time');
            $user_name = $this->post('user_name');
            $no_of_people = $this->post('no_of_people');
            $restaurant_id = $this->post('restaurant_id');
            $user_timezone = $this->post('user_timezone');
            $additional_request = $this->post('additional_request');
        }
        $tokenres = $this->api_model->checkToken($user_id);    
        if($tokenres){
            if($booking_date != '' && $no_of_people != '')
            {
                $current_date_time = date('Y-m-d H:i:s');
                $booking_date = date('Y-m-d',strtotime($booking_date));
                $start_time = date('H:i',strtotime($this->common_model->setZonebaseDateTime($start_time,$user_timezone)));
                $end_time = date('H:i',strtotime($this->common_model->setZonebaseDateTime($end_time,$user_timezone)));

                $resto_content_id = $this->api_model->getResContentId($restaurant_id);
                $add_data = array(
                    'user_id' => $user_id,
                    'restaurant_content_id' => $resto_content_id,
                    'user_name' => $user_name,
                    'no_of_people' => $no_of_people,
                    'booking_date' => $booking_date,
                    'start_time' => $start_time,
                    'end_time' => $end_time,
                    'booking_status' => 'awaiting',
                    'additional_request'=>($additional_request)?$additional_request:NULL,
                    'created_by' => $user_id,
                    'created_date'=> $current_date_time
                ); 
                $event_id = $this->api_model->addRecord('table_booking',$add_data); 
                
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status' => 1, 'message' => $this->lang->line('success_add'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['status' => 1, 'message' => $this->lang->line('success_add')], REST_Controller::HTTP_OK); // OK  
                }
            }
            else
            {
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status' => 0, 'message' => $this->lang->line('not_found'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['status' => 0, 'message' => $this->lang->line('not_found')], REST_Controller::HTTP_OK); // OK  
                }
            }
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => -1,'message' => '');
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => -1,'message' => ''], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code   
            }            
        }    
    }
    //table avalability
    public function checkTableBookingAvailability_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $language_slug = $decrypted_data->language_slug;
            $booking_date = $decrypted_data->booking_date;
            $start_time = $decrypted_data->start_time;
            $end_time = $decrypted_data->end_time;
            $no_of_people = $decrypted_data->no_of_people;
            $restaurant_id = $decrypted_data->restaurant_id;
            $user_timezone = $decrypted_data->user_timezone;
        }else{
            $this->getLang($this->post('language_slug'));
            $language_slug = $this->post('language_slug');
            $booking_date = $this->post('booking_date');
            $start_time = $this->post('start_time');
            $end_time = $this->post('end_time');
            $no_of_people = $this->post('no_of_people');
            $restaurant_id = $this->post('restaurant_id');
            $user_timezone = $this->post('user_timezone');
        }
        $language_slug = ($language_slug)?$language_slug:$this->current_lang;
        if($booking_date != '' && $no_of_people != ''){
            $booking_date = date('Y-m-d',strtotime($booking_date));

            $current_time = date('H:i');
            $current_time = date('H:i',strtotime($this->common_model->getZonebaseCurrentTime($current_time,$user_timezone)));

            $current_date = date('Y-m-d');
            $current_date = date('Y-m-d',strtotime($this->common_model->getZonebaseCurrentTime($current_date,$user_timezone)));

            if(date('H:i',strtotime($start_time)) >= date('H:i',strtotime($end_time))) {
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status'=>0,'message' => $this->lang->line('start_less_than_end_time'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                } else {
                    $this->response(['status'=>0,'message' => $this->lang->line('start_less_than_end_time')], REST_Controller::HTTP_OK); // OK      
                }
            } else if($booking_date == $current_date && date($start_time) < date($current_time)) {
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status'=>0,'message' => $this->lang->line('greater_than_current_time'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                } else {
                    $this->response(['status'=>0,'message' => $this->lang->line('greater_than_current_time')], REST_Controller::HTTP_OK); // OK      
                }                
            } else {
                $check = $this->api_model->getTableBookingAvailability($booking_date, $start_time, $end_time, $no_of_people, $restaurant_id, $user_timezone, $language_slug);

                date_default_timezone_set(default_timezone);//set default time zone
                if($check)
                {
                    if($check == 'booking_available'){
                        $status = 1;
                        $msg = $this->lang->line($check);
                    } else if($check == 'booking_not_available_time') {
                        $status = 0;
                        //$msg = sprintf($this->lang->line($check), $booking_date);
                        $msg = $this->lang->line($check);
                    } else if($check == 'restaurant_closed') {
                        $status = 0;
                        $msg = $this->lang->line($check);
                        //$msg = sprintf($this->lang->line($check), $booking_date);
                    } else if($check['msg'] == 'booking_not_available_capacity') {
                        $status = 0;
                        if($check['remaining_capacity']){
                            $msg = sprintf($this->lang->line($check['err_msg']), $check['remaining_capacity']);
                        } else {
                            $msg = $this->lang->line($check['err_msg']);
                        }
                    } else if($check['msg'] == 'min_capacity_validation') {
                        $status = 0;
                        $msg = sprintf($this->lang->line($check['err_msg']), $check['minimum_capacity']);
                    }
                    if($this->post('isEncryptionActive') == TRUE)
                    {
                        $response = array('status'=>$status,'message' => $msg);
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                    }
                    else
                    {
                        $this->response(['status'=>$status,'message' => $msg], REST_Controller::HTTP_OK); // OK  
                    }                    
                }
                else
                {
                    if($this->post('isEncryptionActive') == TRUE)
                    {
                        $response = array('status'=>0,'message' => $this->lang->line('booking_not_available'));
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                    }
                    else
                    {
                        $this->response(['status'=>0,'message' => $this->lang->line('booking_not_available')], REST_Controller::HTTP_OK); // OK  
                    }                    
                }  
            }
        }
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => 0, 'message' => $this->lang->line('not_found'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => 0, 'message' => $this->lang->line('not_found')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }            
        }
    }
    //table reservation changes :: end
    public function forgotpassword_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $phone_code = $decrypted_data->phone_code;
            $phone_number = $decrypted_data->phone_number;
        }else{
            $this->getLang($this->post('language_slug'));
            $phone_code = $this->post('phone_code');
            $phone_number = $this->post('phone_number');
        }
        if(!empty($phone_code) && !empty($phone_number)) {
            $checkRecord = $this->api_model->getRecordMultipleWhere('users', array('phone_code' => $phone_code, 'mobile_number'=>$phone_number,'user_type' => 'User', 'status' => 1));
            if(!empty($checkRecord))
            {
                if($checkRecord->is_deleted == 1){
                    if($this->post('isEncryptionActive') == TRUE)
                    {
                        $response = array('user_id'=>$checkRecord->entity_id, 'PhoneNumber'=>$checkRecord->mobile_number, 'status' => 0, 'is_deleted'=>1, 'message' => $this->lang->line('acc_validation_forgt_pass_phn'));
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                    }
                    else
                    {
                        $this->response(['user_id'=>$checkRecord->entity_id, 'PhoneNumber'=>$checkRecord->mobile_number, 'status' => 0, 'is_deleted'=>1, 'message' => $this->lang->line('acc_validation_forgt_pass_phn')], REST_Controller::HTTP_OK);
                    }
                }else if($checkRecord->active == 1){
                    // create random password.
                    /*$new_password = random_string('alnum', 6);
                    $update_pwd = array(
                        'password' => md5(SALT.$new_password),
                    );
                    $this->api_model->updateMultipleWhere('users', array('phone_code' => $phone_code, 'mobile_number'=>$phone_number,'user_type' => 'User', 'status' => 1), $update_pwd);*/

                    //send otp start
                    //in phn no
                   /* $this->common_model->generateOTP($checkRecord->entity_id);
                    $user_record = $this->api_model->getRecord('users','entity_id',$checkRecord->entity_id);
                    $sms = $user_record->user_otp.$this->lang->line('otp_forgot_pwd');
                    $mobile_numberT = ($user_record->phone_code)?$user_record->phone_code:'+1';
                    $mobile_numberT = $mobile_numberT.$user_record->mobile_number;
                    //$sms_data = $this->common_model->sendSmsApi($mobile_numberT,$sms);
                    //in email
                    $user_lang_slug = $this->current_lang;
                    $email_template = $this->db->get_where('email_template',array('email_slug'=>'forgot-password-otp','language_slug'=>$user_lang_slug))->first_row();        
                    $arrayData = array('FirstName'=>$user_record->first_name,'your_otp'=>$user_record->user_otp);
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
                    $this->email->to($user_record->email);
                    $this->email->subject($email_template->subject);
                    $this->email->message($EmailBody);
                    $this->email->send();*/
                    //send otp end

                    if($this->post('isEncryptionActive') == TRUE)
                    {
                        $response = array('user_id'=>$checkRecord->entity_id, 'status' => 1, 'message' => $this->lang->line('send_otp_resp_forgot_pwd'));
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                    }
                    else
                    {
                        $this->response(['user_id'=>$checkRecord->entity_id, 'status' => 1, 'message' => $this->lang->line('send_otp_resp_forgot_pwd')], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                    }
                } else {
                    if($this->post('isEncryptionActive') == TRUE)
                    {
                        $response = array('status' => 0,'active' => false, 'message' => $this->lang->line('login_deactive'));
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                    }
                    else
                    {
                        $this->response(['status' => 0,'active' => false, 'message' => $this->lang->line('login_deactive')], REST_Controller::HTTP_OK);
                    }
                }                
            }
            else
            {
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status' => 0,'message' => $this->lang->line('user_not_found_phn'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['status' => 0,'message' => $this->lang->line('user_not_found_phn')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
                }               
            }
        } 
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => 0,'message' => $this->lang->line('enter_reg_phn'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => 0,'message' => $this->lang->line('enter_reg_phn')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }            
        }
    }
    // Forgot Password
    public function forgotpasswordViaResetLink_post()
    {
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $email = strtolower($decrypted_data->Email);
        }else{
            $this->getLang($this->post('language_slug'));
            $email = strtolower($this->post('Email'));
        }
        if(!empty($email)) {
            $checkRecord = $this->api_model->getRecordMultipleWhere('users', array('email' => $email,'user_type' => 'User', 'status' => 1));
            if(!empty($checkRecord))
            {
                if($checkRecord->is_deleted == 1){
                    if($this->post('isEncryptionActive') == TRUE)
                    {
                        $response = array('user_id'=>$checkRecord->entity_id, 'PhoneNumber'=>$checkRecord->mobile_number, 'status' => 0, 'is_deleted'=>1, 'message' => $this->lang->line('acc_validation_forgt_pass'));
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                    }
                    else
                    {
                        $this->response(['user_id'=>$checkRecord->entity_id, 'PhoneNumber'=>$checkRecord->mobile_number, 'status' => 0, 'is_deleted'=>1, 'message' => $this->lang->line('acc_validation_forgt_pass')], REST_Controller::HTTP_OK);
                    }
                }else if($checkRecord->active == 1){
                    // confirmation link
                    if($email){
                        $verificationCode = random_string('alnum', 20).$checkRecord->entity_id.random_string('alnum', 5);
                        $user_lang_slug = $this->current_lang;
                        $confirmationLink = '<a href="'.base_url().'user/reset/'.$verificationCode.'/'.$user_lang_slug.'" style="text-decoration:underline;">'.$this->lang->line('here').'</a>';   
                        $email_template = $this->db->get_where('email_template',array('email_slug'=>'forgot-password','language_slug'=>$user_lang_slug))->first_row();        
                        $arrayData = array('FirstName'=>$checkRecord->first_name,'ForgotPasswordLink'=>$confirmationLink);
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
                        $this->email->to($email);
                        $this->email->subject($email_template->subject);
                        $this->email->message($EmailBody);
                        $this->email->send();
                        
                        // update verification code
                        $addata = array('email_verification_code'=>$verificationCode);
                        $this->api_model->updateUser('users',$addata,'entity_id',$checkRecord->entity_id); 
                    }
                    if($this->post('isEncryptionActive') == TRUE)
                    {
                        $response = array('status' => 1,'message' => $this->lang->line('forgot_success'));
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                    }
                    else
                    {
                        $this->response(['status' => 1,'message' => $this->lang->line('forgot_success')], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                    }
                } else {
                    if($this->post('isEncryptionActive') == TRUE)
                    {
                        $response = array('status' => 0,'active' => false, 'message' => $this->lang->line('login_deactive'));
                        $encrypted_data = $this->common_model->encrypt_data($response);
                        $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                    }
                    else
                    {
                        $this->response(['status' => 0,'active' => false, 'message' => $this->lang->line('login_deactive')], REST_Controller::HTTP_OK);
                    }
                }                
            }
            else
            {
                if($this->post('isEncryptionActive') == TRUE)
                {
                    $response = array('status' => 0,'message' => $this->lang->line('user_not_found'));
                    $encrypted_data = $this->common_model->encrypt_data($response);
                    $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
                }
                else
                {
                    $this->response(['status' => 0,'message' => $this->lang->line('user_not_found')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
                }               
            }
        } 
        else
        {
            if($this->post('isEncryptionActive') == TRUE)
            {
                $response = array('status' => 0,'message' => $this->lang->line('enter_reg_email'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
            }
            else
            {
                $this->response(['status' => 0,'message' => $this->lang->line('enter_reg_email')], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
            }            
        }
    }
}