<?php get_header(); ?>

  <div class="pg_banner -js_anime">
    <div class="banner_photo" style="background-image: url('<?php echo get_the_post_thumbnail_url(); ?>'); background-position: center"></div>
    <div class="pg_title">News & Events</div>
  </div>

  <div class="breadcrumb">
    <ul>
      <li><a href="<?php echo site_url('/'); ?>">Home</a></li>
      <li class="active">News & Events</li>
    </ul>
  </div>


  <div class="section" style="padding-bottom: 0px">
    <div class="inner_wrap -js_anime">
      <div class="abt_pre clearfix">
        <div class="pre_cap2"><?php echo get_field('preamble_caption'); ?></div>
      </div>
    </div>
  </div>  

    
  <div class="section">
    <div class="inner_wrap -js_anime">
      <div class="news_hm_hld clearfix">

      <?php
        $args = array(
        'post_type' => 'Newsroom',
        'posts_per_page' => -1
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
        
    </div>
  </div>
      
  
<?php get_footer(); ?>