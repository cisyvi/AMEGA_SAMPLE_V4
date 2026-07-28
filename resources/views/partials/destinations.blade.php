<section id="destinations" class="py-20 sm:py-24 bg-white relative overflow-hidden">
    <div class="section-dots"></div>
    <div class="section-accent-corner"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-on-scroll">
            <span class="text-primary font-semibold text-sm tracking-widest uppercase">Featured Destinations</span>
            <h2 class="font-heading text-4xl sm:text-5xl font-bold text-dark mt-3">Explore Our Destinations</h2>
            <p class="text-dark/50 text-lg mt-4 max-w-2xl mx-auto">From local hidden gems to international wonders — find your next adventure with AMEGA.</p>
        </div>

        <div class="mb-16">
            <div class="flex items-center gap-3 mb-8 animate-on-scroll">
                <div class="w-1 h-8 bg-accent rounded-full"></div>
                <h3 class="font-heading text-2xl sm:text-3xl font-bold text-dark">Local Destinations</h3>
                <span class="text-xs text-primary font-semibold tracking-widest uppercase px-3 py-1 rounded-full bg-primary/5 border border-primary/20">Philippines</span>
            </div>

            @php
                $localDests = [
                    ['El Nido', 'Palawan', 'Crystal lagoons, secret beaches, and towering limestone cliffs. Experience paradise like never before.', 'images/local/pic-207.jpg', '₱15,000'],
                    ['Boracay', 'Aklan', 'Powder-soft white sand, electric sunsets, and vibrant nightlife. Your island escape awaits.', 'images/local/pic-206.jpg', '₱12,000'],
                    ['Moalboal', 'Cebu', 'Swim through clouds of sardines, chase turquoise waterfalls, and feel the rush of real adventure.', 'images/local/pic-211.jpg', '₱10,000'],
                    ['Siargao', 'Surigao', 'World-class waves, palm-fringed roads, and island life at its finest. Surf capital of the Philippines.', 'images/local/pic-215.jpg', '₱14,000'],
                    ['Mt. Pinatubo', 'Zambales', 'Conquer the majestic volcano and swim in its stunning crater lake — a true natural wonder.', 'images/local/pic-013.jpg', '₱8,000'],
                    ['Puning Hot Spring', 'Tarlac', 'Relax in natural hot springs surrounded by breathtaking mountain scenery and cool forest air.', 'images/local/pic-216.jpg', '₱6,000'],
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($localDests as $index => [$name, $location, $desc, $image, $price])
                    <div class="group card-lift animate-on-scroll" style="transition-delay: {{ $index * 0.1 }}s">
                        <div class="rounded-2xl overflow-hidden bg-white border border-gray-100 shadow-sm h-full">
                            <div class="relative h-56 img-zoom overflow-hidden">
                                <img src="{{ asset($image) }}" alt="{{ $name }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-600">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                                <div class="absolute top-4 left-4">
                                    <span class="text-xs font-bold tracking-widest uppercase px-3 py-1.5 rounded-full bg-accent text-dark">Local</span>
                                </div>
                                <div class="absolute bottom-4 left-4 right-4">
                                    <h4 class="font-heading text-xl font-bold text-white">{{ $name }}</h4>
                                    <p class="text-white/70 text-sm">{{ $location }}</p>
                                </div>
                            </div>
                            <div class="p-5">
                                <p class="text-dark/50 text-sm leading-relaxed mb-4 line-clamp-2">{{ $desc }}</p>
                                <div class="flex items-center justify-between">
                                    <span class="font-heading text-xl font-bold text-primary">From {{ $price }}</span>
                                    <a href="#contact" class="inline-flex items-center px-5 py-2.5 bg-primary text-white text-xs font-bold rounded-full hover:bg-primary-dark transition-all duration-300 shadow-md">
                                        View Details
                                        <svg class="w-3.5 h-3.5 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div>
            <div class="flex items-center gap-3 mb-8 animate-on-scroll">
                <div class="w-1 h-8 bg-accent rounded-full"></div>
                <h3 class="font-heading text-2xl sm:text-3xl font-bold text-dark">International Destinations</h3>
                <span class="text-xs text-primary font-semibold tracking-widest uppercase px-3 py-1 rounded-full bg-primary/5 border border-primary/20">Worldwide</span>
            </div>

            @php
                $intlDests = [
                    ['Tokyo', 'Japan', 'Ancient temples meet neon-lit streets. Savor ramen at midnight and watch cherry blossoms fall.', 'images/international/pic-176.jpg', '$2,499'],
                    ['Seoul', 'South Korea', 'K-culture, street food, and futuristic skylines. Dive into the heart of Korean excitement.', 'images/international/pic-180.jpg', '$2,299'],
                    ['Interlaken', 'Switzerland', 'Crisp Alpine air, turquoise lakes, and snow-capped peaks. Step into a living postcard.', 'images/international/pic-190.jpg', '$3,299'],
                    ['Paris', 'France', 'Croissants at sunrise, art at every corner, and that certain je ne sais quoi. Fall in love with Paris.', 'images/international/pic-195.jpg', '$2,199'],
                    ['Bali', 'Indonesia', 'Tropical paradise with ancient temples, rice terraces, and spiritual wellness retreats.', 'images/international/pic-200.jpg', '$1,899'],
                    ['Dubai', 'UAE', 'Ultra-modern architecture, luxury shopping, and desert adventures in the city of gold.', 'images/international/pic-205.jpg', '$2,899'],
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($intlDests as $index => [$name, $location, $desc, $image, $price])
                    <div class="group card-lift animate-on-scroll" style="transition-delay: {{ $index * 0.1 }}s">
                        <div class="rounded-2xl overflow-hidden bg-white border border-gray-100 shadow-sm h-full">
                            <div class="relative h-56 img-zoom overflow-hidden">
                                <img src="{{ asset($image) }}" alt="{{ $name }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-600">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                                <div class="absolute top-4 left-4">
                                    <span class="text-xs font-bold tracking-widest uppercase px-3 py-1.5 rounded-full bg-primary/10 text-primary border border-primary/20">International</span>
                                </div>
                                <div class="absolute bottom-4 left-4 right-4">
                                    <h4 class="font-heading text-xl font-bold text-white">{{ $name }}</h4>
                                    <p class="text-white/70 text-sm">{{ $location }}</p>
                                </div>
                            </div>
                            <div class="p-5">
                                <p class="text-dark/50 text-sm leading-relaxed mb-4 line-clamp-2">{{ $desc }}</p>
                                <div class="flex items-center justify-between">
                                    <span class="font-heading text-xl font-bold text-primary">From {{ $price }}</span>
                                    <a href="#contact" class="inline-flex items-center px-5 py-2.5 bg-primary text-white text-xs font-bold rounded-full hover:bg-primary-dark transition-all duration-300 shadow-md">
                                        View Details
                                        <svg class="w-3.5 h-3.5 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>