<?php
class Common_model extends CI_Model {
    function __construct()
    {
        parent::__construct();
        $this->db->query("set session sql_mode=''");
        if (!defined('main_color'))
        {
            /*$this->db->where('OptionSlug','main_color');
            $this->db->or_where('OptionSlug','txt_color');*/
            /*$this->db->or_where('OptionSlug','default_latitude');
            $this->db->or_where('OptionSlug','default_longitude');*/
            //$this->db->or_where('OptionSlug','DRIVER_NEAR_KM');

            $this->db->select('OptionValue,OptionSlug');
            $this->db->where_in('OptionSlug',array('gradient_light_color','gradient_dark_color','google_key','USER_NEAR_KM','maximum_range','facebook','twitter','linkedin','website_header_script','website_body_script','website_footer_script','currency','cancel_order_timer'));
            $styles = $this->db->get('system_option')->result();
            foreach ($styles as $key => $value) {
                if($value->OptionSlug == "maximum_range" ){
                    define("NEAR_KM", $value->OptionValue);
                    define("DRIVER_NEAR_KM", $value->OptionValue);
                }else if($value->OptionSlug == "currency"){
                    define("DEFAULT_CURRENCY_ID", $value->OptionValue);
                }else if($value->OptionSlug == "cancel_order_timer"){
                    define("SECONDS_TO_CANCEL", $value->OptionValue);
                }else {
                    define($value->OptionSlug, $value->OptionValue);
                }
            }            
        }
        //Code for deactive user log out if loging :: Start
        if($this->session->userdata('AdminUserID'))
        {
            $UserTypeval = $this->session->userdata('AdminUserType');
            $this->db->select('entity_id,status,is_deleted');
            $this->db->where('entity_id',$this->session->userdata('AdminUserID'));                            
            $result = $this->db->get('users')->first_row();            
            if(($result->status=='0' || $result->is_deleted=='1') && !empty($result))
            {
                if($UserTypeval!='User')
                {
                    $this->session->unset_userdata('AdminUserID');
                    $this->session->unset_userdata('adminFirstname');
                    $this->session->unset_userdata('adminLastname');
                    $this->session->unset_userdata('adminemail');
                    $this->session->unset_userdata('is_admin_login');  
                    $this->session->unset_userdata('AdminUserType');
                    $this->session->unset_userdata('parent_adminid');
                    $this->session->unset_userdata('admincountry');  
                    $this->session->unset_userdata('restaurant'); 
                    /*$this->session->sess_destroy();*/
                    $this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate, no-transform, max-age=0, post-check=0, pre-check=0");
                    $this->output->set_header("Pragma: no-cache");
                    redirect(base_url().ADMIN_URL.'/home', 'refresh');
                    exit;
                }
                else
                {
                    $this->session->unset_userdata('AdminUserID');
                    $this->session->unset_userdata('userFirstname');
                    $this->session->unset_userdata('userLastname');
                    $this->session->unset_userdata('userEmail');
                    $this->session->unset_userdata('userPhone');
                    $this->session->unset_userdata('is_user_login'); 
                    $this->session->unset_userdata('package_id');
                    $this->session->unset_userdata('social_media_id');
                    $this->session->unset_userdata('previous_url');
                    delete_cookie('cart_details');
                    delete_cookie('cart_restaurant');          
                    $this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate, no-transform, max-age=0, post-check=0, pre-check=0");
                    $this->output->set_header("Pragma: no-cache");
                    redirect(base_url().'/home', 'refresh');
                    exit;
                }
            }
            //Code for deactive user log out if loging :: End
        }
        if (empty($this->session->userdata('language_slug'))) {
            $default_lang = $this->getdefaultlang();
            $this->session->set_userdata('language_directory',$default_lang->language_directory);
            $this->config->set_item('language', $default_lang->language_directory);
            $this->session->set_userdata('language_slug',$default_lang->language_slug);
        }
    }
    //get notification count 
    public function getNotificationCount(){
        $this->db->select('SUM(order_count) as order_count');
        $this->db->where('admin_id',$this->session->userdata('AdminUserID'));
        return $this->db->get('order_notification')->first_row();
    }
    public function get_delivery_pickup_order_notification_count(){
        $this->db->select('order_count');
        $this->db->where('admin_id',$this->session->userdata('AdminUserID'));
        return $this->db->get('order_notification')->first_row();
    }
    //get notification count 
    public function getEventNotificationCount(){ 
        $this->db->select('event_count');
        $this->db->where('admin_id',$this->session->userdata('AdminUserID'));
        return $this->db->get('event_notification')->first_row();
    }
    public function getLanguages()
    {
        $this->db->where('active',1);
        return $this->db->get_where('languages')->result();
    }    
    public function getCmsPages($language_slug,$cms_slug=NULL)
    {
        if (!empty($cms_slug)) {
            $array = array('language_slug'=>$language_slug,'status'=>1,'CMSSlug'=>$cms_slug);
        }
        else {
            $array = array('language_slug'=>$language_slug,'status'=>1);
        } 
        return $this->db->get_where('cms',$array)->result();
    }
    public function getFirstLanguages($slug){
        return $this->db->get_where('languages',array('language_slug'=>$slug))->first_row();
    }
    //get default lang
    public function getdefaultlang()
    {
        return $this->db->get_where('languages',array('language_default'=>1))->first_row();
    }
    //get item discount
    /*public function getItemDiscount($where){
        $this->db->where($where);
        $this->db->where('end_date >',date('Y-m-d H:i:s'));
        $result['couponAmount'] =  $this->db->get('coupon')->result_array();
        if(!empty($result['couponAmount'])){
            $res = array_column($result['couponAmount'], 'entity_id');
            $this->db->where_in('coupon_id',$res);
            $result['itemDetail'] = $this->db->get('coupon_item_map')->result_array();
        }
        return $result;
    }*/
    //get item discount
    public function getItemDiscount($where){
        $this->db->select('entity_id,max_amount,amount_type,amount');
        $this->db->where($where);
        $this->db->where('end_date >',date('Y-m-d H:i:s'));
        $result = $this->db->get('coupon')->result_array();
        if(!empty($result)){
            foreach ($result as $key => $value) {
                $this->db->select('item_id');
                $this->db->where('coupon_id',$value['entity_id']);
                $this->db->group_by('item_id');
                $item_ids = $this->db->get('coupon_item_map')->result_array();
                $item_ids = (!empty($item_ids))?array_column($item_ids, 'item_id'):array();
                $result[$key]['itemDetail'] = $item_ids;
            }
        }
        return $result;
    }
    //get table data
    public function getRestaurantinSession($tblname,$UserID)
    {
        /*$this->db->where('created_by',$UserID);*/
        $this->db->where('restaurant_owner_id',$UserID);
        return $this->db->get($tblname)->result_array();
    }

