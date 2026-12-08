<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">

<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
<meta name="format-detection" content="telephone=no" />
<link rel="icon" type="image/png" href="<?php bloginfo('template_directory'); ?>/assets/img/iagifted-favicon.pg">
<?php wp_head(); ?>

    <script type="text/javascript">
    jQuery(document).ready(function($) {
        $('.flexslider').flexslider({
            animation: "slide",
            slideshowSpeed: 10000,
            controlNav: true,
            animationSpeed: 3000,
            directionNav: false
        });

    });
    </script>
</head>

<body>

<div id="main_wrapper">
  
    <div class="header">
        <div class="hdr">
            <div class="menu_icon">
                <div class="b_icon"> 
                    <span class="bbart"></span> 
                    <span class="bbarm"></span> 
                    <span class="bbarb"></span> 
                </div>
            </div>
            <div class="brandname">
                <a href="<?php echo site_url('/'); ?>">
                    <img alt="Gifted" src="<?php bloginfo('template_directory'); ?>/assets/img/iagifted_brand.png"/>
                </a>
            </div>
            <div class="menu">
                <ul class="dropdown -js_anime">
                    <li <?php if(is_front_page()){ echo 'class="active"';} ?>><a href="<?php echo site_url('/'); ?>">Home</a></li>
                    <li <?php if(is_page('About')){ echo 'class="active"';} ?>><a href="<?php echo site_url('/about'); ?>">About Us</a></li>
                    <li <?php if(is_page('Services')){ echo 'class="active"';} ?>><a href="<?php echo site_url('/services'); ?>">What We Do</a></li>
                    <li <?php if(is_page('paeo')){ echo 'class="active"';} ?>><a href="<?php echo site_url('/paeo'); ?>">PAEO</a></li>
                    <li <?php if(is_page('News')){ echo 'class="active"';} ?>><a href="<?php echo site_url('/news'); ?>">News & Events</a></li>
                    <li <?php if(is_page('Gallery')){ echo 'class="active"';} ?>><a href="<?php echo site_url('/gallery'); ?>">Gallery</a></li>
                    <li <?php if(is_page('Contact')){ echo 'class="active"';} ?>><a href="<?php echo site_url('/contact'); ?>">Contact</a></li>
                    <li <?php if(is_page('Register')){ echo 'class="active"';} ?>><a href="<?php echo site_url('/register'); ?>">Exam Registrations</a></li>
                </ul>
            </div>
    
        </div>
    </div>


  

        


