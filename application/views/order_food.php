<?php defined('BASEPATH') OR exit('No direct script access allowed');?>
<?php $this->load->view('header'); ?>
<!-- <link rel="stylesheet" href="<?php //echo base_url();?>assets/admin/plugins/data-tables/DT_bootstrap.css" />
<script type="text/javascript" src="<?php //echo base_url();?>assets/admin/plugins/data-tables/jquery.dataTables.js"></script> -->
<style type="text/css">
	.filter_rating{
    font-size: 19px;
    font-weight: 500;
    color: #161212;
	}
	@media only screen and (max-width: 1440px){
	.filter_rating{
    font-size: 16px;
    font-weight: 500;
    color: #161212;
	}	
	}
</style>
<?php //$minimum_range = 0; $maximum_range = 50000; 

$this->db->select('OptionValue');
$enable_review = $this->db->get_where('system_option',array('OptionSlug'=>'enable_review'))->first_row();
$show_restaurant_reviews = ($enable_review->OptionValue=='1')?1:0;
?>
<section class="inner-banner order-food-banner">
	<div class="container">
		<div class="inner-pages-banner">
			<h1><?php echo $this->lang->line('food_on_fingertips') ?></h1>
			<form id="order_food_form" class="inner-pages-form">
				<div class="form-group delivery-address">	
					<input type="text" name="address" id="address" onFocus="geolocate('order_food')" placeholder="<?php echo $this->lang->line('enter_address'); ?>" value="">	
					<input type="hidden" name="latitude" id="latitude" value="">
					<input type="hidden" name="longitude" id="longitude" value="">	
				</div>
				<div class="form-group search-restaurant">
					<select id="order_mode" class="order_mode" name="order_mode">
						<option value=""><?php echo $this->lang->line('select_').' '.$this->lang->line('order_mode'); ?></option>
						<option value="PickUp"><?php echo $this->lang->line('pickup_word') ?></option>
						<option value="Delivery"><?php echo $this->lang->line('delivery_word') ?></option>
					</select>
					<input type="text" name="resdishes" id="resdishes" value="" placeholder="<?php echo $this->lang->line('search_res_dishes') ?>">
					<?php $err_msg = $this->lang->line('add_valid_location');
					$oktext = $this->lang->line('ok'); ?>
					<input type="button" name="Search" value="<?php echo $this->lang->line('search'); ?>" class="btn" id="fillInAddressBtn" onclick="fillInAddress('order_food','<?php echo $err_msg; ?>','<?php echo $oktext; ?>')">
				</div>
			</form>
		</div>
	</div>
</section>

<section class="inner-pages-section order-food-section">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="heading-title">
					<h2><?php echo $this->lang->line('select_fav_res') ?></h2>
				</div>
			</div>
			<div class="col-md-5 col-lg-3">
				<div class="food-filter">
					<div class="filter-title-main">
						<h5><?php echo $this->lang->line('filter') ?></h5>
					</div>
					<div class="filter-box-main">
						<?php if ($show_restaurant_reviews) { ?>
						<div class="filter-box">
							<div class="filter-checkbox">
								<div class="checkbox-box">
									<label>
										<input type="checkbox" class="restaurant_ratings" name="restaurant_ratings" id="restaurant_ratings" value="1" onchange="getFavouriteResturants()">
										<span><div  class="filter_rating"><?php echo $this->lang->line('sort_by_ratings') ?></div></span>
									</label>
								</div>
							</div>
						</div>
						<?php } ?>
						<?php if(!empty($food_type)){ ?>
						<div class="filter-box">
							<h6><?php echo $this->lang->line('by_food_type') ?></h6>
							<div class="filter-checkbox">
								<?php for($fdt=0;$fdt<count($food_type);$fdt++)	{ ?>
    							<div class="checkbox-box">
									<label>
										<input type="checkbox" class="food_typecls" name="food_type[]" id="food_veg_<?=$food_type[$fdt]->entity_id?>" value="<?=$food_type[$fdt]->entity_id?>" onchange="getFavouriteResturants()">
										<span><i class="iicon-icon-15 <?php if($food_type[$fdt]->is_veg == '1') {echo 'veg';} else { echo 'non-veg';} ?>"></i><?php echo ucfirst($food_type[$fdt]->name); ?></span>
									</label>
								</div>
								<?php } ?>        						
							</div>
						</div>
						<?php } ?>
						<div class="filter-box" id="distance_filter">
							<h6><?php echo $this->lang->line('by_distance') ?></h6>
							<div class="distance-slider">
								<div id="slider-range"></div>
							    <div class="distance-value value01"><span id="slider-range-value1"></span></div>
							    <div class="distance-value value02"><span id="slider-range-value2"></span></div>
							    <input type="hidden" id="distance_unit" value="<?php echo $this->lang->line("miles"); ?>">
							    <input type="hidden" name="minimum_range" id="minimum_range" class="form-control" value="<?php echo $minimum_range; ?>" />
							    <input type="hidden" name="maximum_range" id="maximum_range" class="form-control" value="<?php echo $maximum_range; ?>" />
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-7 col-lg-9">
				<div class="row restaurant-box-row" id="order_from_restaurants">
					<?php if (!empty($restaurants)) {
						foreach ($restaurants as $key => $value) { ?>
							<div class="col-lg-6">
								<div class="restaurant-box">
									<div class="popular-rest-box">
										<div class="popular-rest-img">
											<a href="<?php echo base_url().'restaurant/restaurant-detail/'.$value['restaurant_slug'];?>">
												<?php  $rest_image = (file_exists(FCPATH.'uploads/'.$value['image']) && $value['image']!='') ? image_url.$value['image'] : default_img;  ?>
												<img src="<?php echo $rest_image ;?>" alt="<?php echo $value['name']; ?>"></a>
											<div class="openclose <?php echo ($value['timings']['closing'] == "Closed")?"closed":""; ?>"> <?php echo ($value['timings']['closing'] == "Closed")?$this->lang->line('closed'):$this->lang->line('open'); ?> </div>
											 <!-- <?php //echo $value['timings']['closing']; ?> -->
											<?php if ($show_restaurant_reviews) { ?>
											<?php echo ($value['ratings'] > 0)?'<strong>'.$value['ratings'].'</strong>':'<strong class="newres">'. $this->lang->line("new") .'</strong>'; ?> 
											<?php } ?>
											<?php if(!empty($value['distance'])) { ?>
												<div class="display_distance">
													<strong><?php echo round($value['distance'],2).' '.$this->lang->line("miles"); ?></strong>
												</div>
											<?php } ?>
										</div>
										<div class="popular-rest-content">
											<h3><?php echo $value['name']; ?></h3>
											<div class="popular-rest-text">
												<p class="address-icon"><?php echo $value['address']; ?> </p>
												<div class="order-btn">
													<?php  if($value['timings']['closing'] != "Closed") {
													?>
														<a href="<?php echo base_url().'restaurant/restaurant-detail/'.$value['restaurant_slug'];?>" class="btn"><?php echo $this->lang->line('order') ?></a>
													<?php } ?>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						<?php } ?>
						<div class="col-sm-12 col-md-12 col-lg-12">
							<div class="pagination" id="#pagination"><?php echo $PaginationLinks; ?></div>
						</div>
					<?php } 
					else { ?>
						<div class="empty_block">
							<figure>
								<img src="<?php echo no_res_found; ?>">
							</figure>
							<p class="no-found"><?php echo $this->lang->line('no_such_res_found') ?></p>
						</div>
					<?php } ?>
				</div>
			</div>				
		</div>
	</div>
