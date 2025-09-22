<?php defined('BASEPATH') OR exit('No direct script access allowed');?>
<?php $this->load->view('header'); 
$this->db->select('OptionValue');
$enable_review = $this->db->get_where('system_option',array('OptionSlug'=>'enable_review'))->first_row();
$show_restaurant_reviews = ($enable_review->OptionValue=='1')?1:0;
?>
<!-- <link rel="stylesheet" href="<?php //echo base_url();?>assets/admin/plugins/data-tables/DT_bootstrap.css" /> -->
<!-- <script type="text/javascript" src="<?php //echo base_url();?>assets/admin/plugins/data-tables/jquery.dataTables.js"></script> -->
<section class="home-banner webp">
	<div class="container">
		<div class="your-doorstep">
			<h1><?php echo $this->lang->line('always_at_door'); ?></h1>
			<p><?php echo $this->lang->line('order_fav_rest'); ?></p>
			<form id="home_search_form" class="search-form">
				<div class="form-group">
					<select id="order_mode" class="order_mode" name="order_mode">
						<option value=""><?php echo $this->lang->line('select_').' '.$this->lang->line('order_mode'); ?></option>
						<option value="PickUp"><?php echo $this->lang->line('pickup_word') ?></option>
						<option value="Delivery"><?php echo $this->lang->line('delivery_word') ?></option>
					</select>
					<input type="text" name="address" id="address" onFocus="geolocate('')" placeholder = "<?php echo $this->lang->line('enter_address'); ?>" value="">
					<?php $err_msg = $this->lang->line('add_valid_location');
					$oktext = $this->lang->line('ok'); ?>
					<input type="button" name="Search" value="<?php echo $this->lang->line('search'); ?>" class="btn" onclick="fillInAddress('home_page','<?php echo $err_msg; ?>','<?php echo $oktext; ?>')" id="fillInAddressBtn">
				</div>
			</form>
		</div>
	</div>
