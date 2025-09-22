<div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"><?php echo $this->lang->line('order_details')?></h4>
      </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-12">
                    <!-- BEGIN EXAMPLE TABLE PORTLET-->
                    <div class="portlet box red">
                        <div class="portlet-title">
                            <div class="caption"><?php echo $this->lang->line('order_details')?></div>
                            <div class="actions"></div>
                        </div>
                        <div class="portlet-body">
                            <div class="table-container">
                                <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr role="row" class="heading">
                                            <th><?php echo $this->lang->line('s_no')?></th>
                                            <th><?php echo $this->lang->line('item_name')?></th>
                                            <th><?php echo $this->lang->line('quantity')?></th>
                                            <th><?php echo $this->lang->line('total_rate')?></th>
                                        </tr>
                                    </thead>                                        
                                    <tbody>
                                        <?php if(!empty($item_detail)){
                                        foreach ($item_detail as $key => $value) { ?>
                                            <tr role="row" class="heading">
                                                <td align="center" ><?php echo $key+1; ?></td>
                                                <td><?php echo $value['item_name']; ?>
                                                    <ul class="ul-disc">
                                                    <?php if (!empty($value['addons_category_list'])) {
                                                        foreach ($value['addons_category_list'] as $key => $cat_value) { ?>
                                                            <li><h6><?php echo $cat_value['addons_category']; ?></h6></li>
                                                            <ul class="ul-cir">
                                                            <?php if (!empty($cat_value['addons_list'])) {
                                                                foreach ($cat_value['addons_list'] as $key => $add_value) { ?>
                                                                    <li><?php echo $add_value['add_ons_name']; ?>  <?php echo currency_symboldisplay(number_format((float)$add_value['add_ons_price'],2,'.',''),$order_details[0]['currency_symbol']); ?></li>
                                                                <?php }
                                                            } ?>
                                                            </ul>
                                                        <?php }
                                                    } ?>
                                                    </ul>
                                                </td>
                                                <td align="center" ><?php echo $value['qty_no']; ?></td>
                                                <td align="center" ><?php echo currency_symboldisplay(number_format((float)$value['itemTotal'],2,'.',''),$currency->currency_symbol); ?></td>
                                            </tr>
                                        <?php } } 
                                        else { ?>
                                            <td colspan="4"><?php echo $this->lang->line('not_found')?></td>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="table-container table-scrollable">
                                <table class="table table-striped table-bordered table-hover">
                                    <?php if(!empty($odetails)) { ?>
                                    <tr>
                                        <th><?php echo $this->lang->line('order')?>#</th>
                                        <td><?php echo $entity_id; ?></td>
                                    </tr>
                                    <tr>
                                        <th><?php echo $this->lang->line('sub_total')?></th>
                                        <td><?php echo currency_symboldisplay(number_format((float)$odetails[0]->subtotal,2,'.',''),$currency->currency_symbol); ?></td>
                                    </tr>
                                    <!-- service tax changes start -->
                                    <?php if($odetails[0]->tax_rate != 0) { ?>
                                        <tr>
                                            <th><?php echo $this->lang->line('service_tax')?> <?php echo ($odetails[0]->tax_type == 'Percentage')?'('.$odetails[0]->tax_rate.'%)':''; ?></th>
                                            <?php $tax_amountdis = 0;
                                            if($odetails[0]->tax_type == 'Percentage'){
                                                $tax_amountdis = ($odetails[0]->subtotal * $odetails[0]->tax_rate) / 100;
                                               
                                            }else{
                                                $tax_amountdis = $odetails[0]->tax_rate; 
                                                
                                            }
                                            //$tax_amountdis = number_format($tax_amountdis, 2, '.', '');
                                            $tax_amountdis = round($tax_amountdis,2);
                                            ?>
                                            <td>+<?php echo currency_symboldisplay(number_format((float)$tax_amountdis,2,'.',''),$currency->currency_symbol); ?></td>
                                        </tr>
                                    <?php } ?>
                                    <!-- service tax changes end -->
                                    <!-- service fee changes start -->
                                    <?php 
                                        if($odetails[0]->service_fee != 0) { 
                                            if($odetails[0]->service_fee_type == 'Percentage'){
                                                $service_amount = ($odetails[0]->subtotal * $odetails[0]->service_fee) / 100; 
                                            } else {
                                                $service_amount = $odetails[0]->service_fee; 
                                            }
                                            $service_amount = round($service_amount,2);
                                    ?>
                                    <tr>
                                        <th>
                                            <?php echo $this->lang->line('service_fee');?>&nbsp;
                                            <?php echo ($odetails[0]->service_fee_type == 'Percentage') ? '('.$odetails[0]->service_fee.'%)' : '';?>
                                        </th>
                                        <td>+<?php echo currency_symboldisplay(number_format((float)$service_amount,2,'.',''),$currency->currency_symbol); ?></td>
                                    </tr>
                                    <?php } ?>
                                    <!-- service fee changes end -->
                                    <?php if($odetails[0]->delivery_charge && $odetails[0]->order_delivery!='DineIn') { ?>
                                        <tr> <!--for delivery charge-->
                                            <th><?php echo $this->lang->line('delivery_charge')?></th>
                                            <td>+<?php echo currency_symboldisplay(number_format((float)$odetails[0]->delivery_charge,2,'.',''),$currency->currency_symbol); ?></td>
                                        </tr>
                                    <?php } ?>
                                    <?php if($odetails[0]->coupon_amount && $odetails[0]->coupon_amount>0) { ?>
                                    <tr>
                                        <th><?php echo $this->lang->line('coupon_discount').' '.'('.$odetails[0]->coupon_name.')'?></th>
                                        <td>-<?php echo currency_symboldisplay(number_format((float)$odetails[0]->coupon_discount,2,'.',''),$currency->currency_symbol); ?>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                    <tr>
                                        <th><?php echo $this->lang->line('total_rate')?></th>
                                        <td><?php echo currency_symboldisplay(number_format((float)$odetails[0]->total_rate,2,'.',''),$currency->currency_symbol); ?></td>
                                    </tr>
                                    <?php if(!is_null($odetails[0]->transaction_id) && !empty($odetails[0]->transaction_id)) { ?>
                                        <tr>
                                            <th><?php echo $this->lang->line('transaction_number')?></th>
                                            <td><?php echo $odetails[0]->transaction_id; ?></td>
                                        </tr>
                                    <?php } ?>
                                    <?php if(!is_null($odetails[0]->extra_comment) && !empty($odetails[0]->extra_comment)) { ?>
                                        <tr>
                                            <th><?php echo $this->lang->line('view_comment')?></th>
                                            <td><?php echo $odetails[0]->extra_comment; ?></td>
                                        </tr>
                                    <?php } ?>
                                    <?php if(!is_null($odetails[0]->delivery_instructions) && !empty($odetails[0]->delivery_instructions)) { ?>
                                        <tr>
                                            <th><?php echo $this->lang->line('delivery_instructions')?></th>
                                            <td><?php echo $odetails[0]->delivery_instructions; ?></td>
                                        </tr>
                                    <?php } ?>
                                    <?php } else { ?>
                                        <tr><?php echo $this->lang->line('not_found')?></tr>
                                    <?php } ?>
                                </table>
                            </div>
                            <?php if(($odetails[0]->order_status == 'cancel' && $odetails[0]->cancel_reason != '') || ($odetails[0]->order_status == 'rejected' && $odetails[0]->reject_reason != '')) { 
                                $reason = ($odetails[0]->order_status == 'rejected') ? $odetails[0]->reject_reason : $odetails[0]->cancel_reason;
                            ?>
                            <div class="table-container table-scrollable">
                                <table class="table table-striped table-bordered table-hover">
                                    <tr>
                                        <th><?php echo $this->lang->line('status')?></th>
                                        <td><?php echo $this->lang->line($odetails[0]->order_status).' - '.$reason; ?></td>
                                    </tr>
                                </table>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                    <!-- END EXAMPLE TABLE PORTLET-->
                </div>
            </div>
        </div>
    </div>
</div>