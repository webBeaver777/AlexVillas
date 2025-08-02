//Animate CSS + WayPoints javaScript Plugin
//Example: $(".element").animated("zoomInUp");
//Author URL: http://webdesign-master.ru
(function($) {
  $.fn.animated = function(inEffect) {
    $(this).each(function() {
      var ths = $(this);
      ths.css("opacity", "0").addClass("animated").waypoint(function(dir) {
        if (dir === "down") {
          ths.addClass(inEffect).css("opacity", "1");
        };
      }, {
        offset: "90%"
      });

    });
  };
})(jQuery);

$(document).ready(function(){

  $(".loader_inner").fadeOut();
  $(".loader").delay(10).fadeOut("slow");

  $(".main_head").addClass("start_animation");

  let win_width = $(window).width();
  let scrollTop = $(window).scrollTop();

  // change_header();

  // $(window).resize(function() {
  //   offset_top = $(window).height();
  //   win_width = $(window).width();
  //   change_header();
  // });
  // $(window).scroll(function() {
  //   scrollTop = $(window).scrollTop();
  //   change_header();
  // });

  // function change_header() {
  //   $("body").toggleClass("down", (win_width > 768 && scrollTop > 500));
  // }
  let lastScrollTop = 0;  // Змінна для збереження попереднього значення scrollTop

  $(window).resize(function() {
      win_width = $(window).width();
      change_header();
  });

  $(window).scroll(function() {
      scrollTop = $(window).scrollTop();
      change_header();
  });

  function change_header() {
      if (scrollTop > lastScrollTop || scrollTop < 500) {
          // Прокрутка вниз
          $("body").removeClass("down");
      } else {
          // Прокрутка вверх
          $("body").addClass("down");
      }
      lastScrollTop = scrollTop <= 0 ? 0 : scrollTop; // Для того щоб значення не було від'ємним
  }


  var w = $(window).width();
  change_menu_class();
  $(window).resize(function() {
    if ($(window).width()==w) return;
    w = $(window).width();
    change_menu_class();
  });

  function change_menu_class() {
    if ( $(window).width() < 992 ) {
      $(".menu").removeClass("head_menu");
      $(".menu").addClass("mobile_menu");
    } else {
      $(".menu").removeClass("mobile_menu");
      $(".menu").addClass("head_menu");
    }
  }

  $(".toggle_mnu").click(function() {
    $(".sandwich").toggleClass("active");
    $("header").toggleClass("menu_active");
    $(".mobile_menu").toggleClass("active").slideToggle();
  });

  $('.get_mega_menu').on("click", function(e) {
    $('.mega_menu').slideToggle();
    $('body').toggleClass('active_bg');
    // $(".sandwich").removeClass("active");
    // $("header").removeClass("menu_active");
    // $(".mobile_menu").removeClass("active").slideUp();
  });

  $('.back_to_menu').on("click", function(e) {
    $('.mega_menu').slideToggle();
    // $(".sandwich").removeClass("active");
    // $("header").removeClass("menu_active");
    // $(".mobile_menu").removeClass("active").slideUp();
  });


  $(document).click(function(event) { 
    if(!$(event.target).closest('.toggle_mnu, .mobile_menu, .mega_menu').length) {
      $(".sandwich").removeClass("active");
      $("header").removeClass("menu_active");
      $('.mobile_menu').removeClass("active").slideUp();
    }
  });

  $(document).click(function(event) { 
    if(!$(event.target).closest('.get_mega_menu, .mega_menu').length) {
      $('.mega_menu').slideUp();
      $('body').removeClass('active_bg');
    }
  });

  var complex_slider = $('.complex_slider');
  complex_slider.on('init reInit beforeChange', function (event, slick, currentSlide, nextSlide) {
    var i = (nextSlide ? nextSlide : 0) + 1;
    // $('.gallery_items_count').html('<span class="slideCountItem">' + i + ' </span>' + '<span class="divider"> / </span>' + '<span class="slideCountAll"> ' + slick.slideCount + '</span>');
  });
  var complex_large_slider = $('.complex_large_slider');
  complex_large_slider.slick({
    slide: ".item",
    slidesToShow: 1,
    slidesToScroll: 1,
    fade: true,
    adaptiveHeight: true,
    infinite: true,
    pauseOnFocus: true,
    draggable: true,
    centerMode: false,
    variableWidth: false,
    autoplay: false,
    autoplaySpeed: 5000,
    arrows: false,
    dots: false,
    asNavFor: '.complex_slider',
  });
  complex_large_slider.slick('refresh');

  complex_slider.slick({
    slide: ".item",
    slidesToShow: 1,
    slidesToScroll: 1,
    fade: false,
    adaptiveHeight: true,
    infinite: true,
    pauseOnFocus: false,
    draggable: true,
    touchThreshold: 300,
    focusOnSelect: true,
    pauseOnHover: false,
    centerMode: false,
    variableWidth: true,
    autoplay: true,
    autoplaySpeed: 5000,
    arrows: false,
    dots: false,
    asNavFor: '.complex_large_slider',
  });



  var image_gallery = $('.image_gallery');
  image_gallery.slick({
    slide: ".side_item",
    slidesToShow: 1,
    slidesToScroll: 1,
    fade: true,
    adaptiveHeight: true,
    infinite: true,
    pauseOnFocus: true,
    draggable: true,
    centerMode: false,
    variableWidth: false,
    autoplay: false,
    autoplaySpeed: 5000,
    arrows: true,
    dots: true,
  });
  image_gallery.slick('refresh');

  var units_slider = $('.units_slider');
  units_slider.slick({
    slide: ".item",
    slidesToShow: 1,
    slidesToScroll: 1,
    fade: false,
    adaptiveHeight: true,
    infinite: false,
    pauseOnFocus: true,
    draggable: true,
    centerMode: false,
    variableWidth: true,
    autoplay: false,
    autoplaySpeed: 5000,
    arrows: true,
    dots: false,
  });
  units_slider.slick('refresh');
  
  var about_gallery = $('.about_gallery');
  about_gallery.slick({
    slide: ".item",
    slidesToShow: 1,
    slidesToScroll: 1,
    fade: false,
    adaptiveHeight: true,
    infinite: true,
    pauseOnFocus: true,
    draggable: true,
    centerMode: true,
    variableWidth: true,
    autoplay: true,
    autoplaySpeed: 5000,
    arrows: false,
    dots: false,
  });
  about_gallery.slick('refresh');

  if ( $(window).width() < 768 ) {

    var experts_items = $('.experts_items');
    experts_items.slick({
      slide: ".item",
      slidesToShow: 1,
      slidesToScroll: 1,
      fade: false,
      adaptiveHeight: true,
      infinite: true,
      pauseOnFocus: true,
      draggable: true,
      centerMode: false,
      variableWidth: true,
      autoplay: false,
      autoplaySpeed: 5000,
      arrows: false,
      dots: false,
    });
    experts_items.slick('refresh');

  }

  if ( $(window).width() > 992 ) {
    if( $(".baner_vidget").length > 0 ) {
      var blogPageOffset = $('#blog_page').offset().top;
      console.log(blogPageOffset);
      var blogOffset = $('body').height() - blogPageOffset;
      console.log(blogOffset);
      $('.baner_vidget').sticky({
        bottomSpacing: blogOffset
      });
    }
  }

  if ( $(window).width() > 992 ) {
    if( $(".complex_bar_section").length > 0 ) {
      var blogPageOffset = $('#footer').offset().top;
      console.log(blogPageOffset);
      var blogOffset = $('body').height() - blogPageOffset;
      console.log(blogOffset);
      $('.complex_bar_section').sticky({
        bottomSpacing: blogOffset
      });
    }
  }

  $(".go_to_link").click(function () {
    var elementClick = $(this).attr("href");
    var destination = $(elementClick).offset().top;
    jQuery("html:not(:animated),body:not(:animated)").animate({scrollTop: destination}, 1000);
    return false;
  });

  $(".complex_categories_list .cat_item").click(function () {
    var elementClick = $(this).attr("href");
    var destination = $(elementClick).offset().top;
    jQuery("html:not(:animated),body:not(:animated)").animate({scrollTop: destination - 100}, 1000);
    return false;
  });

  $('.question').on("click", function(e) {
    $(this).parent().toggleClass("active");
    $(this).next().slideToggle();
    $(this).parent().siblings().removeClass('active').find(".answer").slideUp();
  });

  $('.core_values_title').on("click", function(e) {
    $(this).parent().toggleClass("active");
    $(this).next().slideToggle();
    $(this).parent().siblings().removeClass('active').find(".core_values_text").slideUp();
  });


  $(window).on('scroll', function() {
    if( $("#complex").length > 0 ) {
      var scrollTop = $(window).scrollTop();
      var windowHeight = $(window).height();
      var complexOffset = $('#complex').offset().top;
      var complexHeight = $('#complex').outerHeight();
      var distanceToVisible = Math.max(0, Math.min(complexHeight, scrollTop + windowHeight - complexOffset));
      var scale = 1.2 - 0.2 * (distanceToVisible / complexHeight);
      $('#complex').find('.complex_bg').css('transform', 'scale(' + scale + ')');
    }
  });

  

  $(".animation_1").animated("fadeIn");
  $(".animation_2").animated("fadeInLeft");
  $(".animation_3").animated("fadeInRight");
  $(".animation_4").animated("zoomIn");
  $(".animation_5").animated("fadeInUp");
  $(".animation_6").animated("tada");
  $(".animation_7").animated("flash");
  $(".animation_8").animated("zoomInDown");

});

