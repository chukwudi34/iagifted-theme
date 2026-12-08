<?php

// adding the CSS and JS files


function my_filter_head() {

    remove_action('wp_head', '_admin_bar_bump_cb');
}

add_action('get_header', 'my_filter_head');


add_filter( 'wpcf7_autop_or_not', '__return_false' );



function load_stylesheets() {
	
	wp_register_style('style', get_template_directory_uri().'/style.css', array(), false, 'all');
	wp_enqueue_style('style');
	
	wp_register_style('fonts', get_template_directory_uri().'/assets/css/fonts.css', array(), false, 'all');
	wp_enqueue_style('fonts');

	wp_register_style('responsive', get_template_directory_uri().'/assets/css/responsive.css', array(), false, 'all');
	wp_enqueue_style('responsive');
	
	wp_register_style('preset', get_template_directory_uri().'/assets/css/preset.css', array(), false, 'all');
	wp_enqueue_style('preset');

	wp_register_style('fancybox', get_template_directory_uri().'/assets/css/jquery.fancybox.min.css', array(), false, 'all');
	wp_enqueue_style('fancybox');
		
	wp_enqueue_style( 'font-awesome-free', '//use.fontawesome.com/releases/v5.7.2/css/all.css' );
		
}
add_action('wp_enqueue_scripts', 'load_stylesheets');


function loadjs() {
	
	wp_register_script('main', get_stylesheet_directory_uri().'/assets/js/main.js', array('jquery'), true);
	wp_enqueue_script('main');
	
	wp_register_script('scrolltofixed', get_stylesheet_directory_uri().'/assets/js/jquery-scrolltofixed.js', array('jquery'), true);
	wp_enqueue_script('scrolltofixed');
	
	wp_register_script('flexslider', get_stylesheet_directory_uri().'/assets/js/jquery.flexslider-min.js', array('jquery'), true);
	wp_enqueue_script('flexslider');
	
	wp_register_script('fancyboxjs', get_stylesheet_directory_uri().'/assets/js/jquery.fancybox.min.js', array('jquery'), true);
	wp_enqueue_script('fancyboxjs');

	
}
add_action('wp_enqueue_scripts', 'loadjs');


// 2026 PAEO results page assets
function paeo_2026_assets() {
	if (!is_page('paeo') && !is_page_template('page-paeo.php')) {
		return;
	}

	wp_enqueue_style('paeo-2026', get_template_directory_uri().'/assets/css/paeo-2026.css', array('style'), '2026.1');
	wp_enqueue_script('paeo-2026', get_stylesheet_directory_uri().'/assets/js/paeo-2026.js', array(), '2026.1', false);
}
add_action('wp_enqueue_scripts', 'paeo_2026_assets', 20);



function wco_init() {
	add_theme_support('post-thumbnails');
	add_theme_support('title-tag');
	add_theme_support('menus');
	
}
add_action('after_setup_theme', 'wco_init');


//WCO Post types


//Home Page Banner Post type
function banner() {
	register_post_type('Banner',
	  array(
	    'rewrite' => array('slug' => 'banner'),
		'labels' => array(
		  'name' => 'Banner',
		  'singular_name' => 'Banner',
		  'add_new_item' => 'Add Banner',
		  'edit_item' => 'Edit Banner'
		),
		'menu-icon' => 'dashicons-clipboard',
		'public' => true,
		'has_archive' => true,
		'supports' => array(
		  'title', 'thumbnail', 'editor', 'excerpt', 'revisions'
		)
	  ));
	
}
add_action('init', 'banner');



//Program Post type
function programs() {
	register_post_type('Programs',
	  array(
	    'rewrite' => array('slug' => 'programs'),
		'labels' => array(
		  'name' => 'Programs',
		  'singular_name' => 'program',
		  'add_new_item' => 'Add Program',
		  'edit_item' => 'Edit Program'
		),
		'menu-icon' => 'dashicons-clipboard',
		'public' => true,
		'has_archive' => true,
		'supports' => array(
		  'title', 'thumbnail', 'editor', 'excerpt', 'revisions'
		)
	  ));
	
}
add_action('init', 'programs');

//Program Post type
function resources() {
	register_post_type('Resources',
	  array(
	    'rewrite' => array('slug' => 'resources'),
		'labels' => array(
		  'name' => 'Resources',
		  'singular_name' => 'resource',
		  'add_new_item' => 'Add resource',
		  'edit_item' => 'Edit resource'
		),
		'menu-icon' => 'dashicons-portfolio',
		'public' => true,
		'has_archive' => true,
		'supports' => array(
		  'title', 'thumbnail', 'editor', 'excerpt', 'revisions'
		)
	  ));
	
}
add_action('init', 'resources');


