
<?php $this->load->view('header'); ?>

<div class="container">
<h1 class="clb-title"><?php echo $this->lang->line('cookie_policy') ?></h1>
</div>

<section class="page-wrapper contact-us-wrapper">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <?php if (!empty($cookie_policy)) { ?>
                    <div class="row widgets"><?php echo $cookie_policy[0]->description; ?></div>
                <?php } ?>
            </div>
        </div>
    </div>
</section>
            
<script type="text/javascript" src="<?php echo base_url();?>assets/admin/plugins/jquery-validation/js/jquery.validate.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>assets/admin/plugins/jquery-validation/js/additional-methods.min.js"></script>
<script src="<?php echo base_url();?>assets/front/js/scripts/admin-management-front.js"></script>
<?php $this->load->view('footer'); ?>
