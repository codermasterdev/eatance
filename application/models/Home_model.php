<?php
class Home_model extends CI_Model {
    function __construct()
    {
        parent::__construct();        
    }
    //server side check email exist
    public function checkEmail($Email)
    {
        $this->db->where('email',$Email);
        $this->db->where('is_deleted',0);
        return $this->db->get('users')->num_rows();   
    }
    public function checkAllEmail($Email)
    {
        $this->db->where('email',$Email);
        $this->db->where('user_type','User');
        return $this->db->get('users')->num_rows();   
    }
    //server side check email exist
    public function checkPhone($Phone)
    {
        $this->db->where('mobile_number',$Phone);
        $this->db->where('is_deleted',0);
        return $this->db->get('users')->num_rows();  
    }
    // validation for mobile number 
    public function mobileCheck($mobile_number,$phncode){
        //return $this->db->get_where('users',array('is_deleted'=>0,'mobile_number'=>$mobile_number,'phone_code'=>$phncode))->num_rows();
        return $this->db->get_where('users',array('mobile_number'=>$mobile_number,'phone_code'=>$phncode,'user_type'=>'User'))->num_rows();
    }
    // get restaurant details
    public function getRestaurants($order_mode=NULL){ 
        $language_slug = $this->session->userdata('language_slug');
        $this->db->select("restaurant.entity_id as restaurant_id,restaurant.name,address.address,address.landmark,address.latitude,address.longitude,restaurant.image,restaurant.timings,restaurant.restaurant_slug,restaurant.content_id,restaurant.language_slug,restaurant.enable_hours,restaurant.branch_entity_id,restaurant.order_mode");
        $this->db->join('restaurant_address as address','restaurant.entity_id = address.resto_entity_id','left');
        $this->db->group_by('restaurant.content_id');
        //New code for search order mode Start
        if (!empty($order_mode)){
            $wherefindom = "(find_in_set ('".$order_mode."', restaurant.order_mode))";
            $this->db->where($wherefindom);
        }
        //New code for search order mode end
        $result = $this->db->get_where('restaurant',array('status'=>1))->result_array();
        $finalData = array();
        if (!empty($result)) {
            foreach ($result as $key => $value) {
                $timing = $value['timings'];
                if($timing){
                   $timing =  unserialize(html_entity_decode($timing));
                   $newTimingArr = array();
                    $day = date("l");
                    foreach($timing as $keys=>$values) {
                        $day = date("l");
                        if($keys == strtolower($day)){
                            $close = 'Closed';
                            if($value['enable_hours']=='1')
                            {
                                $newTimingArr[strtolower($day)]['open'] = (!empty($values['open']))?$this->common_model->getZonebaseTime($values['open']):'';
                                $newTimingArr[strtolower($day)]['close'] = (!empty($values['close']))?$this->common_model->getZonebaseTime($values['close']):'';
                                $newTimingArr[strtolower($day)]['off'] = (!empty($values['open']) && !empty($values['close']))?'open':'close';
                                $close = 'Closed';
                                if (!empty($values['open']) && !empty($values['close'])) {
                                    $close = $this->common_model->Checkopenclose($this->common_model->getZonebaseTime($values['open']),$this->common_model->getZonebaseTime($values['close']));
                                }
                                $newTimingArr[strtolower($day)]['closing'] = $close;
                            }
                            else
                            {
                                $newTimingArr[strtolower($day)]['open'] = '';
                                $newTimingArr[strtolower($day)]['close'] = '';
                                $newTimingArr[strtolower($day)]['off'] = 'close';
                                $newTimingArr[strtolower($day)]['closing'] = $close;
                            }
                        }
                    }
                }
                else
                {
                    $newTimingArr[strtolower($day)]['closing'] = 'close';
                    $newTimingArr[strtolower($day)]['open'] = '';
                    $newTimingArr[strtolower($day)]['close'] ='';
                    $newTimingArr[strtolower($day)]['off'] = 'close';
                }
                $result[$key]['timings'] = $newTimingArr[strtolower($day)];
                $result[$key]['image'] = ($value['image'])?$value['image']:'';
            }
            $content_id = array();
            $RestDataArr = array();
            foreach ($result as $key => $value) { 
                $content_id[] = $value['content_id'];
                $RestDataArr[$value['content_id']] = array(
                    'content_id' =>$value['content_id'],
                    'restaurant_slug' =>$value['restaurant_slug'],
                    'restaurant_id'=>$value['restaurant_id']
                );
            }    
            if(!empty($content_id)){
                $this->db->select("restaurant.entity_id as restaurant_id,restaurant.name,address.address,address.landmark,address.latitude,address.longitude,restaurant.image,restaurant.timings,restaurant.restaurant_slug,restaurant.content_id,restaurant.language_slug,restaurant.enable_hours,restaurant.branch_entity_id,restaurant.order_mode");
                $this->db->join('restaurant_address as address','restaurant.entity_id = address.resto_entity_id','left');
                $this->db->where_in('restaurant.content_id',$content_id);
                $this->db->where('restaurant.language_slug',$language_slug);
                //New code for search order mode Start
                if (!empty($order_mode)){
                    $wherefindom = "(find_in_set ('".$order_mode."', restaurant.order_mode))";
                    $this->db->where($wherefindom);
                }
                //New code for search order mode end
                $this->db->where('restaurant.status',1);
                $this->db->group_by('restaurant.content_id');
                $this->db->order_by('restaurant.entity_id');
                $restaurantLng = $this->db->get('restaurant')->result_array();
                foreach ($restaurantLng as $key => $value) {
                    $timing = $value['timings'];
                    if($timing){
                       $timing =  unserialize(html_entity_decode($timing));
                       $newTimingArr = array();
                        $day = date("l");
                        foreach($timing as $keys=>$values) {
                            $day = date("l");
                            if($keys == strtolower($day)){
                                $close = 'Closed';
                                if($value['enable_hours']=='1')
                                {
                                    $newTimingArr[strtolower($day)]['open'] = (!empty($values['open']))?$this->common_model->getZonebaseTime($values['open']):'';
                                    $newTimingArr[strtolower($day)]['close'] = (!empty($values['close']))?$this->common_model->getZonebaseTime($values['close']):'';
                                    $newTimingArr[strtolower($day)]['off'] = (!empty($values['open']) && !empty($values['close']))?'open':'close';
                                    $close = 'Closed';
                                    if (!empty($values['open']) && !empty($values['close'])) {
                                        $close = $this->common_model->Checkopenclose($this->common_model->getZonebaseTime($values['open']),$this->common_model->getZonebaseTime($values['close']));
                                    }
                                    $newTimingArr[strtolower($day)]['closing'] = $close;
                                }
                                else
                                {
                                    $newTimingArr[strtolower($day)]['open'] = '';
                                    $newTimingArr[strtolower($day)]['close'] = '';
                                    $newTimingArr[strtolower($day)]['off'] = 'close';
                                    $newTimingArr[strtolower($day)]['closing'] = $close;
                                }
                            }
                        }
                    }
                    else
                    {
                        $newTimingArr[strtolower($day)]['closing'] = 'close';
                        $newTimingArr[strtolower($day)]['open'] = '';
                        $newTimingArr[strtolower($day)]['close'] ='';
                        $newTimingArr[strtolower($day)]['off'] = 'close';
                    }
                    $restaurantLng[$key]['timings'] = $newTimingArr[strtolower($day)];
                    $restaurantLng[$key]['image'] = ($value['image'])?$value['image']:'';
                }

                foreach ($restaurantLng as $key => $value)
                {
                    //Code for find the main restaurant name :: Start
                    $rest_name = $value['name'];
                    /*if($value['branch_entity_id']>0)
                    {
                        $this->db->select("entity_id, name");
                        $this->db->where('language_slug',$language_slug);
                        $this->db->where('status',1);
                        $this->db->where('entity_id',$value['branch_entity_id']);
                        $rest_result =  $this->db->get('restaurant')->first_row();
                        if($rest_result->name!='' && $rest_result)
                        {
                            $rest_name = $rest_result->name.' ('.$value['name'].')';
                        }                    
                    }*/                
                    //Code for find the main restaurant name :: End

                    $finalData[$value['content_id']] = array(
                        'MainRestaurantID'=> $value['restaurant_id'],
                        'name'=> $rest_name,
                        'address'=> $value['address'],
                        'landmark'=> $value['landmark'],
                        'latitude'=> $value['latitude'],
                        'longitude'=> $value['longitude'],
                        'image'=> $value['image'],                    
                        'timings'=> $value['timings'],                
                        'language_slug'=> $value['language_slug'],
                        'content_id' =>$RestDataArr[$value['content_id']]['content_id'],
                        'restaurant_slug' =>$RestDataArr[$value['content_id']]['restaurant_slug'],
                        'restaurant_id'=>$RestDataArr[$value['content_id']]['restaurant_id']
                    );
                }
            }
        } 
        return $finalData;
    }
    // get restaurant reviews
    public function getRestaurantReview($restaurant_content_id){
        $this->db->select("review.restaurant_id,review.rating,review.review,users.first_name,users.last_name,users.image");
        $this->db->join('users','review.user_id = users.entity_id','left');
        $this->db->where('review.status',1);
        $this->db->where('review.restaurant_content_id',$restaurant_content_id);
        $this->db->where('(review.order_user_id = 0 OR review.order_user_id is NULL)');
        $result =  $this->db->get('review')->result();
        $avg_rating = 0;
        if (!empty($result)) {
            $rating = array_column($result, 'rating');
            $a = array_filter($rating);
            if(count($a)) {
                $average = array_sum($a)/count($a);
                $avg_rating = number_format($average,1);
            }
            
        }
        return $avg_rating;
    }
    // get all categories
    public function getAllCategories()
    {
        $language_slug = ($this->session->userdata('language_slug'))?$this->session->userdata('language_slug'):'en';
        $this->db->select("category.entity_id,category.name,category.image,category.image");
        $this->db->join('restaurant_menu_item','restaurant_menu_item.category_id = category.entity_id');
        $this->db->join('restaurant','restaurant_menu_item.restaurant_id = restaurant.entity_id');
        $this->db->where('restaurant_menu_item.status',1);
        $this->db->where('restaurant.status',1);        
        $this->db->where('category.language_slug',$language_slug);
        $this->db->order_by('sequence','ASC');
        $this->db->group_by('category.content_id');
        return $this->db->get_where('category',array('category.status'=>1))->result();
    }
    // search restaurant details
    public function searchRestaurants($category_id){
        $this->db->select("restaurant.entity_id as restaurant_id,restaurant.content_id as res_content_id,restaurant.name,address.address,address.landmark,address.latitude,address.longitude,restaurant.image,restaurant.timings,restaurant.restaurant_slug,restaurant.enable_hours");
        $this->db->join('restaurant','restaurant_menu_item.restaurant_id = restaurant.entity_id','left');
        $this->db->join('restaurant_address as address','restaurant.entity_id = address.resto_entity_id','left');
        $this->db->where('restaurant_menu_item.category_id',$category_id);
        $this->db->where('restaurant_menu_item.status',1);
        $this->db->where('restaurant.status',1);
        $this->db->group_by('restaurant.entity_id');
        $result = $this->db->get('restaurant_menu_item')->result_array();
        if (!empty($result)) {
            foreach ($result as $key => $value) {
                $timing = $value['timings'];
                if($timing){
                   $timing =  unserialize(html_entity_decode($timing));
                   $newTimingArr = array();
                    $day = date("l");
                    foreach($timing as $keys=>$values) {
                        $day = date("l");
                        if($keys == strtolower($day))
                        {
                            $close = 'Closed';
                            if($value['enable_hours']=='1')
                            {
                                $newTimingArr[strtolower($day)]['open'] = (!empty($values['open']))?$this->common_model->getZonebaseTime($values['open']):'';
                                $newTimingArr[strtolower($day)]['close'] = (!empty($values['close']))?$this->common_model->getZonebaseTime($values['close']):'';
                                $newTimingArr[strtolower($day)]['off'] = (!empty($values['open']) && !empty($values['close']))?'open':'close';
                                $close = 'Closed';
                                if (!empty($values['open']) && !empty($values['close'])) {
                                    $close = $this->common_model->Checkopenclose($this->common_model->getZonebaseTime($values['open']),$this->common_model->getZonebaseTime($values['close']));
                                }
                                $newTimingArr[strtolower($day)]['closing'] = $close;
                            }
                            else
                            {
                                $newTimingArr[strtolower($day)]['open'] = '';
                                $newTimingArr[strtolower($day)]['close'] = '';
                                $newTimingArr[strtolower($day)]['off'] = 'close';
                                $newTimingArr[strtolower($day)]['closing'] = $close;
                            }                           
                        }
                    }
                }
                else
                {
                    $newTimingArr[strtolower($day)]['closing'] = 'close';
                    $newTimingArr[strtolower($day)]['open'] = '';
                    $newTimingArr[strtolower($day)]['close'] ='';
                    $newTimingArr[strtolower($day)]['off'] = 'close';
                }
                $result[$key]['timings'] = $newTimingArr[strtolower($day)];
                $result[$key]['image'] = ($value['image'])?$value['image']:'';
            }
        } 
        return $result;
    }
    // get coupons
    public function getAllCoupons(){
        $this->db->order_by('updated_date','desc');
        //$this->db->limit(6);
        return $this->db->get_where('coupon',array(
            'start_date <=' => date('Y-m-d H:i:s'),
            'end_date >=' => date('Y-m-d H:i:s'),
            'status' => 1,
            'show_in_home' => 1,
            'coupon_type !=' => 'dine_in'
        ))->result();
    }
     /*
     * Insert / Update facebook profile data into the database
     * @param array the data for inserting into the table
     */
    //facebook login
    public function checkUser($userData = array()){
        if(!empty($userData)){
            //check whether user data already exists in database with same oauth info
            $this->db->select('entity_id');
            $this->db->from('users');
            $this->db->where('login_type',$userData['login_type']); 
            $this->db->where('social_media_id',$userData['social_media_id']);
            $prevQuery = $this->db->get();
            $prevCheck = $prevQuery->num_rows();
            
            if($prevCheck > 0){
                $prevResult = $prevQuery->row_array();
                //update user data
                $userData['updated_date'] = date("Y-m-d H:i:s");
                $update = $this->db->update('users', $userData, array('entity_id' => $prevResult['entity_id']));
                //get user ID
                $userID = $prevResult['entity_id'];
            }else{
                //insert user data
                $userData['mobile_number'] = '';
                $userData['status']  = 1;
                //$userData['active'] = '';
                $insert = $this->db->insert('users', $userData);
                //get user ID
                $userID = $this->db->insert_id();
            }
        }
        $this->db->where('entity_id',$userID);
        $this->db->where("user_type",'User');
        return $this->db->get('users')->first_row(); //return user ID
    }
}