    // get all the currencies
    public function getCountriesCurrency(){
        return $this->db->get('currencies')->result_array();
    }
    // get the currency id from currency name
    public function getCurrencyID($currency_name){
        return $this->db->get_where('currencies',array('currency_name'=>$currency_name))->first_row();
    }
    // get currency symbol
    public function getCurrencySymbol($currency_id) {
        return $this->db->get_where('currencies',array('currency_id'=>$currency_id))->first_row();
    }
    // get currency symbol
    public function getRestaurantCurrency($content_id) {
        return $this->db->get_where('restaurant',array('content_id'=>$content_id))->first_row();
    }
    // get currency symbol
    public function getRestaurantCurrencySymbol($restaurant_id) {
        $this->db->select('currencies.currency_symbol,currencies.currency_code');
        $this->db->join('currencies','restaurant.currency_id = currencies.currency_id','left'); 
        return $this->db->get_where('restaurant',array('entity_id'=>$restaurant_id))->first_row();
    }
    // get currency symbol
    public function getEventCurrencySymbol($entity_id) {
        $this->db->select('currencies.currency_symbol');
        $this->db->join('restaurant','event.restaurant_id = restaurant.entity_id','left');
        $this->db->join('currencies','restaurant.currency_id = currencies.currency_id','left'); 
        return $this->db->get_where('event',array('event.entity_id'=>$entity_id))->first_row();
    }
    /****************************************
    Function: addData, Add record in table
    $tablename: Name of table    
    $data: array of data
    *****************************************/
    public function addData($tablename,$data)
    {   
        $this->db->insert($tablename,$data);            
        return $this->db->insert_id();
    }

    /****************************************
    Function: updateData, Update records in table
    $tablename: Name of table    
    $data: array of data
    $wherefieldname: where field name
    $wherefieldvalue: where field value
    ****************************************/
    public function updateData($tablename,$data,$wherefieldname,$wherefieldvalue)
    {        
        $this->db->where($wherefieldname,$wherefieldvalue);
        $this->db->update($tablename,$data);
        return $this->db->affected_rows();
    }

    /****************************************
    Function: updateData, Delete records from table
    $tablename: Name of table        
    $wherefieldname: where field name
    $wherefieldvalue: where field value
    ****************************************/
    public function deleteData($tablename,$wherefieldname,$wherefieldvalue)
    {        
        $this->db->where($wherefieldname,$wherefieldvalue);
        return $this->db->delete($tablename);        
    }

    /****************************************
    Function: getSingleRow, get first row from table in Object format using single WHERE clause
    $tablename: Name of table        
    $wherefieldname: where field name
    $wherefieldvalue: where field value
    ****************************************/
    public function getSingleRow($tablename,$wherefieldname,$wherefieldvalue)
    {
        $this->db->where($wherefieldname,$wherefieldvalue);
        return $this->db->get($tablename)->first_row();
    }

    /****************************************
    Function: getMultipleRows, get multiple row from table in Object format using single WHERE clause
    $tablename: Name of table        
    $wherefieldname: where field name
    $wherefieldvalue: where field value
    ****************************************/
    public function getMultipleRows($tablename,$wherefieldname,$wherefieldvalue)
    {
        $this->db->where($wherefieldname,$wherefieldvalue);
        return $this->db->get($tablename)->result();
    }

    /****************************************
    Function: getRowsMultipleWhere, get row from table in Object format using multiple WHERE clause
    $tablename: Name of table        
    $wherearray: where field array    
    ****************************************/
    public function getRowsMultipleWhere($tablename,$wherearray)
    {
        $this->db->where($wherearray);
        return $this->db->get($tablename)->result();
    }

    public function getSingleRowMultipleWhere($tablename,$wherearray)
    {
        $this->db->where($wherearray);
        return $this->db->get($tablename)->first_row();
    }

      /****************************************
    Function: getAllRows, get row from table in array object format 
    $tablename: Name of table        
    $wherearray: where field array    
    ****************************************/
    public function getAllRows($tablename)
    {
        return $this->db->get($tablename)->result();
    }
        /****************************************
    Function: getAllRecordArray, get row from table in array format 
    $tablename: Name of table        
    ****************************************/
    public function getAllRecordArray($tablename)
    {
        return $this->db->get($tablename)->result_array();
    }
    /****************************************
    Function: deleteInsertRecord, Delete existing records and insert new records
    $tablename: Name of table        
    $wherefieldname: where field name
    $wherefieldvalue: where field value
    $data: array of data that need to insert
    ****************************************/
    public function deleteInsertRecord($tablename,$wherefieldname,$wherefieldvalue,$data)
    {
        $this->db->where($wherefieldname,$wherefieldvalue);
        $this->db->delete($tablename);
        
        return $this->db->insert_batch($tablename,$data);
    }

    /****************************************
    Function: insertBatch, Bulk insert new records
    $tablename: Name of table        
    $data: array of data that need to insert
    ****************************************/
    public function insertBatch($tablename,$data)
    {
        return $this->db->insert_batch($tablename,$data);
    }

