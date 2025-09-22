<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require APPPATH . 'libraries/REST_Controller.php';
class General_api extends REST_Controller {
    function __construct(){
        parent::__construct();
    }
    public function getLang($language_slug)
    {
        if($language_slug){
            $languages = $this->common_model->get_languages($language_slug);
            $this->current_lang = $languages->language_slug;
            $this->lang->load('messages_lang', $languages->language_directory);
        } else {
            $default_lang = $this->common_model->getdefaultlang();
            $this->current_lang = $default_lang->language_slug;
            $this->lang->load('messages_lang', $default_lang->language_directory);
        }
    }
    // Get active languages
    public function language_list_post(){
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
        }else{
            $this->getLang($this->post('language_slug'));
        }
        $language_list = $this->common_model->list_available_languages();
        $language_file = $this->common_model->getLanguageFileMobileApp();
        if($language_list){
            if($this->post('isEncryptionActive') == TRUE){
                $response = array(
                    'language_list' => $language_list,
                    'language_file' => $language_file,
                    'status' => 1,
                    'message' => $this->lang->line('record_found')
                );
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
            }else{
                $this->response([
                    'language_list' => $language_list,
                    'language_file' => $language_file,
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
    // Get cancel/reject reasons
    public function cancel_reject_reason_list_post(){
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $language_slug = $decrypted_data->language_slug;
            $reason_type = $decrypted_data->reason_type;
            $user_type = $decrypted_data->user_type;
        }else{
            $this->getLang($this->post('language_slug'));
            $language_slug = $this->post('language_slug');
            $reason_type = $this->post('reason_type');
            $user_type = $this->post('user_type');
        }
        $reason_list = $this->common_model->list_cancel_reject_reasons($reason_type, $language_slug, $user_type);
        if($reason_list){
            if($this->post('isEncryptionActive') == TRUE){
                $response = array(
                    'reason_list' => $reason_list,
                    'status' => 1,
                    'message' => $this->lang->line('record_found')
                );
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
            }else{
                $this->response([
                    'reason_list' => $reason_list,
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
    // Get CMS Pages
    public function getCMSPage_post()
    {    
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $cms_slug = $decrypted_data->cms_slug;
            $language_slug = $decrypted_data->language_slug;
        }else{
            $this->getLang($this->post('language_slug'));
            $cms_slug = $this->post('cms_slug');
            $language_slug = $this->post('language_slug');
        }
        $language_slug = ($language_slug)?$language_slug:$this->current_lang;
        $cmsData = $this->common_model->getCMSRecord('cms', $cms_slug, $language_slug);

        $this->db->select('OptionValue');
        $phone_code = $this->db->get_where('system_option',array('OptionSlug'=>'phone_code'))->first_row();
        $phone_code = $phone_code->OptionValue; 
        if ($cmsData){            
            if($this->post('isEncryptionActive') == TRUE){
                $response = array(
                    'cmsData'=>$cmsData,
                    'phone_code'=>$phone_code,
                    'shouldAllowFacebookLogin'=>true,
                    'status' => 1,
                    'message' => $this->lang->line('found')
                );
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
            }else{
                $this->response([
                    'cmsData'=>$cmsData,
                    'phone_code'=>$phone_code,
                    'shouldAllowFacebookLogin'=>true,
                    'status' => 1,
                    'message' => $this->lang->line('found')
                ], REST_Controller::HTTP_OK);
            }            
        }else{
            if($this->post('isEncryptionActive') == TRUE){
                $response = array('status' => 0,
                    'phone_code'=>$phone_code,
                    'shouldAllowFacebookLogin'=>true,
                    'message' =>  $this->lang->line('not_found'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
            }else{
                $this->response(['status' => 0,
                    'phone_code'=>$phone_code,
                    'shouldAllowFacebookLogin'=>true,
                    'message' =>  $this->lang->line('not_found')], REST_Controller::HTTP_OK);
            }            
        }
    }
    // Get country code details which are active
    public function country_code_list_post(){
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $language_slug = $decrypted_data->language_slug;
        }else{
            $this->getLang($this->post('language_slug'));
            $language_slug = $this->post('language_slug');
        }
        $country_list = $this->common_model->list_country_codes(true);
        if($country_list){
            if($this->post('isEncryptionActive') == TRUE){
                $response = array(
                    'country_list' => $country_list,
                    'status' => 1,
                    'message' => $this->lang->line('record_found')
                );
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
            }else{
                $this->response([
                    'country_list' => $country_list,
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

    // Get Application Version
    public function getAppVersion_post()
    {    
        if($this->post('encryptedData') && $this->post('isEncryptionActive') == TRUE){
            $decrypted_data = $this->common_model->decrypt_data($this->post('encryptedData'));
            $this->getLang($decrypted_data->language_slug);
            $platform = $decrypted_data->platform;
            $user_type = $decrypted_data->user_type;
            $language_slug = $decrypted_data->language_slug;
        }else{
            $this->getLang($this->post('language_slug'));
            $platform = $this->post('platform');
            $user_type = $this->post('user_type');
            $language_slug = $this->post('language_slug');
        }
        $option_slug_live = $user_type."_app_".$platform."_live_version";
        $option_slug_force = $user_type."_app_".$platform."_force_version";
        $this->db->select('OptionValue');
        $app_live_version = $this->db->get_where('system_option',array('OptionSlug'=>$option_slug_live))->first_row();
        $app_force_version = $this->db->get_where('system_option',array('OptionSlug'=>$option_slug_force))->first_row();
        // Application URL
        $platform_slug = "";        
        if($user_type == "customer"){
            $user_type_slug = "";   
        }        
        else {
            $user_type_slug = $user_type."_";
        }
        if($platform=="android"){
            $option_slug_url= $user_type_slug."playstore_url";
        }
        if($platform=="ios"){
            $option_slug_url= $user_type_slug."app_store_url";
        }

        $this->db->select('OptionValue');
        $app_url = $this->db->get_where('system_option',array('OptionSlug'=>$option_slug_url))->first_row();
        if (!empty($option_slug_live->OptionValue) || !empty($app_force_version->OptionValue)){
            if($this->post('isEncryptionActive') == TRUE){
                $response = array(
                    'app_live_version'=>$app_live_version->OptionValue,
                    'app_force_version'=>$app_force_version->OptionValue,
                    'app_url'=>$app_url->OptionValue,
                    'status' => 1,
                    'message' => $this->lang->line('found')
                );
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
            }else{
                $this->response([
                    'app_live_version'=>$app_live_version->OptionValue,
                    'app_force_version'=>$app_force_version->OptionValue,
                    'app_url'=>$app_url->OptionValue,
                    'status' => 1,
                    'message' => $this->lang->line('found')
                ], REST_Controller::HTTP_OK);
            }            
        }else{
            if($this->post('isEncryptionActive') == TRUE){
                $response = array('status' => 0,'message' =>  $this->lang->line('not_found'));
                $encrypted_data = $this->common_model->encrypt_data($response);
                $this->response(['encryptedResponse'=>$encrypted_data, 'isEncryptionActive'=>true], REST_Controller::HTTP_OK);
            }else{
                $this->response(['status' => 0,'message' =>  $this->lang->line('not_found')], REST_Controller::HTTP_OK);
            }            
        }
    }
}