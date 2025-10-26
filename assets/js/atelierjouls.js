function allScript(){

    const target = document.querySelector('.main-title');
    const results = Splitting({ target: target, by: 'chars' });
    var chars = $('.main-title').find('.char');

    var HomeOpenAnim = gsap.timeline({paused: true, delay: 1.5, onComplete: playHeaderCarousel});

    // gsap.set('.header__gallery', {clipPath:"polygon(60% 0%, 100% 0%, 100% 100%, 40% 100%)"});

    HomeOpenAnim.from(chars, {
            duration: .5, 
            opacity: 0,
            y: '50%',
            scale: .75,
            rotation: 2,
            // fontVariationSettings: '"wght" 100',
            //x: 10,
            ease:"Power4.easeOut", 
            stagger: 0.035})
        .to('.header__gallery', {clipPath:"polygon(60% 0%, 100% 0%, 100% 100%, 40% 100%)", webkitClipPath:"polygon(60% 0%, 100% 0%, 100% 100%, 40% 100%)", duration: 1, ease: Expo.easeIn}, "-=1", "open")
        .to('.header__gallery',{clipPath:"polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)", webkitClipPath:"polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)", duration: 1.5, ease: Expo.easeOut})
        .from('.header__carousel', {x: '100px', duration: 3.5, ease: Expo.easeOut}, '-=2'); 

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
    
    function playHeaderCarousel(){
        headerCarousel.flickity('playPlayer');
    };

    $('.header__gallery').on('mouseleave', function(){
      // gsap.to($(this), {clipPath:"polygon(75% 0%, 100% 0%, 100% 100%, 75% 100%)", duration: .5, delay: .5})
      //if(!navIsOpen){
            gsap.to($(this), {clipPath:"polygon(50% 0%, 100% 0%, 100% 100%, 75% 100%)", duration: 1, delay: 0, ease: Expo.easeInOut});
            gsap.to('.header__carousel', {x: '100px', duration: 1, ease: Expo.easeInOut})
         //}
    });
    
    $('.header__gallery').on('mouseover', function(){
      gsap.to($(this), {clipPath:"polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)", duration: 1, delay: 0, ease: Expo.easeInOut});
      gsap.to('.header__carousel', {x: '0px', duration: 1, ease: Expo.easeInOut})
    });

    $('.header__prev-next button').on('click', function(){
      if($(this).hasClass('next')){
        headerCarousel.flickity('next');
      } else {
        headerCarousel.flickity('previous');
      };
    });

    // Top Bar

    $(window).on('scroll', function(){
	
      var viewportHeight = window.innerHeight;
      
      var y = window.scrollY,
          opacity = gsap.utils.mapRange(0, viewportHeight / 2, 1, .1, y) >= .1 ? gsap.utils.mapRange(0, viewportHeight / 2, 1, .1, y) : .1,
          scale = gsap.utils.mapRange(0, viewportHeight / 2, 1, .5, y);
          rotationX = gsap.utils.mapRange(0, viewportHeight / 2, 0, 90, y)


          console.log(opacity);
      
      gsap.to($('.header--project h1'), {y: y / 10, rotationX: rotationX, z: -rotationX * 2, autoAlpha: opacity, duration: .2});
      gsap.to($('.scroll-to'), {autoAlpha: opacity, duration: .2});
      
      
      if(y > viewportHeight/2){
        $('.top-bar').addClass('top-bar--scrolled');
      } else {
        $('.top-bar').removeClass('top-bar--scrolled');
      }
    });

    // Scroll to gsap

    $('.scroll-to').on('click', function(e){
      e.preventDefault();

      var thisHash = $(this).attr('href');

      gsap.to(window, {duration: 1, scrollTo: {y: thisHash, offsetY: 200}, ease: "power2"});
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

    $('.item__link').on('mouseover mousmove', function(e){
      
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

    $('.item__link').on('mouseleave', function(e){
      console.log('leave');
      $('.title-list__item').removeClass('title-list__item--active');
      // gsap.to($('.item__link').parent().find('.item__img'), 1, {autoAlpha: 1, ease: "power4.inOut"});
      $('.list-grid__item').removeClass('list-grid__item--hidden');
    });

    $('.item__link').on('click', function(){
      var thisProjectName = $(this).find('.item__title').html();
      $('.curtain').find('.curtain__title').remove();
      $('.curtain').prepend('<h3 class="curtain__title">'+ thisProjectName +'</h3>');
    });

    // Switch grid type
    
    var switchButton = $('.grid-switch__button');
    var currentGridType = 4;

    if(sessionStorage.getItem('current-grid-type') != null){
      switchGridClass(sessionStorage.getItem('current-grid-type'))
      
    }

    switchButton.on('click', function(e){
      e.preventDefault();

      switchButton.removeClass('grid-switch__button--active');
      $(this).addClass('grid-switch__button--active');

      var thisGridType = $(this).data('grid');
      switchGridClass(thisGridType);

      currentGridType = thisGridType;
      sessionStorage.setItem('current-grid-type', thisGridType);

    });

    function switchGridClass(gridType){
      $('.list-grid').removeClass('list-grid--4 list-grid--3 list-grid--2');
      $('.list-grid').addClass('list-grid--' + gridType);

      $('.grid-switch__button').removeClass('grid-switch__button--active');
      $('.grid-switch__button[data-grid="'+ gridType +'"]').addClass('grid-switch__button--active');
    };

    // Filters

    // $('.filter__button').on('click', function(e){
    //   e.preventDefault;

    //   var $thisFilterList = $(this).next('.filter__list');

    //   var filterListH = $thisFilterList.find('>div').outerHeight(true);

    //   console.log($thisFilterList);

    //   gsap.to($thisFilterList, {height: filterListH, duration: 1})

    // });

    $('.open-filter').on('click', function(e){
      e.preventDefault();

      $('.projects-filters > div').toggleClass('open');
    });

    // Mix It Up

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
      // controls: {
      // enable: false
      // },
      // animation: {
      // effects: 'translateY(-100px)'
      // },
      // callbacks: {
      // onMixStart: function(state, futureState) {
      // $('.grid').addClass('grid--hidden');
      // },
      // onMixEnd: function(){
      // $('.grid').removeClass('grid--hidden');
      // }
      // },
      callbacks: {
        onMixStart: function(state, originalEvent){
          //$('.grid').addClass('grid--hidden');
          //originalEvent.preventDefault();
          $('.list-grid').addClass('list-grid--hidden');
        },
        onMixEnd: function(state, originalEvent){
          //$('.grid').addClass('grid--hidden');
          //originalEvent.preventDefault();
          //console.log(originalEvent);
          setTimeout(function(){ $('.list-grid').removeClass('list-grid--hidden') }, 500);
          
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

  // Project Gallery

  var projectGallery = $('.project-gallery').flickity({
    // options
    cellAlign: 'left',
    contain: true,
    wrapAround: true,
  });

}

allScript();