</section>
<?php
if (!empty($categories) && !empty($restaurants)) { ?>
<section class="quick-searches">
	<div class="container">
		<div class="heading-title">
			<h2><?php echo $this->lang->line('quick_search'); ?></h2>
			<div class="slider-arrow">
				<div id="customNav" class="arrow"></div>
			</div>
		</div>
		<div class="quick-searches-slider owl-carousel">
			<?php
				foreach ($categories as $key => $value) { ?>
					<div class="quick-searches-box" onclick="quickSearch(<?php echo $value->entity_id; ?>)">
						<?php  $rest_image = (file_exists(FCPATH.'uploads/'.$value->image) && $value->image!='') ? image_url.$value->image : default_img;  ?>
						<img src="<?php echo $rest_image; ?>" alt="Chinese">
						<h5><?php echo $value->name ?></h5>
					</div>					
				<?php } ?>				
		</div>
	</div>
</section>
<?php } ?>
<?php if (!empty($coupons) && !empty($restaurants)) { ?>
	<section class="best-offers">
		<div class="container">
			<div class="heading-title">
				<h2><?php echo $this->lang->line('latest_coupons'); ?></h2>
					<div class="slider-arrow">
						<div id="customNav2" class="arrow"></div>
					</div>
			</div>
			<div class="best-offers-slider owl-carousel">
				<?php
				 foreach ($coupons as $key => $value) { ?>
					<div class="best-offers-box">
						<!-- <img src="<?php //echo ($value->image)?base_url().'uploads/'.$value->image:default_img;?>" alt="Coupon" > -->
						<?php  $rest_image = (file_exists(FCPATH.'uploads/'.$value->image) && $value->image!='') ? image_url.$value->image : default_img;  ?>
						<a href="<?php echo base_url().'restaurant?coupon='.str_replace(array('+', '/', '='), array('-', '_', '~'), $this->encryption->encrypt($value->entity_id)); ?>">
							<img src="<?php echo $rest_image ?>" alt="coupon">
						</a>
					</div>
				<?php } ?>
			</div>
		</div>
	</section>
<?php } ?>
<?php if (!empty($restaurants)) { ?>
<div id="popular-restaurants">
	<section class="popular-restaurants">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="heading-title">
						<h2><?php echo $this->lang->line('nearby_restaurants') ?></h2>
						<?php if (!empty($restaurants)) {
						    if(count($restaurants) > 9){ ?>
						        <a href="<?php echo base_url() . 'restaurant'; ?>"><div class="view-all btn"> <?php echo $this->lang->line('view_all'); ?></div> </a>
						    <?php }
						}?>
					</div>
				</div>
			</div>
			<div class="row rest-box-row">
				<?php if (!empty($restaurants)) {					
				foreach ($restaurants as $key => $value) { 
					if ($key <= 8) { ?>
						<div class="col-sm-12 col-md-6 col-lg-4">
							<div class="popular-rest-box">
								<a href="<?php echo base_url().'restaurant/restaurant-detail/'.$value['restaurant_slug'];?>">
									<div class="popular-rest-img">
										<?php  $rest_image = (file_exists(FCPATH.'uploads/'.$value['image']) && $value['image']!='') ? image_url.$value['image'] : default_img; ?>
										<img src="<?php echo $rest_image; ?>" alt="<?php echo $value['name']; ?>">
										<?php if ($show_restaurant_reviews) { ?>
										<?php echo ($value['ratings'] > 0)?'':'<strong class="newres">'. $this->lang->line("new") .'</strong>'; ?> 
										<?php } ?>
										<div class="openclose-btn">
											<?php $closed = ($value['timings']['closing'] == "Closed") ? 'closed' : ''; ?>
												<div class="openclose <?php echo $closed; ?>"> <?php echo ($value['timings']['closing'] == "Closed")?$this->lang->line('closed'):$this->lang->line('open'); ?> </div>
												<!-- <?php //echo $value['timings']['closing']; ?> -->
											</div>
									</div>
									<div class="popular-rest-content">
										<h3><?php echo $value['name']; ?></h3>
										<div class="popular-rest-text">
											<p class="address-icon"><?php echo $value['address']; ?> </p>
										</div>
									</div>
								</a>
							</div>
						</div>
					<?php } 
				}
				} else { ?>					
					<div class="empty_block">
						<figure>
							<img src="<?php echo no_res_found; ?>">
						</figure>
						<p class="no-found"><?php echo $this->lang->line('no_such_res_found') ?></p>
					</div>
				<?php } ?>
			</div>
		</div>
	</section>
</div>
<?php }else{ ?>
	<div class="empty_block">
		<figure>
			<img src="<?php echo no_res_found; ?>">
		</figure>
		<p class="no-found"><?php echo $this->lang->line('no_such_res_found') ?></p>
	</div>
<?php } ?>
<section class="restaurant-app">
	<div class="container">	
		<div class="restaurant-app-content">
			<div class="row">
				<div class="col-md-6 col-sm-12">
					<div class="restaurant-app-img wow pulse">
						<picture>
							<source type="image/webp" srcset="<?php echo base_url();?>assets/front/images/restaurant-app.webp" />
							<source type="image/jpg" srcset="<?php echo base_url();?>assets/front/images/restaurant-app.png" />
							<img src="<?php echo base_url();?>assets/front/images/restaurant-app.png" alt="Restaurant app">
						</picture>
					</div>
				</div>
				<div class="col-md-6 col-sm-12">
					<div class="restaurant-app-text">
						<div class="heading-title-02">
							<h4><?php echo $this->lang->line('welcome_to') ?> <br><span><?php echo $this->lang->line('site_title'); ?> <?php echo $this->lang->line('res_app') ?></span></h4>
						</div>	
						<p><?php echo $this->lang->line('home_text1') ?></p>
						<?php 
						//get System Option Data
						$this->db->select('OptionValue');
						$playstore_url = $this->db->get_where('system_option',array('OptionSlug'=>'playstore_url'))->first_row();
						$this->db->select('OptionValue');
						$app_store_url = $this->db->get_where('system_option',array('OptionSlug'=>'app_store_url'))->first_row();
						?>
						<div class="app-download">
							<a href="<?php echo ($playstore_url->OptionValue)?$playstore_url->OptionValue:'#'; ?>"><img src="<?php echo base_url();?>assets/front/images/google-play.png" alt="Google play"></a>
							<a href="<?php echo ($app_store_url->OptionValue)?$app_store_url->OptionValue:'#'; ?>"><img src="<?php echo base_url();?>assets/front/images/app-store.png" alt="App store"></a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<section class="driver-app">
	<div class="container">
		<div class="row">
			<div class="col-md-6 col-lg-4">
				<div class="driver-app-content">	
					<div class="heading-title-02">
						<h4><?php echo $this->lang->line('download') ?> <span><?php echo $this->lang->line('driver_app') ?></span></h4>
					</div>							
					<p><?php echo $this->lang->line('site_title'); ?> <?php echo $this->lang->line('home_text2') ?></p>
					<?php 
						//get System Option Data
						$this->db->select('OptionValue');
						$driver_playstore_url = $this->db->get_where('system_option',array('OptionSlug'=>'driver_playstore_url'))->first_row();
						$this->db->select('OptionValue');
						$driver_app_store_url = $this->db->get_where('system_option',array('OptionSlug'=>'driver_app_store_url'))->first_row();
					?>
					<div class="app-download">
						<a href="<?php echo ($driver_playstore_url->OptionValue)?$driver_playstore_url->OptionValue:'#'; ?>"><img src="<?php echo base_url();?>assets/front/images/google-play.png" alt="Google play"></a>
						<a href="<?php echo ($driver_app_store_url->OptionValue)?$driver_app_store_url->OptionValue:'#'; ?>"><img src="<?php echo base_url();?>assets/front/images/app-store.png" alt="App store"></a>
					</div>
				</div>
			</div>
			<div class="col-md-6 col-lg-8">
				<div class="driver-app-img wow pulse">
					<picture>
						<source type="image/webp" srcset="<?php echo base_url();?>assets/front/images/driver-app.webp" />
						<source type="image/png" srcset="<?php echo base_url();?>assets/front/images/driver-app.png" />
						<img src="<?php echo base_url();?>assets/front/images/driver-app.png" alt="Restaurant app">
					</picture>
					<img src="">
				</div>
			</div>
		</div>
	</div>
