<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Contact_us extends CI_Controller {
  
	public function __construct() {
		parent::__construct();        
		$this->load->library('form_validation');
		$this->load->model(ADMIN_URL.'/common_model');  
		$this->load->model('/home_model');    
	}
	// contact us page
	public function index()
	{
		$data['page_title'] = $this->lang->line('contact_us'). ' | ' . $this->lang->line('site_title');
		$data['current_page'] = 'ContactUs';
		if($this->input->post('submit_page') == "Submit"){
			$this->form_validation->set_rules('name', $this->lang->line('name'), 'trim|required'); 
			$this->form_validation->set_rules('email', $this->lang->line('email'), 'trim|required'); 
	        $this->form_validation->set_rules('message', $this->lang->line('message'), 'trim|required');        
	        if ($this->form_validation->run())
	        {   
	        	//get System Option Data
				$this->db->select('OptionValue');
				$FromEmailID = $this->db->get_where('system_option',array('OptionSlug'=>'From_Email_Address'))->first_row();
				$this->db->select('OptionValue');
				$FromEmailName = $this->db->get_where('system_option',array('OptionSlug'=>'Email_From_Name'))->first_row();
				//email to user
				$this->db->select('subject,message');
                $Emaildata_user = $this->db->get_where('email_template',array('email_slug'=>'contact-us','status'=>1))->first_row();
				
                $arrayData_user = array('FirstName'=>trim($this->input->post('name')),'Email'=>trim($this->input->post('email')),'Message'=>trim($this->input->post('message')));
                $EmailBody_user = generateEmailBody($Emaildata_user->message,$arrayData_user);  
	        	
	        	$this->load->library('email');
				$config['charset'] = "utf-8";
				$config['mailtype'] = "html";
				$config['newline'] = "\r\n";
				$this->email->initialize($config);
				$this->email->from($FromEmailID->OptionValue, $FromEmailName->OptionValue);
				$this->email->to(trim($this->input->post('email')));
				$this->email->subject($Emaildata_user->subject);
				$this->email->message($EmailBody_user);
				$this->email->send();

				//email to admin
				$this->db->select('subject,message');
                $Emaildata_admin = $this->db->get_where('email_template',array('email_slug'=>'contact-us-for-admin','status'=>1))->first_row();
				
				// admin email 
				$this->db->select('OptionValue');
				$AdminEmailAddress = $this->db->get_where('system_option',array('OptionSlug'=>'Admin_Email_Address'))->first_row();
                $arrayData_admin = array('FirstName'=>trim($this->input->post('name')),'Email'=>trim($this->input->post('email')),'Message'=>trim($this->input->post('message')));
                $EmailBody_admin = generateEmailBody($Emaildata_admin->message,$arrayData_admin);

				$this->load->library('email');
				$config['charset'] = "utf-8";
				$config['mailtype'] = "html";
				$config['newline'] = "\r\n";
				$this->email->initialize($config);
				$this->email->from($FromEmailID->OptionValue, $FromEmailName->OptionValue);
				$this->email->to($AdminEmailAddress->OptionValue);
				$this->email->subject($Emaildata_admin->subject);
				$this->email->message($EmailBody_admin);
				$this->email->send();
                
                $data['success_msg'] = $this->lang->line('message_sent');
                //$this->session->set_flashdata('contactUsMSG', $this->lang->line('message_sent')); 
                $_SESSION['contactUsMSG'] = $this->lang->line('message_sent');
                redirect(base_url().'contact_us');
	        }
	    }
		$language_slug = $this->session->userdata('language_slug');
		$data['contact_us'] = $this->common_model->getCmsPages($language_slug,'contact-us');
		$this->load->view('contact_us',$data);
	}
}
?>
