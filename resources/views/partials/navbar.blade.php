<nav id="navbar" class="fixed top-0 left-0 w-full z-50 transition-all duration-500">

    <div id="navbar-container"

    class="max-w-7xl mx-auto flex items-center justify-between px-10 py-6 transition-all duration-500 ease-in-out">

        <!-- Logo -->
        <a href="#beranda">
            <img id="navbar-logo" src="{{ asset('images/logo.png') }}" alt="Samara Villa" class="h-8 lg:h-14 transition-all duration-500">
        </a>

        <!-- Desktop Menu -->
        <ul class="hidden lg:flex items-center gap-8 font-medium">
            <li>
                <a href="#beranda" data-section="beranda" class="nav-link text-white relative group text-sm lg:text-base">
                    Beranda
                    <span class="nav-indicator absolute left-0 -bottom-2 h-[2px] w-0 bg-[#01633C] rounded-full transition-all duration-300 group-hover:w-full"></span>
                </a>
            </li>
            <li>
                <a href="#about" data-section="about" class="nav-link text-white relative group text-sm lg:text-base">
                    About
                    <span class="nav-indicator absolute left-0 -bottom-2 h-[2px] w-0 bg-[#01633C] rounded-full transition-all duration-300 group-hover:w-full"></span>
                </a>
            </li>
            <li>
                <a href="#rooms" data-section="rooms" class="nav-link text-white relative group text-sm lg:text-base">
                    Rooms
                    <span class="nav-indicator absolute left-0 -bottom-2 h-[2px] w-0 bg-[#01633C] rounded-full transition-all duration-300 group-hover:w-full"></span>
                </a>
            </li>
            <li>
                <a href="#gallery" data-section="gallery" class="nav-link text-white relative group text-sm lg:text-base">
                    Gallery
                    <span class="nav-indicator absolute left-0 -bottom-2 h-[2px] w-0 bg-[#01633C] rounded-full transition-all duration-300 group-hover:w-full"></span>
                </a>
            </li>
            <li>
                <a href="#facilities" data-section="facilities" class="nav-link text-white relative group text-sm lg:text-base">
                    Facilities
                    <span class="nav-indicator absolute left-0 -bottom-2 h-[2px] w-0 bg-[#01633C] rounded-full transition-all duration-300 group-hover:w-full"></span>
                </a>
            </li>
            <li>
                <a href="#around" data-section="around" class="nav-link text-white relative group text-sm lg:text-base">
                    Around
                    <span class="nav-indicator absolute left-0 -bottom-2 h-[2px] w-0 bg-[#01633C] rounded-full transition-all duration-300 group-hover:w-full"></span>
                </a>
            </li>
            <li>
                <a href="#contact" data-section="contact" class="nav-link text-white relative group text-sm lg:text-base">
                    Contact
                    <span class="nav-indicator absolute left-0 -bottom-2 h-[2px] w-0 bg-[#01633C] rounded-full transition-all duration-300 group-hover:w-full"></span>
                </a>
            </li>
        </ul>

        <!-- Mobile Menu Button -->
        <button id="menu-toggle" class="lg:hidden flex items-center justify-center w-9 h-9 text-white text-lg rounded-lg transition duration-300 z-50">
            <i class="fa-solid fa-bars"></i>
        </button>

        <!-- Booking Button Desktop -->
        <a href="#booking" id="booking-button" class="hidden lg:inline-flex bg-[#01633C] hover:bg-[#014F31] text-white font-semibold px-6 py-2.5 rounded-full transition-all duration-300 hover:-translate-y-1 hover:shadow-xl text-sm">
            Booking Now
        </a>
    </div>

    <!-- ===== MOBILE DROPDOWN MENU ===== -->
    <div id="mobile-menu" class="lg:hidden hidden absolute top-full left-0 w-full bg-white/95 backdrop-blur-md shadow-2xl border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-5 py-4">
            <ul class="flex flex-col gap-1">
                <li>
                    <a href="#beranda" data-section="beranda" class="mobile-link block px-4 py-2.5 text-gray-700 hover:text-[#01633C] hover:bg-green-50 rounded-lg font-medium transition-all duration-300 text-sm">
                        <i class="fa-solid fa-house mr-3 text-[#01633C]"></i> Beranda
                    </a>
                </li>
                <li>
                    <a href="#about" data-section="about" class="mobile-link block px-4 py-2.5 text-gray-700 hover:text-[#01633C] hover:bg-green-50 rounded-lg font-medium transition-all duration-300 text-sm">
                        <i class="fa-solid fa-info-circle mr-3 text-[#01633C]"></i> About
                    </a>
                </li>
                <li>
                    <a href="#rooms" data-section="rooms" class="mobile-link block px-4 py-2.5 text-gray-700 hover:text-[#01633C] hover:bg-green-50 rounded-lg font-medium transition-all duration-300 text-sm">
                        <i class="fa-solid fa-bed mr-3 text-[#01633C]"></i> Rooms
                    </a>
                </li>
                <li>
                    <a href="#gallery" data-section="gallery" class="mobile-link block px-4 py-2.5 text-gray-700 hover:text-[#01633C] hover:bg-green-50 rounded-lg font-medium transition-all duration-300 text-sm">
                        <i class="fa-solid fa-images mr-3 text-[#01633C]"></i> Gallery
                    </a>
                </li>
                <li>
                    <a href="#facilities" data-section="facilities" class="mobile-link block px-4 py-2.5 text-gray-700 hover:text-[#01633C] hover:bg-green-50 rounded-lg font-medium transition-all duration-300 text-sm">
                        <i class="fa-solid fa-concierge-bell mr-3 text-[#01633C]"></i> Facilities
                    </a>
                </li>
                <li>
                    <a href="#around" data-section="around" class="mobile-link block px-4 py-2.5 text-gray-700 hover:text-[#01633C] hover:bg-green-50 rounded-lg font-medium transition-all duration-300 text-sm">
                        <i class="fa-solid fa-location-dot mr-3 text-[#01633C]"></i> Around
                    </a>
                </li>
                <li>
                    <a href="#contact" data-section="contact" class="mobile-link block px-4 py-2.5 text-gray-700 hover:text-[#01633C] hover:bg-green-50 rounded-lg font-medium transition-all duration-300 text-sm">
                        <i class="fa-solid fa-envelope mr-3 text-[#01633C]"></i> Contact
                    </a>
                </li>
                <li class="mt-1 pt-2 border-t border-gray-100">
                    <a href="#booking" class="mobile-link block px-4 py-2.5 bg-[#01633C] hover:bg-[#014F31] text-white text-center font-semibold rounded-lg transition-all duration-300 text-sm">
                        <i class="fa-solid fa-calendar-check mr-2"></i> Booking Now
                    </a>
                </li>
            </ul>
        </div>
    </div>

</nav>