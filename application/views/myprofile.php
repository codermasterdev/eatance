    <?php defined('BASEPATH') or exit('No direct script access allowed');?>
    <?php $this->load->view('header'); ?>
    <style type="text/css">
        .noti{
            display: flex;
            padding-bottom: 10px;
            border-bottom: none;
        }
    </style>
    <?php //get System Option Data
    $this->db->select('OptionValue');
    $currency_id = $this->db->get_where('system_option',array('OptionSlug'=>'currency'))->first_row();
    $currency_symbol = $this->common_model->getCurrencySymbol($currency_id->OptionValue); 
    $currency_symbol = $currency_symbol->currency_symbol;
    $this->db->select('OptionValue');
    $enable_review = $this->db->get_where('system_option',array('OptionSlug'=>'enable_review'))->first_row();
    $show_restaurant_reviews = ($enable_review->OptionValue=='1')?1:0;
    ?> 
    <!-- Embed the intl-tel-input plugin :: start -->
    <link rel="stylesheet" href="<?php echo base_url();?>assets/admin/plugins/intl_tel_input/intlTelInput.css">
    <script type="text/javascript" src="<?php echo base_url();?>assets/admin/plugins/intl_tel_input/intlTelInput.min.js"></script>
    <!-- Embed the intl-tel-input plugin :: end -->
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <section class="inner-pages-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="heading-title">
                        <h2><?php echo $this->lang->line('my_profile') ?></h2>
                    </div>
                </div>
                <div class="col-lg-12">
                <?php if($_SESSION['myProfileMSG']) {?>
                    <div class="alert alert-success">
                        <?php echo $_SESSION['myProfileMSG'];
                        unset($_SESSION['myProfileMSG']); ?>
                    </div>
                <?php } ?>
                <?php if($_SESSION['success_MSG']) {?>
                    <div class="alert alert-success">
                        <?php echo $_SESSION['success_MSG'];
                        unset($_SESSION['success_MSG']); ?>
                    </div>
                <?php } ?>
                <?php if($_SESSION['myProfileMSGerror']) {?>
                    <div class="alert alert-danger">
                         <?php echo $_SESSION['myProfileMSGerror'];
                        unset($_SESSION['myProfileMSGerror']); ?>
                    </div>
                <?php } ?>
                </div>
                <div class="col-lg-12">
                    <div class="my-profile-head">
                        <div class="profile-img-main">
                            <div class="profile-img">
                                 <?php $image = (file_exists(FCPATH.'uploads/'.$profile->image) && $profile->image!='') ?  image_url. $profile->image : default_user_img;?>
                                <img src="<?php echo $image; ?>">
                            </div>
                        </div>
                        <div class="my-profile-detail">
                            <div class="my-profile-info">
                                <h3><?php echo $profile->first_name . ' ' . $profile->last_name; ?></h3>
                                <?php if (!empty($addresses)) {
                                    foreach ($addresses as $key => $value) {
                                        if ($value->is_main == 1) {?>
                                            <p><i class="iicon-icon-20"></i><?php echo $value->address; ?></p> 
                                            <?php //echo $value->address . ', ' . $value->city . ', ' . $value->zipcode; ?>
                                        <?php break;}
                                    }
                                }?>
                                <?php if($profile->mobile_number){ ?>
                                    <p class="rtl-num-cod"><i class="iicon-icon-35"></i> <?php echo '+'.$profile->phone_code.$profile->mobile_number; ?></p>
                                <?php } ?>
                            </div>
                            <div class="edit-pro-btn">
                                <button class="btn" data-toggle="modal" class="edit-profile" data-target="#edit-profile"><?php echo $this->lang->line('edit_profile') ?></button>
                                <button class="btn delete_a" data-toggle="modal" onclick="showDeleteAcc();"><?php echo $this->lang->line('delete_acc') ?></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row" id="profile_page_content">
                <div class="col-xl-3 col-lg-4">
                    <div class="sidebar-menu-main">
                        <div class="sidebar-menu">
                            <div class="ordering-title">
                                <h6><?php echo $this->lang->line('ordering') ?></h6>
                            </div>
                           
                            <ul id="myTab" class="nav nav-tabs">
                                <li id="tab_order_history" class="tabs <?php echo ($selected_tab == '')?'active':'';?>" onclick="addActiveClass(this.id)"><a href="#order_history" data-toggle="tab"><?php echo $this->lang->line('order_history') ?></a></li>
                                <li id="tab_bookings" class="tabs <?php echo ($selected_tab == 'bookings')?'active':'';?>" onclick="addActiveClass(this.id)"><a href="#bookings" data-toggle="tab"><?php echo $this->lang->line('my_bookings') ?></a></li>
                                <li id="tab_addresses" class="tabs <?php echo ($selected_tab == 'addresses')?'active':'';?>" onclick="addActiveClass(this.id)"><a href="#addresses" data-toggle="tab"><?php echo $this->lang->line('my_addresses') ?></a></li>
                                <li id="tab_notifications" class="tabs <?php echo ($selected_tab == 'notifications')?'active':'';?>" onclick="addActiveClass(this.id)"><a href="#notifications" data-toggle="tab"><?php echo $this->lang->line('my_notifications') ?></a></li>
                                 <li id="tab_bookmark" class="tabs <?php echo ($selected_tab == 'bookmark')?'active':'';?>" onclick="addActiveClass(this.id)"><a href="#bookmarks" data-toggle="tab"><?php echo $this->lang->line('my_bookmarks'); ?></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-9 col-lg-8">
                    <div id="myTabContent" class="tab-content">
                        <div class="tab-pane fade <?php echo ($selected_tab == "")?"in active show":"";?>" id="order_history">
                            <div class="profile-content-area">
                                <div class="profile-page-title">
                                    <h5><?php echo $this->lang->line('order_history') ?></h5>
                                    <ul class="nav nav-tabs" role="tablist">
                                      <li class="nav-item">
                                        <a href="#current-orders" class="nav-link active" data-toggle="tab"><?php echo $this->lang->line('current_orders') ?></a>
                                      </li>
                                      <li class="nav-item">
                                        <a href="#past-orders" class="nav-link" data-toggle="tab"><?php echo $this->lang->line('past_orders') ?></a>
                                      </li>
                                    </ul>
                                </div>
                                <?php if($_SESSION['review_added']){ ?>
                                        <div class="alert alert-success" id="review_success">
                                            <?php echo $_SESSION['review_added'];
                                            unset($_SESSION['review_added']); ?>
                                        </div>
                                <?php } ?>

                                <div class="profile-content-main">
                                    <div class="tab-content">
                                        <div id="past-orders" class="tab-pane">
                                            <?php if (!empty($past_orders)) { ?>
                                                <div class="row orders-box-row">
                                                    <?php if (!empty($past_orders)) {
                                                        foreach ($past_orders as $key => $value) {
                                                                $subtotal = 0;
                                                                $delivery_charges = 0;
                                                                $total = 0;
                                                                $coupon_amount = 0;
                                                                if (!empty($value['price'])) {
                                                                    foreach ($value['price'] as $pkey => $pvalue) {
                                                                        if (isset($pvalue['label_key']) && $pvalue['label_key'] == "Sub Total") {
                                                                            $subtotal = $pvalue['value'];
                                                                        }
                                                                        if (isset($pvalue['label_key']) && $pvalue['label_key'] == "Delivery Charge") {
                                                                            $delivery_charges = $pvalue['value'];
                                                                        }
                                                                        if (isset($pvalue['label_key']) && $pvalue['label_key'] == "Coupon Amount") {
                                                                            $coupon_amount = $pvalue['value'];
                                                                        }
                                                                        if (isset($pvalue['label_key']) && $pvalue['label_key'] == "Total") {
                                                                            $total = $pvalue['value'];
                                                                        }
                                                                    }
                                                                } ?>
                                                                <div class="col-xl-6 col-lg-12">
                                                                    <div class="ordering-box-main">
                                                                        <div class="ordering-box-top">
                                                                            <div class="ordering-box-img">
                                                                                <div class="ordering-img">

                                                                                    <?php $image = (file_exists(FCPATH.'uploads/'.$value['restaurant_image']) && $value['restaurant_image']!='') ?  image_url. $value['restaurant_image'] : default_icon_img;?>

                                                                                    <img src="<?php echo $image; ?>">
                                                                                    <?php if ($show_restaurant_reviews) { ?>
                                                                                    <?php echo ($value['ratings'] > 0)?'<strong>'.$value['ratings'].'</strong>':'<strong class="newres">'. $this->lang->line("new") .'</strong>'; ?>
                                                                                    <?php } ?>
                                                                                </div>
                                                                            </div>
                                                                            <div class="ordering-box-text">
                                                                                <h6><?php echo $value['restaurant_name']; ?></h6>
                                                                                <p>#<?php echo $this->lang->line('orderid') ?> - <?php echo $value['order_id']; ?></p>
                                                                                <strong><?php echo $this->lang->line('price') ?> : <span><?php echo currency_symboldisplay($total,$value['currency_symbol']);?></span></strong>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ordering-box-bottom">
                                                                            <span class="date-icon"><?php echo date("m-d-Y", strtotime($value['order_date'])); ?></span>
                                                                            <span class="relivered-icon"><?php echo ($value['payment_status']=='paid' || $value['payment_status']== NULL)?$this->lang->line($value['order_status']):$this->lang->line($value['payment_status']); ?></span>
                                                                            <div class="ordering-btn">
                                                                                <button class="btn" data-toggle="modal" onclick="order_details(<?php echo $value['order_id']; ?>)"><?php echo $this->lang->line('view_details') ?></button>
                                                                                <button class="btn" data-toggle="modal" onclick="reorder_details(<?php echo $value['order_id']; ?>)"><?php echo $this->lang->line('reorder') ?></button>
                                                                                <?php if (!empty($this->session->userdata('UserID')) && !in_array($value['order_id'], $arrReviewOrderId) && (strtolower($value['order_status'])=='delivered' || strtolower($value['order_status'])=='complete')) { ?>
                                                                                    <?php if($show_restaurant_reviews){ ?>
                                                                                <button class="btn" onclick="addReview(<?php echo $value['restaurant_id'] ?>,<?php echo $value['res_content_id'] ?>,<?php echo $value['order_id']; ?>)"><?php echo $this->lang->line('title_admin_reviewadd'); ?></button>
                                                                                <?php } } ?>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>                                                            
                                                        <?php }
                                                    }?>
                                                </div>
                                                <?php if ($past_orders_count>8) { ?>
                                                <div class="display-no" id="all_past_orders" >
                                                </div>    
                                                    <div class="col-lg-12">
                                                        <div id="more_past_orders" class="load-more-btn">
                                                            <input type="hidden" name="pord_page_no" id="pord_page_no" value="2">
                                                            <button class="btn" id="pastorder_button" onclick="moreOrders('past')"><?php echo $this->lang->line('load_more') ?></button>
                                                        </div>
                                                    </div>
                                                <?php }?>
                                            <?php }
                                            else { ?>
                                                <!-- <div class="col-xl-6 col-lg-12"> -->
                                                <div class="empty_block">
                                                    <figure>
                                                        <img src="<?php echo no_res_found; ?>">
                                                    </figure>
                                                    <p class="no-found"><?php echo $this->lang->line('no_past_orders') ?></p>
                                                </div>
                                                <!-- </div> -->
                                            <?php }?>
                                        </div>
                                        <div id="current-orders" class="tab-pane show active">
                                            <?php if (!empty($in_process_orders)) { ?>
                                            <div class="row orders-box-row">
                                                <?php if (!empty($in_process_orders)) {
                                                    foreach ($in_process_orders as $key => $value) {
                                                            $subtotal = 0;
                                                            $delivery_charges = 0;
                                                            $total = 0;
                                                            $coupon_amount = 0;
                                                            if (!empty($value['price'])) {
                                                                foreach ($value['price'] as $pkey => $pvalue) {
                                                                    if (isset($pvalue['label_key']) && $pvalue['label_key'] == "Sub Total") {
                                                                        $subtotal = $pvalue['value'];
                                                                    }
                                                                    if (isset($pvalue['label_key']) && $pvalue['label_key'] == "Delivery Charge") {
                                                                        $delivery_charges = $pvalue['value'];
                                                                    }
                                                                    if (isset($pvalue['label_key']) && $pvalue['label_key'] == "Coupon Amount") {
                                                                        $coupon_amount = $pvalue['value'];
                                                                    }
                                                                    if (isset($pvalue['label_key']) && $pvalue['label_key'] == "Total") {
                                                                        $total = $pvalue['value'];
                                                                    }
                                                                }
                                                            } ?>
                                                            <div class="col-xl-6 col-lg-12">
                                                                <div class="ordering-box-main">
                                                                    <div class="ordering-box-top">
                                                                        <div class="ordering-box-img">
                                                                            <div class="ordering-img">

                                                                                 <?php $image = (file_exists(FCPATH.'uploads/'.$value['restaurant_image']) && $value['restaurant_image']!='') ?  image_url. $value['restaurant_image'] : default_icon_img;?>

                                                                                <img src="<?php echo $image; ?>">
                                                                                <?php if ($show_restaurant_reviews) { ?>
                                                                                <?php echo ($value['ratings'] > 0)?'<strong>'.$value['ratings'].'</strong>':'<strong class="newres">'. $this->lang->line("new") .'</strong>'; ?>
                                                                                <?php } ?> 
                                                                            </div>
                                                                        </div>
                                                                        <div class="ordering-box-text">
                                                                            <h6><?php echo $value['restaurant_name']; ?></h6>
                                                                            <p>#<?php echo $this->lang->line('orderid') ?> - <?php echo $value['order_id']; ?></p>
                                                                            <strong><?php echo $this->lang->line('price') ?> : <span><?php echo currency_symboldisplay($total,$value['currency_symbol']);?></span></strong>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ordering-box-bottom">
                                                                        <span class="date-icon"><?php echo date("m-d-Y", strtotime($value['order_date'])); ?></span>
                                                                        <span class="relivered-icon"><?php echo ($value['payment_status']=='paid' || $value['payment_status']== NULL)?$this->lang->line($value['order_status']):$this->lang->line($value['payment_status']); ?></span>
                                                                        <div class="ordering-btn">
                                                                            <button class="btn" data-toggle="modal" onclick="order_details(<?php echo $value['order_id']; ?>)"><?php echo $this->lang->line('view_details') ?></button>
                                                                            <input type="hidden" name="OrderStatus" id="OrderStatus<?php echo $key ?>" value="<?php echo $value['order_status']; ?>">
                                                                            <?php $newdate = date_format(date_create($value['timer_order_date']),"M d,Y H:i:s"); ?>
                                                                            <input type="hidden" name="OrderDate" id="OrderDate<?php echo $key ?>" value="<?php echo $value['order_dateorg']; ?>">
                                                                            <?php if($value['show_cancel_order'] == '1' && $value['order_status']=='placed') { ?>
                                                                            <button class="btn cancel_order" id="cancel_order<?php echo $key; ?>" data-toggle="modal" onclick="cancel_order(<?php echo $value['order_id']; ?>)"><?php echo $this->lang->line('cancel_order') ?></button>
                                                                            <input type="hidden" id="orderid<?php echo $key ?>" name="orderid<?php echo $key ?>" value="<?php echo $value['order_id']; ?>" />
                                                                            <?php } ?>
                                                                            <?php if ($value['delivery_flag'] == "delivery") { ?>
                                                                                <a href="<?php echo base_url().'order/track_order/'.str_replace(array('+', '/', '='), array('-', '_', '~'), $this->encryption->encrypt($value['order_id'])); ?>" class="btn"><?php echo $this->lang->line('track_order') ?></a>
                                                                            <?php } ?>
                                                                            <?php if($value['show_cancel_order'] == '1' && $value['order_status']=='placed') { ?>
                                                                                <div class="cancel_timer" id="cancel_timer<?php echo $key ?>"></div>
                                                                            <?php } ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                    <?php }
                                                }?>
                                            </div>
                                            <?php if ($in_process_orders_count>8){?>
                                                <div class=" display-no" id="all_current_orders" >  
                                                </div>
                                                <div class="col-lg-12">
                                                    <div id="more_in_process_orders" class="load-more-btn">
                                                        <input type="hidden" name="cord_page_no" id="cord_page_no" value="2">
                                                        <button class="btn" onclick="moreOrders('process')"><?php echo $this->lang->line('load_more') ?></button>
                                                    </div>
                                                </div>
                                            <?php }?>
                                            <?php }
                                            else { ?>
                                                <div class="empty_block">
                                                    <figure>
                                                        <img src="<?php echo no_res_found; ?>">
                                                    </figure>
                                                    <p class="no-found"><?php echo $this->lang->line('no_current_orders') ?></p>
                                                </div>
                                            <?php }?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade <?php echo ($selected_tab == "bookings")?"in active show":"";?>" id="bookings">
                            <div class="profile-content-area">
                                <div class="profile-page-title">
                                    <h5><?php echo $this->lang->line('my_bookings') ?></h5>
                                    <ul class="nav nav-tabs" role="tablist">
                                      <li class="nav-item">
                                        <a href="#current-bookings" class="nav-link active" data-toggle="tab"><?php echo $this->lang->line('upcoming_bookings') ?></a>
                                      </li>
                                      <li class="nav-item">
                                        <a href="#past-bookings" class="nav-link" data-toggle="tab"><?php echo $this->lang->line('past_bookings') ?></a>
                                      </li>
                                    </ul>
                                </div>
                                <div class="profile-content-main">
                                    <div class="tab-content">
                                        <div id="past-bookings" class="tab-pane">
                                            <?php if (!empty($past_events)) { ?>
                                                <div class="row orders-box-row">
                                                    <?php if (!empty($past_events)) {
                                                        foreach ($past_events as $key => $value) {
                                                            if ($key <= 7) { ?>
                                                                <div class="col-xl-6 col-lg-12">
                                                                    <div class="ordering-box-main">
                                                                        <div class="ordering-box-top">
                                                                            <div class="ordering-box-img">
                                                                                <div class="ordering-img">
                                                                                   
                                                                                    <?php $image = (file_exists(FCPATH.'uploads/'.$value['image']) && $value['image']!='') ?  image_url. $value['image'] : default_icon_img; ?>


                                                                                    <img src="<?php echo $image;?>">
                                                                                    <?php if ($show_restaurant_reviews) { ?> 
                                                                                    <?php echo ($value['ratings'] > 0)?'<strong>'.$value['ratings'].'</strong>':'<strong class="newres">'. $this->lang->line("new") .'</strong>'; ?>
                                                                                    <?php } ?>
                                                                                </div>
                                                                            </div>
                                                                            <div class="ordering-box-text">
                                                                                <h6><?php echo $value['name'];?></h6>
                                                                                <p class="addresse-icon"><?php echo $value['address'];?></p>
                                                                                <?php if(!empty($value['package_name'])) { ?>
                                                                                    <strong><?php echo $this->lang->line('pkg') ?> : <?php echo $value['package_name'];?></strong>
                                                                                <?php } ?>
                                                                                <br><strong class="event_status"><?php echo $this->lang->line('booking_status') ?> : <?php echo $this->lang->line($value['event_status']); ?></strong>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ordering-box-bottom">
                                                                            <ul>
                                                                                <li><i class="iicon-icon-26"></i><?php echo (date("d M Y",strtotime($value['booking_date'])));?></li>
                                                                                <li><i class="iicon-icon-18"></i><?php echo (date("g:i A",strtotime($value['booking_date'])));?></li>
                                                                                <li><i class="iicon-icon-36"></i><?php echo $value['no_of_people'];?> <?php echo $this->lang->line('people') ?></li>
                                                                            </ul>
                                                                            <div class="ordering-btn">
                                                                                <button class="btn" data-toggle="modal" onclick="booking_details(<?php echo $value['entity_id']; ?>)"><?php echo $this->lang->line('view_details') ?></button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php } 
                                                        }
                                                    } ?>
                                                </div>
                                                <?php if (count($past_events) > 8) { ?>
                                                    <div class=" display-no" id="all_past_events">
                                                        <div class="row orders-box-row display-flex">
                                                        <?php foreach ($past_events as $key => $value) {
                                                            if ($key > 7) { ?>
                                                                <div class="col-xl-6 col-lg-12">
                                                                    <div class="ordering-box-main">
                                                                        <div class="ordering-box-top">
                                                                            <div class="ordering-box-img">
                                                                                <div class="ordering-img">
                                                                                    
                                                                                     <?php $image = (file_exists(FCPATH.'uploads/'.$value['image']) && $value['image']!='') ?  image_url. $value['image'] : default_icon_img; ?>

                                                                                    <img src="<?php echo $image;?>">
                                                                                    <?php if ($show_restaurant_reviews) { ?> 
                                                                                    <?php echo ($value['ratings'] > 0)?'<strong>'.$value['ratings'].'</strong>':'<strong class="newres">'. $this->lang->line("new") .'</strong>'; ?>
                                                                                    <?php } ?>
                                                                                </div>
                                                                            </div>
                                                                            <div class="ordering-box-text">
                                                                                <h6><?php echo $value['name'];?></h6>
                                                                                <p class="addresse-icon"><?php echo $value['address'];?></p>
                                                                                <?php if(!empty($value['package_name'])) { ?>
                                                                                    <strong><?php echo $this->lang->line('pkg') ?> : <?php echo $value['package_name'];?></strong>
                                                                                <?php } ?>
                                                                                <br><strong class="event_status"><?php echo $this->lang->line('booking_status') ?> : <?php echo $this->lang->line($value['event_status']); ?></strong>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ordering-box-bottom">
                                                                            <ul>
                                                                                <li><i class="iicon-icon-26"></i><?php echo (date("d M Y",strtotime($value['booking_date'])));?></li>
                                                                                <li><i class="iicon-icon-18"></i><?php echo (date("g:i A",strtotime($value['booking_date'])));?></li>
                                                                                <li><i class="iicon-icon-36"></i><?php echo $value['no_of_people'];?> <?php echo $this->lang->line('people') ?></li>
                                                                            </ul>
                                                                            <div class="ordering-btn">
                                                                                <button class="btn" data-toggle="modal" onclick="booking_details(<?php echo $value['entity_id']; ?>)"><?php echo $this->lang->line('view_details') ?></button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php }
                                                        } ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <div id="more_past_events" class="load-more-btn">
                                                            <button class="btn" onclick="moreEvents('past')"><?php echo $this->lang->line('load_more') ?></button>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            <?php } 
                                            else { ?>
                                                <div class="empty_block">
                                                    <figure>
                                                        <img src="<?php echo no_res_found; ?>">
                                                    </figure>
                                                    <p class="no-found"><?php echo $this->lang->line("no_past_booking_found"); ?></p>
                                                </div>
                                            <?php }?>
                                        </div>
                                        <div id="current-bookings" class="tab-pane show active">
                                            <?php if (!empty($upcoming_events)) { ?>
                                                <div class="row orders-box-row">
                                                    <?php if (!empty($upcoming_events)) {
                                                        foreach ($upcoming_events as $key => $value) {
                                                            if ($key <= 7) { ?>
                                                                <div class="col-xl-6 col-lg-12">
                                                                    <div class="ordering-box-main">
                                                                        <div class="ordering-box-top">
                                                                            <div class="ordering-box-img">
                                                                                <div class="ordering-img">
                                                                                    
                                                                                     <?php $image = (file_exists(FCPATH.'uploads/'.$value['image']) && $value['image']!='') ?  image_url. $value['image'] : default_icon_img; ?>

                                                                                    <img src="<?php echo $image;?>">
                                                                                    <?php if ($show_restaurant_reviews) { ?> 
                                                                                    <?php echo ($value['ratings'] > 0)?'<strong>'.$value['ratings'].'</strong>':'<strong class="newres">'. $this->lang->line("new") .'</strong>'; ?>
                                                                                    <?php } ?>
                                                                                </div>
                                                                            </div>
                                                                            <div class="ordering-box-text">
                                                                                <h6><?php echo $value['name'];?></h6>
                                                                                <p class="addresse-icon"><?php echo $value['address'];?></p>
                                                                                <?php if(!empty($value['package_name'])) { ?>
                                                                                    <strong><?php echo $this->lang->line('pkg') ?> : <?php echo $value['package_name'];?></strong>
                                                                                <?php } ?>
                                                                                <br><strong class="event_status"><?php echo $this->lang->line('booking_status') ?> : <?php echo $this->lang->line($value['event_status']); ?></strong>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ordering-box-bottom">
                                                                            <ul>
                                                                                <li><i class="iicon-icon-26"></i><?php echo (date("d M Y",strtotime($value['booking_date'])));?></li>
                                                                                <li><i class="iicon-icon-18"></i><?php echo (date("g:i A",strtotime($value['booking_date'])));?></li>
                                                                                <li><i class="iicon-icon-36"></i><?php echo $value['no_of_people'];?> <?php echo $this->lang->line('people') ?></li>
                                                                            </ul>
                                                                            <div class="ordering-btn">
                                                                                <button class="btn" data-toggle="modal" onclick="booking_details(<?php echo $value['entity_id']; ?>)"><?php echo $this->lang->line('view_details') ?></button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php } 
                                                        }
                                                    } ?>
                                                </div>
                                                <?php if (count($upcoming_events) > 8) { ?>
                                                    <div class=" display-no" id="all_upcoming_events">
                                                        <div class="row orders-box-row">
                                                        <?php foreach ($upcoming_events as $key => $value) {
                                                            if ($key > 7) { ?>
                                                                <div class="col-xl-6 col-lg-12">
                                                                    <div class="ordering-box-main">
                                                                        <div class="ordering-box-top">
                                                                            <div class="ordering-box-img">
                                                                                <div class="ordering-img">
                                                                                     <?php $image = (file_exists(FCPATH.'uploads/'.$value['image']) && $value['image']!='') ?  image_url. $value['image'] : default_icon_img; ?>
                                                                                     
                                                                                    <img src="<?php echo $image;?>">
                                                                                    <?php if ($show_restaurant_reviews) { ?> 
                                                                                    <?php echo ($value['ratings'] > 0)?'<strong>'.$value['ratings'].'</strong>':'<strong class="newres">'. $this->lang->line("new") .'</strong>'; ?>
                                                                                    <?php } ?>
                                                                                </div>
                                                                            </div>
                                                                            <div class="ordering-box-text">
                                                                                <h6><?php echo $value['name'];?></h6>
                                                                                <p class="addresse-icon"><?php echo $value['address'];?></p>
                                                                                <?php if(!empty($value['package_name'])) { ?>
                                                                                    <strong><?php echo $this->lang->line('pkg') ?> : <?php echo $value['package_name'];?></strong>
                                                                                <?php } ?>
                                                                                <br><strong class="event_status"><?php echo $this->lang->line('booking_status') ?> : <?php echo $this->lang->line($value['event_status']); ?></strong>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ordering-box-bottom">
                                                                            <ul>
                                                                                <li><i class="iicon-icon-26"></i><?php echo (date("d M Y",strtotime($value['booking_date'])));?></li>
                                                                                <li><i class="iicon-icon-18"></i><?php echo (date("g:i A",strtotime($value['booking_date'])));?></li>
                                                                                <li><i class="iicon-icon-36"></i><?php echo $value['no_of_people'];?> <?php echo $this->lang->line('people') ?></li>
                                                                            </ul>
                                                                            <div class="ordering-btn">
                                                                                <button class="btn" data-toggle="modal" onclick="booking_details(<?php echo $value['entity_id']; ?>)"><?php echo $this->lang->line('view_details') ?></button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php }
                                                        } ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <div id="more_upcoming_events" class="load-more-btn">
                                                            <button class="btn" onclick="moreEvents('past')"><?php echo $this->lang->line('load_more') ?></button>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            <?php }  
                                            else { ?>
                                                    <div class="empty_block">
                                                        <figure>
                                                            <img src="<?php echo no_res_found; ?>">
                                                        </figure>
                                                        <p class="no-found"><?php echo $this->lang->line('no_upcoming_bookings') ?></p>
                                                    </div>
                                            <?php }?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade <?php echo ($selected_tab == "addresses")?"in active show":"";?>" id="addresses">
                            <div class="profile-content-area">
                                <div class="profile-page-title">
                                    <h5><?php echo $this->lang->line('my_addresses') ?></h5>
                                    <div class="add-address-btn">
                                        <button class="btn" data-toggle="modal" data-target="#add-address"><?php echo $this->lang->line('add_address') ?></button>
                                    </div>
                                </div>
                                <div class="profile-content-main">
                                    <?php if (!empty($users_address)) { ?>
                                        <div class="row orders-box-row">
                                            <?php if (!empty($users_address)) {
                                                foreach ($users_address as $key => $value) { 
                                                    $class = ($value->is_main == 1)?"primary-address":""; ?>
                                                    <div class="col-xl-6 col-lg-12">
                                                        <div class="my-address-main <?php echo $class; ?>">
                                                            <div class="my-address-box">
                                                                <div class="my-address-list">
                                                                    <h6><?php echo $this->lang->line('address'); ?> <?php echo $key+1; ?></h6> <?php echo ($value->is_main == 1)?"<span class='default-address'>". $this->lang->line('default') ."</span>":""; ?>
                                                                    <p><?php //echo $value->address.','.$value->landmark.','.$value->city.','.$value->zipcode.','.$value->search_area; ?></p>
                                                                    <p><?php echo $value->address; ?></p>
                                                                </div>
                                                            </div>
                                                            <div class="address-btn">
                                                                <button class="btn" data-toggle="modal"  onclick="editAddress(<?php echo $value->address_id; ?>);"><?php echo $this->lang->line('edit_address') ?></button>
                                                                <button class="btn" data-toggle="modal" onclick="showDeleteAddress(<?php echo $value->address_id; ?>);"><?php echo $this->lang->line('delete_address') ?></button>
                                                                <?php if ($value->is_main == 0) { ?>
                                                                    <button class="btn" data-toggle="modal" onclick="showMainAddress(<?php echo $value->address_id; ?>);"><?php echo $this->lang->line('set_as_primary') ?></button>
                                                                <?php } ?>
                                                            </div>
                                                        </div>
                                                    </div>  
                                                <?php }
                                            } ?>                    
                                        </div>
                                    <?php } 
                                    else { ?>
                                        <div class="empty_block">
                                            <figure>
                                                <img src="<?php echo no_res_found; ?>">
                                            </figure>
                                            <p class="no-found"><?php echo $this->lang->line('no_address_found') ?></p>
                                        </div>
                                    <?php }?>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade <?php echo ($selected_tab == "notifications")?"in active show":"";?>" id="notifications">
                            <div class="profile-content-area">
                                <div class="profile-page-title">
                                    <h5><?php echo $this->lang->line('my_notifications') ?></h5>
                                </div>
                                <div class="profile-content-main">
                                    <?php if (!empty($users_notifications)) { ?>
                                        <div class="row orders-box-row">
                                            <?php if (!empty($users_notifications)) {
                                                foreach ($users_notifications as $key => $value) {  
                                                    if($key<=7) { ?>
                                                        <div class="col-xl-6 col-lg-12">
                                                            <div class="my-address-main <?php echo $class; ?>">
                                                                <div class="noti">
                                                                    <div class="my-address-list">
                                                                        <h6><?php echo utf8_decode($value->notification_title); ?></h6>
                                                                        <?php 
                                                                        $view_more_btn = (strlen($value->notification_description)>250)?'<div class="ordering-btn"><a class="btn" href="javascript:void(0)" onclick="showNotification('.$value->entity_id.')">'.$this->lang->line('view_more').'</a></div>':'';
                                                                        $notification_description= mb_strimwidth($value->notification_description,0,250,'').' '.$view_more_btn;
                                                                         ?>
                                                                        <p><?php echo utf8_decode($notification_description); ?></p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php } 
                                                }
                                            } ?>                    
                                        </div>
                                    <?php } 
                                    else { ?>
                                        <div class="empty_block">
                                            <figure>
                                                <img src="<?php echo no_res_found; ?>">
                                            </figure>
                                            <p class="no-found"><?php echo $this->lang->line('no_notifications_found') ?></p>
                                        </div>
                                    <?php }?>
                                </div>
                                <?php if (count($users_notifications) > 8) { ?>
                                    <div class="display-no" id="all_notifications" >
                                        <div class="row orders-box-row">
                                            <?php if (!empty($users_notifications)) {
                                                foreach ($users_notifications as $key => $value) {  
                                                    if($key>7) { ?>
                                                        <div class="col-xl-6 col-lg-12">
                                                            <div class="my-address-main <?php echo $class; ?>">
                                                                <div class="noti">
                                                                    <div class="my-address-list">
                                                                        <h6><?php echo $value->notification_title; ?></h6>
                                                                        <?php $view_more_btn = (strlen($value->notification_description)>250)?'<div class="ordering-btn"><a class="btn" href="javascript:void(0)" onclick="showNotification('.$value->entity_id.')">'.$this->lang->line('view_more').'</a></div>':'';
                                                                        $notification_description= mb_strimwidth($value->notification_description,0,250,'').' '.$view_more_btn;
                                                                         ?>
                                                                        <p><?php echo utf8_decode($notification_description); ?>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php } 
                                                }
                                            } ?>                    
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div id="load_more_notifications" class="load-more-btn">
                                            <button class="btn" onclick="moreNotifications()"><?php echo $this->lang->line('load_more') ?></button>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                         <!-- bookmark :start -->
                        <div class="tab-pane fade <?php echo ($selected_tab == "bookmarks")?"in active show":"";?>" id="bookmarks">
                            <div class="profile-content-area">
                                <div class="profile-page-title">
                                    <h5><?php echo $this->lang->line('my_bookmarks') ?></h5>
                                </div>
                                <div class="profile-content-main">
                                    <?php if (!empty($users_bookmarks)) { ?>
                                        <div class="row orders-box-row">
                                            <?php if (!empty($users_bookmarks)) {
                                                foreach ($users_bookmarks as $key => $value) {  
                                                    if($key<=5) { ?>
                                                        <div class="col-lg-6 mb-3">
                                                            <div class="restaurant-box">
                                                                <div class="popular-rest-box">
                                                                    <div class="popular-rest-img">
                                                                        <a href="<?php echo base_url().'restaurant/restaurant-detail/'.$value['restaurant_slug'];?>">
                                                                            <?php $rest_image = (file_exists(FCPATH.'uploads/'.$value['image']) && $value['image']!='') ? image_url.$value['image']: default_img;  ?>
                                                                            <img src="<?php echo $rest_image ;?>" alt="<?php echo $value['name']; ?>">
                                                                        </a>
                                                                        <div class="openclose <?php echo ($value['timings']['closing'] == "Closed")?"closed":""; ?>"> <?php echo ($value['timings']['closing'] == "Closed")?$this->lang->line('closed'):$this->lang->line('open'); ?> </div>
                                                                        <?php if ($show_restaurant_reviews) { ?>
                                                                        <?php echo ($value['ratings'] > 0)?'<strong>'.$value['ratings'].'</strong>':'<strong class="newres">'. $this->lang->line("new") .'</strong>'; ?> 
                                                                        <?php } ?>
                                                                    </div>
                                                                    <div class="popular-rest-content">
                                                                        <h3><?php echo $value['name']; ?></h3>
                                                                        <div class="popular-rest-text">
                                                                        <p class="address-icon"><?php echo $value['address']; ?> </p>
                                                                        <div class="ordering-btn text-right">
                                                                            <a style="width: max-content;" alt="<?php echo $this->lang->line('remove_bookmarked'); ?>" title="<?php echo $this->lang->line('remove_bookmarked'); ?>" onclick="removeBookmark(<?php echo $value['entity_id'] ?>)" class="btn" href="javascript:void(0)"><i class="iicon-icon-38"></i> <?php echo $this->lang->line('remove'); ?></a>
                                                                        </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php } 
                                                }
                                            } ?>                    
                                        </div>
                                    <?php } 
                                    else { ?>
                                        <div class="empty_block">
                                            <figure>
                                                <img src="<?php echo no_res_found; ?>">
                                            </figure>
                                            <p class="no-found"><?php echo $this->lang->line('no_bookmarks_found') ?></p>
                                        </div>
                                    <?php }?>
                                </div>
                                <?php if (count($users_bookmarks) > 6) { ?>
                                    <div class="display-no" id="all_bookmarks" >
                                        <div class="row orders-box-row">
                                            <?php if (!empty($users_bookmarks)) {
                                                foreach ($users_bookmarks as $key => $value) {  
                                                    if($key>5) { ?>
                                                        <div class="col-lg-6 mb-3">
                                                            <div class="restaurant-box">
                                                                <div class="popular-rest-box">
                                                                    <div class="popular-rest-img">
                                                                        <a href="<?php echo base_url().'restaurant/restaurant-detail/'.$value['restaurant_slug'];?>">
                                                                            <?php $rest_image = (file_exists(FCPATH.'uploads/'.$value['image']) && $value['image']!='') ? image_url.$value['image']: default_img;  ?>
                                                                            <img src="<?php echo $rest_image ;?>" alt="<?php echo $value->name; ?>">
                                                                        </a>
                                                                        <div class="openclose <?php echo ($value['timings']['closing'] == "Closed")?"closed":""; ?>"> <?php echo ($value['timings']['closing'] == "Closed")?$this->lang->line('closed'):$this->lang->line('open'); ?> </div>
                                                                        <?php if ($show_restaurant_reviews) { ?>
                                                                        <?php echo ($value['ratings'] > 0)?'<strong>'.$value['ratings'].'</strong>':'<strong class="newres">'. $this->lang->line("new") .'</strong>'; ?> 
                                                                        <?php } ?>
                                                                    </div>
                                                                    <div class="popular-rest-content">
                                                                        <h3><?php echo $value['name']; ?></h3>
                                                                        <div class="popular-rest-text">
                                                                            <p></p>
                                                                        <div class="ordering-btn">
                                                                            <a alt="<?php echo $this->lang->line('remove_bookmarked'); ?>" title="<?php echo $this->lang->line('remove_bookmarked'); ?>" onclick="removeBookmark(<?php echo $value['entity_id'] ?>)" class="btn" href="javascript:void(0)"><i class="iicon-icon-38"></i> <?php echo $this->lang->line('remove'); ?></a>
                                                                        </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php } 
                                                }
                                            } ?>                    
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div id="load_more_bookmarks" class="load-more-btn">
                                            <button class="btn" onclick="moreBookmarkedRes()"><?php echo $this->lang->line('load_more') ?></button>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                        <!-- bookmark :end -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end content-area section -->
    <!-- Modal -->
    <!-- Edit Profile -->
    <div class="modal modal-main edit-profile" id="edit-profile">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <!-- Modal Header -->
          <div class="modal-header">
            <h4 class="modal-title"><?php echo $this->lang->line('edit_profile') ?></h4>
            <button type="button" class="close" data-dismiss="modal"  onclick="document.location.href='<?php echo base_url();?>myprofile';"><i class="iicon-icon-23"></i></button>
          </div>
          <!-- Modal body -->
          <div class="modal-body">
            <form id="form_my_profile" name="form_my_profile" method="post" class="form-horizontal float-form" enctype="multipart/form-data">
                <div id="error-msg" class="error display-no"></div>
                <div class="edit-profile-img">
                    <div class="edit-img">
                         <?php $image = (file_exists(FCPATH.'uploads/'.$profile->image) && $profile->image!='') ?  image_url. $profile->image : default_user_img;?>
                        <img id='old' src="<?php echo $image; ?>">
                        <img id="preview" class="display-no"/>
                        <label>
                            <input type="file" name="image" id="image" accept="image/*" data-msg-accept="<?php echo $this->lang->line('file_extenstion') ?>" onchange="readURL(this)"/>
                            <i class="iicon-icon-37"></i>
                        </label>
                    </div>
                    <span class="error display-no" id="errormsg"></span>
                </div>
                <div class="form-group">
                    <input type="hidden" name="entity_id" id="entity_id" value="<?php echo $profile->entity_id; ?>">
                    <input type="hidden" name="uploaded_image" id="uploaded_image" value="<?php echo isset($profile->image) ? $profile->image : ''; ?>" />
                    <input type="text" name="first_name" id="first_name" class="form-control" placeholder=" " value="<?php echo $profile->first_name; ?>" maxlength=20>
                    <label><?php echo $this->lang->line('first_name') ?></label>
                </div>
                <div class="form-group">
                    <input type="text" name="last_name" id="last_name" class="form-control" placeholder=" " value="<?php echo $profile->last_name; ?>" maxlength=20>
                    <label><?php echo $this->lang->line('last_name') ?></label>
                </div>
                <div class="form-group">
                    <input type="email" name="email" id="email" class="form-control email" readonly placeholder=" " value="<?php echo $profile->email; ?>" maxlength=50>
                    <label><?php echo $this->lang->line('email') ?></label>
                </div>
                <div class="form-group">
                    <input type="hidden" name="phone_code" id="phone_code" class="form-control" value="<?php echo $profile->phone_code; ?>">
                    <input type="tel" name="phone_number" id="phone_number" class="form-control digits required" readonly placeholder="" value="<?php echo $profile->mobile_number; ?>" maxlength=12>
                    <?php //echo ($profile->login_type == 'facebook')?'':'readonly'; ?>
                    <label><?php echo $this->lang->line('phone_number') ?></label>
                    <div class="phn_err"></div>
                </div>
                <?php if($profile->login_type == 'facebook' || $profile->login_type == 'google') { ?>
                    <div class="form-group">
                        <input type="hidden" name="password" id="password" class="form-control" placeholder=" " value="">
                        <label><?php //echo $this->lang->line('password') ?></label>
                    </div>
                    <div class="form-group">
                        <input type="hidden" name="confirm_password" id="confirm_password" class="form-control" placeholder=" " value="">
                        <label><?php //echo $this->lang->line('confirm_pass') ?></label>
                    </div>
                <?php } else { ?>    
                    <div class="form-group">
                        <div>
                            <button id="toggle-password1" type="button" class="d-none" aria-label="<?php echo $this->lang->line('password_hide_show') ?>"></button>
                        </div>
                        <input type="password" name="password" id="password" class="form-control" placeholder=" ">
                        <label><?php echo $this->lang->line('password') ?></label>
                    </div>
                    <div class="form-group">
                        <div>
                            <button id="toggle-password2" type="button" class="d-none" aria-label="<?php echo $this->lang->line('password_hide_show') ?>"></button>
                        </div>
                        <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder=" ">
                        <label><?php echo $this->lang->line('confirm_pass') ?></label>
                    </div>
                <?php } ?>
                <div class="save-btn">
                    <button type="submit" name="submit_profile" id="submit_profile" value="Save" class="btn btn-primary"><?php echo $this->lang->line('save') ?></button>
                </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    <!-- Add Address -->
    <div class="modal modal-main add-address_" id="add-address">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title"><span id="address-form-title"><?php echo $this->lang->line('add') ?></span> <?php echo $this->lang->line('address') ?></h4>
                    <button type="button" class="close" data-dismiss="modal"><i class="iicon-icon-23"></i></button>
                </div>
                <!-- Modal body -->
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 modal_body_map">
                            <div class="location-map" id="location-map">
                                <div  id="map_canvas"></div>
                            </div>
                        </div>
                    </div>
                    <form id="form_add_address" name="form_add_address" method="post" class="form-horizontal float-form" enctype="multipart/form-data" >
                        <div id="error-msg" class="alert alert-danger display-no"></div>
                        <!--<div class="form-group">
                            <input type="text" name="add_address_area" id="add_address_area"  placeholder=" " onchange="getMarker('');" class="form-control">
                            <label><?php echo $this->lang->line('search_delivery_area') ?></label>
                        </div>-->
                        <div class="form-group">
                            <input type="hidden" name="user_entity_id" id="user_entity_id" value="<?php echo $this->session->userdata('UserID'); ?>">
                            <input type="hidden" name="add_entity_id" id="add_entity_id" value="">
                            <input type="hidden" name="latitude" id="latitude" value="">
                            <input type="hidden" name="longitude" id="longitude" value="">
                            <input type="text" name="address_field" id="address_field" class="form-control" onFocus="geolocate('')" placeholder=" " onchange="getMarker(this.value)">
                            <label><?php echo $this->lang->line('your_location') ?></label>
                        </div>
                        <div class="form-group">
                            <input type="text" name="landmark" id="landmark" class="form-control" placeholder=" ">
                            <label><?php echo $this->lang->line('landmark') ?></label>
                        </div>
                        <?php /* ?><div class="form-group">
                            <input type="text" name="zipcode" id="zipcode" class="form-control" placeholder=" ">
                            <label><?php echo $this->lang->line('zipcode') ?></label>
                        </div><?php */ ?>
                        <div class="form-group">
                            <input type="text" name="city" id="city" class="form-control" placeholder=" ">
                            <label><?php echo $this->lang->line('city') ?></label>
                        </div>
                        <div class="form-group">
                            <input type="text" name="state" id="state" class="form-control" placeholder=" ">
                            <label><?php echo $this->lang->line('state') ?></label>
                        </div>
                        <div class="form-group">
                            <input type="text" name="country" id="country" class="form-control" placeholder=" ">
                            <label><?php echo $this->lang->line('country') ?></label>
                        </div>
                        <div class="address-add-btn">
                            <input type="hidden" name="submit_address" id="submit_address" value="Add" class="btn btn-primary">
                            <button type="submit" name="save_address" id="save_address" value="Save" class="btn btn-primary"><?php echo $this->lang->line('save') ?></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal modal-main delete-address_" id="delete-address">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title"><?php echo $this->lang->line('delete_address') ?>?</h4>
                    <button type="button" class="close" data-dismiss="modal"><i class="iicon-icon-23"></i></button>
                </div>
                <!-- Modal body -->
                <div class="modal-body">
                    <p><?php echo $this->lang->line('delete_module'); ?><p>
                    <input type="hidden" name="delete_address_id" id="delete_address_id" value="">
                    <div class="action-btn">
                        <input type="button" name="delete_address" id="delete_address" value="<?php echo $this->lang->line('delete') ?>" class="btn btn-primary" onclick="deleteAddress()">
                        <input type="button" name="cancel" id="cancel" value="<?php echo $this->lang->line('cancel') ?>" class="btn btn-primary" data-dismiss="modal">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal modal-main main-address_" id="main-address">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title"><?php echo $this->lang->line('set_main_address') ?>?</h4>
                    <button type="button" class="close" data-dismiss="modal"><i class="iicon-icon-23"></i></button>
                </div>
                <!-- Modal body -->
                <div class="modal-body">
                    <p><?php echo $this->lang->line('set_main_address_confirm') ?></p>
                    <input type="hidden" name="main_address_id" id="main_address_id" value="">
                    <div class="action-btn">
                        <input type="button" name="main_address" id="main_address" value="<?php echo $this->lang->line('ok'); ?>" class="btn" onclick="setMainAddress()">
                        <input type="button" name="cancel" id="cancel" value="<?php echo $this->lang->line('cancel'); ?>" class="btn" data-dismiss="modal">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="dialog-confirm" title="Delete this address?" class="display-no">
      <p><span class="ui-icon ui-icon-alert"></span><?php echo $this->lang->line('delete_module'); ?></p>
    </div>
    <div id="dialog-confirm-setmain" title="Set Main Address?" class="display-no">
      <p><span class="ui-icon ui-icon-alert"></span><?php echo $this->lang->line('set_main_address_confirm') ?></p>
    </div>
    <!-- Booking Details -->
    <div class="modal modal-main order-detail-popup" id="booking-details"></div>
    <!-- Table Booking Details -->
    <div class="modal modal-main order-detail-popup" id="table-booking-details"></div>
    <!-- Order Details -->
    <div class="modal modal-main order-detail-popup" id="order-details"></div>
    <!-- Cancel Order -->
    <div class="modal modal-main cancel-order-popup" id="cancel-order"></div>
    <!-- delete account modal : start -->
    <div class="modal modal-main delete-address_" id="delete-account">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title"><?php echo $this->lang->line('delete_acc') ?>?</h4>
                    <button type="button" class="close" data-dismiss="modal"><i class="iicon-icon-23"></i></button>
                </div>
                <!-- Modal body -->
                <div class="modal-body">
                    <p><?php echo $this->lang->line('delete_module'); ?><p>
                    <div class="action-btn">
                        <input type="button" name="delete_account" id="delete_account" value="<?php echo $this->lang->line('delete') ?>" class="btn btn-primary" onclick="deleteAccount()">
                        <input type="button" name="cancel" id="cancel" value="<?php echo $this->lang->line('cancel') ?>" class="btn btn-primary" data-dismiss="modal">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- delete account modal : end -->
    <!-- mobilPay payment integration changes : start -->
    <!-- Order Confirmation -->
    <div class="modal modal-main" id="order-confirmation">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <!-- Modal Header -->
          <div class="modal-header">
            <h4 class="modal-title"><?php echo $this->lang->line('order_confirmation') ?></h4>
            <button type="button" class="close" data-dismiss="modal" onclick="document.location.href='<?php echo base_url();?>myprofile';"><i class="iicon-icon-23"></i></button>
          </div>
          <!-- Modal body -->
          <div class="modal-body">
            <div class="availability-popup">
                <?php if($payment['status'] == 'paid'){ ?>
                    <div class="availability-images">
                        <img src="<?php echo base_url();?>assets/front/images/order-confirmation.svg" alt="Booking availability">
                    </div>
                    <h2><?php echo $this->lang->line('thankyou_for_order') ?></h2>
                    <p><?php echo $this->lang->line('order_placed') ?></p>
                    <?php if($payment['earned_points'] && $payment['earned_points']>0){?>
                    <span id="earned_points"><p><?php echo $this->lang->line('points_earned_from_order').": ".$payment['earned_points'];?></p></span>
                    <?php } ?>
                    <p><?php echo ($payment['pay_status'])?ucfirst($payment['pay_status']):''; ?><?php echo ($payment['message'] && $payment['pay_status'])?' : ':''; ?><?php echo ($payment['message'])?$payment['message']:''; ?></p>
                    
                    <?php if($payment['order_delivery'] == 'Delivery'){ ?>                    
                        <span id="track_order"><a href="<?php echo base_url().'order/track_order/'.str_replace(array('+', '/', '='), array('-', '_', '~'), $this->encryption->encrypt($payment['order_id'])); ?>" class="btn"><?php echo $this->lang->line("track_order"); ?></a></span>                
                    <?php } else { ?>                    
                        <span id="track_order"><a href="<?php echo base_url().'myprofile' ?>" class="btn"><?php echo $this->lang->line("view_details"); ?></a></span>
                    <?php } ?>
                <?php } else { ?>
                    <h2><?php echo $this->lang->line('sorry_not_placed') ?></h2>
                    <p><?php echo $payment['pay_status'] ?><?php echo (!empty($payment['message']))?' : '.$payment['message']:''; ?></p>  
                <?php } ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php if(!empty($payment)) {
            echo '<script>$("#order-confirmation").modal(\'show\');</script>'; 
    } ?>
    <!-- mobilPay payment integration changes : end -->
    <!-- re-order changes :: start -->
    <div class="modal modal-main order-detail-popup" id="reorder-details"></div>
    <div class="modal modal-main" id="cartNotEmpty">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title"><?php echo $this->lang->line('add_to_cart') ?> ?</h4>
                    <button type="button" class="close" data-dismiss="modal"><i class="iicon-icon-23"></i></button>
                </div>
              <!-- Modal body -->
                <div class="modal-body">
                    <form id="custom_cart_restaurant_form">
                    <h5><?php echo $this->lang->line('items_already_in_cart') ?> <br><?php echo $this->lang->line('res_details_text2') ?></h5>
                    <div class="popup-radio-btn-main">
                        <div class="radio-btn-box">
                            <div class="radio-btn-list">
                                <label>
                                    <input type="hidden" name="rest_restaurant_id" id="rest_restaurant_id" value="">
                                    <input type="hidden" name="rest_user_id" id="rest_user_id" value="">
                                    <input type="hidden" name="menuDetailsArray" id="menuDetailsArray" value=""> 
                                    <input type="radio" checked="checked" class="radio_addon" name="addNewItems" id="discardOld" value="discardOld">
                                    <span><?php echo $this->lang->line('discard_old') ?></span>
                                </label>
                            </div>
                            <div class="radio-btn-list">
                                <label>
                                    <input type="radio" class="radio_addon" name="addNewItems" id="keepOld" value="keepOld">
                                    <span><?php echo $this->lang->line('keep_old') ?></span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="popup-total-main">
                        <div class="total-price">
                            <button type="button" class="cartrestaurant btn" id="cartrestaurant" onclick="ConfirmCartItemsOnReorder()"><?php echo $this->lang->line('confirm') ?></button>
                        </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- add review modal changes -->
    <div class="modal modal-main" id="reviewModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title"><?php echo $this->lang->line('review_ratings') ?></h4>
                <button type="button" class="close" data-dismiss="modal"><i class="iicon-icon-23"></i></button>
            </div>
          <!-- Modal body -->
            <div class="modal-body">
                <form id="review_form" name="review_form" method="post" class="form-horizontal float-form">
                    <div class="review-img">
                        <div class="user-images">
                            <picture>
                                <source type="image/webp" srcset="<?php echo base_url();?>assets/front/images/review.webp">
                                <source type="image/jpg" srcset="<?php echo base_url();?>assets/front/images/review.png">
                                <img src="<?php echo base_url();?>assets/front/images/review.png">
                            </picture>
                        </div>
                    </div>
                <div class="rating">
                    <input type="hidden" name="review_user_id" id="review_user_id" value="<?php echo $this->session->userdata('UserID'); ?>">
                    <input type="hidden" name="review_restaurant_id" id="review_restaurant_id" value="">
                    <input type="hidden" name="review_res_content_id" id="review_res_content_id" value="">
                    <input type="hidden" name="review_order_id" id="review_order_id" value="">
                    <span><input type="radio" name="rating" id="str5" value="5"><label for="str5"></label></span>
                    <span><input type="radio" name="rating" id="str4" value="4"><label for="str4"></label></span>
                    <span class="checked"><input type="radio" name="rating" id="str3" value="3"><label for="str3"></label></span>
                    <span><input type="radio" name="rating" id="str2" value="2"><label for="str2"></label></span>
                    <span><input type="radio" name="rating" id="str1" value="1"><label for="str1"></label></span>
                </div>
                <div>
                    <input type="text" name="review_text" id="review_text" class="form-control" placeholder="<?php echo $this->lang->line('write_review') ?>">
                </div>
                <div>
                    <button type="submit" name="submit_review" id="submit_review" class="btn btn-primary"><?php echo $this->lang->line('add_review') ?></button>
                </div>
                
                </form>
            </div>
        </div>
    </div>
    </div>
    <!-- re-order changes :: end -->
    <!-- show my notification :: start -->
    <div class="modal modal-main showNotifi" id="showNotifi">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
            <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title"></h4>
                    <button type="button" class="close" data-dismiss="modal"><i class="iicon-icon-23"></i></button>
                </div>
                <!-- Modal body -->
                <div class="modal-body">
                    <p class="notification_description"></p>
                </div>
            </div>
        </div>
    </div>
    <!-- show my notification ::end -->
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/admin/plugins/jquery-ui/jquery-ui.min.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=<?php echo google_key; ?>&libraries=places"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/admin/plugins/jquery-validation/js/additional-methods.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/front/js/scripts/admin-management-front.js"></script>
    <script type="text/javascript">
    var map, marker;
    jQuery(document).ready(function() {
        initMap();
        // initAutocomplete('add_address_area');
        initAutocomplete('address_field');
        // auto detect location if even searched once.
        if (SEARCHED_LAT == '' && SEARCHED_LONG == '' && SEARCHED_ADDRESS == '') {
            getLocation('my_profile');
        }
        else
        {
            getSearchedLocation(SEARCHED_LAT,SEARCHED_LONG,SEARCHED_ADDRESS,'my_profile');
        }
        function initMap(){
            var bounds = new google.maps.LatLngBounds();
            map = new google.maps.Map(document.getElementById('map_canvas'),
            {
                center: new google.maps.LatLng(23.0751887,72.52568870000005),
                zoom: 16
            });
            geocoder = new google.maps.Geocoder();
            var position = new google.maps.LatLng(23.0751887,72.52568870000005);
            marker = new google.maps.Marker({
                position: position,
                draggable: true,
                map: map,
            });
            bounds.extend(position);
            infowindow = new google.maps.InfoWindow({
              size: new google.maps.Size(150, 50)
            });
            google.maps.event.addListener(marker, 'dragend', function(evt) {
                geocodePosition(marker.getPosition());
                $('#latitude').val(evt.latLng.lat());
                $('#longitude').val(evt.latLng.lng());
            });
        }
        // google address autocomplete off 
        $('#address_field').on('focus',function(){
            $(this).attr('autocomplete', 'nope');           
        });
    });
    $("#edit-profile").click(function(){
      $('#preview').attr('src', '').attr('style','display: none;');
    });
    function readURL(input)
    {   
        var fileInput = document.getElementById('image');
        var filePath = fileInput.value;
        var fileUrl = window.URL.createObjectURL(fileInput.files[0]);
        var extension = filePath.substr((filePath.lastIndexOf('.') + 1)).toLowerCase();
        if(input.files[0].size <= 10506316){ // 10 MB
            if(extension == 'png' || extension == 'jpg' || extension == 'jpeg' || extension == 'gif') {
                if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    $('#preview').attr('src', e.target.result).attr('style','display: inline-block;');
                    $("#old").hide();
                    $('#errormsg').html('').hide();
                }
                reader.readAsDataURL(input.files[0]);
                }
            }
            else{
                $('#preview').attr('src', '').attr('style','display: none;');
                $('#errormsg').html("<?php echo $this->lang->line('file_extenstion'); ?>").show();
                $('#image').val('');
                $("#old").show();
            }
        }else{
            $('#preview').attr('src', '').attr('style','display: none;');
            $('#errormsg').html("<?php echo $this->lang->line('file_size_msg'); ?>").show();
            $('#image').val('');
            $("#old").show();
        }
    }
    google.maps.event.addDomListener(window, 'load', function() {
        var places = new google.maps.places.Autocomplete(document
                .getElementById('address_field'));
        google.maps.event.addListener(places, 'place_changed', function() {
            var place = places.getPlace();
            var  value = place.formatted_address.split(",");
            if(place.name == value[0]){
                document.getElementById("address_field").value = place.formatted_address;    
            }else{
                document.getElementById("address_field").value = place.name+', '+place.formatted_address;
            }
            document.getElementById("city").value = '';
            document.getElementById("state").value = '';
            document.getElementById("country").value = '';
            //document.getElementById("zipcode").value = '';
            $.each(place.address_components, function( index, value ) {
                $.each(value.types, function( index, types ) {
                    if(types == 'administrative_area_level_2'){
                       document.getElementById("city").value = value.long_name;
                    }
                    if(types == 'administrative_area_level_1'){
                       document.getElementById("state").value = value.long_name;
                    }
                    if(types == 'country'){
                       document.getElementById("country").value = value.long_name;
                    }
                    /*if(types == 'postal_code'){
                       document.getElementById("zipcode").value = value.long_name;
                    }*/
                });
            });
        });
    });
    // show delete address popup
    function showDeleteAcc(){
        //$('#delete_address_id').val(address_id);
        $('#delete-account').modal('show');
    }
    // delete address
    function deleteAccount(){
        var user_id = '<?php echo $this->session->userdata('UserID');?>';
        jQuery.ajax({
            type : "POST",
            dataType : "html",
            url : BASEURL+ 'myprofile/ajaxDeleteAccount' ,
            data : {'user_id':user_id},
            beforeSend: function(){
                $('#quotes-main-loader').show();
            },
            success: function(response) {
                //redirect to logout.
                logout();
                //window.location.href = BASEURL+"home/logout";
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                $('#quotes-main-loader').hide();
                alert(errorThrown);
            }
        });
    }
    </script>
    <script type="text/javascript">
        function copyToClipboard() {
            var copyText = document.getElementById("ref_code").value;
            // Create a dummy input to copy the string array inside it
            var dummy = document.createElement("input");
            // Add it to the document
            document.body.appendChild(dummy);
            // Set its ID
            dummy.setAttribute("id", "dummy_id");
            // Output the array into it
            document.getElementById("dummy_id").value=copyText;
            // Select it
            dummy.select();
            // Copy its contents
            document.execCommand("copy");
            // Remove it as its not needed anymore
            document.body.removeChild(dummy);
            $('#copied-success').fadeIn(800);
            $('#copied-success').fadeOut(800);
        }
    </script>
    <script type="text/javascript">
    <?php if($profile->login_type != 'facebook' && $profile->login_type != 'google') { ?>
        document.querySelector("#password").classList.add("input-password");document.getElementById("toggle-password1").classList.remove("d-none");const passwordInput1=document.querySelector("#password");const togglePasswordButton1=document.getElementById("toggle-password1");togglePasswordButton1.addEventListener("click",togglePassword1);function togglePassword1(){if(passwordInput1.type==="password"){passwordInput1.type="text";togglePasswordButton1.setAttribute("aria-label","Hide password.")}else{passwordInput1.type="password";togglePasswordButton1.setAttribute("aria-label","Show password as plain text. "+"Warning: this will display your password on the screen.")}}
        document.querySelector("#confirm_password").classList.add("input-password");document.getElementById("toggle-password2").classList.remove("d-none");const passwordInput2=document.querySelector("#confirm_password");const togglePasswordButton2=document.getElementById("toggle-password2");togglePasswordButton2.addEventListener("click",togglePassword2);function togglePassword2(){if(passwordInput2.type==="password"){passwordInput2.type="text";togglePasswordButton2.setAttribute("aria-label","Hide password.")}else{passwordInput2.type="password";togglePasswordButton2.setAttribute("aria-label","Show password as plain text. "+"Warning: this will display your password on the screen.")}}
    <?php } ?>
    </script>
    <script type="text/javascript">
        //intl-tel-input plugin
        var onedit_iso = '';
        <?php if($profile->phone_code) {
            $onedit_iso = $this->common_model->getIsobyPhnCode($profile->phone_code); ?>
            onedit_iso = '<?php echo $onedit_iso; ?>'; //saved in session
            <?php $iso = $this->common_model->country_iso_for_dropdown();
            $default_iso = $this->common_model->getDefaultIso(); ?>

            var country_iso = <?php echo json_encode($iso); ?>; //all active countries
            var default_iso = <?php echo json_encode($default_iso); ?>; //default country
            default_iso = (default_iso)?default_iso:'';
            var initial_preferred_iso = (onedit_iso)?onedit_iso:default_iso;
            //editprofile form intel plugin on number :: start
            // Initialize the intl-tel-input plugin
            const phoneInputField = document.querySelector("#phone_number");
            const phoneInput = window.intlTelInput(phoneInputField, {
                initialCountry: onedit_iso,
                preferredCountries: [initial_preferred_iso],
                onlyCountries: country_iso,
                separateDialCode:true,
                autoPlaceholder:"polite",
                formatOnDisplay:false,
                utilsScript: BASEURL+'assets/admin/plugins/intl_tel_input/utils.js',
                    //"https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
            });
            $(document).on('input','#phone_number',function(){
                event.preventDefault();
                var phoneNumber = phoneInput.getNumber();
                if (phoneInput.isValidNumber()) {
                    var countryData = phoneInput.getSelectedCountryData();
                    var countryCode = countryData.dialCode;
                    $('#phone_code').val(countryCode);
                    phoneNumber = phoneNumber.replace('+'+countryCode,'');
                    $('#phone_number').val(phoneNumber);
                }
            });
            $(document).on('focusout','#phone_number',function(){
                event.preventDefault();
                var phoneNumber = phoneInput.getNumber();
                if (phoneInput.isValidNumber()) {
                    var countryData = phoneInput.getSelectedCountryData();
                    var countryCode = countryData.dialCode;
                    $('#phone_code').val(countryCode);
                    phoneNumber = phoneNumber.replace('+'+countryCode,'');
                    $('#phone_number').val(phoneNumber);
                }
            });
            phoneInputField.addEventListener("close:countrydropdown",function() {
                var phoneNumber = phoneInput.getNumber();
                if (phoneInput.isValidNumber()) {
                    var countryData = phoneInput.getSelectedCountryData();
                    var countryCode = countryData.dialCode;
                    $('#phone_code').val(countryCode);
                    phoneNumber = phoneNumber.replace('+'+countryCode,'');
                    $('#phone_number').val(phoneNumber);
                }
            });
        <?php } ?>
        //editprofile form intel plugin on number :: end

    </script>
    <!-- for review/rating and menu -->
<script type="text/javascript">
$(function() {
    // Check Radio-box
    $(".rating input:radio").filter('[value=3]').prop('checked', true);
    $('.rating input').click(function () {
        $(".rating span").removeClass('checked');
        $(this).parent().addClass('checked');
    });
    $('input:radio').change(
      function(){
        var userRating = this.value;
    }); 
    $('#menu_link').click(function(e) {
        $("#menu").delay(100).fadeIn(100);
        $("#review").fadeOut(100);
        $('#review_link').removeClass('active');
        $(this).addClass('active');
        e.preventDefault();
    });
    $('#review_link').click(function(e) {
        $("#review").delay(100).fadeIn(100);
        $("#menu").fadeOut(100);
        $('#menu_link').removeClass('active');
        $(this).addClass('active');
        e.preventDefault();
    });
});
/*$(document).ready(function(){ 
    setTimeout(function() {
        $('.cancel_order').css("display", "none")
    }, 60000);
});*/

function showNotification(noti_id){
    jQuery.ajax({
        type : "POST",
        dataType : "json",
        url : BASEURL+ 'myprofile/ajaxNotification',
        data : {'noti_id':noti_id }, 
        success: function(response) {            
          $('#showNotifi .modal-header .modal-title').text(response.notification_title);
          $('#showNotifi .modal-body .notification_description').html(response.notification_description);
          $('#showNotifi').modal('show');
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
            //alert(errorThrown);
        }
    });
}
// cancel order button and timer code
// cancel order button and timer code
$(document).ready(function(){
    var idArr = [];
    $(".cancel_timer").each(function(){
        idArr.push($(this).attr("id"));
    });
    if(idArr.length != 0){
        for (let i = 0; i < idArr.length; i++)
        {
            var order_id = idArr[i].slice(-1);
            var orderidval = $("#orderid"+order_id).val(); 
            var status = $('#OrderStatus'+order_id).val();
            var date = $('#OrderDate'+order_id).val();
            CancelOrder(date,status,order_id,orderidval);
            //TimeCounter(date,status,order_id);
        }        
    }
    // Join array elements and display in alert
});
function CancelOrder(time,status,order_id,orderidval){    
    // Set the date we're counting down to
    var countDownDate = new Date(time).getTime();
    // Update the count down every 1 second
    var x = setInterval(function() {
        // Get today's date and time
        var d1 = new Date();
        var udate = d1.toUTCString();
        var d2 = new Date(d1.getUTCFullYear(),d1.getUTCMonth(),d1.getUTCDate(), d1.getUTCHours(),d1.getUTCMinutes(), d1.getUTCSeconds() );
        var now = d2.getTime();
        var additional_time = <?php echo $cancel_order_timer->OptionValue ?> *1000;
        var new_countDownDate  = countDownDate + additional_time;
        // Find the distance between now and the count down date
        var distance = new_countDownDate - now;
        // If the count down is finished, write some text

        // Time calculations for days, hours, minutes and seconds
        var min = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        var sec = Math.floor((distance % (1000 * 60)) / 1000) + min*60;

        //Code for find the current order stauts :: Start
        jQuery.ajax({
            type : "POST",
            dataType : "html",
            url : BASEURL+ 'myprofile/getlatestOrderstaus',
            data : {'order_id':orderidval }, 
            success: function(response) {            
                status = response;

                //Display the result in the element with id="demo"
                if(min>=0 && sec!=0 && status=="placed"){
                    $("#cancel_timer"+order_id).html('<?php echo $this->lang->line("cancel_order_message") ?>'+sec+'<?php echo $this->lang->line("seconds") ?>');
                }            
                if (distance <= 0 || status!="placed") {
                    $('#cancel_order'+order_id).css("display", "none");
                    clearInterval(x);
                    $("#cancel_timer"+order_id).addClass('display-no');
                }              
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                //alert(errorThrown);
            }
        });
        //Code for find the current order stauts :: End
        
    }, 1000);
}
</script>
<script type="text/javascript">
    $(document).ready(function(){
        var book_url = window.location.href;
        book_url = book_url.substring(book_url.lastIndexOf('/') + 1).substring(1);
        if(book_url=='bookmarks'){
            $('#tab_bookmark a').click();    
        }
        $("#bookmark_head").click(function(){
            event.preventDefault();
            $('#tab_bookmark a').click();
        });
        /*if(performance.navigation.type == performance.navigation.TYPE_RELOAD) {
            window.location = BASEURL+'myprofile';
        }*/
    });
</script>
<?php $this->load->view('footer');?>
