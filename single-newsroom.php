<?php get_header(); ?>

  <div class="pg_banner -js_anime">
    <div class="banner_photo" style="background-image: url('<?php bloginfo('template_directory'); ?>/media/notice.jpeg')"></div>
    <div class="pg_title">News & Events</div>
  </div>

  <div class="breadcrumb">
    <ul>
      <li><a href="<?php echo site_url('/'); ?>">Home</a></li>
      <li><a href="<?php echo site_url('/news'); ?>">News & Events</a></li>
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
            <li><a target="blank" href="https://iagifted.org/wp-content/uploads/2024/02/CROWNING-THE-NIGERIAN-GIFTED-STEAM-QUEEN-MEDIA.docx">Crowning The Nigerian Gifted Stem Queen</a></li>
            <li><a target="blank" href="https://iagifted.org/wp-content/uploads/2024/02/GUINNESS-CERTIFICATE-OMEST-1.pdf">Guinness Certificate Omest</a></li>
            <li><a target="blank" href="https://iagifted.org/wp-content/uploads/2024/02/2024-STEAM-REGISTRATION-SCHOOL-STUDENTS-DATA.xlsx">2024-STEAM-REGISTRATION-SCHOOL-STUDENTS-DATA</a></li>
          </ul>
        </div>

        <div class="past_ques">
          <h2>Past Questions</h2>
          <p class="textra">Have a review of different past examinations.</p>
          <ul class="clearfix">
            <li><a target="blank" href="<?php bloginfo('template_directory'); ?>/media/Summary-of-Economics-Olympiads-Syllabus.pdf">Economics Olympiad Syllabus</a></li>
            <li><a target="blank" href="<?php bloginfo('template_directory'); ?>/media/Eco2020-tasks-answers.pdf">IEO 2020 Tasks & Answers</a></li>
            <li><a target="blank" href="<?php bloginfo('template_directory'); ?>/media/Econ-questions-with-solutions-Final.pdf">IEO Questions & Solutions</a></li>
            <li><a target="blank" href="<?php bloginfo('template_directory'); ?>/media/Economics-Olympiad-MCQ.pdf">IEO Multiple Choice</a></li>
            <li><a target="blank" href="<?php bloginfo('template_directory'); ?>/media/SAMPLE-QUESTIONS-NEO-JUNIOR.pdf">NEO Junior Olympiad</a></li>
          </ul>
        </div>
        
        <div class="lnews">
          <h2>Latest News</h2>
          <ul class="clearfix">
          <?php
            $args = array(
            'post_type' => 'Newsroom',
            'posts_per_page' => 3
            );
  
            $news = new WP_Query($args);
    
            while($news->have_posts()) {
                $news->the_post();
              
          ?>
            <li><a href="<?php echo the_permalink(); ?>"><?php echo the_title(); ?></a></li>
          <?php
            } wp_reset_query();
          ?>
          </ul>
        </div>

      </div>
        
    </div>
  </div>

  
  <?php endwhile; endif; ?>
      
  
<?php get_footer(); ?>