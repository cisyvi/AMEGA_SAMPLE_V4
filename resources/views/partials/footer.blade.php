<footer class="bg-primary-dark text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-12">
            <div class="animate-on-scroll">
                <div class="flex items-center gap-3 mb-4">
                    <div class="bg-white rounded-lg p-1.5 shadow-sm">
                        <img src="{{ asset('images/about/amega-logo.webp') }}" alt="AMEGA Travel & Tours" class="h-8 w-auto">
                    </div>
                    <div class="flex flex-col">
                        <span class="font-heading text-lg font-bold text-accent leading-none">AMEGA</span>
                        <span class="text-[10px] text-white/40 font-light tracking-widest uppercase leading-tight">Travel & Tours</span>
                    </div>
                </div>
                <p class="text-blue-200/60 text-sm leading-relaxed mb-6">
                    Your trusted partner for extraordinary travel experiences since 2001. Let us take you on a journey you'll never forget.
                </p>
                <div class="flex items-center gap-3">
                    @php $socialIcons = ['facebook', 'instagram', 'twitter', 'linkedin']; @endphp
                    @foreach ($socialIcons as $icon)
                        <a href="#" class="w-9 h-9 bg-white/10 rounded-lg flex items-center justify-center hover:bg-accent hover:text-dark transition-all duration-200" aria-label="{{ ucfirst($icon) }}">
                            <i data-lucide="{{ $icon }}" class="w-4 h-4"></i>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="animate-on-scroll">
                <h4 class="font-heading text-base font-semibold text-white mb-4">Quick Links</h4>
                <ul class="space-y-3">
                    @php $quickLinks = [['Home', '#hero'], ['Destinations', '#destinations'], ['Tour Packages', '#tours'], ['Services', '#services'], ['Gallery', '#gallery'], ['About', '#about'], ['Contact', '#contact']]; @endphp
                    @foreach ($quickLinks as [$label, $href])
                        <li>
                            <a href="{{ $href }}" class="text-blue-200/50 hover:text-accent transition-colors text-sm">{{ $label }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="animate-on-scroll">
                <h4 class="font-heading text-base font-semibold text-white mb-4">Popular Destinations</h4>
                <ul class="space-y-3">
                    @php $popularDests = ['Boracay', 'Palawan', 'Cebu', 'Japan', 'South Korea', 'Switzerland', 'Bali', 'Dubai']; @endphp
                    @foreach ($popularDests as $dest)
                        <li>
                            <a href="#destinations" class="text-blue-200/50 hover:text-accent transition-colors text-sm">{{ $dest }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="animate-on-scroll">
                <h4 class="font-heading text-base font-semibold text-white mb-4">Newsletter</h4>
                <p class="text-blue-200/50 text-sm mb-4">Stay updated with exclusive deals, travel tips, and destination inspiration.</p>
                <form action="#" method="POST" class="flex flex-col gap-3">
                    @csrf
                    <input type="email" placeholder="Your email address" class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-white text-sm placeholder-blue-200/40 focus:outline-none focus:border-accent transition-colors">
                    <button type="submit" class="w-full px-4 py-3 bg-accent text-dark text-sm font-bold rounded-xl hover:bg-accent-dark transition-all duration-300">
                        Subscribe
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <p class="text-center text-blue-200/30 text-sm">
                &copy; {{ date('Y') }} AMEGA Travel & Tours. All rights reserved. | Your Trusted Travel Partner Since 2001.
            </p>
        </div>
    </div>
</footer>
