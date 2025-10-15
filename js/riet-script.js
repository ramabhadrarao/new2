
// banner right side announcement scrol
(function(){ function scroller(){
    var scroll=$('div.scroll'), height=scroll.height(), topAdj=-height-20;
      scroll.animate({'top':[topAdj, 'linear']}, 10000, function(){
          scroll.css('top', 20); scroller();
      });}
  scroller(); })();
  
// navigation on scroll
let header = document.getElementById('nav-menu');

function toggleFixedClass() {
    if (window.scrollY > 0) { // Adjust this value according to your needs
        header.classList.add('fixed-nav');
    } else {
        header.classList.remove('fixed-nav');
    }
}

window.addEventListener('scroll', toggleFixedClass);


// all academics pages student navigation

document.addEventListener('DOMContentLoaded', function() {
    var navItems = document.querySelectorAll('.all-depatments-left-side-nav ul li');

    navItems.forEach(function(item) {
        item.addEventListener('click', function() {
            // Remove active class from all other items
            navItems.forEach(function(item) {
                item.classList.remove('active');
            });

            // Add active class to the clicked item
            this.classList.add('active');
        });
    });
});


//when ever click Next in events & news section if moves to next card
document.addEventListener("DOMContentLoaded", function() {
    const eventCards = document.querySelectorAll('.events-cards-sec-card');
    let currentIndex = 0;

    document.getElementById('nextButton').addEventListener('click', function(e) {
        e.preventDefault();

        // Hide the current active card
        eventCards[currentIndex].classList.remove('active');

        // Increment currentIndex and ensure it loops back to 0 when it reaches the last card
        currentIndex = (currentIndex + 1) % eventCards.length;

        // Show the next card by adding the 'active' class
        eventCards[currentIndex].classList.add('active');
    });
});


// banner image sm device owl carousel
$('.banner-carousel').owlCarousel({
    loop:true,
    margin:0,
    autoplay:true,
    nav:false,
    dots:false,
    mouseDrag:true,
    autoplayTimeout:2000,
    responsive:{
        0:{
            items:1
        },
        600:{
            items:1
        },
        1000:{
            items:1
        }
    }
})

