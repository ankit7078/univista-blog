/**
 * Univista EdTech - Minimal Blog Theme - Main JavaScript
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Mobile Menu & Navigation Toggle
    const menuToggle = document.querySelector('.mobile-menu-toggle');
    const primaryNav = document.querySelector('.primary-navigation');
    const searchBar = document.querySelector('.header-search-bar');
    const searchToggle = document.querySelector('.search-toggle-btn');
    const searchCloseBtn = document.getElementById('searchCloseBtn');

    if (menuToggle && primaryNav) {
        menuToggle.addEventListener('click', function () {
            const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
            menuToggle.setAttribute('aria-expanded', !isExpanded);
            primaryNav.classList.toggle('is-open');

            // Close search bar if opening menu
            if (searchBar && searchBar.classList.contains('active')) {
                searchBar.classList.remove('active');
            }
        });
    }

    // 2. Dropdown Submenu Handler (Mobile Accordion + Desktop Click Toggle)
    const parentMenuItems = document.querySelectorAll('.univista-menu .menu-item-has-children');
    parentMenuItems.forEach(function (item) {
        const link = item.querySelector(':scope > a');
        if (link) {
            link.addEventListener('click', function (e) {
                const href = link.getAttribute('href');
                const isHashLink = !href || href === '#' || href.startsWith('#');

                if (window.innerWidth <= 992) {
                    // Mobile viewport: toggle submenu accordion
                    if (isHashLink) {
                        e.preventDefault();
                    }
                    item.classList.toggle('mobile-submenu-open');
                } else {
                    // Desktop viewport: toggle dropdown on click if hash link
                    if (isHashLink) {
                        e.preventDefault();
                        const wasOpen = item.classList.contains('is-open');
                        // Close any other open dropdowns
                        parentMenuItems.forEach(function (other) {
                            if (other !== item) other.classList.remove('is-open');
                        });
                        item.classList.toggle('is-open', !wasOpen);
                    }
                }
            });
        }
    });

    // Close desktop dropdowns when clicking outside
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.univista-menu')) {
            parentMenuItems.forEach(function (item) {
                item.classList.remove('is-open');
            });
        }
    });

    // 3. Header Search Bar Toggle & Close
    function openSearch() {
        if (!searchBar) return;
        searchBar.classList.add('active');
        const searchInput = searchBar.querySelector('input[type="search"]');
        if (searchInput) {
            setTimeout(function () {
                searchInput.focus();
            }, 100);
        }
        // Close mobile nav if search opened
        if (primaryNav && primaryNav.classList.contains('is-open')) {
            primaryNav.classList.remove('is-open');
            if (menuToggle) {
                menuToggle.setAttribute('aria-expanded', 'false');
            }
        }
    }

    function closeSearch() {
        if (!searchBar) return;
        searchBar.classList.remove('active');
    }

    if (searchToggle && searchBar) {
        searchToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            if (searchBar.classList.contains('active')) {
                closeSearch();
            } else {
                openSearch();
            }
        });
    }

    if (searchCloseBtn) {
        searchCloseBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            closeSearch();
        });
    }

    // Close search on Escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && searchBar && searchBar.classList.contains('active')) {
            closeSearch();
        }
    });

    // Close mobile nav when resizing to desktop
    window.addEventListener('resize', function () {
        if (window.innerWidth > 992) {
            if (primaryNav && primaryNav.classList.contains('is-open')) {
                primaryNav.classList.remove('is-open');
                if (menuToggle) {
                    menuToggle.setAttribute('aria-expanded', 'false');
                }
            }
            parentMenuItems.forEach(function (item) {
                item.classList.remove('mobile-submenu-open');
            });
        }
    });

    // 4. Reading Progress Bar (on single posts)
    const progressBar = document.querySelector('.reading-progress-bar');
    if (progressBar) {
        window.addEventListener('scroll', function () {
            const totalHeight = document.documentElement.scrollHeight - window.innerHeight;
            if (totalHeight > 0) {
                const scrolled = (window.scrollY / totalHeight) * 100;
                progressBar.style.width = Math.min(100, Math.max(0, scrolled)) + '%';
            }
        });
    }

    // 4. FAQ Accordion Handler (Smooth Toggle & Single-Open Option)
    const faqDetails = document.querySelectorAll('.faq-accordion details, .blog-faq-section details, .wp-block-details');
    faqDetails.forEach(function (detail) {
        const summary = detail.querySelector('summary');
        if (summary) {
            summary.addEventListener('click', function () {
                // If this is an accordion group, close other open sibling details in the same container
                const parentGroup = detail.closest('.faq-accordion') || detail.closest('.blog-faq-section');
                if (parentGroup && !detail.open) {
                    const openedSiblings = parentGroup.querySelectorAll('details[open]');
                    openedSiblings.forEach(function (sibling) {
                        if (sibling !== detail) {
                            sibling.removeAttribute('open');
                            sibling.classList.remove('is-open');
                        }
                    });
                }
                setTimeout(function () {
                    detail.classList.toggle('is-open', detail.open);
                }, 10);
            });
        }
    });

    // 5. Back To Top Button & Floating Circular Button
    const floatingTopBtn = document.getElementById('floatingBackToTop');
    const backToTopBtn = document.querySelector('.back-to-top-btn');

    function toggleBackToTop() {
        if (floatingTopBtn) {
            if (window.scrollY > 250) {
                floatingTopBtn.classList.add('is-visible');
            } else {
                floatingTopBtn.classList.remove('is-visible');
            }
        }
    }

    window.addEventListener('scroll', toggleBackToTop, { passive: true });
    toggleBackToTop();

    if (floatingTopBtn) {
        floatingTopBtn.addEventListener('click', function () {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    if (backToTopBtn) {
        backToTopBtn.addEventListener('click', function (e) {
            if (e.target.closest('.back-to-top-btn')) {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }
        });
    }
});
