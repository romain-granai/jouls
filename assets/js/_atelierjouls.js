function allScript() {

  // const target = document.querySelector('.main-title');
  // const results = Splitting({ target: target, by: 'chars' });
  // var chars = $('.main-title').find('.char');

  let splitIntro = SplitText.create('.main-title', {
    type: 'words', // only split into words and lines (not characters)
    mask: 'words', // adds extra wrapper element around lines with overflow: clip (v3.13.0+)
  });

  const lenis = new Lenis({
    duration: .5,
    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)), // https://www.desmos.com/calculator/brs54l4xou
    direction: 'vertical', // vertical, horizontal
    gestureDirection: 'vertical', // vertical, horizontal, both
    smooth: true,
    // mouseMultiplier: 1,
    smoothTouch: false,
    // touchMultiplier: 2,
    infinite: false,
  });

  // lenis.stop();

  requestAnimationFrame(raf);

  function raf(time) {
    lenis.raf(time)
    requestAnimationFrame(raf)
  }

  var HomeOpenAnim = gsap.timeline({ paused: true, onComplete: ()=>{
    playHeaderCarousel;
    $('.header__gallery').removeClass('pointer-none');
  } });
  var drawLogo = gsap.timeline();
  // gsap.set('.header__gallery', {clipPath:"polygon(60% 0%, 100% 0%, 100% 100%, 40% 100%)"});

  HomeOpenAnim.from(splitIntro.words, {
    duration: .4,
    opacity: 0,
    y: '50%',
    // scale: .9,
    rotation: 2,
    ease: 'Power4.easeOut',
    stagger: 0.05
  })
    .add(drawLogo)
    .to('.header__gallery', { clipPath: 'polygon(60% 0%, 100% 0%, 100% 100%, 40% 100%)', webkitClipPath: 'polygon(60% 0%, 100% 0%, 100% 100%, 40% 100%)', duration: 1, ease: Expo.easeIn })
    .to('.header__gallery', { clipPath: 'polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)', webkitClipPath: 'polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)', duration: 1.5, ease: Expo.easeOut })
    .from('.header__carousel', { x: '100px', duration: 3.5, ease: Expo.easeOut }, '-=2');

  drawLogo.from('.line', { drawSVG: '0%', duration: .75, stagger: -0.75 })
    .from('.spark', {
      drawSVG: '0%', stagger: {
        duration: .5,
        amount: 0.25,
        from: 'center'
      }
    })
    .from('.atelier-letter', {
      opacity: 0, y: '10px', stagger: {
        duration: .5,
        amount: 0.25,
        from: 'center',
        delay: -1
      }
    });

  HomeOpenAnim.play();
  //// Home carousel

  var headerCarousel = $('.header__carousel').flickity({
    // options
    cellAlign: 'left',
    contain: true,
    wrapAround: true,
    autoPlay: true,
    pageDots: false,
    prevNextButtons: false,
    // selectedAttraction: 0.01,
    // friction: 0.15
  });

  headerCarousel.flickity('pausePlayer');

  function playHeaderCarousel() {
    headerCarousel.flickity('playPlayer');
    splitIntro.revert()
  };

  $('.header__gallery').on('mouseleave', function () {
    // gsap.to($(this), {clipPath:"polygon(75% 0%, 100% 0%, 100% 100%, 75% 100%)", duration: .5, delay: .5})
    //if(!navIsOpen){
    gsap.to($(this), { clipPath: "polygon(50% 0%, 100% 0%, 100% 100%, 75% 100%)", duration: 1, delay: 0, ease: Expo.easeInOut });
    gsap.to('.header__carousel', { x: '100px', duration: 1, ease: Expo.easeInOut })
    //}
  });

  $('.header__gallery').on('mouseover', function () {
    gsap.to($(this), { clipPath: "polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)", duration: 1, delay: 0, ease: Expo.easeInOut });
    gsap.to('.header__carousel', { x: '0px', duration: 1, ease: Expo.easeInOut })
  });

  $('.header__prev-next button').on('click', function () {
    if ($(this).hasClass('next')) {
      headerCarousel.flickity('next');
    } else {
      headerCarousel.flickity('previous');
    };
  });

  var navIsOpen = false;
  var burger = $('.burger');
  var closeNavBtn = $('.close-nav');

  var openNav = gsap.timeline({
    paused: true,
    onComplete: () => {
      navIsOpen = true;
      closeNav.restart().pause();
    }
  });

  var closeNav = gsap.timeline({
    paused: true,
    onComplete: () => {
      navIsOpen = false;
      openNav.restart().pause();
    }
  });

  openNav
    .to('.nav', {
      clipPath: 'polygon(60% 0%, 100% 0%, 100% 100%, 40% 100%)',
      duration: .5,
      ease: Expo.easeIn
    }, 'openNav')
    .from('.nav__img img', {
      scale: 1.2,
      duration: 4,
      ease: Expo.easeOut
    }, 'openNav')
    .to('.nav', {
      clipPath: 'polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)',
      duration: .75,
      ease: Expo.easeOut
    }, 'openNav+=.5')


  closeNav
    .to('.nav', {
      clipPath: 'polygon(40% 0%, 100% 0%, 100% 100%, 60% 100%)',
      duration: .5,
      ease: Expo.easeIn
    })
    .to('.nav', {
      clipPath: 'polygon(100% 0%, 100% 0%, 100% 100%, 100% 100%)',
      duration: .75,
      ease: Expo.easeOut
    });

  burger.on('click', function (e) {
    e.preventDefault();

    if (!navIsOpen) {
      openNav.play();
    } else {
      closeNav.play();
    }
  });

  closeNavBtn.on('click', function (e) {
    e.preventDefault();
    closeNav.play();
  });




  // Top Bar

  $(window).on('scroll', function () {

    var viewportHeight = window.innerHeight;

    var y = window.scrollY,
      opacity = gsap.utils.mapRange(0, viewportHeight / 2, 1, .1, y) >= .1 ? gsap.utils.mapRange(0, viewportHeight / 2, 1, .1, y) : .1,
      scale = gsap.utils.mapRange(0, viewportHeight / 2, 1, .5, y);
    rotationX = gsap.utils.mapRange(0, viewportHeight / 2, 0, 90, y)


    //console.log(opacity);

    gsap.to($('.header--project h1'), { y: y / 10, rotationX: rotationX, z: -rotationX * 2, autoAlpha: opacity, duration: .2 });
    gsap.to($('.scroll-to'), { autoAlpha: opacity, duration: .2 });


    if (y > viewportHeight / 2) {
      $('.top-bar').addClass('top-bar--scrolled');
    } else {
      $('.top-bar').removeClass('top-bar--scrolled');
    }
  });

  // Scroll to gsap

  $('.scroll-to').on('click', function (e) {
    e.preventDefault();

    const thisHash = $(this).attr('href');

    lenis.scrollTo(thisHash, {
      offset: -200,          // scroll offset (negative = scroll higher)
      duration: .75,           // duration in seconds
      easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)) // same easing you're using
    });
  });

  // Showing items

  const listGridItems = document.querySelectorAll('.list-grid__item')

  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {

      if (entry.intersectionRatio > 0.3) {
        entry.target.classList.add('loaded')
        //setTimeout(function(){ entry.target.classList.add('no-transition') }, 1500);
      }

    })
  }, {
    threshold: [0, 0.3, 1]
  })

  listGridItems.forEach(item => {
    observer.observe(item)
  })

  // hover on items

  // $('.list-grid__item').on('mousemove', function(e){
  //     var elPos = $(this).offset(),
  //         cursPosX = (((e.pageX - elPos.left) / $(this).width()) * 100) - 50,
  //         cursPosY = ((((e.pageY - window.scrollY) - elPos.top) / $(this).height()) * 100) - 50;
  //         // elHalfWidth = $(this).width() / 2,
  //         // elHalfHeight = $(this).height() / 2,
  //         // cursFromCenterX = elHalfWidth - cursPosX,
  //         // cursFromCenterY = elHalfHeight - cursPosY;
  //     // var xOnEl = 

  //     gsap.to($(this).find('.item__img'), .5, {scale: 1.25, x: (cursPosX / 5) * -1})
  //     console.log(cursPosX, cursPosY)
  // });

  // $('.list-grid__item').on('mouseleave', function(){
  //     gsap.to($(this).find('.item__img'), .5, {scale: 1, x: 0, y: 0})
  // })

  $('.item__link').on('mouseover mousmove', function (e) {

    var $this = $(this),
      $thisParent = $this.parents('.list-grid__item'),
      indexItem = $thisParent.index();

    //gsap.to($('.title-list__item'), 1, {scale: '.75', rotate: '3deg', autoAlpha: 0, ease: "power4.inOut"});
    //gsap.to($('.title-list__item').eq(indexItem), 1, {scale: 1, rotate: 0, autoAlpha: 1, ease: "power4.inOut"});
    $('.title-list__item').removeClass('title-list__item--active');
    $('.title-list__item').eq(indexItem).addClass('title-list__item--active');
    //gsap.to($('.item__link').parent().not($thisParent).find('.item__img'), 1, {autoAlpha: 0, ease: "power4.inOut"});
    $('.item__link').parents('.list-grid__item').not($thisParent).addClass('list-grid__item--hidden');


  });

  $('.item__link').on('mouseleave', function (e) {
    console.log('leave');
    $('.title-list__item').removeClass('title-list__item--active');
    // gsap.to($('.item__link').parent().find('.item__img'), 1, {autoAlpha: 1, ease: "power4.inOut"});
    $('.list-grid__item').removeClass('list-grid__item--hidden');
  });

  $('.item__link').on('click', function () {
    var thisProjectName = $(this).find('.item__title').html();
    $('.curtain').find('.curtain__title').remove();
    $('.curtain').prepend('<h3 class="curtain__title">' + thisProjectName + '</h3>');
  });

  // Switch grid type

  var switchButton = $('.grid-switch__button');
  var currentGridType = 4;

  if (sessionStorage.getItem('current-grid-type') != null) {
    switchGridClass(sessionStorage.getItem('current-grid-type'))

  }

  switchButton.on('click', function (e) {
    e.preventDefault();

    switchButton.removeClass('grid-switch__button--active');
    $(this).addClass('grid-switch__button--active');

    var thisGridType = $(this).data('grid');
    switchGridClass(thisGridType);

    currentGridType = thisGridType;
    sessionStorage.setItem('current-grid-type', thisGridType);

  });

  function switchGridClass(gridType) {
    $('.list-grid').removeClass('list-grid--4 list-grid--3 list-grid--2');
    $('.list-grid').addClass('list-grid--' + gridType);

    $('.grid-switch__button').removeClass('grid-switch__button--active');
    $('.grid-switch__button[data-grid="' + gridType + '"]').addClass('grid-switch__button--active');
  };

  // Filters

  // $('.filter__button').on('click', function(e){
  //   e.preventDefault;

  //   var $thisFilterList = $(this).next('.filter__list');

  //   var filterListH = $thisFilterList.find('>div').outerHeight(true);

  //   console.log($thisFilterList);

  //   gsap.to($thisFilterList, {height: filterListH, duration: 1})

  // });

  $('.open-filter').on('click', function (e) {
    e.preventDefault();

    $('.projects-filters > div').toggleClass('open');
  });

  // Mix It Up
  if ($('.list-grid').length) {
    var mixer = mixitup('.list-grid', {
      selectors: {
        target: '.list-grid__item'
      },
      // controls: {
      // enable: false
      // },
      animation: {
        duration: 0,
        effects: 'fade'
        // nudge: true
      },
      callbacks: {
        onMixStart: function (state, originalEvent) {
          //$('.grid').addClass('grid--hidden');
          //originalEvent.preventDefault();
          $('.list-grid').addClass('list-grid--hidden');
        },
        onMixEnd: function (state, originalEvent) {
          //$('.grid').addClass('grid--hidden');
          //originalEvent.preventDefault();
          //console.log(originalEvent);
          setTimeout(function () { $('.list-grid').removeClass('list-grid--hidden') }, 500);

        },
        // onParseFilterGroups: function(e) {
        //     console.log(e);
        // }
      },
      multifilter: {
        enable: true // enable the multifilter extension for the mixer
      },

      // load: {
      // filter: '.category-a'
      // },
    });
  }




  // Project Gallery


  const projectGallery = new Swiper('.project-gallery', {
    slidesPerView: 'auto',
    spaceBetween: 0, // adjust as needed
    loop: true,       // similar to wrapAround
    centeredSlides: false, // matches cellAlign: 'left'
    loopAdditionalSlides: 2,
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
    },
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
  });

  $('.dropdown__button').on('click', function () {

    if ($(this).hasClass('dropdown__button--close')) {
      var contentH = $(this).next('.dropdown__content').find('>div').outerHeight(true);
      gsap.set($(this).next('.dropdown__content'), { '--h': contentH + 'px' });

      $(this).removeClass('dropdown__button--close');
      $(this).addClass('dropdown__button--open');

    } else {
      gsap.set($(this).next('.dropdown__content'), { '--h': 0 + 'px' });

      $(this).addClass('dropdown__button--close');
      $(this).removeClass('dropdown__button--open');
    }

  });

  $('.component--list a').on('mouseover', function () {
    console.log('YOYOYOYOYOYOY')
    gsap.set($('.component--list a').not($(this)).parent('li'), { autoAlpha: .1 });
  }).on('mouseleave', function () {
    gsap.set($('.component--list li'), { clearProps: 'all' });
  });

  // $('[data-img]').on('mouseover', function(){
  //   var imgUrl = $(this).data('img');
  //   $('.image-bg-container').find('img').attr('src', imgUrl);

  //   //gsap.set($('.image-bg-container'), {autoAlpha: 1});
  //   $('.image-bg-container').addClass('show');
  // });

  // $('[data-img]').on('mouseleave', function(){
  //   //gsap.set($('.component--list a'), {autoAlpha: 1});
  //   //gsap.set($('.image-bg-container'), {autoAlpha: 0});
  //   $('.image-bg-container').removeClass('show');
  // });

  const newsSlider = new Swiper('.news-slider', {
    slidesPerView: 3,
    spaceBetween: 30,
  });

  marquee6k.init();


}

allScript();


