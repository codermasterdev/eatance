<?php
class Onetime_script_model extends CI_Model {
    function __construct()
    {
        parent::__construct();              
    }   
    //General code to fetch data :: Start      
    public function getAllData($tablename,$fiesds='*',$fieldName,$ID)
    {
        $this->db->select($fiesds);
        if(!empty($ID))
        {
            $this->db->where_in($fieldName,$ID);
        }        
        return $result = $this->db->get($tablename)->result();
    }
    public function getMasterData($tablename,$fiesds='*')
    {
        $this->db->select($fiesds);
        $this->db->where('is_masterdata','1');        
        return $result = $this->db->get($tablename)->result();
    }
    public function getNormalData($tablename,$fiesds='*',$main_restidarr=array(),$fieldName='restaurant_id')
    {
        $this->db->select($fiesds);
        $this->db->where('is_masterdata!=','1');
        if(!empty($main_restidarr))
        {
           $this->db->where_not_in($fieldName,$main_restidarr);
        }         
        return $result = $this->db->get($tablename)->result();
    }
    public function getNormalUserData($tablename,$fiesds='*')
    {
        $this->db->select($fiesds);
        $this->db->where('is_masterdata!=','1');
        $this->db->where('user_type!=','MasterAdmin');                 
        return $result = $this->db->get($tablename)->result();
    }

    public function getTestData($tablename,$fiesds='*')
    {
        $this->db->select($fiesds);
        $this->db->like('name','La Famiglia');                
        return $result = $this->db->get($tablename)->first_row();
    }
    /*public function getMenuData($tablename,$fiesds='*',$test_restidarr=array())
    {
        $this->db->select($fiesds);
        $this->db->where('is_masterdata','1');
        if(!empty($test_restidarr))
        {
           $this->db->or_where_in('restaurant_id',$test_restidarr);
        }                
        return $result = $this->db->get($tablename)->result();
    }*/
    //General code to fetch data :: End
    //Updatedata common function :: Start
    public function updateMenuData($Data,$tblName,$fieldName,$ID,$chk_masterdata='no')
    {        
        $this->db->where_in($fieldName,$ID);        
        if($chk_masterdata=='yes')
        {
            $this->db->where('is_masterdata!=','1');
        }        
        $this->db->update($tblName,$Data);            
        return $this->db->affected_rows();
    }
    public function updateMasterData($Data,$tblName,$fieldName,$ID)
    {        
        $this->db->where($fieldName,$ID);
        $this->db->update($tblName,$Data);            
        return $this->db->affected_rows();
    }
    //Updatedata common function :: End
    //Delete data fucntion :: Start
    public function DeleteNormaldata($tblname,$main_restidarr=array(),$fieldName='restaurant_id')
    {
        $this->db->where('is_masterdata!=','1');
        if(!empty($main_restidarr))
        {
           $this->db->where_not_in($fieldName,$main_restidarr);
        }
        $this->db->delete($tblname);    
    }
    public function deleteaddOnsMasterData($fieldName,$category_id)
    {
        $this->db->where_in($fieldName,$category_id);        
        $this->db->delete('add_ons_master');
        return $this->db->affected_rows();
    }
    public function deleteMultiData($tblname,$fieldName,$category_id)
    {
        $this->db->where_in($fieldName,$category_id);
        $this->db->delete($tblname);
        return $this->db->affected_rows();
    }
    public function DeleteNormaldatawithrest($tblname,$fieldName,$final_restcontent_idarr)
    {
        $this->db->where_not_in($fieldName,$final_restcontent_idarr);
        $this->db->where('is_masterdata!=','1');
        $this->db->delete($tblname);
        return $this->db->affected_rows();
    }
    public function DeleteNormalUserdata($tblname)
    {
        $this->db->where('is_masterdata!=','1');
        $this->db->where('user_type!=','MasterAdmin');        
        $this->db->delete($tblname);    
    }
    //Delete data fucntion :: End
}
?>