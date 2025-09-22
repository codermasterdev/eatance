<?php
if (!defined('BASEPATH'))  exit('No direct script access allowed');
class Onetime_script extends CI_Controller {    
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('is_admin_login')) {
            redirect(ADMIN_URL.'/home');
        }        
        $this->load->model(ADMIN_URL.'/onetime_script_model');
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
    //Script to remove the data from data base if it is not master data :: Start
    public function Reset_MasterData()
    {
        ##Master Data tables##
        /*******************************************************
        add_ons_category, category, delivery_charge, food_type, recipe, restaurant, restaurant_menu_item, restaurant_package, users
        *******************************************************/

        ##Relation tables##
        /*******************************************************
        add_ons_category :: add_ons_master
        category :: restaurant_menu_item 
        delivery_charge :: restaurant
        food_type :: restaurant, restaurant_menu_item
        recipe :: restaurant_menu_recipe_map
        restaurant :: cart_detail, coupon, coupon_item_map, coupon_restaurant_map, delivery_charge, order_master, event, event_detail, 
                    restaurant_address, restaurant_driver_map, restaurant_menu_item, review, table_master
        restaurant_menu_item :: restaurant_menu_suggestion, restaurant_menu_recipe_map, add_ons_master, coupon_item_map
        restaurant_package :: event, restaurant
        users :: order_master, driver_traking_map, restaurant_driver_map, table_status, user_address, user_event_notifications, review
                user_feedback, user_order_notification, wallet_history
        *******************************************************/

        ##deliver charge
        //If master restaurant has deliver charge that time new delivery charge not add on this restaurant.
        //Master restuarant data not show in restaurant dropdown in add deliver charge time [tri to disable Master restaurant in drop down]

        ##recipe
        //Master restuarant menu data not show in restaurant menu dropdown in add recipe time [tri to disable Master restaurant menu in drop down]

        #restaurant_menu_item
        //Master restuarant data not show in restaurant dropdown in add recipe time [tri to disable Master restaurant in drop down] 
        //Master restuarant menu data not show in restaurant menu dropdown in add Recommendation item time [tri to disable Master restaurant menu in drop down]
        //Master recipe menu data not show in restaurant menu recipe in add restaurant menu time [tri to disable Master recipe menu in drop down]
        
        echo "Please contact to admin"; exit;
        //Code for find the test restaurant Detail :: Start        
        $fiesds = 'entity_id,content_id';
        $test_rest = $this->onetime_script_model->getTestData('restaurant',$fiesds);
        $test_restid = $test_restcontent_id = '';
        $test_restidarr = $test_restcontent_idarr = array();
        if($test_rest && !empty($test_rest))
        {
            $test_restid = $test_rest->entity_id;
            $test_restcontent_id = $test_rest->content_id;
            $test_restidarr = array($test_restid);
            $test_restcontent_idarr = array($test_restcontent_id);

            $this->db->select($fiesds);
            $this->db->where('content_id',$test_rest->content_id);                
            $res_resttemp = $this->db->get('restaurant')->result();
            if($res_resttemp && !empty($res_resttemp))
            {
                $test_restidarr = array_column($res_resttemp, 'entity_id');
                $test_restcontent_idarr = array_column($res_resttemp, 'content_id');
            }
        }
        //End

        //Code for find the master restaurant Detail :: Start        
        $fiesds = 'entity_id,content_id';
        $main_rest = $this->onetime_script_model->getMasterData('restaurant',$fiesds);
        $main_restidarr = $main_restcontent_idarr = array();
        if($main_rest && !empty($main_rest))
        {
            $main_restidarr = array_column($main_rest, 'entity_id');
            $main_restcontent_idarr = array_column($main_rest, 'content_id');
        }        
        //End

        $final_restcontent_idarr = array();
        $final_restcontent_idarrtemp = array_merge($main_restcontent_idarr,$test_restcontent_idarr);
        $final_restcontent_idarrtemp = array_unique($final_restcontent_idarrtemp);
        foreach ($final_restcontent_idarrtemp as $key => $value){
            $final_restcontent_idarr[] = $value;
        }

        ###############Code for Category :: Start#################
        //category :: restaurant_menu_item 
        $fiesds = 'entity_id,content_id,image,is_masterdata';
        //Normal data
        $category = $this->onetime_script_model->getNormalData('category',$fiesds);
        if($category && !empty($category))
        {
            //Code for update the restaurant menu table :: Start
            $category_id = array_column($category, 'entity_id');
            $category_content_id = array_column($category, 'content_id');                
            $edit_data = array('category_id'=>null);
            $this->onetime_script_model->updateMenuData($edit_data,'restaurant_menu_item','category_id',$category_id,'no');
            //End
            
            //Code for delete the image from folder :: Start
            for($ct=0;$ct<count($category);$ct++)
            {
                $imageurl = $category[$ct]->image;
                if(file_exists(FCPATH.'uploads/'.$imageurl)){
                    @unlink(FCPATH.'uploads/'.$imageurl);
                }
            }
            //Code for delete the image from folder :: End

            //Code for delete data from Content general table
            $this->onetime_script_model->deleteMultiData('content_general','content_general_id',array_unique($category_content_id));
        }
        $this->onetime_script_model->DeleteNormaldata('category');
        ###############Code for Category :: End#################

        ###############Code for Add-on category :: Start###############
        //add_ons_category :: add_ons_master
        $fiesds = 'entity_id,content_id,is_masterdata';
        //Normal data
        $addon_category = $this->onetime_script_model->getNormalData('add_ons_category',$fiesds);
        if($addon_category && !empty($addon_category))
        {
            $addon_catid = array_column($addon_category, 'entity_id');
            $addon_content_idid = array_column($addon_category, 'content_id');
            if(!empty($addon_catid))
            {
                //Code for delete data from Add on master table
                $this->onetime_script_model->deleteaddOnsMasterData('category_id',$addon_catid);
            }
            //Code for delete data from Content general table
            $this->onetime_script_model->deleteMultiData('content_general','content_general_id',array_unique($addon_content_idid));
        }
        $this->onetime_script_model->DeleteNormaldata('add_ons_category');
        ###############Code for Add-on category :: End###############

        ###############Code for Delivery charge :: Start###############
        //delivery_charge :: restaurant
        $fiesds = 'charge_id';
        //Normal data
        $delivery_charge = $this->onetime_script_model->getNormalData('delivery_charge',$fiesds);        
        if($delivery_charge && !empty($delivery_charge))
        {
            $this->onetime_script_model->DeleteNormaldatawithrest('delivery_charge','restaurant_id',$final_restcontent_idarr);            
        }
        ###############Code for Delivery charge :: End###############

        ###############Code for Food type :: Start###############
        //food_type :: restaurant, restaurant_menu_item
        $fiesds = 'entity_id,content_id';
        //Normal data
        $food_type = $this->onetime_script_model->getNormalData('food_type',$fiesds);        
        if($food_type && !empty($food_type))
        {
            //Code for update the restaurant menu table :: Start
            $food_typeidarr = array_column($food_type, 'entity_id');
            $food_typecontent_idarr = array_column($food_type, 'content_id');                
            $edit_data = array('food_type'=>null);
            $this->onetime_script_model->updateMenuData($edit_data,'restaurant_menu_item','food_type',$food_typeidarr,'no');
            //End

            //Code for remove the food type from restaurant table :: Start
            if($final_restcontent_idarr && !empty($final_restcontent_idarr))
            {
                $fiesds = 'entity_id,food_type';
                $food_restdata = $this->onetime_script_model->getAllData('restaurant',$fiesds,'content_id',$final_restcontent_idarr);
                if($food_restdata && !empty($food_restdata))
                {
                    for($rt=0;$rt<count($food_restdata);$rt++)
                    {
                        //Code for filter food type :: Start
                        $rest_food_type = $food_restdata[$rt]->food_type;
                        $food_restdataarr = explode(",",$rest_food_type);
                        if($rest_food_type && $rest_food_type!='' && $rest_food_type!=null)
                        {
                            foreach($food_typeidarr as $fkey => $fvalue)
                            {
                                if(in_array($fvalue, $food_restdataarr))
                                {
                                   $delkey = array_search($fvalue, $food_restdataarr);
                                    if (false !== $delkey) {
                                        unset($food_restdataarr[$delkey]);
                                    }
                                }                                
                            }
                            $edit_data = array('food_type'=>implode(",", $food_restdataarr));                            
                            $this->onetime_script_model->updateMasterData($edit_data,'restaurant','entity_id',$food_restdata[$rt]->entity_id);
                        }
                        //Code for filter food type :: End                        
                    }
                }
            }            
            //Code for remove the food type from restaurant table :: End

            //Code for delete data from Content general table
            $this->onetime_script_model->deleteMultiData('content_general','content_general_id',array_unique($food_typecontent_idarr));
        }
        $this->onetime_script_model->DeleteNormaldata('food_type');
        ###############Code for Food type :: End###############

        ###############Code for recipe :: Start###############
        //recipe :: restaurant_menu_recipe_map
        $fiesds = 'entity_id,content_id,image';
        //Normal data
        $recipe = $this->onetime_script_model->getNormalData('recipe',$fiesds);        
        if($recipe && !empty($recipe))
        {
            //Code for delete the data from restaurant_menu_recipe_map table :: Start
            $recipeidarr = array_column($recipe, 'content_id');
            $this->onetime_script_model->deleteMultiData('restaurant_menu_recipe_map','recipe_content_id',$recipeidarr);            
            //End

            //Code for delete data from Content general table
            $this->onetime_script_model->deleteMultiData('content_general','content_general_id',array_unique($recipeidarr));
        }
        $this->onetime_script_model->DeleteNormaldata('recipe');       
        ###############Code for recipe :: End###############

        ###############Code for Restaurant menu item :: Start###############
        //restaurant_menu_item :: restaurant_menu_suggestion, restaurant_menu_recipe_map, add_ons_master, coupon_item_map
        $fiesds = 'entity_id,content_id,is_masterdata';
        //Normal data
        $restaurant_menu = $this->onetime_script_model->getNormalData('restaurant_menu_item',$fiesds,$test_restidarr);        
        if($restaurant_menu && !empty($restaurant_menu))
        {
            $restaurant_menucontent_idarr = array_column($restaurant_menu, 'content_id');
            $restaurant_menuidarr = array_column($restaurant_menu, 'entity_id');
            //Code for delete the data from restaurant_menu_recipe_map table :: Start
            $this->onetime_script_model->deleteMultiData('restaurant_menu_recipe_map','menu_content_id',$restaurant_menucontent_idarr);
            //End

            //Code for delete the data from restaurant_menu_suggestion table :: Start
            $this->onetime_script_model->deleteMultiData('restaurant_menu_suggestion','menu_content_id',$restaurant_menucontent_idarr);
            //End

            //Code for delete the data from coupon_item_map table :: Start
            $this->onetime_script_model->deleteMultiData('coupon_item_map','item_id',$restaurant_menucontent_idarr);
            //End

            //Code for delete the data from add_ons_master table :: Start
            $this->onetime_script_model->deleteMultiData('add_ons_master','menu_id',$restaurant_menuidarr);
            //End

            //Code for delete the image from folder :: Start
            for($ct=0;$ct<count($restaurant_menu);$ct++)
            {
                $imageurl = $restaurant_menu[$ct]->image;
                if(file_exists(FCPATH.'uploads/'.$imageurl))
                {
                    @unlink(FCPATH.'uploads/'.$imageurl);
                }
            }
            //Code for delete the image from folder :: End

            //Code for delete data from Content general table
            $this->onetime_script_model->deleteMultiData('content_general','content_general_id',array_unique($restaurant_menucontent_idarr));

        }
        $this->onetime_script_model->DeleteNormaldata('restaurant_menu_item',$test_restidarr);        
        ###############Code for Restaurant menu item :: End###############

        ###############Code for Restaurant package :: Start###############
        //restaurant_package :: event, event_detail
        $fiesds = 'entity_id,content_id';
        //Normal data
        $restaurant_package=$this->onetime_script_model->getNormalData('restaurant_package',$fiesds,array_unique($test_restcontent_idarr));
        if($restaurant_package && !empty($restaurant_package))
        {
            //Code for delete the data from event table :: Start
            $restaurant_packageidarr = array_column($restaurant_package, 'content_id');            
            $this->onetime_script_model->deleteMultiData('event','package_id',array_unique($restaurant_packageidarr));
            //End
            //Code for delete data from Content general table
            $this->onetime_script_model->deleteMultiData('content_general','content_general_id',array_unique($restaurant_packageidarr));
        }
        $this->onetime_script_model->DeleteNormaldata('restaurant_package',array_unique($test_restcontent_idarr));
        ###############Code for Restaurant package :: End###############

        ###############Code for Restaurant :: Start###############
        //restaurant :: cart_detail, coupon, coupon_restaurant_map, delivery_charge, order_master, event, event_detail, 
        //              restaurant_address, restaurant_driver_map, restaurant_menu_item, review, table_master
        $fiesds = 'entity_id,content_id,is_masterdata,image';
        //Normal data
        $restaurantarr =$this->onetime_script_model->getNormalData('restaurant',$fiesds,$final_restcontent_idarr,'content_id');        
        if($restaurantarr && !empty($restaurantarr))
        {
            $restaurant_idarr = array_column($restaurantarr, 'entity_id');
            $restaurant_content_idarr = array_column($restaurantarr, 'content_id');
         
            //Code for delete the data from cart_detail table :: Start
            $this->onetime_script_model->deleteMultiData('cart_detail','restaurant_id',$restaurant_idarr);

            //Code for delete the data from coupon_restaurant_map and coupon table :: Start
            $coupon_idarr = array();
            $fiesds = 'coupon_id';
            $coupondata =$this->onetime_script_model->getAllData('coupon_restaurant_map',$fiesds,'restaurant_id',$restaurant_content_idarr);
            if($coupondata && !empty($coupondata))
            {
                $coupon_idarr = array_column($coupondata, 'coupon_id');                
            }

            //Delete data from coupon relation table
            $this->onetime_script_model->deleteMultiData('coupon_restaurant_map','restaurant_id',$restaurant_content_idarr);

            //Check code for coupon relation with coupon
            if(!empty($coupon_idarr))
            {
                $chkcoupondata =$this->onetime_script_model->getAllData('coupon_restaurant_map',$fiesds,'coupon_id',$coupon_idarr);

                if(empty($chkcoupondata))
                {
                    //delete record from coupon table
                    $this->onetime_script_model->deleteMultiData('coupon','entity_id',$coupon_idarr);
                }
            }            
            //Code for delete the data from coupon_restaurant_map and coupon table :: End

            //Delete data from event table 
            $this->onetime_script_model->deleteMultiData('event','restaurant_id',$restaurant_content_idarr);

            //Delete data from restaurant_driver_map table 
            $this->onetime_script_model->deleteMultiData('restaurant_driver_map','restaurant_content_id',$restaurant_content_idarr);

            //Delete data from restaurant_branch_map table 
            $this->onetime_script_model->deleteMultiData('restaurant_branch_map','restaurant_content_id',$restaurant_content_idarr);

            //Delete data from order_master table 
            $this->onetime_script_model->deleteMultiData('order_master','restaurant_id',$restaurant_idarr);

            //Delete data from review table 
            $this->onetime_script_model->deleteMultiData('review','restaurant_id',$restaurant_idarr);
            $this->onetime_script_model->deleteMultiData('review','restaurant_content_id',$restaurant_content_idarr);

            //Code for delete the data from table_master table :: Start
            $table_masteridarr = array();
            $fiesds = 'entity_id,content_id';
            $table_masterdata =$this->onetime_script_model->getAllData('table_master',$fiesds,'resto_entity_id',$restaurant_idarr);
            if($table_masterdata && !empty($table_masterdata))
            {
                $table_masteridarr = array_column($table_masterdata, 'entity_id');
                $table_mastercontent_id = array_column($table_masterdata, 'content_id');
                $this->onetime_script_model->deleteMultiData('table_status','table_master_id',$table_masteridarr);
                
                $this->onetime_script_model->deleteMultiData('table_master','entity_id',$table_masteridarr);
                //Code for delete data from Content general table
                $this->onetime_script_model->deleteMultiData('content_general','content_general_id',array_unique($table_mastercontent_id));
            }
            //Code for delete the data from table_master table :: End

            //Code for delete the image from folder :: Start
            for($ct=0;$ct<count($restaurantarr);$ct++)
            {
                $imageurl = $restaurantarr[$ct]->image;
                if(file_exists(FCPATH.'uploads/'.$imageurl))
                {
                    @unlink(FCPATH.'uploads/'.$imageurl);
                }
            }
            //Code for delete the image from folder :: End

            //End
            //Code for delete data from Content general table
            $this->onetime_script_model->deleteMultiData('content_general','content_general_id',array_unique($restaurant_content_idarr));
        }
        $this->onetime_script_model->DeleteNormaldata('restaurant',array_unique($test_restcontent_idarr),'content_id');
        ###############Code for Restaurant :: End###############

        ###############Code for Users :: Start###############
        //users :: order_master, driver_traking_map, restaurant_driver_map, table_status, user_address, user_event_notifications, review
        //          user_feedback, user_order_notification, wallet_history
        $fiesds = 'entity_id,is_masterdata,image';
        //Normal data
        $usersarr =$this->onetime_script_model->getNormalUserData('users',$fiesds);        
        if($usersarr && !empty($usersarr))
        {
            $users_idarr = array_column($usersarr, 'entity_id');
            //echo "<pre>"; print_r($users_idarr); exit;

            //Delete data from order_master table 
            $this->onetime_script_model->deleteMultiData('order_master','user_id',$users_idarr);

            //Delete data from driver_traking_map table 
            $this->onetime_script_model->deleteMultiData('driver_traking_map','driver_id',$users_idarr);

            //Delete data from restaurant_driver_map table 
            $this->onetime_script_model->deleteMultiData('restaurant_driver_map','driver_id',$users_idarr);            

            //Delete data from table_status table 
            $this->onetime_script_model->deleteMultiData('table_status','user_id',$users_idarr);

            //Delete data from user_event_notifications table 
            $this->onetime_script_model->deleteMultiData('user_event_notifications','user_id',$users_idarr);

            //Delete data from user_address table 
            $this->onetime_script_model->deleteMultiData('user_address','user_entity_id',$users_idarr);

            //Delete data from user_feedback table 
            $this->onetime_script_model->deleteMultiData('user_feedback','user_id',$users_idarr);

            //Delete data from user_order_notification table 
            $this->onetime_script_model->deleteMultiData('user_order_notification','user_id',$users_idarr);

            //Delete data from wallet_history table 
            /*$this->onetime_script_model->deleteMultiData('wallet_history','user_id',$users_idarr);*/

            //Delete data from review table 
            $this->onetime_script_model->deleteMultiData('review','user_id',$users_idarr);
            $this->onetime_script_model->deleteMultiData('review','order_user_id',$users_idarr);

            //Code for delete the image from folder :: Start
            for($ct=0;$ct<count($usersarr);$ct++)
            {
                $imageurl = $usersarr[$ct]->image;
                if(file_exists(FCPATH.'uploads/'.$imageurl))
                {
                    @unlink(FCPATH.'uploads/'.$imageurl);
                }
            }
            //Code for delete the image from folder :: End
        }
        $this->onetime_script_model->DeleteNormalUserdata('users');
        ###############Code for users :: End###############
        
        echo "Done..."; exit;
        

    }  
    //Script to remove the data from data base if it is not master data :: End
    //event booking reminder code :: start
    public function EventBookingReminder()
    {
        echo "Please contact to admin, Need to set in Cron when we go live"; exit;

        $currentDateTime = date("Y-m-d H:i:s");
        $newDateTime = date("Y-m-d H:i:s", strtotime("+2 hours"));      
        $this->db->select('event.booking_date,event.event_status,event.no_of_people,res.name as rname,res.content_id as rcontent_id,res.entity_id as rentity_id,u.first_name as fname,u.last_name as lname,u.email as uemail,res.currency_id,radd.address,u.device_id as udevice_id,u.notification as unoti');
        $this->db->join('restaurant as res','event.restaurant_id = res.content_id'); 
        $this->db->join('restaurant_address as radd','res.entity_id = radd.resto_entity_id'); 
        $this->db->join('users as u','event.user_id = u.entity_id');
        $this->db->where('event.booking_date >',$currentDateTime);
        $this->db->where('event.event_status !=', 'cancel');
        $this->db->where('res.status',1); 
        $this->db->where('res.language_slug',"en");
        $result = $this->db->get('event')->result_array();
        foreach ($result as $key => $value)
        {
            //Notification code require

            $hourdiff = round((strtotime($value['booking_date'] ) - strtotime($currentDateTime))/3600, 1);
            if($hourdiff <= 2 && $hourdiff >= 1.5)
            {
                $fields = array();  
                $languages = $this->db->select('*')->get_where('languages',array('language_slug'=>$value['lang_slug']))->first_row();  
                $this->lang->load('messages_lang', $languages->language_directory);        
                if($value['udevice_id'] && $value['unoti'] == 1){
                    #prep the bundle
                    $fields = array();
                    $event_msg = $this->lang->line('reminder'); 
                    $value['booking_date'] = $this->common_model->getZonebaseDate($value['booking_date']);
                    $time = date('g:i A',strtotime($value['booking_date']));            
                    $message =  sprintf($event_msg,$time,$value['rname'],$value['address'],$value['no_of_people']);
                    $fields['to'] = $value['udevice_id']; // only one user to send push notification
                    $fields['notification'] = array ('body'  => $message,'sound'=>'default');
                    $fields['notification']['title'] = $this->lang->line('customer_app_name');
                    $fields['data'] = array ('screenType'=>'event');
                   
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
                    $res_notification = curl_exec($ch);
                    curl_close($ch);  
                }
                $lang_slug = $this->session->userdata('language_slug');
                $Emaildata = $this->db->get_where('email_template',array('email_slug'=>'event-booking-reminder','language_slug'=>$this->session->userdata('language_slug'),'status'=>1))->first_row();      
                //get System Option Data
                $this->db->select('OptionValue');
                $FromEmailID = $this->db->get_where('system_option',array('OptionSlug'=>'From_Email_Address'))->first_row();
                $this->db->select('OptionValue');
                $FromEmailName = $this->db->get_where('system_option',array('OptionSlug'=>'Email_From_Name'))->first_row();
                $arrayData = array('FirstName'=>$value['fname'],'time'=>$time,'Restaurant_name'=>$value['rname'],'Address'=>$value['address'],'peoples'=>$value['no_of_people']);
                $EmailBody = generateEmailBody($Emaildata->message,$arrayData);
                if(!empty($EmailBody)){
                    $this->load->library('email');  
                    $config['charset'] = "utf-8";
                    $config['mailtype'] = "html";
                    $config['newline'] = "\r\n";      
                    $this->email->initialize($config);  
                    $this->email->from($FromEmailID->OptionValue, $FromEmailName->OptionValue);  
                    $this->email->to($value['uemail']);      
                    $this->email->subject($Emaildata->subject);  
                    $this->email->message($EmailBody);            
                    $this->email->send();
                }
            }
        } 
        exit;       
    }
    //event booking reminder code :: end
    //Script to optimize the images :: Start
    public function compressAllstoreImage()
    {
        echo "Please contact to admin"; exit;
        ini_set('max_execution_time', 0);
        ini_set('memory_limit', '-1');
        $directorypath = FCPATH.'uploadevdpl/menu';
        $this->compressDirectoryImages($directorypath);
        echo "done"; exit;
    }
    function compressDirectoryImages($directory, $exts = array('jpeg', 'jpg', 'gif', 'png'))
    {
        if(substr($directory, -1) == '/')
        {
            $directory = substr($directory, 0, -1);
        }

        if(is_readable($directory) && (file_exists($directory) || is_dir($directory)))
        {
            $directoryList = opendir($directory);
            while($file = readdir($directoryList))
            {
                if($file != '.' && $file != '..')
                {
                    $path = $directory . '/' . $file;
                   
                    if (is_readable($path))
                    {
                        if(is_dir($path))
                        {
                            return $this->compressDirectoryImages($path, $exts);
                        }
                        $imageextarr = pathinfo($path);
                        $img_ext = $imageextarr['extension'];
                       
                        if(is_file($path) && in_array(strtolower($img_ext), $exts))
                        {
                            $imageUploadPath = $path; 
                            $imageTemp = $path;                            
                            $this->common_model->compressImage($imageTemp, $imageUploadPath); 
                        }
                    }
                }
            }
            closedir($directoryList);
        }        
    }
    //Script to optimize the images :: End
    //table booking reminder code :: start
    public function TableBookingReminder()
    {
        echo "Please contact to admin, Need to set in Cron when we go live"; exit;
        $currentDateTime = date("Y-m-d H:i");
        $currentDate = date("Y-m-d"); 
        $this->db->select('table.booking_date,table.start_time,table.end_time,table.booking_status,table.no_of_people,res.name as rname,res.content_id as rcontent_id,res.entity_id as rentity_id,u.first_name as fname,u.last_name as lname,u.email as uemail,res.currency_id,radd.address,u.device_id as udevice_id,u.notification as unoti');
        $this->db->join('restaurant as res','table.restaurant_content_id = res.content_id'); 
        $this->db->join('restaurant_address as radd','res.entity_id = radd.resto_entity_id'); 
        $this->db->join('users as u','table.user_id = u.entity_id');
        $this->db->where('table.booking_date >=',$currentDate);
        $this->db->where('table.booking_status !=', 'cancelled');
        $this->db->where('res.status',1); 
        $this->db->where('res.language_slug',"en");
        $result = $this->db->get('table_booking as table')->result_array();
        foreach ($result as $key => $value)
        {
            //Notification code require
            $date_time = $value['booking_date']." ".$value['start_time'];
            $hourdiff = round((strtotime($date_time ) - strtotime($currentDateTime))/3600, 1);
            if($hourdiff <= 2 && $hourdiff >= 1.5)
            {
                $fields = array();  
                $languages = $this->db->select('*')->get_where('languages',array('language_slug'=>$value['lang_slug']))->first_row();  
                $this->lang->load('messages_lang', $languages->language_directory);        
                if($value['udevice_id'] && $value['unoti'] == 1){
                    #prep the bundle
                    $fields = array();
                    $table_msg = $this->lang->line('table_reminder'); 
                    $start_time = $this->common_model->getZonebaseTime($value['start_time']);
                    $time = date('g:i A',strtotime($start_time));           
                    $message =  sprintf($table_msg,$time,$value['rname'],$value['address'],$value['no_of_people']);
                    $fields['to'] = $value['udevice_id']; // only one user to send push notification
                    $fields['notification'] = array ('body'  => $message,'sound'=>'default');
                    $fields['notification']['title'] = $this->lang->line('customer_app_name');
                    $fields['data'] = array ('screenType'=>'table');
                   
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
                    $res_notification = curl_exec($ch);
                    curl_close($ch);  
                }
                $lang_slug = $this->session->userdata('language_slug');
                $Emaildata = $this->db->get_where('email_template',array('email_slug'=>'table-booking-reminder','language_slug'=>$this->session->userdata('language_slug'),'status'=>1))->first_row();      
                //get System Option Data
                $this->db->select('OptionValue');
                $FromEmailID = $this->db->get_where('system_option',array('OptionSlug'=>'From_Email_Address'))->first_row();
                $this->db->select('OptionValue');
                $FromEmailName = $this->db->get_where('system_option',array('OptionSlug'=>'Email_From_Name'))->first_row();
                $arrayData = array('FirstName'=>$value['fname'],'time'=>$value['start_time'],'Restaurant_name'=>$value['rname'],'Address'=>$value['address'],'peoples'=>$value['no_of_people']);
                $EmailBody = generateEmailBody($Emaildata->message,$arrayData);
                print_r($EmailBody);
                if(!empty($EmailBody)){
                    $this->load->library('email');  
                    $config['charset'] = "utf-8";
                    $config['mailtype'] = "html";
                    $config['newline'] = "\r\n";      
                    $this->email->initialize($config);  
                    $this->email->from($FromEmailID->OptionValue, $FromEmailName->OptionValue);  
                    $this->email->to($value['uemail']);      
                    $this->email->subject($Emaildata->subject);  
                    $this->email->message($EmailBody);            
                    $this->email->send();
                }
            }
        } 
        exit;       
    }
    //table booking reminder code :: end
}
?>