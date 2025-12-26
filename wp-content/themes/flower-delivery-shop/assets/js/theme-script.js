function flower_delivery_shop_openNav() {
  jQuery(".sidenav").addClass('show');
}
function flower_delivery_shop_closeNav() {
  jQuery(".sidenav").removeClass('show');
}

( function( window, document ) {
  function flower_delivery_shop_keepFocusInMenu() {
    document.addEventListener( 'keydown', function( e ) {
      const flower_delivery_shop_nav = document.querySelector( '.sidenav' );

      if ( ! flower_delivery_shop_nav || ! flower_delivery_shop_nav.classList.contains( 'show' ) ) {
        return;
      }
      const elements = [...flower_delivery_shop_nav.querySelectorAll( 'input, a, button' )],
        flower_delivery_shop_lastEl = elements[ elements.length - 1 ],
        flower_delivery_shop_firstEl = elements[0],
        flower_delivery_shop_activeEl = document.activeElement,
        tabKey = e.keyCode === 9,
        shiftKey = e.shiftKey;

      if ( ! shiftKey && tabKey && flower_delivery_shop_lastEl === flower_delivery_shop_activeEl ) {
        e.preventDefault();
        flower_delivery_shop_firstEl.focus();
      }

      if ( shiftKey && tabKey && flower_delivery_shop_firstEl === flower_delivery_shop_activeEl ) {
        e.preventDefault();
        flower_delivery_shop_lastEl.focus();
      }
    } );
  }
  flower_delivery_shop_keepFocusInMenu();
} )( window, document );

var flower_delivery_shop_btn = jQuery('#button');

jQuery(window).scroll(function() {
  if (jQuery(window).scrollTop() > 300) {
    flower_delivery_shop_btn.addClass('show');
  } else {
    flower_delivery_shop_btn.removeClass('show');
  }
});

flower_delivery_shop_btn.on('click', function(e) {
  e.preventDefault();
  jQuery('html, body').animate({scrollTop:0}, '300');
});

jQuery(document).ready(function() {
    var owl = jQuery('#top-slider .owl-carousel');
    owl.owlCarousel({
    margin: 0,
    nav:false,
    autoplay : true,
    lazyLoad: true,
    autoplayTimeout: 5000,
    loop: false,
    dots: false,
    navText : ['<i class="fa fa-lg fa-chevron-left" aria-hidden="true"></i>','<i class="fa fa-lg fa-chevron-right" aria-hidden="true"></i>'],
    responsive: {
      0: {
        items: 1
      },
      576: {
        items: 1
      },
      768: {
        items: 1
      },
      1000: {
        items: 1
      },
      1200: {
        items: 1
      }
    },
    autoplayHoverPause : false,
    mouseDrag: true
  });
})

window.addEventListener('load', (event) => {
  jQuery(".loading").delay(2000).fadeOut("slow");
  jQuery(".loading2").delay(2000).fadeOut("slow");
});

var btn = document.querySelector('.toggle');
var flower_delivery_shop_btnst = true;
btn.onclick = function() {
  if(flower_delivery_shop_btnst == true) {
    document.querySelector('.toggle span').classList.add('toggle');
    document.getElementById('slidebar').classList.add('slidebarshow');
    flower_delivery_shop_btnst = false;
  }else if(flower_delivery_shop_btnst == false) {
    document.querySelector('.toggle span').classList.remove('toggle');
    document.getElementById('slidebar').classList.remove('slidebarshow');
    flower_delivery_shop_btnst = true;
  }
}

jQuery('.header-search-wrapper .search-main').click(function(){
  jQuery('.search-form-main').toggleClass('active-search');
  jQuery('.search-form-main .search-field').focus();
});