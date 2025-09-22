<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Cms extends CI_Controller {
  
	public function __construct() {
		parent::__construct();
		$this->load->model(ADMIN_URL.'/common_model');
		$this->load->model('/home_model');
	}
	// about us page
	public function about_us()
	{
		$data['page_title'] = $this->lang->line('about_us'). ' | ' . $this->lang->line('site_title');
		$data['current_page'] = 'AboutUs';
		// get about us
		$language_slug = $this->session->userdata('language_slug');
		$data['about_us'] = $this->common_model->getCmsPages($language_slug,'about-us');
		$this->load->view('about_us',$data);
	}
	//legal notice
	public function legal_notice()
	{
		$data['page_title'] = $this->lang->line('legal_notice'). ' | ' . $this->lang->line('site_title');
		$data['current_page'] = 'LegalNotice';
		// get legal notice
		$language_slug = $this->session->userdata('language_slug');
		$data['legal_notice'] = $this->common_model->getCmsPages($language_slug,'legal-notice');
		$this->load->view('legal_notice',$data);
	}
	//terms and conditions
	public function terms_and_conditions()
	{
		$data['page_title'] = $this->lang->line('terms_and_conditions'). ' | ' . $this->lang->line('site_title');
		$data['current_page'] = 'TermsAndConditions';
		// get terms and conditions
		$language_slug = $this->session->userdata('language_slug');
		$data['terms_and_conditions'] = $this->common_model->getCmsPages($language_slug,'terms-and-conditions');
		$this->load->view('terms_and_conditions',$data);
	}
	// privacy_policy page
	public function privacy_policy()
	{
		$data['page_title'] = $this->lang->line('privacy_policy'). ' | ' . $this->lang->line('site_title');
		$data['current_page'] = 'PrivacyPolicy';
		// get privacy policy
		$language_slug = $this->session->userdata('language_slug');
		$data['privacy_policy'] = $this->common_model->getCmsPages($language_slug,'privacy-policy');
		$this->load->view('privacy_policy_page',$data);
	}
	// login with facebook
	public function login_with_facebook()
	{
		$data['page_title'] = $this->lang->line('fb_login'). ' | ' . $this->lang->line('site_title');
		$data['current_page'] = 'LoginWithFacebook';
		// get privacy policy
		$language_slug = $this->session->userdata('language_slug');
		$data['login_with_fb'] = $this->common_model->getCmsPages($language_slug,'login-with-fb');
		$this->load->view('login_with_fb_cms',$data);
	}

	//FAQs page
	public function faqs()
	{
		$data['page_title'] = $this->lang->line('faqs'). ' | ' . $this->lang->line('site_title');
		$data['current_page'] = 'faqs';
		$language_slug = $this->session->userdata('language_slug');
		$data['result'] = $this->common_model->get_category_wise_faqs_list($language_slug);
		$this->load->view('faqs',$data);
	}
}
?>
