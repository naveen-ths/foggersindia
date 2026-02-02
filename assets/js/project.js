// JavaScript Document

//slider_section slider
$(".slider_section .owl-carousel").owlCarousel({
     items: 1,
     loop: true,
	   autoplay:true,
     nav: true,
     dots: false,
     autoplayTimeout: 3000,
     navText: ['<span class="fa fa-angle-left"></span>', '<span class="fa fa-angle-right"></span>'],
});

//slider_section slider
$(".product_slide .owl-carousel").owlCarousel({
    items: 4,
     loop: true,
     margin:10,
     autoplay:true,
     nav: false,
     dots: false,
     autoplayTimeout: 3000
});
    
//news slider
$('.news-slider').easyTicker({
    direction: 'up',
    easing: 'swing'
});

$('.news-bar-slider').easyTicker({
    direction: 'up',
    easing: 'swing'
});

//header
$(window).scroll(function(){
  var sticky = $('.header-nav'),
      scroll = $(window).scrollTop();

  if (scroll >= 100) sticky.addClass('fixed');
  else sticky.removeClass('fixed');
});

//colorbox
$(".group1").colorbox({rel: 'group1'});
$(".youtube").colorbox({iframe:true, innerWidth:640, innerHeight:390});