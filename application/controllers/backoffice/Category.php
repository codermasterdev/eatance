<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');
class Category extends CI_Controller { 
    public $controller_name = 'category';
    public $prefix = 'cg';
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('is_admin_login')) {
            redirect('home');
        }
        $this->load->library('form_validation');
        $this->load->model(ADMIN_URL.'/category_model');
    }
    //view data
    public function view() {
        $data['meta_title'] = $this->lang->line('menu_category').' | '.$this->lang->line('site_title');
        $data['Languages'] = $this->common_model->getLanguages();     
        $this->load->view(ADMIN_URL.'/category',$data);
    }
    //add data
    public function add() {
        $data['meta_title'] = $this->lang->line('add').' '.$this->lang->line('menu').' '.$this->lang->line('title_category').' | '.$this->lang->line('site_title');

        if($this->input->post('submit_page') == "Submit")
        {
            $this->form_validation->set_rules('name', $this->lang->line('cat_name'), 'trim|required');
            //$this->form_validation->set_rules('sequence', $this->lang->line('category_sequence'), 'trim|numeric|callback_checkExist');
            if ($this->form_validation->run())
            {
                if(!$this->input->post('content_id')){
                    //ADD DATA IN CONTENT SECTION
                    $add_content = array(
                      'content_type'=>$this->uri->segment('2'),
                      'created_by'=>$this->session->userdata("AdminUserID"),  
                      'created_date'=>date('Y-m-d H:i:s')                      
                    );
                    $ContentID = $this->category_model->addData('content_general',$add_content);
                }else{                    
                    $ContentID = $this->input->post('content_id');
                }
                $add_data = array(                   
                    'name'=>$this->input->post('name'),
                    'sequence'=>($this->input->post('sequence'))?$this->input->post('sequence'):0,
                    'content_id'=>$ContentID,
                    'language_slug'=>$this->uri->segment('4'),
                    'status'=>1,
                    // 'deal_category'=>($this->input->post('deal_category'))?$this->input->post('deal_category'):0,
                    'created_by' => $this->session->userdata('AdminUserID')
                ); 
                if (!empty($_FILES['Image']['name']))
                {
                    $this->load->library('upload');
                    $config['upload_path'] = './uploads/category';
                    $config['allowed_types'] = 'gif|jpg|png|jpeg';  
                    $config['max_size'] = '500'; //in KB    
                    $config['encrypt_name'] = TRUE;               
                    // create directory if not exists
                    if (!@is_dir('uploads/category')) {
                      @mkdir('./uploads/category', 0777, TRUE);
                    }
                    $this->upload->initialize($config);                  
                    if ($this->upload->do_upload('Image'))
                    {
                      $img = $this->upload->data();

                      //Code for compress image :: Start
                      $fileName = basename($img['file_name']);                   
                      $imageUploadPath = './uploads/category/'. $fileName; 
                      $imageTemp = $_FILES["Image"]["tmp_name"];
                      $compressedImage = $this->common_model->compressImage($imageTemp, $imageUploadPath); 
                      //Code for compress image :: End

                      $add_data['image'] = "category/".$img['file_name'];    
                    }
                    else
                    {
                      $data['Error'] = $this->upload->display_errors();
                      $this->form_validation->set_message('upload_invalid_filetype', $this->lang->line('upload_invalid_file_type'));
                    }
                }
                if(empty($data['Error'])){
                    $this->category_model->addData('category',$add_data);
                    $_SESSION['page_MSG'] = $this->lang->line('success_add');
                    redirect(base_url().ADMIN_URL.'/'.$this->controller_name.'/view');  
                }         
            }
        }
        $this->load->view(ADMIN_URL.'/category_add',$data);
    }
    //edit data
    public function edit() {
         $data['meta_title'] = $this->lang->line('edit').' '.$this->lang->line('menu').' '.$this->lang->line('title_category').' | '.$this->lang->line('site_title');
        //check add form is submit
        if($this->input->post('submit_page') == "Submit")
        {
            $this->form_validation->set_rules('name', $this->lang->line('cat_name'), 'trim|required');
            //$this->form_validation->set_rules('sequence', $this->lang->line('category_sequence'), 'trim|numeric|callback_checkExist');
            if ($this->form_validation->run())
            {
                $updateData = array(                   
                    'name'=>$this->input->post('name'),
                    // 'deal_category'=>($this->input->post('deal_category'))?$this->input->post('deal_category'):0,
                    'sequence'=> ($this->input->post('sequence'))?$this->input->post('sequence'):0,
                    'updated_date'=>date('Y-m-d H:i:s'),
                    'updated_by' => $this->session->userdata('AdminUserID')
                ); 
                
                if (!empty($_FILES['Image']['name']))
                {
                    $this->load->library('upload');
                    $config['upload_path'] = './uploads/category';
                    $config['allowed_types'] = 'gif|jpg|png|jpeg';  
                    $config['max_size'] = '500'; //in KB    
                    $config['encrypt_name'] = TRUE;               
                    // create directory if not exists
                    if (!@is_dir('uploads/category')) {
                      @mkdir('./uploads/category', 0777, TRUE);
                    }
                    $this->upload->initialize($config);                  
                    if ($this->upload->do_upload('Image'))
                    {
                      $img = $this->upload->data();

                      //Code for compress image :: Start
                      $fileName = basename($img['file_name']);                   
                      $imageUploadPath = './uploads/category/'. $fileName; 
                      $imageTemp = $_FILES["Image"]["tmp_name"];
                      $compressedImage = $this->common_model->compressImage($imageTemp, $imageUploadPath); 
                      //Code for compress image :: End
                      
                      $updateData['image'] = "category/".$img['file_name'];   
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
                    $this->category_model->updateData($updateData,'category','entity_id',$this->input->post('entity_id'));
                    $_SESSION['page_MSG'] = $this->lang->line('success_update');
                    redirect(base_url().ADMIN_URL.'/'.$this->controller_name.'/view');          
                }
                  
            }
        }        
        $entity_id = ($this->uri->segment('5'))?$this->encryption->decrypt(str_replace(array('-', '_', '~'), array('+', '/', '='), $this->uri->segment(5))):$this->input->post('entity_id');
        $data['edit_records'] = $this->category_model->getEditDetail($entity_id);
        $this->load->view(ADMIN_URL.'/category_add',$data);
    }
    //ajax view
    public function ajaxview() {
        $displayLength = ($this->input->post('iDisplayLength') != '')?intval($this->input->post('iDisplayLength')):'';
        $displayStart = ($this->input->post('iDisplayStart') != '')?intval($this->input->post('iDisplayStart')):'';
        $sEcho = ($this->input->post('sEcho'))?intval($this->input->post('sEcho')):'';
        $sortCol = ($this->input->post('iSortCol_0'))?intval($this->input->post('iSortCol_0')):'';
        $sortOrder = ($this->input->post('sSortDir_0'))?$this->input->post('sSortDir_0'):'ASC';
        if($this->session->userdata('AdminUserType') != 'Admin'){
            $sortfields = array(
                1 => 'category.name',
                5 => 'category.status'
            );
        }else{
            $sortfields = array(
                1 => 'category.name',
                4 => 'category.status'
            );
        }
        $sortFieldName = '';
        if(array_key_exists($sortCol, $sortfields))
        {
            $sortFieldName = $sortfields[$sortCol];
        }
        //Get Recored from model
        $grid_data = $this->category_model->getGridList($sortFieldName,$sortOrder,$displayStart,$displayLength);
        $Languages = $this->common_model->getLanguages();        
        $totalRecords = $grid_data['total'];        
        $records = array();
        $records["aaData"] = array(); 
        $nCount = ($displayStart != '')?$displayStart+1:1;
        $cnt = 0;
        foreach ($grid_data['data'] as $key => $value) {
            //Code for allow add/edit/delete permission :: Start
            $btndisable_master = (Disabled_HideButton($value['is_masterdata'],'yes')=='1')?'disabled':'';                    
            //Code for allow add/edit/delete permission :: End
            $doc = "'".@$val->image."'";
            $deleteName = getModuleTilte($value['translations']);
            $msgDelete = "'".sprintf($this->lang->line('delete_module_admin_common'),$deleteName)."'";
            if($this->session->userdata('AdminUserType') == 'MasterAdmin') {
                $edit_active_access = '<button onclick="deleteAll('.$value['content_id'].','.$doc.','.$msgDelete.','.$value['is_masterdata'].')" '.$btndisable_master.' title="'.$this->lang->line('delete').'" class="delete btn btn-sm danger-btn margin-bottom red"><i class="fa fa-trash"></i></button>';
                $edit_active_access .='<button onclick="disableAll('.$value['content_id'].','.$value['status'].','.$value['is_masterdata'].')" '.$btndisable_master.' title="'.($value['status']?$this->lang->line('inactive'):$this->lang->line('active')).'" class="delete btn btn-sm danger-btn margin-bottom"><i class="fa fa-'.($value['status']?'ban':'check').'"></i></button>';
            } else if($value['created_by'] == $this->session->userdata('AdminUserID')) {
                $edit_active_access = '<button onclick="deleteAll('.$value['content_id'].','.$doc.','.$msgDelete.','.$value['is_masterdata'].')" '.$btndisable_master.' title="'.$this->lang->line('delete').'" class="delete btn btn-sm danger-btn margin-bottom red"><i class="fa fa-trash"></i></button>';
                $edit_active_access .='<button onclick="disableAll('.$value['content_id'].','.$value['status'].','.$value['is_masterdata'].')" '.$btndisable_master.' title="'.($value['status']?$this->lang->line('inactive'):$this->lang->line('active')).'" class="delete btn btn-sm danger-btn margin-bottom"><i class="fa fa-'.($value['status']?'ban':'check').'"></i></button>';
            } else {
                $edit_active_access = '-';
            }
            if($this->session->userdata('AdminUserType') != 'Admin'){                
                $records["aaData"][] = array(
                $nCount,
                '<input type="checkbox" name="ids[]" '.$btndisable_master.' value="'.$value["content_id"].'">
                <input type="hidden" name="id" class="hidden-id" value="'.$value['content_id'].'">',                
                ($value['status'] == 1)?$this->lang->line('active'):$this->lang->line('inactive'),
                $edit_active_access
            );
            }else{
                $records["aaData"][] = array(
                $nCount.'<input type="hidden" name="id" class="hidden-id" value="'.$value['content_id'].'">',
                ($value['status'] == 1)?$this->lang->line('active'):$this->lang->line('inactive'),
                $edit_active_access
            ); 
            } 
            $cusLan = array();
            foreach ($Languages as $lang) { 
                if($this->session->userdata('AdminUserType') == 'MasterAdmin') {
                    if(array_key_exists($lang->language_slug,$value['translations'])){
                        $cusLan[] = '<a href="'.base_url().ADMIN_URL.'/'.$this->controller_name.'/edit/'.$lang->language_slug.'/'.str_replace(array('+', '/', '='), array('-', '_', '~'), $this->encryption->encrypt($value['translations'][$lang->language_slug]['translation_id'])).'" title="'.$this->lang->line('click_edit').'"><i class="fa fa-edit"></i> </a>                      
                        ( '.$value['translations'][$lang->language_slug]['name'].' )';
                    }else{
                        $cusLan[] = '<a href="'.base_url().ADMIN_URL.'/'.$this->controller_name.'/add/'.$lang->language_slug.'/'.$value['content_id'].'" title="'.$this->lang->line('click_add').'"><i class="fa fa-plus"></i></a>';
                    }          
                } else if($value['created_by'] == $this->session->userdata('AdminUserID')) {
                    if(array_key_exists($lang->language_slug,$value['translations'])){
                        $cusLan[] = '<a href="'.base_url().ADMIN_URL.'/'.$this->controller_name.'/edit/'.$lang->language_slug.'/'.str_replace(array('+', '/', '='), array('-', '_', '~'), $this->encryption->encrypt($value['translations'][$lang->language_slug]['translation_id'])).'" title="'.$this->lang->line('click_edit').'"><i class="fa fa-edit"></i> </a>
                        <a style="cursor:pointer;" onclick="disable_record('.$value['translations'][$lang->language_slug]['translation_id'].','.$value['translations'][$lang->language_slug]['status'].')"  title="'.($value['translations'][$lang->language_slug]['status']?''.$this->lang->line('inactive').'':''.$this->lang->line('active').'').'"><i class="fa fa-toggle-'.($value['translations'][$lang->language_slug]['status']?'on':'off').'"></i> </a>
                        ( '.$value['translations'][$lang->language_slug]['name'].' )';
                    }else{
                        $cusLan[] = '<a href="'.base_url().ADMIN_URL.'/'.$this->controller_name.'/add/'.$lang->language_slug.'/'.$value['content_id'].'" title="'.$this->lang->line('click_add').'"><i class="fa fa-plus"></i></a>';
                    }          
                } else {
                    if(array_key_exists($lang->language_slug,$value['translations'])){
                        $cusLan[] = '( '.$value['translations'][$lang->language_slug]['name'].' )';
                    }else{
                        $cusLan[] = '';
                    }
                }
                              
            }
            // added to specific position
            if($this->session->userdata('AdminUserType') != 'Admin'){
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
    // method for deleting a category
    public function ajaxDelete(){
        $entity_id = ($this->input->post('entity_id') != '')?$this->input->post('entity_id'):'';
        $Image = ($this->input->post('image') != '')?$this->input->post('image'):'';
        $this->category_model->ajaxDelete('category',$this->input->post('content_id'),$entity_id);
        @unlink(FCPATH.'uploads/'.$Image);
    }
    public function ajaxDeleteAll(){
        $content_id = ($this->input->post('content_id') != '')?$this->input->post('content_id'):'';
        $Image = ($this->input->post('image') != '')?$this->input->post('image'):'';
        $this->category_model->ajaxDeleteAll('category',$content_id);
        @unlink(FCPATH.'uploads/'.$Image);        
        $_SESSION['page_MSG'] = $this->lang->line('success_delete');
    }
    // method to change restaurant status
    public function ajaxDisable() {
        $entity_id = ($this->input->post('entity_id') != '')?$this->input->post('entity_id'):'';
        if($entity_id != ''){
            $this->category_model->UpdatedStatus($this->input->post('tblname'),$entity_id,$this->input->post('status'));
        }
    }
    /*
     * Update status for All
     */
    public function ajaxDisableAll() {
        $content_id = ($this->input->post('content_id') != '')?$this->input->post('content_id'):'';
        if($content_id != ''){
            $this->category_model->UpdatedStatusAll($this->input->post('tblname'),$content_id,$this->input->post('status'));
        }
    }
    public function activeDeactiveMultiCat(){
        $cat_content_id = ($this->input->post('arrayData'))?$this->input->post('arrayData'):"";
        $flag = $this->input->post('flag');
        if($cat_content_id){
            $content_id = explode(',', $cat_content_id);
            $data = $this->common_model->activeDeactiveMulti($content_id,$flag,'category',1);
            echo json_encode($data);
        }
    }
    //check Category Sequence number already alotted  to other category
     public function checkExist(){
        $sequence = ($this->input->post('sequence') != '')?$this->input->post('sequence'):'';
        if($this->input->post('name')){
            if($mobile_number != ''){
                $check = $this->category_model->checkExist($sequence,$this->input->post('entity_id'));
                if($check > 0){
                    $this->form_validation->set_message('checkExist', $this->lang->line('sequence_exist_msg'));
                    return false;
                }
            } 
        }else{
            if($sequence != ''){
                $check = $this->category_model->checkExist($sequence,$this->input->post('entity_id'));
                echo $check;
            } 
        }       
    }
    //Ajax Reorder
    public function ajaxReorder()
    {
        $dataid = ($this->input->post('dataid') != '')?$this->input->post('dataid'):'';        
        if(!empty($dataid))
        {
            $menu_category_seqmap = array();
            $sequence_no =1;
            foreach($dataid as $key => $value) {
                $menu_category_seqmap[] = array(
                    'restaurant_owner_id'=>$this->session->userdata('AdminUserID'),
                    'category_content_id'=>$value,
                    'sequence_no'=>$sequence_no
                );
                $sequence_no++;
            }            
            $data = $this->category_model->insertBatch('menu_category_sequencemap',$menu_category_seqmap);            
            //echo json_encode($data);
        }
    }
}