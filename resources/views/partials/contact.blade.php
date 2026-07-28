<section id="contact" class="py-20 sm:py-24 section-gradient-warm relative overflow-hidden">
    <div class="section-line"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-on-scroll">
            <span class="text-primary font-semibold text-sm tracking-widest uppercase">Contact Us</span>
            <h2 class="font-heading text-4xl sm:text-5xl font-bold text-dark mt-3">Get In Touch</h2>
            <p class="text-dark/50 text-lg mt-4 max-w-2xl mx-auto">Ready to start your journey? Reach out to us and let's plan your dream vacation together.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <div class="animate-on-scroll">
                <form action="{{ route('contact.submit') }}" method="POST" class="space-y-5">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="name" class="block text-sm font-medium text-dark/70 mb-2">Full Name</label>
                            <input type="text" id="name" name="name" required class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-dark placeholder-dark/30 focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all duration-200 outline-none text-sm" placeholder="John Doe">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-dark/70 mb-2">Email Address</label>
                            <input type="email" id="email" name="email" required class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-dark placeholder-dark/30 focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all duration-200 outline-none text-sm" placeholder="john@example.com">
                        </div>
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium text-dark/70 mb-2">Phone Number</label>
                        <input type="tel" id="phone" name="phone" class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-dark placeholder-dark/30 focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all duration-200 outline-none text-sm" placeholder="+63 912 345 6789">
                    </div>
                    <div>
                        <label for="message" class="block text-sm font-medium text-dark/70 mb-2">Your Message</label>
                        <textarea id="message" name="message" rows="5" required class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-dark placeholder-dark/30 focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all duration-200 outline-none text-sm resize-none" placeholder="Tell us about your dream vacation..."></textarea>
                    </div>
                    <button type="submit" class="w-full sm:w-auto px-8 py-4 bg-primary text-white font-bold rounded-full hover:bg-primary-dark transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-0.5 text-base focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
                        Send Message
                    </button>
                </form>
            </div>

            <div class="animate-on-scroll space-y-8">
                <div class="rounded-2xl overflow-hidden shadow-sm border border-gray-100 h-64">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d61650.93966193514!2d120.52723912167968!3d15.1406872!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3396f0a1d3e3e6b7%3A0xb0f7e5a3d2c1f8e9!2sAngeles%2C%20Pampanga!5e0!3m2!1sen!2sph!4v1" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="AMEGA Office Location"></iframe>
                </div>

                <div class="space-y-5">
                    @php
                        $contactInfo = [
                            ['Location', 'Angeles City, Pampanga, Philippines', 'map-pin'],
                            ['Email', 'info@amegatravel.com', 'mail'],
                            ['Phone', '+63 (XXX) XXX-XXXX', 'phone'],
                            ['Business Hours', 'Mon - Fri: 9:00 AM - 7:00 PM / Sat: 10:00 AM - 4:00 PM', 'clock'],
                        ];
                    @endphp

                    @foreach ($contactInfo as [$label, $value, $icon])
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center shrink-0">
                                <i data-lucide="{{ $icon }}" class="w-5 h-5 text-primary"></i>
                            </div>
                            <div>
                                <p class="font-heading font-semibold text-dark text-sm">{{ $label }}</p>
                                <p class="text-dark/50 text-sm">{{ $value }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex items-center gap-4">
                    @php
                        $socials = [
                            ['Facebook', 'facebook'],
                            ['Instagram', 'instagram'],
                            ['Twitter', 'twitter'],
                            ['LinkedIn', 'linkedin'],
                        ];
                    @endphp

                    @foreach ($socials as [$name, $icon])
                        <a href="#" class="w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center hover:bg-primary hover:text-white transition-all duration-200" aria-label="{{ $name }}">
                            <i data-lucide="{{ $icon }}" class="w-5 h-5"></i>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
