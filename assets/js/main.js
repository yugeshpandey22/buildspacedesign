// assets/js/main.js

document.addEventListener('DOMContentLoaded', function() {
    
    // Sticky Header
    const header = document.querySelector('.site-header');
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 100) {
            header.classList.add('sticky');
        } else {
            header.classList.remove('sticky');
        }
    });

    // Mobile Menu Toggle (Basic implementation)
    const mobileBtn = document.querySelector('.mobile-menu-btn');
    const navLinks = document.querySelector('.nav-links');
    const navCta = document.querySelector('.nav-cta');
    
    if (mobileBtn) {
        mobileBtn.addEventListener('click', function(e) {
            e.stopPropagation(); // Prevent document click from immediately closing it
            navLinks.classList.toggle('active');
            if (navCta) navCta.classList.toggle('active');
            
            if (navLinks.classList.contains('active')) {
                mobileBtn.innerHTML = '<i class="fa-solid fa-xmark"></i>';
            } else {
                mobileBtn.innerHTML = '<i class="fa-solid fa-bars"></i>';
            }
        });

        // Close menu when clicking anywhere outside
        document.addEventListener('click', function(e) {
            if (navLinks && navLinks.classList.contains('active')) {
                if (!navLinks.contains(e.target) && !mobileBtn.contains(e.target)) {
                    navLinks.classList.remove('active');
                    if (navCta) navCta.classList.remove('active');
                    mobileBtn.innerHTML = '<i class="fa-solid fa-bars"></i>';
                }
            }
        });
        
        // Prevent clicks inside the menu from closing it
        if (navLinks) {
            navLinks.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }
    }

    // Set Active Link Based on Current URL
    const currentUrl = window.location.href;
    const navItems = document.querySelectorAll('.nav-item');
    
    navItems.forEach(item => {
        if (item.href === currentUrl) {
            item.classList.add('active');
        }
    });

});