//Photo Gallery Post type
function photo_gallery() {
	register_post_type('Photos',
	  array(
	    'rewrite' => array('slug' => 'photos'),
		'labels' => array(
		  'name' => 'Photos',
		  'singular_name' => 'photo',
		  'add_new_item' => 'Add Photo',
		  'edit_item' => 'Edit Photo'
		),
		'menu-icon' => 'dashicons-clipboard',
		'public' => true,
		'has_archive' => true,
		'supports' => array(
		  'title', 'thumbnail', 'editor', 'excerpt', 'revisions'
		)
	  ));
	
}
add_action('init', 'photo_gallery');


//Iagifted News Post type
function iagifted_news_type() {
	register_post_type('Newsroom',
	  array(
	    'rewrite' => array('slug' => 'newsroom'),
		'labels' => array(
		  'name' => 'Newsroom',
		  'singular_name' => 'newsroom',
		  'add_new_item' => 'Add News',
		  'edit_item' => 'Edit News'
		),
		'menu-icon' => 'dashicons-clipboard',
		'menu_position' => 4,
		'public' => true,
		'has_archive' => true,
		'supports' => array(
		  'title', 'thumbnail', 'editor', 'excerpt', 'revisions'
		)
	  ));
	
}
add_action('init', 'iagifted_news_type');



//Verraki Team Post type
function iagifted_team_type() {
	register_post_type('Team',
	  array(
	    'rewrite' => array('slug' => 'team'),
		'labels' => array(
		  'name' => 'Team',
		  'singular_name' => 'team',
		  'add_new_item' => 'Add team member',
		  'edit_item' => 'Edit team member'
		),
		'menu-icon' => 'dashicons-clipboard',
		'public' => true,
		'has_archive' => true,
		'supports' => array(
		  'title', 'thumbnail', 'editor', 'excerpt', 'revisions'
		)
	  ));
	
}
add_action('init', 'iagifted_team_type');



/**
 * "Our Partners" logo grid, shared by the homepage and the PAEO page.
 */
function iagifted_partners_section() {
	$partners = array(
		array( 'file' => 'paeo.png',               'name' => 'Pan African Economics Olympiad' ),
		array( 'file' => 'gsed.png',               'name' => 'GSED' ),
		array( 'file' => 'iagifted.png',           'name' => 'iAGifted' ),
		array( 'file' => 'eduhub-africa.png',      'name' => 'EDU HUB Africa' ),
		array( 'file' => 'unesco.png',             'name' => 'UNESCO' ),
		array( 'file' => 'unitwin.png',            'name' => 'UNESCO UniTwin' ),
		array( 'file' => 'unesco-chair-lagos.png', 'name' => 'UNESCO Chair, Lagos' ),
		array( 'file' => 'unilag.png',             'name' => 'University of Lagos' ),
		array( 'file' => 'funaab.png',             'name' => 'FUNAAB' ),
		array( 'file' => 'unn.png',                'name' => 'University of Nigeria, Nsukka' ),
		array( 'file' => 'nmu.png',                'name' => 'Nigeria Maritime University' ),
		array( 'file' => 'gateway-polytechnic.png', 'name' => 'Gateway Polytechnic' ),
		array( 'file' => 'nspri.png',              'name' => 'NSPRI' ),
		array( 'file' => 'indomie.png',            'name' => 'Indomie' ),
		array( 'file' => 'rite-foods.png',         'name' => 'Rite Foods' ),
		array( 'file' => 'geoplex.png',            'name' => 'Geoplex' ),
	);

	$dir = get_template_directory_uri() . '/assets/img/partners';
	?>
	<section class="partners" id="partners">
		<div class="partners-wrap">
			<span class="partners-pill">Our Partners</span>
			<h2 class="partners-title">Trusted Institutions, Brands &amp; Partners</h2>

			<div class="partners-grid">
				<?php foreach ( $partners as $partner ) : ?>
					<div class="partners-tile">
						<img src="<?php echo esc_url( $dir . '/' . $partner['file'] ); ?>"
							alt="<?php echo esc_attr( $partner['name'] ); ?>"
							loading="lazy" decoding="async" />
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
}






