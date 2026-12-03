document.addEventListener("DOMContentLoaded", function () {

    let lastScroll = 0;

    const navbar = document.getElementById("mainNavbar");

    window.addEventListener("scroll", function () {

        const currentScroll = window.scrollY;

        if (currentScroll <= 0)
        {
            navbar.classList.remove("navbar-hidden");
            return;
        }

        if (currentScroll > lastScroll && currentScroll > 100)
        {
            // Scrolling down
            navbar.classList.add("navbar-hidden");
        }
        else if (currentScroll < lastScroll)
        {
            // Scrolling up
            navbar.classList.remove("navbar-hidden");
        }

        lastScroll = currentScroll;

        if(currentScroll > 10)
        {
            navbar.classList.add("navbar-scrolled");
        }
        else
        {
            navbar.classList.remove("navbar-scrolled");
        }

    });

});