    /****************************************
    Function: updateBatch, Bulk update records
    $tablename: Name of table        
    $data: array of data that need to insert
    $fieldname: Field name used as WHERE Clause
    ****************************************/
    public function updateBatch($tablename,$data,$fieldname)
    {
        return $this->db->update_batch($tablename, $data, $fieldname);
    }
    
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
            }
            $avg_rating = number_format($average,1);
        }
        return $avg_rating;
    }

    public function getLang($language_slug){
        $this->db->select('language_name,language_slug');
        $this->db->where('language_slug',$language_slug);
        return $this->db->get('languages')->first_row();
    }

    public function getUsersNotification($user_id,$status=NULL)
    {
        $notifications = array();
        // orders
        $this->db->where('user_order_notification.user_id',$user_id);
        if ($status == 'unread') {
            $this->db->where('user_order_notification.view_status',0);
        }
        $this->db->join('order_master','order_master.entity_id=user_order_notification.order_id');
        $this->db->where('order_master.order_delivery != ','DineIn');
        $this->db->order_by('user_order_notification.datetime','desc');
        $orders = $this->db->get('user_order_notification')->result();
        if ( !empty($orders) ) {
            foreach ($orders as $key => $value)
            {
                $notification_slugval = $value->notification_slug;
                if($notification_slugval=='order_ongoing')
                { 
                    $this->db->select('order_delivery');
                    $this->db->where('entity_id',$value->order_id);
                    $orderarr = $this->db->get('order_master')->first_row();
                    if(strtolower($orderarr->order_delivery)=='pickup')
                    {
                        $order_notification_slug = 'order_is_readynoti';
                        $notification_slugval = $order_notification_slug;
                    }
                }
                $notifications[] = array(
                    'notification_type' => 'order',
                    'notification_type_id' => $value->user_notification_id,
                    'entity_id' => $value->order_id,
                    'user_id' => $value->user_id,
                    'notification_slug' => $notification_slugval,
                    'view_status' => $value->view_status,
                    'datetime' => $value->datetime,
                );
            }
        }
        // events
        $this->db->where('user_id',$user_id);
        if ($status == 'unread') {
            $this->db->where('view_status',0);
        }
        $this->db->order_by('datetime','desc');
        $events = $this->db->get('user_event_notifications')->result();
        if ( !empty($events) ) {
            foreach ($events as $key => $value) {
                $notifications[] = array(
                    'notification_type' => 'event',
                    'notification_type_id' => $value->event_notification_id,
                    'entity_id' => $value->event_id,
                    'user_id' => $value->user_id,
                    'notification_slug' => $value->notification_slug,
                    'view_status' => $value->view_status,
                    'datetime' => $value->datetime,
                );
            }
        }
        //table booking notification
        $this->db->where('user_id',$user_id);
        if ($status == 'unread') {
            $this->db->where('view_status',0);
        }
        $tables = $this->db->get('user_table_notifications')->result();
        if ( !empty($tables) ) {
            foreach ($tables as $key => $value) {
                $notifications[] = array(
                    'notification_type' => 'table',
                    'notification_type_id' => $value->table_notification_id,
                    'entity_id' => $value->table_id,
                    'user_id' => $value->user_id,
                    'notification_slug' => $value->notification_slug,
                    'view_status' => $value->view_status,
                    'datetime' => $value->datetime,
                );
            }
        }
        // sort array in descending order
        usort($notifications, function ($a, $b) {
            $dateA = date('Y-m-d H:i:s',strtotime($a['datetime']));
            $dateB = date('Y-m-d H:i:s',strtotime($b['datetime']));
            // descending ordering, use `<=` for ascending
            return $dateA <= $dateB;
        });
        return $notifications;
    }
    
    //get menu items
    public function getMenuItem($entity_id,$restaurant_id){
        $language_slug = $this->session->userdata('language_slug');
        $ItemDiscount = $this->getItemDiscount(array('status'=>1,'coupon_type'=>'discount_on_items'));

        $this->db->select('menu.restaurant_id,menu.is_deal,menu.entity_id as menu_id,menu.content_id as menu_content_id,menu.status,menu.name,menu.price,menu.menu_detail,menu.image,menu.is_veg,menu.recipe_detail,availability,c.name as category,c.entity_id as category_id,add_ons_master.add_ons_name,add_ons_master.add_ons_price,add_ons_category.name as addons_category,menu.check_add_ons,add_ons_category.entity_id as addons_category_id,add_ons_master.add_ons_id,add_ons_master.is_multiple,c.content_id as cat_content_id,res.content_id as res_content_id');
        $this->db->join('category as c','menu.category_id = c.entity_id','left');
        $this->db->join('restaurant as res','menu.restaurant_id = res.entity_id','left');
        $this->db->join('add_ons_master','menu.entity_id = add_ons_master.menu_id AND menu.check_add_ons = 1','left');
        $this->db->join('add_ons_category','add_ons_master.category_id = add_ons_category.entity_id','left');
        $this->db->where('menu.restaurant_id',$restaurant_id);
        $this->db->where('menu.language_slug',$language_slug);
        $this->db->where('menu.entity_id',$entity_id);
        $this->db->where('menu.status',1);
        $result = $this->db->get('restaurant_menu_item as menu')->result();

        $restaurant_data = $this->getSingleRow('restaurant','entity_id',$restaurant_id);
        $category_discount = '';
        if(!empty($restaurant_data) && $restaurant_data->content_id){
            $category_discount = $this->getCategoryDiscount($restaurant_data->content_id);
        }
        $menu = array();
        $item_not_appicable_for_item_discount = array();
        if (!empty($result)) {
            foreach ($result as $key => $value) {
                //offer price start
                $offer_price = '';
                /*Begin::Category Discount Coupon Check*/
                if(!empty($category_discount)){
                    foreach ($category_discount as $key => $cat_value) {
                        if(!empty($cat_value['combined'])){
                            if(isset($cat_value['combined'][$value->cat_content_id])){
                                if($value->price >= $cat_value['combined'][$value->cat_content_id]['minimum_amount']){
                                    array_push($item_not_appicable_for_item_discount, $value->menu_content_id);
                                    if($cat_value['combined'][$value->cat_content_id]['discount_type'] == 'Percentage'){
                                        $offer_price = $value->price - (($value->price * $cat_value['combined'][$value->cat_content_id]['discount_value'])/100);
                                    }
                                    if($cat_value['combined'][$value->cat_content_id]['discount_type'] == 'Amount'){
                                        $offer_price = $value->price - $cat_value['combined'][$value->cat_content_id]['discount_value'];
                                    }
                                }
                            }
                        }
                    }
                }
                /*End::Category Discount Coupon Check*/
                if(!empty($ItemDiscount)) {
                    foreach ($ItemDiscount as $cpnkey => $cpnvalue) {
                        if(!empty($cpnvalue['itemDetail'])) {
                            if(in_array($value->menu_content_id,$cpnvalue['itemDetail']) && !in_array($value->menu_content_id, $item_not_appicable_for_item_discount)){
                                if($cpnvalue['max_amount'] <= $value->price){ 
                                    if($cpnvalue['amount_type'] == 'Percentage'){
                                        $offer_price = $value->price - (($value->price * $cpnvalue['amount'])/100);
                                    }else if($cpnvalue['amount_type'] == 'Amount'){
                                        $offer_price = $value->price - $cpnvalue['amount'];
                                    }
                                }
                            }
                        }
                    }
                }
                $offer_price = ($offer_price)?number_format($offer_price, 2):'';
                //offer price end
                if (!isset($menu[$value->category_id])) 
                {
                    $menu[$value->category_id] = array();
                    $menu[$value->category_id]['category_id'] = $value->category_id;
                    $menu[$value->category_id]['category_name'] = $value->category;  
                }
                $image = ($value->image)?image_url.$value->image:'';
                $total = 0;
                if($value->check_add_ons == 1){
                    if(!isset($menu[$value->category_id]['items'][$value->menu_id])){
                       $menu[$value->category_id]['items'][$value->menu_id] = array();
                       $menu[$value->category_id]['items'][$value->menu_id] = array('restaurant_id'=>$value->restaurant_id,'menu_id'=>$value->menu_id,'name' => $value->name,'price' => $value->price,'offer_price'=>$offer_price,'menu_detail' => $value->menu_detail,'image'=>$image,'recipe_detail'=>$value->recipe_detail,'availability'=>$value->availability,'is_veg'=>$value->is_veg,'is_customize'=>$value->check_add_ons,'is_deal'=>$value->is_deal,'status'=>$value->status);
                    }
                    if($value->is_deal == 1){
                        if(!isset($menu[$value->category_id]['items'][$value->menu_id]['addons_category_list'])){
                           $i = 0;
                           $menu[$value->category_id]['items'][$value->menu_id]['addons_category_list'] = array();
                           $menu[$value->category_id]['items'][$value->menu_id]['addons_category_list']['is_multiple'] = $value->is_multiple;
                        }
                        $menu[$value->category_id]['items'][$value->menu_id]['addons_category_list']['addons_list'][$i] = array('add_ons_id'=>$value->add_ons_id,'add_ons_name'=>$value->add_ons_name);
                        $i++;
                    }else{
                        if(!isset($menu[$value->category_id]['items'][$value->menu_id]['addons_category_list'][$value->addons_category_id])){
                           $i = 0;
                           $menu[$value->category_id]['items'][$value->menu_id]['addons_category_list'][$value->addons_category_id] = array();
                           $menu[$value->category_id]['items'][$value->menu_id]['addons_category_list'][$value->addons_category_id]['addons_category'] = $value->addons_category;
                           $menu[$value->category_id]['items'][$value->menu_id]['addons_category_list'][$value->addons_category_id]['addons_category_id'] = $value->addons_category_id;
                           $menu[$value->category_id]['items'][$value->menu_id]['addons_category_list'][$value->addons_category_id]['is_multiple'] = $value->is_multiple;
                        }
                        $menu[$value->category_id]['items'][$value->menu_id]['addons_category_list'][$value->addons_category_id]['addons_list'][$i] = array('add_ons_id'=>$value->add_ons_id,'add_ons_name'=>$value->add_ons_name,'add_ons_price'=>$value->add_ons_price);
                        $i++;
                    }
                }else{
                    $menu[$value->category_id]['items'][]  = array('restaurant_id'=>$value->restaurant_id,'menu_id'=>$value->menu_id,'name' => $value->name,'price' =>$value->price,'offer_price'=>$offer_price,'menu_detail' => $value->menu_detail,'image'=>$image,'recipe_detail'=>$value->recipe_detail,'availability'=>$value->availability,'is_veg'=>$value->is_veg,'is_customize'=>$value->check_add_ons,'is_deal'=>$value->is_deal,'status'=>$value->status);
                }
            }
        }
        $finalArray = array();
        $final = array();
        $semifinal = array();
        $new = array();
        if (!empty($menu)) {
            foreach ($menu as $nm => $va) 
            {
                $final = array();
                foreach ($va['items'] as $kk => $items) 
                {
                    if(!empty($items['addons_category_list']))
                    {
                        $semifinal = array();
                        foreach ($items['addons_category_list'] as $addons_cat_list) 
                        {
                            array_push($semifinal, $addons_cat_list);
                        }
                        $items['addons_category_list'] = $semifinal;                  
                    }
                    array_push($final, $items);
                }
                $va['items'] = $final;
                array_push($finalArray, $va);
            }
        }
        return $finalArray;     
    }
    // get Cart items
    public function getCartItems($cart_details,$cart_restaurant){
        $cartItems = array();
        $cartTotalPrice = 0;
        if (!empty($cart_details)) {
            foreach (json_decode($cart_details) as $key => $value) { 
                $details = $this->getMenuItem($value->menu_id,$cart_restaurant);
                if (!empty($details)) {
                    if ($details[0]['items'][0]['is_customize'] == 1) {
                        $addons_category_id = array_column($value->addons, 'addons_category_id');
                        $add_onns_id = array_column($value->addons, 'add_onns_id');
                        
                        if (!empty($details[0]['items'][0]['addons_category_list'])) {
                            foreach ($details[0]['items'][0]['addons_category_list'] as $key => $cat_value) {
                                if (!in_array($cat_value['addons_category_id'], $addons_category_id)) {
                                    unset($details[0]['items'][0]['addons_category_list'][$key]);
                                }
                                else
                                {
                                    if (!empty($cat_value['addons_list'])) {
                                        foreach ($cat_value['addons_list'] as $addkey => $add_value) {
                                            if (!in_array($add_value['add_ons_id'], $add_onns_id)) {
                                                unset($details[0]['items'][0]['addons_category_list'][$key]['addons_list'][$addkey]);
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                    // getting subtotal
                    if ($details[0]['items'][0]['is_customize'] == 1) 
                    {   $subtotal = 0;
                        $offer_price = str_replace(",", "", $details[0]['items'][0]['offer_price']);
                        if (!empty($details[0]['items'][0]['addons_category_list'])) {
                            foreach ($details[0]['items'][0]['addons_category_list'] as $key => $cat_value) {
                                if (!empty($cat_value['addons_list'])) {
                                    foreach ($cat_value['addons_list'] as $addkey => $add_value) {
                                       $subtotal = $subtotal + $add_value['add_ons_price'];
                                    }
                                }
                            }
                            if($details[0]['items'][0]['offer_price']>0)
                            {
                                $subtotal = ($details[0]['items'][0]['offer_price'])? $subtotal + $offer_price : $subtotal;
                            }
                            else
                            {
                                $subtotal = ($details[0]['items'][0]['price'])? $subtotal + $details[0]['items'][0]['price'] : $subtotal;
                            }
                        } else {
                            if($details[0]['items'][0]['offer_price']>0)
                            {
                                $subtotal = ($details[0]['items'][0]['offer_price'])? $subtotal + $offer_price : $subtotal;
                            }
                            else
                            {
                                $subtotal = ($details[0]['items'][0]['price'])? $subtotal + $details[0]['items'][0]['price'] : $subtotal;
                            }
                        }
                    }
                    else
                    {   $subtotal = 0;
                        if ($details[0]['items'][0]['is_deal'] == 1) {
                            $price = ($details[0]['items'][0]['offer_price'])?$details[0]['items'][0]['offer_price']:(($details[0]['items'][0]['price'])?$details[0]['items'][0]['price']:0);
                        }
                        else
                        {
                            $price = ($details[0]['items'][0]['price'])?$details[0]['items'][0]['price']:0;
                        }
                        $mprice = str_replace(",","",$price);
                        $subtotal = $subtotal + $mprice;
                    }
                    $cartTotalPrice = ($subtotal * $value->quantity) + $cartTotalPrice;
                    $cartItems[] = array(
                        'menu_id' => $details[0]['items'][0]['menu_id'],
                        'restaurant_id' => $cart_restaurant,
                        'name' => $details[0]['items'][0]['name'],
                        'quantity' => $value->quantity,
                        'is_customize' => $details[0]['items'][0]['is_customize'],
                        'is_veg' => $details[0]['items'][0]['is_veg'],
                        'is_deal' => $details[0]['items'][0]['is_deal'],
                        'price' => $details[0]['items'][0]['price'],
                        'offer_price' => $details[0]['items'][0]['offer_price'],
                        'subtotal' => $subtotal,
                        'totalPrice' => ($subtotal * $value->quantity),
                        'cartTotalPrice' => $cartTotalPrice,
                        'addons_category_list' => @$details[0]['items'][0]['addons_category_list'],
                    );
                }
            }
        }
        $cart_details = array(
            'cart_items' => $cartItems,
            'cart_total_price' => $cartTotalPrice,
        );
        return $cart_details;
    }
    
    //get country
    public function getSelectedPhoneCode(){
        $this->db->where('OptionSlug','phone_code');
        return $this->db->get('system_option')->first_row();
    }

    // get system options
    public function getSystemOptions(){
        return $this->db->get('system_option')->result_array();
    }
    //restaurant open/close function
    public function openclose($start_time,$end_time)
    {
        $current_time = date('h:i a');
        $start_time = date('h:i a', strtotime($start_time));
        $end_time = date('h:i a', strtotime($end_time));

        $date1 = DateTime::createFromFormat('H:i a', $current_time)->getTimestamp(); 
        $date2 = DateTime::createFromFormat('H:i a', $start_time)->getTimestamp();; 
        $date3 = DateTime::createFromFormat('H:i a', $end_time)->getTimestamp(); 
        if ($date3 < $date2) { 
            $date3 += 24 * 3600; 
            if ($date1 < $date2) { 
                $date1 += 24 *3600; 
            } 
        } 
        if ($date1 > $date2 && $date1 < $date3) { 
            return 'Open'; 
        } else { 
            return 'Closed'; 
        }
    }
    public function getRange() {
        $arr = array('minimum_range','maximum_range');
        $this->db->where_in('OptionSlug',$arr);
        $this->db->order_by('OptionSlug','DESC');
        return $this->db->get('system_option')->result();
    } 
    //active/deactive multiple entries
    public function activeDeactiveMulti($content_id,$flag,$tblname,$is_masterdata=0){
        if($flag == 'active'){
            $Data = array('status' => 1);
        } elseif($flag == 'deactive'){
            $Data = array('status' => 0);
        }
        if($is_masterdata==1)
        {
            $this->db->where_in('is_masterdata','0');    
        }
        $this->db->where_in('content_id',$content_id);
        $this->db->update($tblname,$Data);
        return $this->db->affected_rows();
    }
    //get record with multiple where
    public function getRecordMultipleWhere($table,$whereArray)
    {
        $this->db->where($whereArray);
        return $this->db->get($table)->first_row();
    }
    //update record with multiple where
    public function updateMultipleWhere($table,$whereArray,$data)
    {
        $this->db->where($whereArray);
        $this->db->update($table,$data);
    }
    //Code for encrypt/decrypt :: Start
    public function decrypt_data($encrypted_data)
    {
        $key = hex2bin("5126b6af4f15d73a20c60676b0f226b2");
        $iv =  hex2bin("a8966e4702bb84f4ef37640cd4b46aa2");

        $decrypted_data = openssl_decrypt($encrypted_data, 'AES-128-CBC', $key, OPENSSL_ZERO_PADDING, $iv);
        return json_decode(trim($decrypted_data));
    }
    public function encrypt_data($decrypted_data)
    {
        $arr_to_str = json_encode($decrypted_data);
        $encoded_str = base64_encode($arr_to_str);
        return $encoded_str;
    }
    //Code for encrypt/decrypt :: End
    public function getUserAddress($user_entity_id)
    {
        $this->db->where('user_entity_id',$user_entity_id);
        $this->db->where('is_main',1);
        $default_add = $this->db->get('user_address')->first_row();
        if(empty($default_add)){
            $this->db->where('user_entity_id',$user_entity_id);
            $default_add = $this->db->get('user_address')->first_row();
        }
        return $default_add;
    }
    
    // check if already exists - social media login
    public function checksocial($social_media_id)
    {        
        $this->db->select('users.entity_id,users.first_name,users.last_name,users.status,users.active,users.mobile_number,users.image,users.notification,users.email'); //users.user_otp,users.earning_points,
        $this->db->where('social_media_id',$social_media_id);
        $this->db->where('user_type','User');
        return $this->db->get('users')->first_row();
    }
    public function deleteAccount($user_id) {
        $is_deleted = array('is_deleted'=>1, 'status'=>2); //'user_otp'=>NULL, 'referral_code'=>NULL,
        $this->db->where('entity_id',$user_id);
        $this->db->update('users',$is_deleted);
        return $this->db->affected_rows();
    }
    function escapeString($val)
    {
        $db = get_instance()->db->conn_id;
        $val = mysqli_real_escape_string($db, $val);
        return $val;
    }

    //cancel/reject reason list
    public function list_cancel_reject_reasons($reason_type, $language_slug,$user_type = ''){
        $this->db->select('reason');
        $this->db->where('status',1);
        $this->db->where('language_slug',$language_slug);
        $this->db->where('reason_type',$reason_type);
        if($user_type!='')
        {
            $this->db->where('user_type',$user_type);
        }        
        return $this->db->get('cancel_reject_reasons')->result();
    }

    //get active country detail 
    public function list_country_codes($flagDefaultFirst = false){
        $this->db->select('name,nicename,phonecode,iso');
        $this->db->where('status',1);
        if($flagDefaultFirst){
            $this->db->order_by('set_default','DESC');
        }
        return $this->db->get('country')->result();
    }

    //get Particular language record
    public function get_languages($current_lang){
        $result = $this->db->select('*')->get_where('languages',array('language_slug'=>$current_lang))->first_row();
        return $result;
    }

    //get active languages detail 
    public function list_available_languages(){
        $this->db->where('active',1);
        return $this->db->get('languages')->result();
    }

    //get cms detail 
    public function getCMSRecord($tblname,$cms_slug,$language_slug){
        $this->db->select('content_id,entity_id,name,CMSSlug,description,cms_icon,image');
        if($cms_slug){
            $this->db->where('CMSSlug',$cms_slug);
            $this->db->where('CMSSlug !=','login-with-fb');
            $this->db->where('CMSSlug !=','cookie-policy');
        } else {
            $this->db->where('CMSSlug !=','login-with-fb');
            $this->db->where('CMSSlug !=','cookie-policy');
        }
        $this->db->where('status',1);
        $this->db->where('language_slug',$language_slug);
        $result = $this->db->get($tblname)->result();
        foreach ($result as $key => $value) {
            $value->cms_icon = ($value->cms_icon) ? image_url.$value->cms_icon:'';
            $value->image = ($value->image) ? image_url.$value->image:'';
        }
        return $result;
    }
    public function is_notification_sound_enable(){
        $this->db->select('notification_sound');
        $this->db->where('entity_id', $this->session->userdata('AdminUserID'));
        return $this->db->get('users')->first_row();
    }
    public function country_iso_for_dropdown(){
        $this->db->select('iso');
        $this->db->where('status',1);
        $country_list = $this->db->get('country')->result_array();
        $iso = array();
        foreach ($country_list as $key => $value) {
            array_push($iso, $value['iso']);
        }
        return $iso;
    }
    public function getIsobyPhnCode($phone_code){
        $this->db->select('iso');
        $this->db->where('status',1);
        $this->db->where('phonecode',$phone_code);
        $country_iso = $this->db->get('country')->first_row();
        return $country_iso->iso;
    }

    public function check_valid_payment_sorting($sorting, $payment_id){
        return $this->db->where('sorting', $sorting)->where('payment_id !=', $payment_id)->get('payment_method')->first_row();
    }

    public function get_payment_method_detail($slug){
        return $this->db->where('payment_gateway_slug', $slug)->get('payment_method')->first_row();
    }

    public function get_payment_methods(){
        $this->db->where('status',1);
        return $this->db->get('payment_method')->result();
    }
    public function getResNametoDisplay($restaurant_id) {
        $this->db->select('name');
        $this->db->where('entity_id',$restaurant_id);
        $res_name = $this->db->get('restaurant')->first_row();
        return $res_name->name;
    }
    ############TIMEZONE CODE START#################
    //Code for set time in utc format :: Start
    public function setZonebaseDateTime($timevalue,$timezone_name='')
    {
        if($timezone_name=='')
        {
            if($_SESSION['timezone_name'] || $_COOKIE['timezone_name'])
            {
                if(!$_SESSION['timezone_name'])
                {
                    $_SESSION['timezone_name'] = $_COOKIE['timezone_name'];
                }
            }      
            $timezone_name = $_SESSION['timezone_name'];
        }        
        date_default_timezone_set($timezone_name);
        $dt = new DateTime($timevalue);
        $tz = new DateTimeZone(default_timezone); // or whatever zone you're after
        $dt->setTimezone($tz);
        date_default_timezone_set(default_timezone);
        return $dt->format('Y-m-d H:i:s');;
    }
    public function setZonebaseTime($timevalue,$timezone_name='')
    {
        if($timezone_name=='')
        {
            if($_SESSION['timezone_name'] || $_COOKIE['timezone_name'])
            {
                if(!$_SESSION['timezone_name'])
                {
                    $_SESSION['timezone_name'] = $_COOKIE['timezone_name'];
                }
            }      
            $timezone_name = $_SESSION['timezone_name'];
        }        
        date_default_timezone_set($timezone_name);
        $dt = new DateTime($timevalue);
        $tz = new DateTimeZone(default_timezone); // or whatever zone you're after
        $dt->setTimezone($tz);
        date_default_timezone_set(default_timezone);
        return $dt->format('G:i');;
    }
    public function setZonebaseTimeforEdit($timevalue,$timezone_name='')
    {
        date_default_timezone_set(default_timezone);   
        if($timezone_name=='')
        {
            if($_SESSION['timezone_name'] || $_COOKIE['timezone_name'])
            {
                if(!$_SESSION['timezone_name'])
                {
                    $_SESSION['timezone_name'] = $_COOKIE['timezone_name'];
                }
            }      
            $timezone_name = $_SESSION['timezone_name'];
        }        
        $datetime = new DateTime(date('G:i',strtotime($timevalue)));
        $Newtimezone = new DateTimeZone($timezone_name);
        $datetime->setTimezone($Newtimezone);
        return $datetime->format('G:i');
    }
    //Code for set time in utc format :: End

    public function setZonebaseTimeforAPI($timevalue,$timezone_name='')
    {
        date_default_timezone_set(default_timezone);   
        if($timezone_name=='')
        {
            if($_SESSION['timezone_name'] || $_COOKIE['timezone_name'])
            {
                if(!$_SESSION['timezone_name'])
                {
                    $_SESSION['timezone_name'] = $_COOKIE['timezone_name'];
                }
            }      
            $timezone_name = $_SESSION['timezone_name'];
        }        
        $datetime = new DateTime(date('Y-m-d g:i A',strtotime($timevalue)));
        $Newtimezone = new DateTimeZone($timezone_name);
        $datetime->setTimezone($Newtimezone);
        return $datetime->format('Y-m-d g:i A');
    }

    //Code for time display base on time zone :: Start
    public function getZonebaseTime($timevalue,$timezone_name='')
    {
        date_default_timezone_set(default_timezone);   
        if($timezone_name=='')
        {
            if($_SESSION['timezone_name'] || $_COOKIE['timezone_name'])
            {
                if(!$_SESSION['timezone_name'])
                {
                    $_SESSION['timezone_name'] = $_COOKIE['timezone_name'];
                }
            }      
            $timezone_name = $_SESSION['timezone_name'];
        }
        
        $datetime = new DateTime(date('g:i A',strtotime($timevalue)));
        $Newtimezone = new DateTimeZone($timezone_name);
        $datetime->setTimezone($Newtimezone);
        return $datetime->format('g:i A');
    }
    //Code for time display base on time zone :: Start
    public function getZonebaseDate($timevalue,$timezone_name='')
    {       
        if($timezone_name=='')
        {
            if($_SESSION['timezone_name'] || $_COOKIE['timezone_name'])
            {
                if(!$_SESSION['timezone_name'])
                {
                    $_SESSION['timezone_name'] = $_COOKIE['timezone_name'];
                }
            }     
            $timezone_name = $_SESSION['timezone_name'];
        }        
        $datetime = new DateTime(date('Y-m-d g:i A',strtotime($timevalue)));
        $Newtimezone = new DateTimeZone($timezone_name);
        $datetime->setTimezone($Newtimezone);
        return $datetime->format('Y-m-d g:i A');
    }
    public function getZonebaseDateLJM($timevalue,$timezone_name='')
    {       
        if($timezone_name=='')
        {
            if($_SESSION['timezone_name'] || $_COOKIE['timezone_name'])
            {
                if(!$_SESSION['timezone_name'])
                {
                    $_SESSION['timezone_name'] = $_COOKIE['timezone_name'];
                }
            }     
            $timezone_name = $_SESSION['timezone_name'];
        }        
        $datetime = new DateTime(date('l j M',strtotime($timevalue)));
        $Newtimezone = new DateTimeZone($timezone_name);
        $datetime->setTimezone($Newtimezone);
        return $datetime->format('l j M');
    }
    public function getZonebaseCurrentTime($timevalue,$timezone_name='')
    {       
        if($timezone_name=='')
        {
            if($_SESSION['timezone_name'] || $_COOKIE['timezone_name'])
            {
                if(!$_SESSION['timezone_name'])
                {
                    $_SESSION['timezone_name'] = $_COOKIE['timezone_name'];
                }
            }      
            $timezone_name = $_SESSION['timezone_name'];
        }        
        $datetime = new DateTime(date('Y-m-d H:i:s',strtotime($timevalue)));
        $Newtimezone = new DateTimeZone($timezone_name);
        $datetime->setTimezone($Newtimezone);
        return $datetime->format('Y-m-d H:i:s');
    }

    //Function check the open close time
    public function Checkopenclose($start_time,$end_time,$timezone_name='')
    {
        if($timezone_name=='')
        {
            if($_SESSION['timezone_name'] || $_COOKIE['timezone_name'])
            {
                if(!$_SESSION['timezone_name'])
                {
                    $_SESSION['timezone_name'] = $_COOKIE['timezone_name'];
                }
            }      
            $timezone_name = $_SESSION['timezone_name'];
        }        
        date_default_timezone_set($timezone_name);

        $current_time = date('h:i a');
        $start_time = date('h:i a', strtotime($start_time));
        $end_time = date('h:i a', strtotime($end_time));

        $date1 = DateTime::createFromFormat('H:i a', $current_time)->getTimestamp(); 
        $date2 = DateTime::createFromFormat('H:i a', $start_time)->getTimestamp();; 
        $date3 = DateTime::createFromFormat('H:i a', $end_time)->getTimestamp(); 
        if ($date3 <= $date2) { 
            $date3 += 24 * 3600; 
            if ($date1 < $date2) { 
                $date1 += 24 *3600; 
            } 
        } 
        date_default_timezone_set(default_timezone);
        if ($date1 > $date2 && $date1 < $date3) { 
            return 'Open'; 
        } else { 
            return 'Closed'; 
        }
    }
    //Code for time display base on time zone :: End
    ############TIMEZONE CODE END#################
    //check restaurant : closed/offline/deactive
    public function checkResForCart($restaurant_id){
        $this->db->select('restaurant.name,restaurant.restaurant_slug,restaurant.timings,restaurant.enable_hours,restaurant.status');
        $this->db->where('entity_id', $restaurant_id);
        $result = $this->db->get('restaurant')->first_row();
        if(!empty($result)) {
            $timing = $result->timings;
            if($timing){
               $timing =  unserialize(html_entity_decode($timing));
               $newTimingArr = array();
                $day = date("l");
                foreach($timing as $keys=>$values) {
                    $day = date("l");
                    if($keys == strtolower($day))
                    {
                        $close = 'Closed';
                        if($result->enable_hours=='1')
                        {
                            $newTimingArr[strtolower($day)]['open'] = (!empty($values['open']))?$this->getZonebaseTime($values['open']):'';
                            $newTimingArr[strtolower($day)]['close'] = (!empty($values['close']))?$this->getZonebaseTime($values['close']):'';
                            $newTimingArr[strtolower($day)]['off'] = (!empty($values['open']) && !empty($values['close']))?'open':'close';
                            $close = 'Closed';
                            if (!empty($values['open']) && !empty($values['close']))
                            {
                                $close = $this->Checkopenclose($this->getZonebaseTime($values['open']),$this->getZonebaseTime($values['close']));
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
            $result->timings = $newTimingArr[strtolower($day)];
            return $result;
        }
    }
    public function getDefaultIso(){
        $this->db->select('iso');
        $this->db->where('status',1);
        $this->db->where('set_default',1);
        $country_iso = $this->db->get('country')->first_row();
        return $country_iso->iso;
    }
    #################CODE FOR IMAGE COMPRESS START############
    function compressImage($source, $destination)
    {
        $quality = 60;
        if(IMAGE_QUALITY)
        {
            $quality = IMAGE_QUALITY;
        }
        // Get image info 
        $imgInfo = getimagesize($source); 
        $mime = $imgInfo['mime'];
        $width = $imgInfo[0];
        $height = $imgInfo[1];        

        //Create a new image from file 
        $imagetype= 'jpeg';
        switch($mime)
        { 
            case 'image/jpeg': 
                $image = imagecreatefromjpeg($source);            
                $imagetype= 'jpeg';                
                break; 
            case 'image/png': 
                $image = imagecreatefrompng($source); 
                $imagetype= 'png';
                break; 
            case 'image/gif': 
                $image = imagecreatefromgif($source); 
                $imagetype= 'gif';
                break; 
            default: 
                $image = imagecreatefromjpeg($source); 
        } 

        //Save image 
        if($imagetype=='png')
        {
            //Create main image file 
            $removeColour = imagecolorallocate($image, 0, 0, 0);
            imagecolortransparent($image, $removeColour);
            imagesavealpha($image, true);
            $transColor = imagecolorallocatealpha($image, 0, 0, 0, 127);
            imagefill($image, 0, 0, $transColor);
            $a=imagepng($image, $destination,9);            
        }
        else
        {
            $a = imagejpeg($image, $destination, $quality); 
        }        
        // Return compressed image 
        return $destination; 
    } 
    #################CODE FOR IMAGE COMPRESS END############

    function get_category_wise_faqs_list($language_slug){
        $this->db->select('entity_id,name,sequence,content_id,language_slug,status');
        $this->db->where('status',1);
        $this->db->where('language_slug',$language_slug);
        $query = $this->db->get('faq_category');
        foreach ($query->result() as $category) {
            $faqs = $this->get_faq_by_category($category->entity_id);
            if($faqs){
                $return[$category->name] = $category;
                $return[$category->name]->faqs = $faqs;
            }
        }
        return $return;
    }

    public function get_faq_by_category($category_id) {
        $this->db->select('entity_id,faq_category_id,question,answer,content_id,language_slug,status');
        $this->db->where('status',1);
        $this->db->where('faq_category_id', $category_id);
        $query = $this->db->get('faqs');
        return $query->result();
    }

    public function getLanguageFileMobileApp(){
        $this->db->select('OptionValue');
        $this->db->where('OptionSlug','language_file_mobile_app');
        $result = $this->db->get('system_option')->first_row();
        return (!empty($result->OptionValue)) ? base_url().$result->OptionValue : '';
    }

    public function getCategoryDiscount($restaurant_content_id = NULL, $user_timezone = NULL){
        $this->db->select('coupon.entity_id,name');
        $this->db->where(array('status'=>1,'coupon_type'=>'discount_on_categories'));
        $end_dateval = date('Y-m-d H:i:s');
        $end_dateval = $this->getZonebaseCurrentTime($end_dateval,$user_timezone);
        $this->db->where('end_date >',$end_dateval);
        if(!empty($restaurant_content_id)){
            $this->db->where('coupon_restaurant_map.restaurant_id',$restaurant_content_id);
            $this->db->join('coupon_restaurant_map','coupon.entity_id = coupon_restaurant_map.coupon_id','left');
        }
        $result = $this->db->get('coupon')->result_array();
        if(!empty($result)){
            foreach ($result as $key => $value) {
                $this->db->select('coupon_id,category_content_id,discount_type,discount_value,minimum_amount');
                $this->db->where('coupon_id',$value['entity_id']);
                $category_content_result = $this->db->get('coupon_category_map')->result_array();
                $category_content_id = (!empty($category_content_result)) ? array_column($category_content_result, 'category_content_id') : array();
                $category_discount_type = (!empty($category_content_result)) ? array_column($category_content_result, 'discount_type') : array();
                $category_discount_value = (!empty($category_content_result)) ? array_column($category_content_result, 'discount_value') : array();
                $category_minimum_amount = (!empty($category_content_result)) ? array_column($category_content_result, 'minimum_amount') : array();
                $result[$key]['categoryDetail'] = $category_content_id;
                $type_value_min_amount = array_map(
                    function($type, $val, $amt) { 
                        return array('discount_type'=>$type, 'discount_value'=>$val, 'minimum_amount'=>$amt); 
                    }, $category_discount_type, $category_discount_value,$category_minimum_amount
                );
                $result[$key]['combined'] = array_combine($category_content_id, $type_value_min_amount);
            }
        }
        return $result;
    }
    //Event Booking Reminder Changes
    public function EventBookingReminderNoti()
    {
        $currentDateTime = date("Y-m-d H:i:s");     
        $this->db->select('event.entity_id,event.user_id,event.booking_date,event.event_status,event.no_of_people,res.name as rname,res.content_id as rcontent_id,res.entity_id as rentity_id,radd.address,u.first_name as fname,u.last_name as lname,u.email as uemail,u.device_id as udevice_id,u.notification as unoti');
        $this->db->join('restaurant as res','event.restaurant_id = res.content_id'); 
        $this->db->join('restaurant_address as radd','res.entity_id = radd.resto_entity_id');
        $this->db->join('users as u','event.user_id = u.entity_id');         
        $this->db->where('event.booking_date >',$currentDateTime);
        $this->db->where('event.event_status !=', 'cancel');
        $this->db->where('res.status',1); 
        $this->db->where('res.language_slug',$this->session->userdata('language_slug'));
        $this->db->where('event.user_id',$this->session->userdata('UserID'));
        return $this->db->get('event')->result_array();     
    }

    public function get_restaurant_order_mode($restaurant_id) {
        $this->db->select('order_mode');
        $this->db->where('entity_id',$restaurant_id);
        $result = $this->db->get('restaurant')->first_row();
        return ($result->order_mode) ? explode(",", strtolower($result->order_mode)) : '';
    }
    public function send_email_to_guest($username, $restaurant_name, $order_id, $order_total, $guest_email, $language_slug, $order_records, $menu_item, $track_order_link,$user_timezone='') {
        //create invoice
        $data['order_records'] = $order_records;
        $data['menu_item'] = $menu_item;
        $data['user_timezone'] = $user_timezone;

        $html = $this->load->view('backoffice/order_invoice',$data,true);       
        if (!@is_dir('uploads/invoice')) {
          @mkdir('./uploads/invoice', 0777, TRUE);
        } 
        $filepath = 'uploads/invoice/'.$order_id.'.pdf';
        $this->load->library('M_pdf'); 
        //$mpdf=new mPDF('','Letter');
        $mpdf = new \Mpdf\Mpdf();
        $mpdf->SetHTMLHeader('');
        $mpdf->SetHTMLFooter('<div style="padding:30px" class="endsign">'.$this->lang->line('signature').' ____________________</div><div class="page-count" style="text-align:center;font-size:12px;">Page {PAGENO} out of {nb}</div><div class="pdf-footer-section" style="text-align:center;background-color: #cccccc;"><img src="'.base_url().'assets/admin/img/logo.png" alt="" width="80" /></div></body></html>');
        $mpdf->AddPage('', // L - landscape, P - portrait 
            '', '', '', '',
            0, // margin_left
            0, // margin right
            10, // margin top
            23, // margin bottom
            0, // margin header
            0 //margin footer
        );
        $mpdf->autoScriptToLang = true;
        $mpdf->autoLangToFont = true;
        //$mpdf->SetAutoFont();
        $mpdf->WriteHTML($html);
        $mpdf->output($filepath,'F');

        //send invoice in email
        $email_template = $this->db->get_where('email_template',array('email_slug'=>'guest-order-confirmation','language_slug'=>$language_slug,'status'=>1))->first_row();
        $arrayData = array('FirstName'=>$username,'restaurant_name'=>$restaurant_name,'order_id'=>$order_id, 'order_total'=>$order_total,'track_order'=>$track_order_link);
        $EmailBody = generateEmailBody($email_template->message,$arrayData);
        //get System Option Data
        $this->db->select('OptionValue');
        $FromEmailID = $this->db->get_where('system_option',array('OptionSlug'=>'From_Email_Address'))->first_row();

        $this->db->select('OptionValue');
        $FromEmailName = $this->db->get_where('system_option',array('OptionSlug'=>'Email_From_Name'))->first_row();
      
        $this->load->library('email');  
        $config['charset'] = "utf-8";
        $config['mailtype'] = "html";
        $config['newline'] = "\r\n";      
        $this->email->initialize($config);  
        $this->email->from($FromEmailID->OptionValue, $FromEmailName->OptionValue);  
        $this->email->to($guest_email);
        $this->email->subject($email_template->subject);  
        $this->email->message($EmailBody); 
        $this->email->attach($filepath);
        $this->email->send();
    }
    // getting time slots for table booking
    public function getTimeSlots($interval, $start_time, $end_time) {
        $returnTimeFormat = 'h:i A';
        $current   = time(); 
        $addTime   = strtotime('+'.$interval, $current); 
        $diff      = $addTime - $current;
        $startTime = strtotime($start_time); 
        $endTime   = strtotime($end_time);
        $times = array(); 
        while ($startTime <= $endTime) { 
            $times[] = date($returnTimeFormat, $startTime); 
            $startTime += $diff; 
        } 
        return $times;
    }
    //get user profile 
    public function getUserImage($entity_id){
        $this->db->select('image');
        return $this->db->get_where('users',array('entity_id'=>$entity_id))->first_row();
    }
    //Table Booking Reminder Changes
    public function TableBookingReminderNoti()
    {
        $currentDateTime = date("Y-m-d H:i");
        $currentDate = date("Y-m-d");     
        $this->db->select('table.booking_date,table.start_time,table.end_time,table.booking_status,table.no_of_people,res.name as rname,res.content_id as rcontent_id,res.entity_id as rentity_id,radd.address,u.first_name as fname,u.last_name as lname,u.email as uemail,u.device_id as udevice_id,u.notification as unoti');
        $this->db->join('restaurant as res','table.restaurant_content_id = res.content_id'); 
        $this->db->join('restaurant_address as radd','res.entity_id = radd.resto_entity_id');
        $this->db->join('users as u','table.user_id = u.entity_id'); 
        $this->db->where('table.booking_date >=',$currentDate);
        $this->db->where('table.booking_status !=', 'cancelled');
        $this->db->where('res.status',1);  
        $this->db->where('res.language_slug',$this->session->userdata('language_slug'));
        $this->db->where('table.user_id',$this->session->userdata('UserID'));
        return $this->db->get('table_booking as table')->result_array();
    }

    public function getRestaurantSlug($restaurant_id) {
        $this->db->select('restaurant_slug');
        $this->db->where('entity_id',$restaurant_id);
        $restaurant = $this->db->get('restaurant')->first_row();
        return $restaurant->restaurant_slug;
    }
    //get table booking notification count 
    public function getTableBookigNotificationCount(){ 
        $this->db->select('tablebooking_count');
        $this->db->where('admin_id',$this->session->userdata('AdminUserID'));
        return $this->db->get('table_booking_notification')->first_row();
    }
    /*public function sendVerifyOtpEmail($user_first_name, $user_email, $user_otp, $language_slug)
    {
        //in email
        $email_template = $this->db->get_where('email_template',array('email_slug'=>'verify-account','language_slug'=>$language_slug))->first_row();        
        $arrayData = array('FirstName'=>$user_first_name,'your_otp'=>$user_otp);
        $EmailBody = generateEmailBody($email_template->message,$arrayData);

        //get System Option Data
        $this->db->select('OptionValue');
        $FromEmailID = $this->db->get_where('system_option',array('OptionSlug'=>'From_Email_Address'))->first_row();

        $this->db->select('OptionValue');
        $FromEmailName = $this->db->get_where('system_option',array('OptionSlug'=>'Email_From_Name'))->first_row();

        $this->load->library('email');
        $config['charset'] = "utf-8";
        $config['mailtype'] = "html";
        $config['newline'] = "\r\n";
        $this->email->initialize($config);
        $this->email->from($FromEmailID->OptionValue, $FromEmailName->OptionValue);
        $this->email->to($user_email);
        $this->email->subject($email_template->subject);
        $this->email->message($EmailBody);
        $this->email->send();
    }*/
    public function get_order_count($user_id){ 
        $this->db->select('entity_id as order_id');
        $this->db->where('user_id',$user_id);
        return $this->db->get('order_master')->num_rows();
    }

    public function getRestaurantIdsByCouponFilter($coupon_id){
        $this->db->select('coupon_restaurant_map.restaurant_id');
        $this->db->join('coupon_restaurant_map','coupon.entity_id = coupon_restaurant_map.coupon_id','left');
        $this->db->where('coupon.entity_id',$coupon_id);
        $this->db->group_by('coupon_restaurant_map.restaurant_id');
        $return = $this->db->get('coupon')->result();
        return array_column($return, 'restaurant_id');
    }
}
?>