<?php get_header(); ?>

  <div class="pg_banner -js_anime">
    <div class="banner_photo" style="background-image: url('<?php echo get_the_post_thumbnail_url(); ?>')"></div>
    <div class="pg_title">Our Projects</div>
  </div>

  <div class="breadcrumb">
    <ul>
      <li><a href="<?php echo site_url('/'); ?>">Home</a></li>
      <li class="active">Our Projects</li>
    </ul>
  </div>  


  <div class="section" style="padding-bottom: 15px">
    <div class="inner_wrap -js_anime">
      <div class="abt_pre clearfix">
        <div class="pre_cap"><?php echo get_field('preamble_caption'); ?></div>
        <div class="pre_det def_text"><?php echo get_field('preamble_details'); ?></div>
      </div>
    </div>
  </div>
    
  <div class="section">
    <div class="inner_wrap -js_anime">

      <?php
        $args = array(
        'post_type' => 'Resources',
        'posts_per_page' => -1
        );

        $srv = new WP_Query($args);

        while($srv->have_posts()) {
            $srv->the_post();
          
      ?>  
        
          <div class="srv_pg_wrap clearfix">
            <div class="srv_title"><?php echo the_title(); ?></div>
            <div class="srv_pg_photo" style="background-image: url('<?php echo get_the_post_thumbnail_url(); ?>')"></div>
            <div class="srv_pg_text">
              <div class="srv_text def_text"><?php echo wp_trim_words(get_post_meta(get_the_ID(), 'program_details', true), 35); ?></div>
              <div class="cta"><a href="<?php echo the_permalink(); ?>">Learn More</a></div>
            </div>
          </div>

      <?php
          } wp_reset_query();
      ?>
        
    </div>
  </div>
      
  
<?php get_footer(); ?>