<nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-500" aria-label="Main navigation">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <a href="#hero" class="flex items-center gap-3" aria-label="AMEGA Home">
                <div class="bg-white rounded-lg p-1.5 shadow-sm">
                    <img src="{{ asset('images/about/amega-logo.webp') }}" alt="AMEGA Travel & Tours" class="h-8 w-auto">
                </div>
                <div class="flex flex-col">
                    <span class="font-heading text-lg font-bold text-white leading-none">AMEGA</span>
                    <span class="text-[10px] text-white/50 font-light tracking-widest uppercase leading-tight">Travel & Tours</span>
                </div>
            </a>

            <div class="hidden lg:flex items-center gap-8">
                @php $links = [['Home', 'hero'], ['Destinations', 'destinations'], ['Tour Packages', 'tours'], ['Flights', 'services'], ['Visa Assistance', 'services'], ['About', 'about'], ['Contact', 'contact']]; @endphp
                @foreach ($links as [$label, $id])
                    <a href="#{{ $id }}" class="nav-link text-white/80 hover:text-accent transition-all duration-300 text-sm font-medium tracking-wide">
                        {{ $label }}
                    </a>
                @endforeach
                <button type="button" @click="openBookingModal('General Inquiry')" class="px-6 py-2.5 bg-accent text-dark font-bold text-sm rounded-full hover:bg-accent-dark transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-0.5 focus:outline-none">
                    Book Now
                </button>
            </div>

            <button id="menu-toggle" class="lg:hidden text-white transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-accent/50 rounded-lg p-2" aria-label="Toggle navigation menu" aria-expanded="false">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="lg:hidden fixed inset-0 bg-navy z-40 hidden" role="dialog" aria-modal="true" aria-label="Mobile navigation">
        <div class="flex flex-col items-center justify-center h-full gap-10">
            <a href="#hero" class="mobile-nav-link">
                <img src="{{ asset('images/about/amega-logo.webp') }}" alt="AMEGA Travel & Tours" class="h-14 w-auto mx-auto brightness-0 invert">
            </a>
            @foreach ($links as [$label, $id])
                <a href="#{{ $id }}" class="mobile-nav-link text-white/80 text-xl font-heading font-semibold hover:text-accent transition-colors">
                    {{ $label }}
                </a>
            @endforeach
            <button type="button" @click="openBookingModal('General Inquiry'); document.getElementById('mobile-menu').classList.add('hidden')" class="mobile-nav-link px-10 py-4 bg-accent text-dark font-bold rounded-full text-lg hover:bg-accent-dark transition-all mt-4">
                Book Now
            </button>
        </div>
    </div>
</nav>
