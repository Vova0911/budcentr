jQuery(function($) {

    document.addEventListener('wheel', function(e) {

        let el = e.target.closest('.f-carousel__viewport');
        if (!el) return;

        if (Math.abs(e.deltaY) > Math.abs(e.deltaX)) {
            window.scrollBy({
                top: e.deltaY
            });
        }

    }, { passive: true });

});


