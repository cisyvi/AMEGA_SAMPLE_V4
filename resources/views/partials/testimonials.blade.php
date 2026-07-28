<section id="testimonials" class="py-20 sm:py-24 section-gradient-cool overflow-hidden relative">
    <div class="section-line"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-on-scroll">
            <span class="text-primary font-semibold text-sm tracking-widest uppercase">Testimonials</span>
            <h2 class="font-heading text-4xl sm:text-5xl font-bold text-dark mt-3">What Our Travelers Say</h2>
            <p class="text-dark/50 text-lg mt-4 max-w-2xl mx-auto">Real stories from real travelers who trusted AMEGA with their dream vacations.</p>
        </div>

        @php
            $testimonials = [
                ['Sarah & James M.', 'Tokyo, Japan', 'AMEGA made our Japan trip absolutely magical. From the bullet trains to the traditional ryokan, every detail was perfectly planned. We couldn\'t have asked for a better experience!', 5],
                ['Michael T.', 'Interlaken, Switzerland', 'The Swiss Alpine tour exceeded every expectation. The views, the chalets, the service — everything was world-class. Worth every penny!', 5],
                ['Priya K.', 'Bali, Indonesia', 'Our honeymoon package was beyond our dreams. Private villa, sunset cruise, spa treatments — everything was romantic and perfectly organized.', 5],
                ['David L.', 'El Nido, Palawan', 'AMEGA helped us discover the beauty of our own country. El Nido was breathtaking, and the tour was seamless from start to finish.', 5],
                ['Emma R.', 'Seoul, South Korea', 'Korea with AMEGA was an incredible experience. The guides were knowledgeable, the itinerary was perfect, and we made memories for life.', 5],
            ];
        @endphp

        <div class="relative">
            <div id="testimonial-track" class="flex gap-6 overflow-x-auto pb-4 snap-x snap-mandatory testimonial-scroll -mx-4 px-4">
                @foreach ($testimonials as $index => [$name, $location, $text, $rating])
                    <div class="min-w-[340px] sm:min-w-[400px] lg:min-w-[420px] snap-start animate-on-scroll" style="transition-delay: {{ $index * 0.1 }}s">
                        <div class="bg-gray-50 border border-gray-100 rounded-2xl p-8 h-full">
                            <div class="flex items-center gap-1 mb-4">
                                @for ($i = 0; $i < 5; $i++)
                                    <svg class="w-5 h-5 {{ $i < $rating ? 'text-accent' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>
                            <div class="mb-6">
                                <svg class="w-8 h-8 text-primary/10 mb-2" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10H14.017zM0 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151C7.546 6.068 5.983 8.789 5.983 11H10v10H0z"/></svg>
                                <p class="text-dark/60 leading-relaxed italic">"{{ $text }}"</p>
                            </div>
                            <div class="flex items-center gap-4 pt-4 border-t border-gray-100">
                                <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold text-lg">
                                    {{ substr($name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-heading font-semibold text-dark">{{ $name }}</p>
                                    <p class="text-sm text-dark/40">{{ $location }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="flex items-center justify-center gap-4 mt-8">
                <button id="testimonial-prev" class="w-10 h-10 rounded-full bg-gray-100 border border-gray-200 text-dark hover:bg-gray-200 transition-all duration-300 flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-primary" aria-label="Previous testimonial">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <span class="text-dark/30 text-sm">Scroll to explore</span>
                <button id="testimonial-next" class="w-10 h-10 rounded-full bg-gray-100 border border-gray-200 text-dark hover:bg-gray-200 transition-all duration-300 flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-primary" aria-label="Next testimonial">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>
    </div>
</section>
