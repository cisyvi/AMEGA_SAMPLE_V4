<section id="gallery" class="py-20 sm:py-24 section-gradient-light relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-on-scroll">
            <span class="text-primary font-semibold text-sm tracking-widest uppercase">Gallery</span>
            <h2 class="font-heading text-4xl sm:text-5xl font-bold text-dark mt-3">Travel Memories</h2>
            <p class="text-dark/50 text-lg mt-4 max-w-2xl mx-auto">A glimpse into the incredible experiences and beautiful moments captured with AMEGA.</p>
        </div>

        @php
            $galleryImages = [
                ['images/gallery/beach-1.jpg', 'Beach paradise'],
                ['images/gallery/beach-2.jpg', 'Coastal sunset'],
                ['images/gallery/beach-3.jpg', 'Tropical escape'],
                ['images/gallery/pinatubo-1.jpg', 'Mt. Pinatubo crater'],
                ['images/gallery/pinatubo-2.jpg', 'Volcanic landscape'],
                ['images/gallery/pinatubo-3.jpg', 'Crater lake view'],
                ['images/gallery/pinatubo-4.jpg', 'Mountain trek'],
                ['images/gallery/hotspring-1.jpg', 'Puning Hot Spring'],
                ['images/gallery/hotspring-2.jpg', 'Natural springs'],
                ['images/gallery/hotspring-3.jpg', 'Hot spring resort'],
                ['images/gallery/clark-1.jpg', 'Clark tour'],
                ['images/gallery/clark-2.jpg', 'City exploration'],
                ['images/gallery/event-1.jpg', 'AMEGA event'],
                ['images/gallery/event-2.jpg', 'Celebration'],
                ['images/gallery/mt-1.jpg', 'Mountain adventure'],
                ['images/gallery/mt-2.jpg', 'Scenic trail'],
                ['images/gallery/pep-1.jpg', 'Cultural experience'],
                ['images/gallery/pep-2.jpg', 'Heritage tour'],
            ];
            shuffle($galleryImages);
            $galleryImages = array_slice($galleryImages, 0, 18);
        @endphp

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
            @foreach ($galleryImages as $index => [$url, $alt])
                <div class="gallery-item relative rounded-xl overflow-hidden aspect-square cursor-pointer animate-on-scroll shadow-sm" style="transition-delay: {{ ($index % 6) * 0.08 }}s">
                    <img src="{{ asset($url) }}" alt="{{ $alt }}" loading="lazy" class="w-full h-full object-cover">
                    <div class="gallery-overlay absolute inset-0 bg-gradient-to-t from-primary/80 via-primary/30 to-transparent opacity-0 transition-opacity duration-300 flex items-end p-3 rounded-xl">
                        <span class="text-white font-heading font-semibold text-xs">{{ $alt }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>