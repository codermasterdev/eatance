<!DOCTYPE html>
<!--[if IE 8]> <html lang="en" class="ie8 no-js"> <![endif]-->
<!--[if IE 9]> <html lang="en" class="ie9 no-js"> <![endif]-->
<!--[if !IE]><!-->
<html lang="en" class="no-js">
<!--<![endif]-->
<head>
<meta charset="utf-8"/>
<title><?php echo $this->lang->line('site_title');?></title>
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<meta content="" name="description"/>
<meta content="" name="author"/>
<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700&subset=all" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url();?>assets/admin/plugins/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css"/>
<?php if($lang->language_slug  == 'ar'){?>
    <link href="<?php echo base_url();?>assets/admin/plugins/bootstrap/css/bootstrap-rtl.min.css" rel="stylesheet" type="text/css"/>
    <link href="<?php echo base_url();?>assets/admin/css/components-rtl.css" rel="stylesheet" type="text/css"/>
    <link href="<?php echo base_url();?>assets/admin/layout/css/custom-rtl.css" rel="stylesheet" type="text/css"/>
<?php }else{ ?>
    <link href="<?php echo base_url();?>assets/admin/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
    <link href="<?php echo base_url();?>assets/admin/css/components.css" rel="stylesheet" type="text/css"/>
    <link href="<?php echo base_url();?>assets/admin/layout/css/custom.css" rel="stylesheet" type="text/css"/>
<?php } ?>
<!-- <link href="<?php echo base_url();?>assets/admin/css/login.css" rel="stylesheet" type="text/css"/> -->
<link href="<?php echo base_url();?>assets/admin/css/loginnew.css" rel="stylesheet" type="text/css"/>
<link rel="shortcut icon"  sizes="40x40" href="<?php echo base_url();?>assets/admin/img/favicon.png"/>
<style>
    input::-ms-reveal,
    input::-ms-clear {
        display: none;
    }
