const init = () => {
    console.log('reload scripts')
    
}

barba.init({
    debug: true,
    transitions: [
      {
        name: "switch",
        leave({ current, next }) {
            console.log(current, next)
          return new Promise(resolve => {
            const openCurtain = gsap.timeline({paused: true, onComplete() {current.container.remove() 
                resolve() } 
            })
  
            openCurtain
            .set('.curtain', {clipPath:"polygon(0% 0%, 0% 0%, 0% 100%, 0% 100%)", webkitClipPath:"polygon(0% 0%, 0% 0%, 0% 100%, 0% 100%)"})
            .to('.curtain', {clipPath:"polygon(0% 0%, 45% 0%, 55% 100%, 0% 100%)", webkitClipPath:"polygon(0% 0%, 45% 0%, 55% 100%, 0% 100%)", duration: 1, ease: Expo.easeIn})
            .to('.curtain', {clipPath:"polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)", webkitClipPath:"polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)", duration: 1.5, ease: Expo.easeOut})

            openCurtain.play();

          })

        },
        beforeLeave({ next }) {
          //gsap.set(next.container, { opacity: "0" })
          //gsap.set('.curtain-white', {autoAlpha: 1, display: 'block'})
        },
        enter({ next }) {
            
            console.log('enter')

            window.scroll(0, 0)
  
            return new Promise(resolve => {
            const closeCurtain = new gsap.timeline({paused: true, onComplete() {resolve(); init();}})

            closeCurtain
            .to('.curtain', {clipPath:"polygon(55% 0%, 100% 0%, 100% 100%, 45% 100%)", webkitClipPath:"polygon(55% 0%, 100% 0%, 100% 100%, 45% 100%)", duration: 1, ease: Expo.easeIn})
            .to('.curtain', {clipPath:"polygon(100% 0%, 100% 0%, 100% 100%, 100% 100%)", webkitClipPath:"polygon(100% 0%, 100% 0%, 100% 100%, 100% 100%)", duration: 1.5, ease: Expo.easeOut})
            .set('.curtain', {clipPath: 'polygon(0% 0%, 0% 0%, 0% 100%, 0% 100%)'})
            
            closeCurtain.play();

            allScript();

          })
        }
      }
    ],
    views: [{
        namespace: "home",
        beforeEnter() {
            //bodyTag.classList.add("project")
            $('body').addClass("home");
            console.log('entering home');
            //$('.curtain').find('.curtain__title').remove();
        },
        enter() {
            // $('.curtain-white').remove();
            
        },
        afterLeave() {
            // bodyTag.classList.remove("project")
            $('body').removeClass("home")
            console.log('leaving home')
        }
    },
    {
        namespace: "projects",
        beforeEnter() {
            //bodyTag.classList.add("project")
            $('body').addClass("projects")
            console.log('entering projects')
        },
        afterEnter() {
            console.log('project page entered');
            $('.project-gallery').addClass('project-gallery--in-view');
            $('.curtain').find('.curtain__title').remove();
        },
        afterLeave() {
            // bodyTag.classList.remove("project")
            $('body').removeClass("projects")
            console.log('leaving projects')
        }
    }]
})