<?php get_header(); ?>

  <div class="pg_banner -js_anime">
    <div class="banner_photo" style="background-image: url('<?php bloginfo('template_directory'); ?>/media/camp2.jpg')"></div>
    <div class="pg_title">What We Do</div>
  </div>

  <div class="breadcrumb">
    <ul>
      <li><a href="<?php echo site_url('/'); ?>">Home</a></li>
      <li><a href="<?php echo site_url('/services'); ?>">What We Do</a></li>
    </ul>
  </div>  


  <div class="section clearfix">
    <div class="inner_wrap -js_anime">

      <?php if(have_posts()) : while(have_posts()) : the_post(); ?>
      <div class="det_title"><?php echo the_title(); ?></div>
      <div class="det_photo -js_anime">
        <img src="<?php echo get_the_post_thumbnail_url(); ?>" />
      </div>
      <div class="text_col def_text"><?php echo the_content(); ?></div>



      <div class="det_extra -js_anime">
          
        <div class="past_res">
          <h2>Examination Results</h2>
          <p class="textra">Results will be available for view shortly.</p>
        </div>

        <div class="past_ques">
          <h2>CROWNING THE NIGERIAN GIFTED STEM QUEEN</h2>
          <p class="textra">International Academy for the Gifted (IAGIFTED).</p>
          <ul class="clearfix">
            <li><a target="blank" href="https://iagifted.org/wp-content/uploads/2021/04/CROWNING-THE-NIGERIAN-GIFTED-STEM-QUEEN.docx">Economics Olympiad Syllabus</a></li>
            <li><a target="blank" href="https://iagifted.org/wp-content/uploads/2024/02/2024-STEAM-REGISTRATION-SCHOOL-STUDENTS-DATA.xlsx">2024-STEAM-REGISTRATION-SCHOOL-STUDENTS-DATA</a></li>
          </ul>
        </div>
        
        <!--<div class="lnews">-->
        <!--  <h2>Latest News</h2>-->
        <!--  <ul class="clearfix">-->
        <!--  <?php-->
        <!--    $args = array(-->
        <!--    'post_type' => 'Newsroom',-->
        <!--    'posts_per_page' => 3-->
        <!--    );-->
  
        <!--    $news = new WP_Query($args);-->
    
        <!--    while($news->have_posts()) {-->
        <!--        $news->the_post();-->
              
        <!--  ?>-->
        <!--    <li><a href="<?php echo the_permalink(); ?>"><?php echo the_title(); ?></a></li>-->
        <!--  <?php-->
        <!--    } wp_reset_query();-->
        <!--  ?>-->
        <!--  </ul>-->
        <!--</div>-->

      </div>
        
      <div class="srv_arr">
        <h2>Explore our projects and activities.</h2>  
        <ul>
        <?php
            $args = array(
            'post_type' => 'Resources',
            'posts_per_page' => 3
            );
  
            $srv = new WP_Query($args);
    
            while($srv->have_posts()) {
                $srv->the_post();
              
        ?>
          <li><a href="<?php echo the_permalink(); ?>"><?php echo the_title(); ?></a></li>

        <?php
            } wp_reset_query();
        ?>
        </ul>
        
      </div>
      
    </div>
  </div>

  
  <?php endwhile; endif; ?>
      
  
<?php get_footer(); ?>