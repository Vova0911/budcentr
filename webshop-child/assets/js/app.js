addEventListener("DOMContentLoaded", (event) => {

    $window = $(window);
    $body = $('body');
    $window.scroll(function () {
        if ($window.scrollTop() > $('.ws-masthead-lvl2').position().top ) {
            $('.ws-masthead-lvl2').addClass('scroll');
        } else {
            $('.ws-masthead-lvl2').removeClass('scroll');
        }
    })

    
    const containers2 = document.querySelectorAll(".last-news");
    const options2 = { infinite: false, dots: false};

    if(containers2){
        containers2.forEach(container => {
            new Carousel(container, options2);
        })
    }
    // ------------------ carousel------------------
    const containers = document.querySelectorAll('#album-wrap');
    const options = { Dots: false };

    Fancybox.bind('[data-fancybox]', {
        //
    });

    containers.forEach((container) => {
        const images = container.querySelectorAll('img');
        images.forEach((image) => {
            image.setAttribute('loading', 'lazy'); // Add lazy loading to the image
        });

        new Carousel(container, options, { Thumbs });
    });

	const containerBanner = document.getElementById("myCarousel");
	if( containerBanner ) {
		const optionsBanner = {
			Autoplay: {
				timeout: 3000,
			},
		};

		new Carousel(containerBanner, optionsBanner, { Autoplay });	   
	}
   
	
// 	js-slider-menu
// 	
// 	
 	const containers3 = document.querySelectorAll("#js-id-slider-menu");
	if(containers3){
		const containerBanner3 = document.getElementById("js-id-slider-menu");
		const optionsBanner3 = {
// 			Autoplay: {
// 				timeout: 3000,
// 			},
		};
		new Carousel(containerBanner3, optionsBanner3, {  });
// 		new Carousel(containerBanner3, optionsBanner3, { Autoplay });
	}
	
 
});


