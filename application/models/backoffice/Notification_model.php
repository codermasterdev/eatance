<?php
class Notification_model extends CI_Model {
    function __construct()
    {
        parent::__construct();
    }
    public function getNotificationList($searchTitleName = '', $sortFieldName = '', $sortOrder = 'ASC', $displayStart = 0, $displayLength = 10)
    {
        $this->db->select('entity_id, notification_title');
        if(trim($this->input->post('notification_title')) != ''){
            $this->db->like('notification_title', trim($this->input->post('notification_title')));
        }
        $result['total'] = $this->db->count_all_results('notifications');
        $this->db->select('entity_id, notification_title');
        if($sortFieldName != '')
            $this->db->order_by($sortFieldName, $sortOrder);
        
        if(trim($this->input->post('notification_title')) != ''){
            $this->db->like('notification_title', trim($this->input->post('notification_title')));
        }
        if($displayLength>1)
            $this->db->limit($displayLength,$displayStart);        
        $result['data'] = $this->db->get('notifications')->result();        
        return $result;
    }  
    public function addData($tblName,$Data)
    {   
        $this->db->insert($tblName,$Data);            
        return $this->db->insert_id();
    } 
    public function getEditNotificationDetail($entity_id)
    {
        return $this->db->get_where('notifications',array('entity_id'=>$entity_id))->first_row();
    }
    // update data common function
    public function updateData($Data,$tblName,$fieldName,$ID)
    {        
        $this->db->where($fieldName,$ID);
        $this->db->update($tblName,$Data);            
        return $this->db->affected_rows();
    }  
    public function deleteRecord($entity_id){          
        $this->db->where('entity_id',$entity_id);
        $this->db->delete('notifications');
        return $this->db->affected_rows();
    }
    public function deleteInsertRecord($tablename,$wherefieldname,$wherefieldvalue,$data)
    {
        $this->db->where($wherefieldname,$wherefieldvalue);
        $this->db->delete($tablename);
        
        return $this->db->insert_batch($tablename,$data);
    }
    // Get user for notification
    public function getUserNotification()
    {
        //get user list
        $this->db->select('entity_id, first_name, last_name, device_id');
        $data['users'] = $this->db->order_by('first_name', 'ASC')->get_where('users',array('status'=>1,'user_type'=>'User','notification'=>1))->result();
        //get drivers list
        $this->db->select('entity_id, first_name, last_name, device_id');
        $data['drivers'] = $this->db->order_by('first_name', 'ASC')->get_where('users',array('status'=>1,'user_type'=>'Driver','notification'=>1))->result();
        return $data;
    }
    // Get DeviceID
    public function getUserDevices($userids)
    {
        $this->db->select('device_id');
        $this->db->where_in('entity_id',$userids);
        $this->db->where('users.status',1); // ACTIVE
        $this->db->where('users.notification',1);
        return $this->db->get('users')->result_array();
    }
    public function addRecordBatch($table,$data)
    {
        return $this->db->insert_batch($table, $data);
    }
    // method to get user details by id
    public function getEditDetail($tblname,$entity_id)
    {
        return $this->db->get_where($tblname,array('entity_id'=>$entity_id))->first_row();
    }
    // method to get user details by id
    public function getNotificationUsers($entity_id)
    {
        $this->db->select('user_id');
        return $this->db->get_where('notifications_users',array('notification_id'=>$entity_id))->result();
    }
    // check user
    public function checkUser($entity_id)
    {
        $this->db->select('entity_id');
        return $this->db->get_where('users',array('entity_id'=>$entity_id,'user_type'=>'User'))->result();
    }
    // check driver
    public function checkDriver($entity_id)
    {
        $this->db->select('entity_id');
        return $this->db->get_where('users',array('entity_id'=>$entity_id,'user_type'=>'Driver'))->result();
    }
}
?>