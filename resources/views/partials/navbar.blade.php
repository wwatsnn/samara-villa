<nav id="navbar"
    class="fixed top-0 left-0 w-full z-50 transition-all duration-500">

    <div id="navbar-container"
    class="max-w-7xl mx-auto flex items-center justify-between px-10 py-6 transition-all duration-500 ease-in-out">

        <!-- Logo -->
        <a href="#beranda">

            <img id="navbar-logo"
                src="{{ asset('images/logo.png') }}"
                alt="Samara Villa"
                class="h-16 transition-all duration-500">

        </a>

        <!-- Menu -->
        <ul class="hidden lg:flex items-center gap-10 font-medium">

            <li>
                <a href="#beranda" data-section="beranda" class="nav-link text-white relative group">
                    Beranda
                    <span class="nav-indicator absolute left-0 -bottom-2 h-[2px] w-0 bg-[#01633C] rounded-full transition-all duration-300 group-hover:w-full"></span>
                </a>
            </li>

            <li>
                <a href="#about" data-section="about" class="nav-link text-white relative group">
                    About
                    <span class="nav-indicator absolute left-0 -bottom-2 h-[2px] w-0 bg-[#01633C] rounded-full transition-all duration-300 group-hover:w-full"></span>
                </a>
            </li>

            <li>
                <a href="#rooms" data-section="rooms" class="nav-link text-white relative group">
                    Rooms
                    <span class="nav-indicator absolute left-0 -bottom-2 h-[2px] w-0 bg-[#01633C] rounded-full transition-all duration-300 group-hover:w-full"></span>
                </a>
            </li>

            <li>
                <a href="#gallery" data-section="gallery" class="nav-link text-white relative group">
                    Gallery
                    <span class="nav-indicator absolute left-0 -bottom-2 h-[2px] w-0 bg-[#01633C] rounded-full transition-all duration-300 group-hover:w-full"></span>
                </a>
            </li>

            <li>
                <a href="#facilities" data-section="facilities" class="nav-link text-white relative group">
                    Facilities
                    <span class="nav-indicator absolute left-0 -bottom-2 h-[2px] w-0 bg-[#01633C] rounded-full transition-all duration-300 group-hover:w-full"></span>
                </a>
            </li>

            <li>
                <a href="#around" data-section="around" class="nav-link text-white relative group">
                    Around
                    <span class="nav-indicator absolute left-0 -bottom-2 h-[2px] w-0 bg-[#01633C] rounded-full transition-all duration-300 group-hover:w-full"></span>
                </a>
            </li>

            <li>
                <a href="#contact" data-section="contact" class="nav-link text-white relative group">
                    Contact
                    <span class="nav-indicator absolute left-0 -bottom-2 h-[2px] w-0 bg-[#01633C] rounded-full transition-all duration-300 group-hover:w-full"></span>
                </a>
            </li>

        </ul>

        <!-- Button -->
        <a href="#booking"
            id="booking-button"
            class="bg-[#01633C] hover:bg-[#014F31] text-white font-semibold px-7 py-3 rounded-full transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">

            Booking Now

        </a>

    </div>

</nav>