<!-- Booking & Registration Modal -->
<div 
    x-show="bookingModalOpen" 
    x-cloak
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-50 overflow-y-auto bg-navy/60 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6"
    @keydown.escape.window="bookingModalOpen = false"
>
    <div 
        @click.outside="bookingModalOpen = false"
        class="bg-white rounded-3xl shadow-2xl max-w-xl w-full overflow-hidden relative transform transition-all border border-gray-100"
    >
        <!-- Modal Header -->
        <div class="bg-gradient-to-r from-primary to-primary-dark p-6 sm:p-8 text-white relative">
            <button 
                @click="bookingModalOpen = false" 
                class="absolute top-6 right-6 text-white/70 hover:text-white bg-white/10 hover:bg-white/20 p-2 rounded-full transition-all focus:outline-none"
                aria-label="Close modal"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <div class="inline-flex items-center gap-2 bg-accent/20 border border-accent/30 text-accent font-semibold px-3 py-1 rounded-full text-xs uppercase tracking-wider mb-2">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Instant Registration
            </div>
            <h3 class="font-heading text-2xl sm:text-3xl font-bold">Book Your Tour</h3>
            <p class="text-white/80 text-sm mt-1">Register now for <span x-text="selectedPackage" class="font-semibold text-accent underline"></span></p>
        </div>

        <!-- Success Message -->
        <div x-show="bookingSuccess" class="p-8 text-center space-y-4">
            <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h4 class="font-heading text-2xl font-bold text-dark">Registration Submitted!</h4>
            <p class="text-dark/60 text-sm" x-text="bookingMessage"></p>
            <button 
                @click="bookingModalOpen = false; bookingSuccess = false" 
                class="px-8 py-3 bg-primary text-white font-bold rounded-full hover:bg-primary-dark transition-all text-sm shadow-md"
            >
                Done
            </button>
        </div>

        <!-- Form Body -->
        <form 
            x-show="!bookingSuccess" 
            @submit.prevent="submitBooking($el)" 
            action="{{ route('booking.store') }}" 
            method="POST" 
            class="p-6 sm:p-8 space-y-4"
        >
            @csrf
            <div>
                <label class="block text-xs font-semibold text-dark/70 uppercase tracking-wider mb-1">Selected Tour Package</label>
                <select 
                    name="package" 
                    x-model="selectedPackage" 
                    required 
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-dark font-medium focus:border-primary focus:bg-white focus:ring-2 focus:ring-primary/10 transition-all outline-none text-sm"
                >
                    <option value="Philippine Island Hopping">Philippine Island Hopping (7D/6N)</option>
                    <option value="Japan Discovery Tour">Japan Discovery Tour (8D/7N)</option>
                    <option value="Korean Adventure">Korean Adventure (6D/5N)</option>
                    <option value="Swiss Alpine Escape">Swiss Alpine Escape (10D/9N)</option>
                    <option value="Bali Wellness Retreat">Bali Wellness Retreat (7D/6N)</option>
                    <option value="European Highlights">European Highlights (14D/13N)</option>
                    <option value="Custom Tour Package">Custom Tour Package</option>
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-dark/70 uppercase tracking-wider mb-1">Full Name *</label>
                    <input 
                        type="text" 
                        name="name" 
                        required 
                        placeholder="e.g. Maria Santos" 
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-dark placeholder-dark/30 focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all outline-none text-sm"
                    >
                </div>
                <div>
                    <label class="block text-xs font-semibold text-dark/70 uppercase tracking-wider mb-1">Email Address *</label>
                    <input 
                        type="email" 
                        name="email" 
                        required 
                        placeholder="e.g. maria@example.com" 
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-dark placeholder-dark/30 focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all outline-none text-sm"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-dark/70 uppercase tracking-wider mb-1">Phone Number *</label>
                    <input 
                        type="tel" 
                        name="phone" 
                        required 
                        placeholder="+63 912 345 6789" 
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-dark placeholder-dark/30 focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all outline-none text-sm"
                    >
                </div>
                <div>
                    <label class="block text-xs font-semibold text-dark/70 uppercase tracking-wider mb-1">Preferred Date</label>
                    <input 
                        type="date" 
                        name="travel_date" 
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-dark focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all outline-none text-sm"
                    >
                </div>
                <div>
                    <label class="block text-xs font-semibold text-dark/70 uppercase tracking-wider mb-1">Guests</label>
                    <select 
                        name="guests" 
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-dark focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all outline-none text-sm"
                    >
                        <option value="1">1 Person</option>
                        <option value="2" selected>2 Persons</option>
                        <option value="3">3 Persons</option>
                        <option value="4">4 Persons</option>
                        <option value="5">5+ Group</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-dark/70 uppercase tracking-wider mb-1">Special Requests / Notes</label>
                <textarea 
                    name="notes" 
                    rows="2" 
                    placeholder="Any specific requests, flight preferences, or inquiries..." 
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-dark placeholder-dark/30 focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all outline-none text-sm resize-none"
                ></textarea>
            </div>

            <div class="pt-2 flex items-center justify-end gap-3">
                <button 
                    type="button" 
                    @click="bookingModalOpen = false" 
                    class="px-6 py-3 bg-gray-100 text-dark/70 font-semibold rounded-full hover:bg-gray-200 transition-all text-sm"
                >
                    Cancel
                </button>
                <button 
                    type="submit" 
                    :disabled="bookingSubmitting" 
                    class="px-8 py-3 bg-accent text-dark font-bold rounded-full hover:bg-accent-dark transition-all text-sm shadow-md hover:shadow-lg flex items-center gap-2"
                >
                    <span x-show="!bookingSubmitting">Confirm Registration</span>
                    <span x-show="bookingSubmitting" class="inline-flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-dark" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        Processing...
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>
