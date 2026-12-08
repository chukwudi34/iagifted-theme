<?php get_header(); ?>

  <div class="pg_banner -js_anime">
    <div class="banner_photo" style="background-image: url('<?php bloginfo('template_directory'); ?>/media/camp2.jpg')"></div>
    <div class="pg_title"><?php echo the_title(); ?></div>
  </div>

  <div class="breadcrumb">
    <ul>
      <li><a href="<?php echo site_url('/'); ?>">Home</a></li>
      <li><a href="<?php echo site_url('/projects'); ?>">Our Projects</a></li>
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

        <div class="past_ques">
          <h2>CROWNING THE NIGERIAN GIFTED STEM QUEEN</h2>
          <p class="textra">International Academy for the Gifted (IAGIFTED).</p>
          <ul class="clearfix">
            <li><a target="blank" href="https://iagifted.org/wp-content/uploads/2024/02/CROWNING-THE-NIGERIAN-GIFTED-STEAM-QUEEN-MEDIA.docx">Crowning The Nigerian Gifted Stem Queen</a></li>
            <li><a target="blank" href="https://iagifted.org/wp-content/uploads/2024/02/GUINNESS-CERTIFICATE-OMEST-1.pdf">Guinness Certificate Omest</a></li>
            <li><a target="blank" href="https://iagifted.org/wp-content/uploads/2024/02/2024-STEAM-REGISTRATION-SCHOOL-STUDENTS-DATA.xlsx">2024-STEAM-REGISTRATION-SCHOOL-STUDENTS-DATA</a></li>
          </ul>
        </div>
        

      </div>
      
    </div>
  </div>

  
  <?php endwhile; endif; ?>
      
  
<?php get_footer(); ?>