<?php
class Category_model extends CI_Model {
    function __construct()
    {
        parent::__construct();		
    } 
    //ajax view      
    public function getGridList($sortFieldName = '', $sortOrder = 'ASC', $displayStart = 0, $displayLength = 10)
    {
        //New code for search with multi language title :: Start[change as per new datatable::23-09-2021]
        $where_titleserch = '';
        if(trim($this->input->post('sSearch_0'))!='')
        {            
            $lang_title_val = trim($this->input->post('sSearch_0'));
            $where_titleserch .= " (category.name like '%".$this->common_model->escapeString($lang_title_val)."%' AND category.language_slug ='en') ";
        }
        if(trim($this->input->post('sSearch_1'))!='')
        {
            $lang_title_val = trim($this->input->post('sSearch_1'));
            if($where_titleserch!='')
            {
                $where_titleserch .= ' OR ';
            }
            $where_titleserch .= " (category.name like '%".$this->common_model->escapeString($lang_title_val)."%' AND category.language_slug ='fr') ";
        }

        if(trim($this->input->post('sSearch_2'))!='')
        {
            $lang_title_val = trim($this->input->post('sSearch_2'));
            if($where_titleserch!='')
            {
                $where_titleserch .= ' OR ';
            }
            $where_titleserch .= " (category.name like '%".$this->common_model->escapeString($lang_title_val)."%' AND category.language_slug ='ar') ";
        }
        //New code for search with multi language title :: End

        if($where_titleserch!='')
        {
            $this->db->where("(".$where_titleserch.")");
        }
        if(trim($this->input->post('sSearch_3')) != ''){
            $this->db->where('category.status', trim($this->input->post('sSearch_3')));
        }
        $this->db->group_by('content_id');
        // if($this->session->userdata('AdminUserType') == 'Admin'){
        //     $this->db->where('category.created_by',$this->session->userdata('AdminUserID'));   
        // }         
        $result['total'] = $this->db->count_all_results('category');
        
        if($where_titleserch=='')
        {
            if(trim($this->input->post('sSearch_3')) != ''){
                $this->db->where('category.status', trim($this->input->post('sSearch_3')));
            }
            $this->db->select('content_general_id,category.*,(CASE WHEN  catmap.sequence_no is NULL THEN 1000 ELSE catmap.sequence_no END) as sequence_no');   
            $this->db->join('category','category.content_id = content_general.content_general_id','left');
            $this->db->join('menu_category_sequencemap as catmap',"catmap.category_content_id = category.content_id
            AND catmap.restaurant_owner_id = '".$this->session->userdata('AdminUserID')."'",'left');  
            //$this->db->order_by('category.sequence','ASC');
            if($sortFieldName != ''){
                $this->db->order_by($sortFieldName, $sortOrder);
            }else{
                $this->db->order_by('sequence_no', 'ASC');
            }
            $this->db->group_by('category.content_id');
            
            // if($this->session->userdata('AdminUserType') == 'Admin'){     
            //     $this->db->where('category.created_by',$this->session->userdata('AdminUserID'));
            // } 
            $this->db->where('content_type','category');
            if($displayLength>1){
                $this->db->limit($displayLength,$displayStart);
            }
            $dataCmsOnly = $this->db->get('content_general')->result();    
            $content_general_id = array();
            foreach ($dataCmsOnly as $key => $value) {
                $content_general_id[] = $value->content_general_id;
            }
            $this->db->select('category.*,(CASE WHEN  catmap.sequence_no is NULL THEN 1000 ELSE catmap.sequence_no END) as sequence_no');             
            $this->db->join('menu_category_sequencemap as catmap',"catmap.category_content_id = category.content_id
            AND catmap.restaurant_owner_id = '".$this->session->userdata('AdminUserID')."'",'left');  
            if($content_general_id){
                $this->db->where_in('content_id',$content_general_id);    
            }            
        }
        else
        {          
            if($where_titleserch!='')
            {
                $this->db->where("(".$where_titleserch.")");
            }    
            if(trim($this->input->post('sSearch_3')) != ''){
                $this->db->where('category.status', trim($this->input->post('sSearch_3')));
            }
            $this->db->select('content_general_id,category.*,(CASE WHEN  catmap.sequence_no is NULL THEN 1000 ELSE catmap.sequence_no END) as sequence_no');   
            $this->db->join('content_general','content_general.content_general_id = category.content_id','left');
            if($this->session->userdata('AdminUserType') == 'Admin'){     
                $this->db->where('category.created_by',$this->session->userdata('AdminUserID'));
            }
            $this->db->join('menu_category_sequencemap as catmap',"catmap.category_content_id = category.content_id
            AND catmap.restaurant_owner_id = '".$this->session->userdata('AdminUserID')."'",'left'); 
            $this->db->where('content_type','category');
            $this->db->group_by('category.content_id');
            //$this->db->order_by('category.entity_id','DESC');
            //$this->db->order_by('category.sequence','ASC');
            if($sortFieldName != ''){
                $this->db->order_by($sortFieldName, $sortOrder);
            }else{
                $this->db->order_by('sequence_no', 'ASC');
            }
            if($displayLength>1){
                $this->db->limit($displayLength,$displayStart);
            }
            $cmsData = $this->db->get('category')->result();

            $this->db->select('category.*,(CASE WHEN  catmap.sequence_no is NULL THEN 1000 ELSE catmap.sequence_no END) as sequence_no');
            $this->db->join('menu_category_sequencemap as catmap',"catmap.category_content_id = category.content_id
            AND catmap.restaurant_owner_id = '".$this->session->userdata('AdminUserID')."'",'left'); 

            $ContentID = array();               
            foreach ($cmsData as $key => $value) {
                $OrderByID = $OrderByID.','.$value->entity_id;
                $ContentID[] = $value->content_id;
            }   
            if($OrderByID && $ContentID){            
                $this->db->order_by('FIELD (category.entity_id,'.trim($OrderByID,',').') DESC');                
                $this->db->where_in('content_id',$ContentID);
            }
            else
            {              
                if($where_titleserch!='')
                {
                    $this->db->where("(".$where_titleserch.")");
                } 
            }
        }
        if(trim($this->input->post('sSearch_3')) != ''){
            $this->db->where('category.status', trim($this->input->post('sSearch_3')));
        }  
        // if($this->session->userdata('AdminUserType') == 'Admin'){     
        //     $this->db->where('category.created_by',$this->session->userdata('AdminUserID'));
        // }   
        //$this->db->order_by('category.entity_id','DESC');
        if($sortFieldName != ''){
            $this->db->order_by($sortFieldName, $sortOrder);
        }else{
            $this->db->order_by('sequence_no', 'ASC');
        }
        $cmdData = $this->db->get('category')->result_array();
                         
        $cmsLang = array();        
        if(!empty($cmdData)){
            foreach ($cmdData as $key => $value) {                
                if(!array_key_exists($value['content_id'],$cmsLang))
                {
                    $cmsLang[$value['content_id']] = array(
                        'entity_id'=>$value['entity_id'],
                        'content_id' => $value['content_id'],
                        'name' => $value['name'],          
                        'status' => $value['status'],
                        'created_by' => $value['created_by'],
                        'is_masterdata' => $value['is_masterdata']
                    );
                }
                $cmsLang[$value['content_id']]['translations'][$value['language_slug']] = array(
                    'translation_id' => $value['entity_id'],
                    'name' => $value['name'],        
                    'status' => $value['status'],    
                );
            }
        }         
        $result['data'] = $cmsLang;        
        return $result;
    }
    //add to db
    public function addData($tblName,$Data)
    {   
        $this->db->insert($tblName,$Data);            
        return $this->db->insert_id();
    } 
    //get single data
    public function getEditDetail($entity_id)
    {
        return $this->db->get_where('category',array('entity_id'=>$entity_id))->first_row();
    }
    // update data common function
    public function updateData($Data,$tblName,$fieldName,$ID)
    {        
        $this->db->where($fieldName,$ID);
        $this->db->update($tblName,$Data);            
        return $this->db->affected_rows();
    }
    // updating the changed
    public function UpdatedStatus($tblname,$entity_id,$status){
        if($status==0){
            $userData = array('status' => 1);
        } else {
            $userData = array('status' => 0);
        }        
        $this->db->where('entity_id',$entity_id);
        $this->db->update($tblname,$userData);
        return $this->db->affected_rows();
    }
    // updating the changed status
    public function UpdatedStatusAll($tblname,$ContentID,$Status){
        if($Status==0){
            $Data = array('status' => 1);
        } else {
            $Data = array('status' => 0);
        }
        $this->db->where('content_id',$ContentID);
        $this->db->update($tblname,$Data);
        return $this->db->affected_rows();
    }
    // delete 
    public function ajaxDelete($tblname,$content_id,$entity_id)
    {
        // check  if last record
        if($content_id){
            $vals = $this->db->get_where($tblname,array('content_id'=>$content_id))->num_rows();    
            if($vals==1){
                $this->db->where(array('content_general_id' => $content_id));
                $this->db->delete('content_general');        
            }            
        } 
        $this->db->where('entity_id',$entity_id);
        $this->db->delete($tblname);     
    }
    // delete all records
    public function ajaxDeleteAll($tblname,$content_id)
    {
        $this->db->where(array('content_general_id' => $content_id));
        $this->db->delete('content_general');                   
        $this->db->where('content_id',$content_id);
        $this->db->delete($tblname);  
    }
    //check  caregory sequence alotted 
    public function checkExist($sequence,$entity_id){
        $this->db->where('sequence',$sequence);
        $this->db->where('entity_id !=',$entity_id);
        return $this->db->get('category')->num_rows();
    }
    public function insertBatch($tblname,$data){        
        $this->db->where('restaurant_owner_id',$this->session->userdata('AdminUserID'));
        $this->db->delete($tblname);
    
        $this->db->insert_batch($tblname,$data);           
        return $this->db->insert_id();
    }
}
?>