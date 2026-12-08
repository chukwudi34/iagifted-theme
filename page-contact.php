<?php get_header(); ?>

  <div class="pg_banner -js_anime">
    <div class="banner_photo" style="background-image: url('<?php echo get_the_post_thumbnail_url(); ?>'); background-position: center"></div>
    <div class="pg_title">Contact Us</div>
  </div>

  <div class="breadcrumb">
    <ul>
      <li><a href="<?php echo site_url('/'); ?>">Home</a></li>
      <li class="active">Contact</li>
    </ul>
  </div>


  <div class="section">
    <div class="inner_wrap c_hld -js_anime">
    
      <div class="c_wrap">
        <div class="pre_cap"><?php echo get_field('preamble_caption'); ?></div>
        <p class="def_text"><?php echo get_field('preamble_details'); ?></p>
      </div>
      
      <div class="c_row clearfix">
        <div class="c-col">
          <div class="hdr">Head Office</div>
          <div class="c_text"><?php echo get_field('head_office'); ?></div>
        </div>
        
        <div class="c-col">
          <div class="hdr">Branch Office</div>
          <div class="c_text"><?php echo get_field('branch_office'); ?></div>
        </div>
        
    
        <div class="c-col">
          <div class="hdr">Phone</div>
          <div class="c_text"><?php echo get_field('phone'); ?></div>
        </div>

        <div class="c-col">
          <div class="hdr">Email</div>
          <div class="c_text"><?php echo get_field('email'); ?></div>
        </div>
        
        
      </div>
      
    </div>
  </div>
      
  
<?php get_footer(); ?>