</section>
<script type="text/javascript" src="<?php echo base_url();?>assets/admin/plugins/jquery-ui/jquery-ui.min.js"></script>
<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=<?php echo google_key; ?>&libraries=places"></script>
<script>
$(document).on('ready', function() { 
	initAutocomplete('address');
	// auto detect location if even searched once.
	if (SEARCHED_LAT == '' && SEARCHED_LONG == '' && SEARCHED_ADDRESS == '') {
		getLocation('home_page');
	}
	else
	{
		getSearchedLocation(SEARCHED_LAT,SEARCHED_LONG,SEARCHED_ADDRESS,'home_page');
	}
	$(window).keydown(function(event){
		if(event.keyCode == 13) {
		  event.preventDefault();
		  return false;
		}
	});		
	var rtl = (SELECTED_LANG == 'ar')?true:false;
	$('.quick-searches-slider').owlCarousel({
      loop: true,
      margin: 20,
      nav: true,
      rtl:rtl,
      autoplay: true,
      autoplayTimeout:3500,
      navSpeed:1300,
      touchDrag:true,
      slideBy:2,
      autoplaySpeed:1300,
      autoplayHoverPause: true,
      navContainer: '#customNav',
      responsive: {
        0: {
          items: 2,
          margin: 15
        },
        600: {
          items: 3,
          margin: 20
        },
        1000: {
          items: 5,
          margin: 20
        },
         1300: {
          items: 6,
          margin: 20
        },
        1550: {
          items: 7
        }
      }
    });
    $('.best-offers-slider').owlCarousel({
      loop: true,
      margin: 20,
      nav: true,
      autoplay: true,
      rtl:rtl,
      autoplayTimeout:3500,
      navSpeed:1300,
      autoplaySpeed:1300,
      autoplayHoverPause: true,
      navContainer: '#customNav2',
      responsive: {
        0: {
          items: 2,
          margin: 10
        },
        600: {
          items: 3,
          margin: 20
        },
       
        1550:{
           items: 4
        }
      }
    });
    $('.owl-prev').attr('title',"<?php echo $this->lang->line('backward') ?>");
    $('.owl-prev').attr('alt',"<?php echo $this->lang->line('backward') ?>");
    $('.owl-next').attr('title',"<?php echo $this->lang->line('forward') ?>");
    $('.owl-next').attr('alt',"<?php echo $this->lang->line('forward') ?>");
});

$('#address').keyup(function(){
	if(event.keyCode == 13){
		$("#fillInAddressBtn").click();
    }
});
</script>
<?php $this->load->view('footer'); ?>