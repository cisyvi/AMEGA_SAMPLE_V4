<section id="services" class="py-20 sm:py-24 section-gradient-light relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-on-scroll">
            <span class="text-primary font-semibold text-sm tracking-widest uppercase">Our Services</span>
            <h2 class="font-heading text-4xl sm:text-5xl font-bold text-dark mt-3">Complete Travel Solutions</h2>
            <p class="text-dark/50 text-lg mt-4 max-w-2xl mx-auto">Comprehensive travel services to make your journey smooth from start to finish.</p>
        </div>

        @php
            $services = [
                ['Flight Booking', 'Best airfare deals on 500+ airlines worldwide with flexible routing and schedule options.', 'plane', 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?w=600&q=80'],
                ['Hotel Reservations', 'Curated selection of luxury resorts, boutique hotels, and authentic local stays worldwide.', 'building', 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=600&q=80'],
                ['Tour Packages', 'All-inclusive tour packages with expert guides and carefully planned itineraries.', 'compass', 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=600&q=80'],
                ['Visa Assistance', 'Hassle-free visa processing with complete document verification and application support.', 'shield-check', 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?w=600&q=80'],
                ['Cruise Packages', 'All-inclusive luxury cruises to the most breathtaking coastal destinations around the world.', 'ship', 'https://images.unsplash.com/photo-1548574505-5e239809ee19?w=600&q=80'],
                ['Airport Transfers', 'Comfortable and reliable airport transportation with professional drivers and premium vehicles.', 'car', 'https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?w=600&q=80'],
                ['Travel Insurance', 'Comprehensive coverage plans for medical emergencies, baggage loss, and trip cancellation.', 'heart-handshake', 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?w=600&q=80'],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach ($services as $index => [$title, $desc, $icon, $image])
                <div class="group card-lift animate-on-scroll rounded-2xl overflow-hidden bg-white border border-gray-100 shadow-sm" style="transition-delay: {{ $index * 0.08 }}s">
                    <div class="relative h-40 img-zoom overflow-hidden">
                        <img src="{{ $image }}" alt="{{ $title }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                        <div class="absolute top-3 left-3 w-10 h-10 bg-white/90 backdrop-blur-sm rounded-xl flex items-center justify-center shadow-sm">
                            <i data-lucide="{{ $icon }}" class="w-5 h-5 text-primary"></i>
                        </div>
                    </div>
                    <div class="p-5">
                        <h3 class="font-heading text-base font-bold text-dark mb-2">{{ $title }}</h3>
                        <p class="text-dark/50 text-sm leading-relaxed">{{ $desc }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>