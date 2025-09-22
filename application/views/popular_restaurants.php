<?php
$this->db->select('OptionValue');
$enable_review = $this->db->get_where('system_option',array('OptionSlug'=>'enable_review'))->first_row();
$show_restaurant_reviews = ($enable_review->OptionValue=='1')?1:0;
?>
<section class="popular-restaurants">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="heading-title">
					<h2><?php echo $this->lang->line('nearby_restaurants') ?></h2>
					<?php if (!empty($nearbyRestaurants)) {
					    if(count($nearbyRestaurants) > 9){ ?>
					        <a href="<?php echo base_url() . 'restaurant'; ?>"><div class="view-all btn"> <?php echo $this->lang->line('view_all'); ?></div> </a>
					    <?php }
					}?>
				</div>
			</div>
		</div>
		<div class="row rest-box-row">
			<?php if (!empty($nearbyRestaurants)) {
				foreach ($nearbyRestaurants as $key => $value) { 
					if ($key <= 8) { ?>
						<div class="col-sm-12 col-md-6 col-lg-4">
							<div class="popular-rest-box">
								<a href="<?php echo base_url().'restaurant/restaurant-detail/'.$value['restaurant_slug'];?>">
									<div class="popular-rest-img">
										<?php  $rest_image = (file_exists(FCPATH.'uploads/'.$value['image']) && $value['image']!='') ? image_url.$value['image'] : default_img; ?>
										<img src="<?php echo $rest_image ;?>" alt="<?php echo $value['name']; ?>">
										<?php if ($show_restaurant_reviews) { ?>
										<?php echo ($value['ratings'] > 0)?'<strong>'.$value['ratings'].'</strong>':'<strong class="newres">'. $this->lang->line("new") .'</strong>'; ?>
										<?php } ?>
										<div class="openclose-btn">
											<div class="openclose <?php echo ($value['timings']['closing'] == "Closed")?"closed":""; ?>"> <?php echo ($value['timings']['closing'] == "Closed")?$this->lang->line('closed'):$this->lang->line('open'); ?> </div>
											<!-- <?php //echo $value['timings']['closing']; ?> -->
										</div>
										<?php if(!empty($value['distance'])) { ?>
											<div class="display_distance">
												<strong><?php echo round($value['distance'],2); ?> Miles</strong>
											</div>
										<?php } ?>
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
				<?php } }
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