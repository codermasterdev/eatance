<?php 
$this->db->select('OptionValue');
$enable_review = $this->db->get_where('system_option',array('OptionSlug'=>'enable_review'))->first_row();
$show_restaurant_reviews = ($enable_review->OptionValue=='1')?1:0;
if (!empty($restaurants)) {
	foreach ($restaurants as $key => $value) { ?>
		<div class="col-lg-6">
			<div class="restaurant-box">
				<div class="popular-rest-box">
					<div class="popular-rest-img">
						<a href="<?php echo base_url().'restaurant/restaurant-detail/'.$value['restaurant_slug'];?>"><?php  $rest_image = (file_exists(FCPATH.'uploads/'.$value['image']) && $value['image']!='')? image_url.$value['image'] : default_img;  ?>
							<img src="<?php echo $rest_image ;?>" alt="<?php echo $value['name']; ?>"></a>
						<div class="openclose <?php echo ($value['timings']['closing'] == "Closed")?"closed":""; ?>"> <?php echo ($value['timings']['closing'] == "Closed")?$this->lang->line('closed'):$this->lang->line('open'); ?></div>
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
								<?php  if($value['timings']['closing'] != "Closed") { ?>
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