</style>
</head>
<body class="login">
    <div class="login-wrapper"> 
        <div class="container-fluid">
            <!-- BEGIN LOGIN FORM -->
            <div class="login-img">
                <img src="<?php echo base_url();?>assets/admin/img/login.png">
            </div>
            <div class="login-parts">
                <div class="login-content">
                    <div class="logo">
                        <a href="https://eatanceapp.com/" target="_blank"><img src="<?php echo base_url();?>assets/admin/img/logo-white.svg" alt=""/></a>
                    </div>
                    <div class="note-box">
                        <h4>Note:</h4>
                        <p>This is a Demo Portal, and not the actual product that gets delivered to you. Deliverables will vary based on your server setup & package purchased by you.</p><p>&nbsp;</p>
                        <p>Our Applications Credentials are available in Help & FAQ section. All Demo Credentials are updated regularly, and please get in touch with us if you want some more time or it’s not working for you.</p>
                    </div>
                    <div class="login-menu">
                        <ul>
                            <li>
                                <a target="_blank" href="https://www.youtube.com/watch?v=xn43_LsnQ-M&list=PLgwi4CWDd4yDsD0UkuRnnUdp_HpovwLlz">
                                    <span class="img-log"><img src="<?php echo base_url();?>assets/admin/img/fi-rr-play-alt.svg" alt=""/></span>
                                    Demo & Training Videos
                                </a>
                            </li>
                            <li>
                                <a target="_blank" href="https://eatanceweb.evincedev.com">
                                    <span class="img-log"><img src="<?php echo base_url();?>assets/admin/img/fi-rr-globe.svg" alt=""/></span>
                                    Food Ordering Website
                                </a>
                            </li>
                            <li>
                                <a target="_blank" href="https://eatanceapp.com/information-and-faq/">
                                    <span class="img-log"><img src="<?php echo base_url();?>assets/admin/img/fi-rr-interrogation.svg" alt=""/></span>
                                    Get Help & FAQ
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="download-wrap">
                        <h2 class="app-heading">Download Our Mobile Apps</h2>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="wrapper-inner">
                                    <h3 class="app-title">Customer App</h3>
                                    <a class="download-img" href="https://play.google.com/store/apps/details?id=com.eatance" target="_blank"><img src="<?php echo base_url();?>assets/admin/img/play-store-badge.svg" alt=""/></a>
                                    <a class="download-img" href="https://itunes.apple.com/us/app/eatance/id1456080440?mt=8" target="_blank"><img src="<?php echo base_url();?>assets/admin/img/App-Store-Badge.svg" alt=""/></a>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="wrapper-inner">
                                    <h3 class="app-title">Driver App</h3>
                                    <a class="download-img" href="https://play.google.com/store/apps/details?id=com.eatancedelivery" target="_blank"><img src="<?php echo base_url();?>assets/admin/img/play-store-badge.svg" alt=""/></a>
                                    <a class="download-img" href="https://itunes.apple.com/us/app/eatance/id1480513875?mt=8" target="_blank"><img src="<?php echo base_url();?>assets/admin/img/App-Store-Badge.svg" alt=""/></a>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="wrapper-inner">
                                    <h3 class="app-title">Admin Mobile App</h3>
                                    <a class="download-img" href="https://play.google.com/store/apps/details?id=com.eatance.admin" target="_blank"><img src="<?php echo base_url();?>assets/admin/img/play-store-badge.svg" alt=""/></a>
                                    <a class="download-img" href="https://apps.apple.com/us/app/eatance/id1573720178" target="_blank"><img src="<?php echo base_url();?>assets/admin/img/App-Store-Badge.svg" alt=""/></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="login-form-main">
                    <div class="login-inner">                        
                        <?php if($_SESSION['PasswordChange'])
                        { ?>
                            <div class="alert alert-success">
                                 <?php echo $_SESSION['PasswordChange'];
                                 unset($_SESSION['PasswordChange']);
                                 ?>
                            </div>
                        <?php } ?>
                        <?php if($_SESSION['verified'])
                        { ?>
                            <div class="alert alert-success">
                                 <?php echo $_SESSION['verified'];
                                 unset($_SESSION['verified']);
                                 ?>
                            </div>
                        <?php } ?>
                        
                        <?php if($_SESSION['loginError']){?>
                        <div class="alert alert-danger">
                             <?php echo $_SESSION['verified'];
                                 unset($_SESSION['verified']);
                                 ?>
                        </div>
                        <?php } else if(isset($loginError) && $loginError !=""){?>
                        <div class="alert alert-danger">
                             <?php echo $loginError;?>
                        </div>
                        <?php } ?>                        
                        <?php if($_SESSION['ErrorPreventMultiLogin'])
                        { ?>
                            <div class="alert alert-danger">
                                 <?php echo $_SESSION['ErrorPreventMultiLogin'];
                                 unset($_SESSION['ErrorPreventMultiLogin']);
                                 ?>
                            </div>
                        <?php } ?>
                        <?php // get Cookies
                        parse_str(get_cookie('adminAuth'), $adminCook); 
                        ?>
                        <form id="login_form" class="login-form" action="<?php echo base_url().ADMIN_URL; ?>/home/do_login" method="post">
                            <h4 class="mega-title">Welcome back</h4>
                            <h3 class="form-title"><?php echo $this->lang->line('login_acc'); ?></h3>
                            <div class="form-group">
                                <!--ie8, ie9 does not support html5 placeholder, so we just show field title for that-->
                                <label>Email*</label>
                                <input class="form-control" type="text" autocomplete="off" placeholder="Enter you email address" name="username" id="username" value="<?php echo isset($adminCook['usr'])?$adminCook['usr']:'';?>"/>
                            </div>
                            <div class="form-group">
                                <label>Password*</label>
                                <div class="password-icon">
                                    <input class="form-control" type="password" autocomplete="off" placeholder="Enter you password" name="password" id="password" value="<?php echo isset($adminCook['hash'])?$adminCook['hash']:'';?>" />
                                    <i id="togglePassword"><img src="<?php echo base_url();?>assets/admin/img/password-eye.svg" alt=""/><img src="<?php echo base_url();?>assets/admin/img/password-eye-close.svg" alt=""/></i>
                                </div>
                            </div>
                            <div class="check-box">
                                <input type="checkbox" name="rememberMe" id="rememberMe" value="1" <?php echo ($adminCook)?"checked":""?>/> <?php echo $this->lang->line('remember'); ?>
                                <span></span>
                            </div>
                            <div class="form-group login-btn">
                                <input type="submit" class="btn danger-btn" name="submit" value="Login">
                            </div>
                            <!-- <div class="forget-password">
                                <p><strong><?php echo $this->lang->line('forgot_pass'); ?></strong>
                                     <?php echo $this->lang->line('first_click'); ?> <a href="<?php echo base_url().ADMIN_URL;?>/home/forgotpassword" id="forget-password">
                                    <strong class="forget-link"><?php echo $this->lang->line('here'); ?> </a></strong>
                                    <?php echo $this->lang->line('reset_here'); ?>
                                </p>
                            </div> -->
                        </form>
                <!-- BEGIN COPYRIGHT -->
                <div class="copyright text-center">
                     <?php echo $this->lang->line('copyright');?>&copy; <?php echo date('Y').' '.$this->lang->line('reserved');?>  <a href="https://eatanceapp.com/" target="_blank"><?php echo $this->lang->line('site_footer');?></a>
                </div>
            </div>
            <!-- END LOGIN FORM -->
        <!-- END LOGIN -->
        </div>
    </div>
<!--[if lt IE 9]>
    <script src="<?php echo base_url();?>assets/admin/plugins/respond.min.js"></script>
    <script src="<?php echo base_url();?>assets/admin/plugins/excanvas.min.js"></script> 
<![endif]-->
<script src="<?php echo base_url();?>assets/admin/plugins/jquery-1.11.0.min.js" type="text/javascript"></script>
<script src="<?php echo base_url();?>assets/admin/plugins/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
<script src="<?php echo base_url();?>assets/admin/plugins/jquery-validation/js/jquery.validate.min.js" type="text/javascript"></script>
<script src="<?php echo base_url();?>assets/admin/pages/scripts/admin-login-forgot-validation.js"></script>
<?php if($lang->language_slug  == 'ar'){?>
    <script type="text/javascript" src="<?php echo base_url()?>assets/admin/pages/scripts/localization/messages_ar.js"> </script>
<?php } ?>
<?php if($lang->language_slug=='fr'){  ?>
<script type="text/javascript" src="<?php echo base_url()?>assets/admin/pages/scripts/localization/messages_fr.js"> </script>
<?php } ?>
<script type="text/javascript">
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');
    togglePassword.addEventListener('click', function (e) {
    // toggle the type attribute
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);
    // toggle the eye / eye slash icon
    this.classList.toggle('close-eye');
});
</script>
</body>
</html>