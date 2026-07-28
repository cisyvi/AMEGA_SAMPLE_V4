<section id="tours" class="py-20 sm:py-24 section-gradient-cool relative overflow-hidden">
    <div class="section-line"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-on-scroll">
            <span class="text-primary font-semibold text-sm tracking-widest uppercase">Tour Packages</span>
            <h2 class="font-heading text-4xl sm:text-5xl font-bold text-dark mt-3">Curated Travel Packages</h2>
            <p class="text-dark/50 text-lg mt-4 max-w-2xl mx-auto">All-inclusive packages designed to give you the best experience at the best value.</p>
        </div>

        @php
            $tours = [
                ['Philippine Island Hopping', '7 Days / 6 Nights', '₱45,000', 5, 'images/tours/tour-intl-1.jpg', 'Explore the best islands of the Philippines — Palawan, Cebu, and Boracay in one unforgettable trip.'],
                ['Japan Discovery Tour', '8 Days / 7 Nights', '$3,299', 5, 'images/tours/tour-intl-2.jpg', 'From Tokyo to Kyoto, experience ancient temples, bullet trains, and world-class cuisine.'],
                ['Korean Adventure', '6 Days / 5 Nights', '$2,299', 4, 'images/tours/tour-intl-3.jpg', 'Seoul, Busan, and Jeju Island — immerse yourself in K-culture and stunning landscapes.'],
                ['Swiss Alpine Escape', '10 Days / 9 Nights', '$4,599', 5, 'images/tours/tour-intl-4.jpg', 'Mountain excursions, luxury chalets, and the scenic Swiss Alps. A dream come true.'],
                ['Bali Wellness Retreat', '7 Days / 6 Nights', '$1,899', 5, 'images/tours/tour-intl-5.jpg', 'Private villas, spa treatments, yoga sessions, and the serene beauty of Bali.'],
                ['European Highlights', '14 Days / 13 Nights', '$5,999', 5, 'images/tours/tour-intl-6.jpg', 'Paris, Rome, Barcelona, and Amsterdam — the ultimate European grand tour.'],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($tours as $index => [$title, $duration, $price, $rating, $image, $desc])
                <div class="group card-lift animate-on-scroll rounded-2xl overflow-hidden bg-white border border-gray-100 shadow-sm" style="transition-delay: {{ $index * 0.1 }}s">
                    <div class="relative h-52 img-zoom overflow-hidden">
                        <img src="{{ asset($image) }}" alt="{{ $title }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-600">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                        <div class="absolute bottom-4 left-4 right-4 flex items-center gap-2">
                            <span class="inline-block bg-accent text-dark text-xs font-bold px-3 py-1.5 rounded-full">{{ $duration }}</span>
                        </div>
                    </div>
                    <div class="p-5">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-heading text-base font-bold text-dark">{{ $title }}</h3>
                        </div>
                        <div class="flex items-center gap-1 mb-3">
                            @for ($i = 0; $i < 5; $i++)
                                <svg class="w-3.5 h-3.5 {{ $i < $rating ? 'text-accent' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                        <p class="text-dark/50 text-sm leading-relaxed mb-4 line-clamp-2">{{ $desc }}</p>
                        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                            <span class="font-heading text-xl font-bold text-primary">{{ $price }}</span>
                            <button 
                                type="button" 
                                @click="openBookingModal('{{ $title }}')" 
                                class="inline-flex items-center px-5 py-2.5 bg-primary text-white text-xs font-bold rounded-full hover:bg-primary-dark transition-all duration-300 shadow-md hover:shadow-lg hover:scale-105 focus:outline-none focus:ring-2 focus:ring-primary/50"
                            >
                                Book Now
                                <svg class="w-3.5 h-3.5 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>