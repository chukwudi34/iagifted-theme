<?php get_header(); ?>

  <div class="pg_banner -js_anime">
    <div class="banner_photo" style="background-image: url('<?php echo get_the_post_thumbnail_url(); ?>'); background-position: center"></div>
    <div class="pg_title">Gallery</div>
  </div>

  <div class="breadcrumb">
    <ul>
      <li><a href="<?php echo site_url('/'); ?>">Home</a></li>
      <li class="active">Gallery</li>
    </ul>
  </div>


  <div class="section" style="padding-bottom: 0px">
    <div class="inner_wrap -js_anime">
      <div class="abt_pre clearfix">
        <div class="pre_cap2"><?php echo get_field('preamble_caption'); ?></div>
      </div>
    </div>
  </div>  

    
  <div class="section gallery">
    <div class="inner_wrap">
      
      <div class="gallery_wrap clearfix">

        <?php
          $args = array(
          'post_type' => 'Photos',
          'posts_per_page' => -1
          );

          $photo = new WP_Query($args);
  
          while($photo->have_posts()) {
              $photo->the_post();
            
        ?>
          <a href="<?php echo get_the_post_thumbnail_url(); ?>" data-fancybox="gallery" data-caption="<?php echo the_title(); ?>">
            <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="" />
          </a>
        
        <?php
          } wp_reset_query();
        ?>
        
      </div>

      <script type="text/javascript">
        $('[data-fancybox="gallery"]').fancybox({
          loop: true,
          buttons: [
            "zoom",
            "share",
            "slideShow",
            "fullScreen",
            //"download",
            "thumbs",
            "close"
          ]
        });
      </script>
      
    </div>
  </div>
      
  
<?php get_footer(); ?>