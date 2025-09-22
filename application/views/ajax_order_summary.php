<?php if (!empty($cart_details['cart_items'])) { ?>
	<div class="order-summary">
		<div class="order-summary-title">
			<h3><i class="iicon-icon-02"></i><?php echo $this->lang->line('order_summary') ?></h3>
		</div>
		<div class="order_from_res">
			<h5><?php echo $this->lang->line('order').' '.$this->lang->line('from') ?> : <?php echo $restaurant_name; ?></h5>
		</div>
		<div class="order-summary-content">
			<table>
				<tbody>
					<tr>
						<td><?php echo $this->lang->line('no_of_items') ?></td>
						<td><strong><?php echo count($cart_details['cart_items']); ?></strong></td>
					</tr>
					<tr>
						<td><?php echo $this->lang->line('sub_total') ?></td>
						<td><strong><?php echo currency_symboldisplay(number_format($cart_details['cart_total_price'],2),$currency_symbol->currency_symbol); ?></strong></td>
					</tr>
					<!--service tax changes start-->
					<?php $tax_amount = 0;
                        if($sales_tax->amount_type == 'Percentage')
                        {
                            $tax_amount = ($cart_details['cart_total_price'] * $sales_tax->amount) / 100;  
                        }else{
                            $tax_amount = $sales_tax->amount; 
                        }
                        //$tax_amount = number_format($tax_amount, 2, '.', '');
                       	$tax_amount = round($tax_amount,2);
                        $type = ($sales_tax->amount_type == 'Percentage')?'%':'';
                		$percent_text = ($sales_tax->amount_type == 'Percentage')?' ('.$sales_tax->amount.$type.')':'';
					?>
					<tr>
						<td><?php echo $this->lang->line('service_tax').$percent_text; ?></td>
						<td><strong>+<?php echo $currency_symbol->currency_symbol; ?><?php echo ($tax_amount) ? number_format($tax_amount,2) : 0.00; ?> </strong></td>
					</tr>
					<!--service tax changes end-->
					<!--service fee changes start-->
					<?php if($sales_tax->is_service_fee_enable == '1'){
							$service_fee_amount = 0;
                            if($sales_tax->service_fee_type == 'Percentage')
                            {
                            	$service_fee_amount = ($cart_details['cart_total_price'] * $sales_tax->service_fee) / 100;
                            }else{
                                $service_fee_amount = $sales_tax->service_fee; 
                            }
                            $service_fee_amount = round($service_fee_amount,2);
                        	$fee_type = ($sales_tax->service_fee_type == 'Percentage')?'%':'';
							$fee_percent_text = ($sales_tax->service_fee_type == 'Percentage')?' ('.$sales_tax->service_fee.$fee_type.')':''; ?>
					<tr>
						<td><?php echo $this->lang->line('service_fee').$fee_percent_text;?></td>
						<td><strong>+<?php echo $currency_symbol->currency_symbol; ?><?php echo ($service_fee_amount) ? number_format($service_fee_amount,2) : 0.00; ?></strong></td>
					</tr>
					<?php } ?>
					<!--service fee changes end-->
					<?php if ($order_mode != 'pickup' && $this->session->userdata('deliveryCharge') > 0) { ?>
						<tr>
							<td><?php echo $this->lang->line('delivery_charges') ?></td>
							<?php $delivery_charges = ($this->session->userdata('deliveryCharge')) ? $this->session->userdata('deliveryCharge') : 0.00; ?>
							<td><span id="delivery_charges"><strong><?php echo ($delivery_charges > 0)?'+':''; ?> <?php echo currency_symboldisplay(number_format($delivery_charges,2),$currency_symbol->currency_symbol); ?></strong></span></td>
						</tr>
					<?php } ?>
					<?php if ($this->session->userdata('coupon_applied') == "yes" && !isset($reset_coupon_discount_on_item_change)) {  ?>
						<!-- <tr>
							<td><?php //echo $this->lang->line('coupon_applied') ?></td>
							<td><strong><?php //echo $this->session->userdata('coupon_name'); ?></strong></td>
						</tr> -->
						<tr>
							<td><a href="javascript:void(0);" title="<?=$this->lang->line('remove_coupon');?>" alt="<?=$this->lang->line('remove_coupon');?>"><i class="fa fa-trash" style="font-family:FontAwesome !important;" onclick="removeCouponOptions()"></i></a>&nbsp;<?php echo $this->lang->line('coupon_discount').' ('.$this->session->userdata('coupon_name').')' ?></td>
							<?php $coupon_discount = ($this->session->userdata('coupon_discount'))?$this->session->userdata('coupon_discount'):0; ?>
							<td><strong><?php echo ($coupon_discount > 0)?'-':''; ?> <?php echo currency_symboldisplay(number_format(round($coupon_discount,2),2),$currency_symbol->currency_symbol); ?></strong></td>
						</tr>
					<?php } else {
						$coupon_discount = 0;
					} ?>
					<?php $temp_total = $cart_details['cart_total_price'] - $coupon_discount; ?>
				</tbody>
				<tfoot>
					<tr>
						<td><?php echo $this->lang->line('to_pay') ?></td>
						<?php $to_pay = ($temp_total + $delivery_charges + $tax_amount + $service_fee_amount ) ;  //added sales tax
						$to_pay = ($to_pay > 0)?$to_pay:0;
						$this->session->set_userdata(array('total_price' => round($to_pay,2))); ?>
						<td><strong><?php echo currency_symboldisplay(number_format($to_pay,2),$currency_symbol->currency_symbol); ?></strong></td>
					</tr>
				</tfoot>
			</table>
		</div>
	</div>
<?php } ?>