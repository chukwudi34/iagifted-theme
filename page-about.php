<?php get_header(); ?>

  <div class="pg_banner -js_anime">
    <div class="banner_photo" style="background-image: url('<?php echo get_the_post_thumbnail_url(); ?>')"></div>
    <div class="pg_title">About Us</div>
  </div>

  <div class="breadcrumb">
    <ul>
      <li><a href="<?php echo site_url('/'); ?>">Home</a></li>
      <li class="active">About Us</li>
    </ul>
  </div>


  <div class="section">
    <div class="inner_wrap">
      <div class="abt_pre -js_anime clearfix">
        <div class="pre_cap"><?php echo get_field('preamble_caption'); ?></div>
        <div class="pre_det def_text"><?php echo get_field('preamble_details'); ?></div>
      </div>
    </div>
  </div>

  <div class="abt_photo -js_anime">
    <img src="<?php echo get_field('mid_photo'); ?>" />
    <div class="underlay" style="background-color: #f6f4f2"></div>
  </div>

  <div class="section sec_aim" style="background-color: #f6f4f2">
    <div class="inner_wrap -js_anime">
      <div class="abt_text def_text"><?php echo get_field('about_details'); ?></div>
      <div class="aim_wrap">
        <div class="aim_photo">
          <div class="aim_photo_hld" style="background-image: url('<?php echo get_field('first_aim_photo'); ?>')"></div>
          <div class="aim_photo_hld" style="background-image: url('<?php echo get_field('second_aim_photo'); ?>'); background-position: center"></div>
        </div>
        <div class="aim_det">
          <div class="sec_sub_hd">Our Aim</div>
          <div class="def_text"><?php echo get_field('aim'); ?></p>
          </div>
        </div>
      </div>
    </div>
  </div>



  <div class="section" id="no-detail">
    <div class="inner_wrap -js_anime clearfix">
      <div class="sec_sub_hd">Our Team</div>
      
      <div class="row clearfix">

      
        <div class="col-4">
          <a href="<?php echo site_url('/adewale-solarin'); ?>">
            <div class="tile_photo" style="background-image: url('<?php bloginfo('template_directory'); ?>/media/prof.JPG')"></div>
            <div class="tile_wrap">
              <div class="tile_hdr">Prof. Adewale Roland Tunde Solarin</div>
              <div class="tile_desc">Principal Consultant</div>
            </div>
          </a>
        </div>
        
        <div class="col-4">
          <a href="<?php echo site_url('/about'); ?>/#no-detail">
            <div class="tile_photo" style="background-image: url('<?php bloginfo('template_directory'); ?>/media/team1.JPG')"></div>
            <div class="tile_wrap">
              <div class="tile_hdr">Mrs. V.T. Solarin</div>
              <div class="tile_desc">Chief Executive Officer</div>
            </div>
          </a>
        </div>
        
        <div class="col-4">
          <a href="<?php echo site_url('/about'); ?>/#no-detail">
            <div class="tile_photo" style="background-image: url('<?php bloginfo('template_directory'); ?>/media/team5.JPG')"></div>
            <div class="tile_wrap">
              <div class="tile_hdr">Fabowale Oyebola</div>
              <div class="tile_desc">Regional Coordinator</div>
            </div>
          </a>
        </div>
        
        <div class="col-4">
          <a href="<?php echo site_url('/about'); ?>/#no-detail">
            <div class="tile_photo" style="background-image: url('<?php bloginfo('template_directory'); ?>/media/team2.JPG')"></div>
            <div class="tile_wrap">
              <div class="tile_hdr">Jide Oyebande</div>
              <div class="tile_desc">Regional Coordinator</div>
            </div>
          </a>
        </div>
        
        <div class="col-4">
          <a href="<?php echo site_url('/about'); ?>/#no-detail">
            <div class="tile_photo" style="background-image: url('<?php bloginfo('template_directory'); ?>/media/team3.JPG')"></div>
            <div class="tile_wrap">
              <div class="tile_hdr">Joshua Uwagboi</div>
              <div class="tile_desc">Project Associate</div>
            </div>
          </a>
        </div>
        
        <div class="col-4">
          <a href="<?php echo site_url('/about'); ?>/#no-detail">
            <div class="tile_photo" style="background-image: url('<?php bloginfo('template_directory'); ?>/media/team4.JPG')"></div>
            <div class="tile_wrap">
              <div class="tile_hdr">Yinka Adelekan</div>
              <div class="tile_desc">Admin Services Manager</div>
            </div>
          </a>
        </div>
      
      </div>
      
    </div>
  </div>



<?php get_footer(); ?>