document.addEventListener('DOMContentLoaded', function () {

    // Add a solid background to the navbar once the page is scrolled,
    // so it stays readable over any hero image.
    const navbar = document.querySelector('.navbar');

    if (navbar) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 40) {
                navbar.style.background = 'rgba(26,26,26,.97)';
            } else {
                navbar.style.background = 'rgba(26,26,26,.85)';
            }
        });
    }

    // Auto-fill the "check-out" minimum date whenever "check-in" changes,
    // so a guest can never accidentally pick a check-out before check-in.
    const checkIn = document.querySelector('input[name="check_in"]');
    const checkOut = document.querySelector('input[name="check_out"]');

    if (checkIn && checkOut) {
        checkIn.addEventListener('change', function () {
            checkOut.min = checkIn.value;
        });
    }

});
