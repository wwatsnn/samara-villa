import './bootstrap';

import AOS from "aos";
import "aos/dist/aos.css";

import Swiper from 'swiper';
import { Navigation, Pagination } from 'swiper/modules';

import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';

Swiper.use([Navigation, Pagination]);

document.addEventListener("DOMContentLoaded", () => {

    const aroundSwiper = document.querySelector(".aroundSwiper");

    if (aroundSwiper) {

        new Swiper(".aroundSwiper", {

            modules: [Navigation, Pagination],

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

});

const navbar = document.getElementById("navbar");
const container = document.getElementById("navbar-container");
const logo = document.getElementById("navbar-logo");
const booking = document.getElementById("booking-button");
const navLinks = document.querySelectorAll(".nav-link");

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

        logo.classList.replace("h-16", "h-12");

        booking.classList.remove("px-7","py-3");

        booking.classList.add(
            "px-5",
            "py-2",
            "text-sm"
        );

        navLinks.forEach(link => {

            link.classList.remove("text-white");

            link.classList.add("text-gray-800","text-[15px]");

        });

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
            "py-3"
        );

        container.classList.add("max-w-7xl");

        logo.classList.replace("h-12","h-16");

        booking.classList.remove(
            "px-5",
            "py-2",
            "text-sm"
        );

        booking.classList.add(
            "px-7",
            "py-3"
        );

        navLinks.forEach(link => {

            link.classList.remove("text-gray-800","text-[15px]");

            link.classList.add("text-white");

        });

    }

});

AOS.init({

    duration: 800,

    easing: "ease-out-cubic",

    once: true,

    offset: 120,

});