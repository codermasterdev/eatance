<?php
if (!defined('BASEPATH'))  exit('No direct script access allowed');
class Timezonechange extends CI_Controller {    
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('is_admin_login')) {
            redirect(ADMIN_URL.'/home');
        }        
        $this->load->model(ADMIN_URL.'/restaurant_model');
    }
    
    // add restaurant
    public function index()
    {
        /*$timezones =  DateTimeZone::listIdentifiers(DateTimeZone::ALL);
        echo "<pre>"; print_r($timezones);*/
        //echo "please contact admin..."; exit;

    	$timezonearr = array('india'=>'Asia/Kolkata','netherlands'=>'Europe/Amsterdam','romania'=>'Europe/Bucharest','russia'=>'Europe/Moscow','united states'=>'America/New_York','usa'=>'America/New_York');

    	$result = $this->restaurant_model->getAllRestaurantDetail();
       // echo count($result); exit;


    	if($result && !empty($result))
    	{
    		for($i=0;$i<count($result);$i++)
    		{
    			if($result[$i]['country']!='')
    			{
    				$time_zonename = $timezonearr[strtolower($result[$i]['country'])];
    				$newTimingArr = array();
    				$edit_data =array();
    				if($time_zonename!='')
    				{
    					$timingsArr = unserialize($result[$i]['timings']);
    					foreach($timingsArr as $key=>$value)
    					{   
                            if(!empty($value['open']) && !empty($value['close']))
                            {
                                $newTimingArr[$key]['open'] = $this->common_model->setZonebaseTime(str_replace(" ", "", $value['open']),$time_zonename);
                                $newTimingArr[$key]['close'] = $this->common_model->setZonebaseTime(str_replace(" ", "", $value['close']),$time_zonename);
                                $newTimingArr[$key]['off'] = '1';
                            }
                            else
                            {
                                $newTimingArr[$key]['open'] = '';
                                $newTimingArr[$key]['close'] = '';
                                $newTimingArr[$key]['off'] = '0';
                            }	                        
	                    }
	                   
	                   
                    	$edit_data['timings'] = serialize($newTimingArr); 
                    	$edit_data['timezone_update'] = '1';

                    	$this->restaurant_model->updateData($edit_data,'restaurant','entity_id',$result[$i]['entity_id']);
    				}                    
    			}
    		}
    	}
    	else
    	{
    		echo "Already Done";
    		exit;
    	}
    	echo "Done";
    	exit;
    }   
    
}
?>