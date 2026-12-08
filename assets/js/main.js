jQuery(document).ready(function($) {
	"use strict";
	$('.header').scrollToFixed({
		zIndex: 7
	});
	$(".menu_icon").click(function(e){
		e.preventDefault();
		$(".menu").slideToggle(700);
		($(".menu_text").text() === "CLOSE") ? $(".menu_text").text("MENU") : $(".menu_text").text("CLOSE");
	});
	
	$(window).scroll(function () {
		var scroll = $(window).scrollTop();
		
		var d = $('.header');
		if (scroll >= 50) d.addClass('smheader');
		else d.removeClass('smheader');
	});
	
	var $animation_elements = $('.-js_anime');
	var $window = $(window);
	
	function check_if_in_view() {
		var window_height = $window.height();
		var window_top_position = $window.scrollTop();
		var window_bottom_position = (window_top_position + window_height);
		
		$.each($animation_elements, function() {
			var $element = $(this);
			var element_height = $element.outerHeight();
			var element_top_position = $element.offset().top;
			var element_bottom_position = (element_top_position + element_height);
			
			if ((element_bottom_position >= window_top_position) && (element_top_position <= window_bottom_position)) {
				$element.addClass('in-view');
			} else {
				$element.removeClass('in-view');
			}
		});
	}
	
	$window.on('scroll resize', check_if_in_view);
	$window.trigger('scroll');
	
	$("body").delegate(".ic", "click", function (e) {
		e.stopPropagation();
		var c = $(this).parents(".proj_hld"),
			m = c.find('.proj_det');
		$(".proj_hld .proj_det").not(m).slideUp();
		m.slideToggle();
	});

});