<?php get_header(); ?>

    <div class="banner clearfix">
      <div class="flexslider bnr">
        <ul class="slides">

          <?php
	            $args = array(
	            'post_type' => 'Banner'
	            );
	  
	            $banner = new WP_Query($args);
		  
		          while($banner->have_posts()) {
                  $banner->the_post();
              
          ?>
              <li style="background-image: url('<?php echo get_the_post_thumbnail_url(); ?>')">
                <div class="overlay">
                  <div class="flex-caption">
                    <div class="slide_header slideInLeft"><?php echo the_title(); ?></div>
                    <div class="slide_desc slideInLeft"><?php echo the_content(); ?></div>
                  </div>
                </div>
              </li>

          <?php
              } wp_reset_query();
		      ?>
        </ul>
      </div>
    </div>
    

    
    <div class="section">
      <div class="abt_hm -js_anime">
        <div class="abt_lft">
<!--           <div style="max-height: 620px; overflow: hidden; margin-bottom: 2vh">
            <div class="iframe-container" style="overflow: hidden; padding-top: 100%; position: relative;">
              <iframe src="https://mytutor.chat/daily-puzzle/?src=nigeria" allowfullscreen style="border: 0; height: 100%; left: 0; position: absolute; top: 0; width: 100%;"></iframe>
            </div>
          </div> -->
          <div class="sec_cap"><?php echo get_field('about_caption'); ?></div>
          <div class="sec_det"><?php echo get_field('about_details'); ?></div>
          <div class="cta"><a href="<?php echo site_url('/about'); ?>">More About Us</a></div>
        </div><div class="sec_photo" style="background-image: url('<?php echo get_the_post_thumbnail_url(); ?>')"></div>  
      </div>
    
      <div class="srv_hm -js_anime">
        <div class="sec_sub_hd">What We Do</div>
    
        <div class="srv_hm_wrap clearfix">

          <?php
            $args = array(
            'post_type' => 'Programs',
            'posts_per_page' => 3
            );
  
            $srv = new WP_Query($args);
    
            while($srv->have_posts()) {
                $srv->the_post();
              
          ?>
            <div class="srv_hm_hld">
              <a href="<?php echo the_permalink(); ?>">
                <div class="srv_hm_photo" style="background-image: url('<?php echo get_the_post_thumbnail_url(); ?>')"></div>
                <div class="srv_hm_title"><?php echo the_excerpt(); ?></div>
              </a>
            </div>
          
          <?php
              } wp_reset_query();
		      ?>

        </div><div class="srv_hm_text">
          <div class="srv_hm_pre"><?php echo get_field('services_caption'); ?></div>
          <div class="srv_hm_det"><?php echo get_field('services_details'); ?></div>
          <div class="cta"><a href="<?php echo site_url('/services'); ?>">Discover More</a></div>  
        </div>
      
      </div>
    </div>


    <div class="section clearfix" style="background-color: #f6f4f2">
      <div class="inner_wrap">
        <div class="f_pre -js_anime"><?php echo get_field('founder_quote'); ?></div>
        <div class="f_photo -js_anime" style="background-image: url('<?php bloginfo('template_directory'); ?>/media/prof.JPG')"></div>
        <div class="f_det -js_anime">
          <div class="f_text">Professor Adewale Roland Solarin</div>
          <div class="cta"><a href="<?php echo site_url('/adewale-solarin'); ?>">Meet the founder</a></div>
        </div>
      </div>
    </div>


    <div class="section news_hm">
      <div class="inner_wrap -js_anime">
        <div class="sec_sub_hd">News & Events</div>
        
        <div class="news_hm_hld mh clearfix">

          <?php
            $args = array(
            'post_type' => 'Newsroom',
            'posts_per_page' => 3
            );
  
            $news = new WP_Query($args);
    
            while($news->have_posts()) {
                $news->the_post();
              
          ?>
          <div class="news-col">
            <div class="news_hm_dt"><span><?php echo date('F d, Y', strtotime(get_post_meta(get_the_ID(), 'date', true))); ?></span></div>
            <a href="<?php echo the_permalink(); ?>"><?php echo the_title(); ?></a>
          </div>

          <?php
              } wp_reset_query();
		      ?>

        </div>
        
        <div class="cta"><a href="<?php echo site_url('/news'); ?>">Discover More</a></div>
        
      </div>
    </div>



<?php iagifted_partners_section(); ?>

<?php get_footer(); ?>