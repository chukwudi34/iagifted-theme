<?php get_header(); ?>

  <div class="pg_banner -js_anime">
    <div class="banner_photo" style="background-image: url('<?php echo get_the_post_thumbnail_url(); ?>')"></div>
    <div class="pg_title">About Us</div>
  </div>

  <div class="breadcrumb">
    <ul>
      <li><a href="<?php echo site_url('/'); ?>">Home</a></li>
      <li><a href="<?php echo site_url('/about'); ?>">About Us</a></li>
      <li class="active">Our Team</li>
    </ul>
  </div>


  <div class="section clearfix">
    <div class="inner_wrap -js_anime">
      <div class="team_hd">
        <div class="hd_title"><?php echo get_field('name'); ?></div>
        <div class="team_pos"><?php echo get_field('position'); ?></div>
      </div>
      <div class="team_photo -js_anime">
        <img src="<?php echo get_the_post_thumbnail_url(); ?>" />
      </div>
      <div class="team_text def_text"><?php echo get_field('details'); ?></div>
    </div>
  </div>

<?php get_footer(); ?>