</section>

<script type="text/javascript" src='<?php echo base_url();?>assets/front/js/range-slider.js'></script>
<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=<?php echo google_key;?>&libraries=places"></script>
<script type="text/javascript">
$(document).on('ready', function() { 
	initAutocomplete('address');
  	$('#distance_filter').hide();
	// auto detect location if even searched once.
	if (SEARCHED_LAT == '' && SEARCHED_LONG == '' && SEARCHED_ADDRESS == '') {
		getLocation('order_food');
	}
	else
	{
		getSearchedLocation(SEARCHED_LAT,SEARCHED_LONG,SEARCHED_ADDRESS,'order_food');
	}
});

// pagination function
function getData(page=0, noRecordDisplay=''){
	var food_veg = ($('#food_veg').is(":checked"))?1:0;
	var food_non_veg = ($('#food_non_veg').is(":checked"))?1:0;
	var resdishes = $('#resdishes').val();
	var order_mode = $('#order_mode').val();
	var latitude = $('#latitude').val();
	var longitude = $('#longitude').val();
	var minimum_range = $('#minimum_range').val();
	var maximum_range = $('#maximum_range').val();
	var sort_by_ratings = ($('#restaurant_ratings').is(":checked"))?1:0;
	var page = page ? page : 0;
	var queries = {};
	$.each(document.location.search.substr(1).split('?'),function(c,q){
	var i = q.split('=');
	queries[i[0].toString()] = (i[0] != '') ? i[1].toString() : '';
	});
	var coupon_id = (typeof queries['coupon'] === 'undefined' ||  queries['coupon'] === '') ? '' : queries['coupon'];
    var food_type = [];
    $('.food_typecls:checked').each(function(i, e) {
    	food_type.push($(this).val());
  	});
	$.ajax({
		url: "<?php echo base_url().'restaurant/ajax_restaurants'; ?>/"+page,
		data : {'latitude':latitude,'longitude':longitude,'resdishes':resdishes,'page':page,'minimum_range':minimum_range,'maximum_range':maximum_range,'food_veg':food_veg,'food_non_veg':food_non_veg,'food_type': food_type.join(),'sort_by_ratings':sort_by_ratings,'order_mode':order_mode,'coupon_id':coupon_id},
		type: "POST",
		success: function(result){
			$('#order_from_restaurants').html(result);
			/*$('html, body').animate({
		        scrollTop: $("#order_from_restaurants").offset().top
		    }, 800);*/
		}
	});
}
//search restaurant and dishes
$('#resdishes').keyup(function(){
	if(event.keyCode == 13){
		$("#fillInAddressBtn").click();
    }
});
</script>
<?php $this->load->view('footer'); ?>
