import './bootstrap';

import AOS from "aos";
import "aos/dist/aos.css";

import Swiper from "swiper";
import { Navigation, Pagination } from "swiper/modules";

import "swiper/css";
import "swiper/css/navigation";
import "swiper/css/pagination";

Swiper.use([Navigation, Pagination]);

document.addEventListener("DOMContentLoaded", () => {

    // =====================================
    // AROUND SWIPER
    // =====================================

    const aroundSwiper = document.querySelector(".aroundSwiper");

    if (aroundSwiper) {

        new Swiper(".aroundSwiper", {

            loop: true,

            speed: 700,

            grabCursor: true,

            spaceBetween: 30,

            navigation: {
                nextEl: ".around-next",
                prevEl: ".around-prev",
            },

            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },

            breakpoints: {
                0: {
                    slidesPerView: 1,
                },
                768: {
                    slidesPerView: 2,
                },
                1200: {
                    slidesPerView: 3,
                }
            }

        });

    }

    // =====================================
    // NAVBAR ELEMENTS
    // =====================================

    const navbar = document.getElementById("navbar");
    const container = document.getElementById("navbar-container");
    const logo = document.getElementById("navbar-logo");
    const booking = document.getElementById("booking-button");
    const navLinks = document.querySelectorAll(".nav-link");

    const menuToggle = document.getElementById("menu-toggle");
    const mobileMenu = document.getElementById("mobile-menu");
    const menuIcon = menuToggle?.querySelector("i");

    // =====================================
    // SCROLL NAVBAR (HANYA SATU)
    // =====================================

    window.addEventListener("scroll", () => {

        if (window.scrollY > 80) {

            navbar.classList.add("top-5");

            container.classList.remove("max-w-7xl");
            container.classList.add(
                "max-w-[1080px]",
                "bg-white/85",
                "backdrop-blur-xl",
                "rounded-full",
                "shadow-2xl",
                "border",
                "border-white/60",
                "px-7",
                "py-[10px]"
            );

            // Perbaikan logo - gunakan class yang benar
            logo.classList.remove("h-10", "lg:h-16");
            logo.classList.add("h-8", "lg:h-12");

            booking?.classList.remove("px-7", "py-3");
            booking?.classList.add("px-5", "py-2", "text-sm");

            navLinks.forEach(link => {
                link.classList.remove("text-white");
                link.classList.add("text-gray-800", "text-[15px]");
            });

            menuToggle?.classList.remove("text-white");
            menuToggle?.classList.add("text-gray-800");

        } else {

            navbar.classList.remove("top-5");

            container.classList.remove(
                "max-w-[1080px]",
                "bg-white/85",
                "backdrop-blur-xl",
                "rounded-full",
                "shadow-2xl",
                "border",
                "border-white/60",
                "px-7",
                "py-[10px]"
            );
            container.classList.add("max-w-7xl");

            // Kembalikan logo
            logo.classList.remove("h-8", "lg:h-12");
            logo.classList.add("h-10", "lg:h-16");

            booking?.classList.remove("px-5", "py-2", "text-sm");
            booking?.classList.add("px-7", "py-3");

            navLinks.forEach(link => {
                link.classList.remove("text-gray-800", "text-[15px]");
                link.classList.add("text-white");
            });

            menuToggle?.classList.remove("text-gray-800");
            menuToggle?.classList.add("text-white");

        }

    });

    // =====================================
    // MOBILE DROPDOWN MENU
    // =====================================

    if (menuToggle && mobileMenu) {

        // Setup awal untuk dropdown animation
        mobileMenu.style.maxHeight = '0';
        mobileMenu.style.overflow = 'hidden';
        mobileMenu.style.transition = 'max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s ease';
        mobileMenu.style.opacity = '0';

        menuToggle.addEventListener("click", () => {

            const isHidden = mobileMenu.classList.contains("hidden");

            if (isHidden) {
                // Buka menu
                mobileMenu.classList.remove("hidden");
                // Force reflow
                void mobileMenu.offsetHeight;
                mobileMenu.style.maxHeight = mobileMenu.scrollHeight + 'px';
                mobileMenu.style.opacity = '1';

                menuIcon?.classList.remove("fa-bars");
                menuIcon?.classList.add("fa-xmark");

                document.body.classList.add("overflow-hidden");

            } else {
                // Tutup menu
                mobileMenu.style.maxHeight = '0';
                mobileMenu.style.opacity = '0';

                setTimeout(() => {
                    mobileMenu.classList.add("hidden");
                }, 400);

                menuIcon?.classList.remove("fa-xmark");
                menuIcon?.classList.add("fa-bars");

                document.body.classList.remove("overflow-hidden");
            }

        });

        // Tutup menu saat link diklik
        document.querySelectorAll(".mobile-link").forEach(link => {

            link.addEventListener("click", () => {

                mobileMenu.style.maxHeight = '0';
                mobileMenu.style.opacity = '0';

                setTimeout(() => {
                    mobileMenu.classList.add("hidden");
                }, 400);

                menuIcon?.classList.remove("fa-xmark");
                menuIcon?.classList.add("fa-bars");

                document.body.classList.remove("overflow-hidden");

            });

        });

        // Tutup menu saat scroll
        window.addEventListener("scroll", () => {

            if (!mobileMenu.classList.contains("hidden")) {

                mobileMenu.style.maxHeight = '0';
                mobileMenu.style.opacity = '0';

                setTimeout(() => {
                    mobileMenu.classList.add("hidden");
                }, 400);

                menuIcon?.classList.remove("fa-xmark");
                menuIcon?.classList.add("fa-bars");

                document.body.classList.remove("overflow-hidden");

            }

        });

    }

    // =====================================
    // AOS
    // =====================================

    AOS.init({

        duration: 800,
        easing: "ease-out-cubic",
        once: true,
        offset: 120,

    });

});