<style type="text/css">
	.ViewRecipe{
		padding: 5px;margin-left: 5px; font-size: 13px;opacity: 0.7;
	}
</style>
<div class="modal-dialog modal-dialog-centered">
	<div class="modal-content">
		<!-- Modal Header -->
<!-- 		<div class="modal-header">
			
		</div> -->
		<!-- Modal body -->
		<div class="modal-body">
			<div class="actual-content">
			<button type="button" class="close" data-dismiss="modal"><i class="iicon-icon-23"></i></button>
				
				<figure>
					
					<img src="<?php echo (file_exists(FCPATH.'uploads/'.$result[0]['items'][0]['image']) && $result[0]['items'][0]['image']!='') ? image_url.$result[0]['items'][0]['image'] : default_icon_img; ?>">
				</figure>
				<form>
					<!-- <h4 class="modal-title"><?php echo $this->lang->line('menu_details') ?></h4>
					<h5 id="product_title"><?php echo ($result[0])?$result[0]['items'][0]['name']:''; ?></h5> -->
					<h4 class="modal-title"><?php echo ($result[0])?$result[0]['items'][0]['name']:$this->lang->line('menu_details'); ?></h4>
					<h5 id="product_title"></h5>
					<p id="product_description"><?php echo $result[0]['items'][0]['menu_detail']; ?></p>
					<div style="font-weight:600;"><?php echo $this->lang->line('ingredients') ?></div><br><div><?php echo $result[0]['items'][0]['ingredients']; ?></div><br>
					<div class="popup-total1">
						<h5><?php echo $this->lang->line('total') ?></h5>
						<div class="total-price">
							<strong <?php if($result[0]['items'][0]['offer_price']>0){ ?>class="text-secondary" style="text-decoration: line-through;" <?php } ?> id="price"><?php echo $currency_symbol->currency_symbol; ?><?php echo $result[0]['items'][0]['price']; ?></strong>

							<?php if($result[0]['items'][0]['offer_price']>0){ ?>
							<strong class="total-price">
							<?php echo ($result[0]['items'][0]['check_add_ons'] != 1)?currency_symboldisplay($result[0]['items'][0]['offer_price'],$currency_symbol->currency_symbol):(($result[0]['items'][0]['offer_price'])?currency_symboldisplay($result[0]['items'][0]['offer_price'],$currency_symbol->currency_symbol):''); ?>
							</strong>
							<?php } ?>

						</div>
						<div class="detail-add-btn">
						<?php if($is_closed!='Closed' && $result[0]['items'][0]['restaurant_status']){ ?>
							<div class="add-btn">
								<button type="button" class="addtocart btn addtocart-<?php echo $result[0]['items'][0]['menu_id']; ?>" id="addtocart-<?php echo $result[0]['items'][0]['menu_id']; ?>" onclick="checkRestaurantinCart('<?php echo $result[0]['items'][0]['menu_id']; ?>','<?php echo $result[0]['items'][0]['restaurant_id']; ?>','',this.id,'','<?php echo $recipe_page ; ?>')" > <?php echo ($cart_rest==1)?$this->lang->line('added'):$this->lang->line('add') ?> </button>
							</div>
						<?php } ?>

						<?php if(!empty($recipe_name)){ ?>
						<a  class="btn ViewRecipe" href="<?php echo base_url().'recipe/recipe-detail/'.$recipe_name[0]->slug ?>" ><?php echo $this->lang->line('view_recipe'); ?></a>
							<?php } ?>
						</div>
					</div>
				</form>	
			</div>
		</div>
	</div>
</div>
