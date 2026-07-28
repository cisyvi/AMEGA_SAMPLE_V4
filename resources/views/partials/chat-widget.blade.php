<!-- Floating "Chat with Us" Widget -->
<div 
    x-data="{
        chatOpen: false,
        chatMessages: [
            { sender: 'agent', text: 'Mabuhay! Welcome to AMEGA Travel & Tours ✈️ How can we help you today?' }
        ],
        newMessage: '',
        isTyping: false,
        sendMessage(text) {
            const msg = text || this.newMessage.trim();
            if (!msg) return;
            this.chatMessages.push({ sender: 'user', text: msg });
            if (!text) this.newMessage = '';
            this.isTyping = true;

            setTimeout(() => {
                this.isTyping = false;
                let reply = 'Thank you for reaching out! A travel specialist has received your message and will assist you shortly.';
                const lower = msg.toLowerCase();
                if (lower.includes('package') || lower.includes('tour') || lower.includes('book')) {
                    reply = 'Great! You can click any \'Book Now\' button on our Tour Packages to register instantly, or tell us your target travel destination!';
                } else if (lower.includes('visa')) {
                    reply = 'We provide complete assistance for Japan, Schengen, Korea, US, and Australia visas. Would you like to schedule a consultation?';
                } else if (lower.includes('flight')) {
                    reply = 'We offer domestic and international flight bookings with exclusive discounts! What is your origin and destination?';
                }
                this.chatMessages.push({ sender: 'agent', text: reply });
                this.$nextTick(() => {
                    const el = document.getElementById('chat-thread');
                    if (el) el.scrollTop = el.scrollHeight;
                });
            }, 1000);
        }
    }"
    class="fixed bottom-6 right-6 z-50 font-body"
>
    <!-- Live Chat Floating Trigger Button -->
    <button 
        @click="chatOpen = !chatOpen" 
        class="flex items-center gap-3 px-5 py-3.5 bg-gradient-to-r from-primary to-navy text-white rounded-full shadow-2xl hover:shadow-primary/40 hover:scale-105 transition-all duration-300 group focus:outline-none focus:ring-4 focus:ring-primary/20 border border-white/20"
        aria-label="Chat with us"
    >
        <div class="relative flex items-center justify-center">
            <span class="absolute -top-1 -right-1 w-3 h-3 bg-green-500 rounded-full border-2 border-white animate-pulse"></span>
            <svg class="w-6 h-6 text-accent group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 4.382 9 8z"/>
            </svg>
        </div>
        <span class="font-heading font-bold text-sm tracking-wide">Chat with Us</span>
        <span class="bg-accent/20 text-accent font-semibold text-xs px-2 py-0.5 rounded-full uppercase tracking-wider">Online</span>
    </button>

    <!-- Floating Chat Window / Panel -->
    <div 
        x-show="chatOpen" 
        x-cloak
        x-transition:enter="transition ease-out duration-300 transform"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200 transform"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-95"
        class="fixed bottom-24 right-6 z-50 w-80 sm:w-96 bg-white rounded-3xl shadow-2xl border border-gray-100 overflow-hidden flex flex-col max-h-[500px]"
        @click.outside="chatOpen = false"
    >
        <!-- Header -->
        <div class="bg-gradient-to-r from-navy via-primary to-primary-dark p-4 text-white flex items-center justify-between border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="relative">
                    <img src="{{ asset('images/about/amega-logo.webp') }}" alt="AMEGA Support" class="w-10 h-10 rounded-full bg-white p-1 border-2 border-accent object-contain">
                    <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-navy"></span>
                </div>
                <div>
                    <h4 class="font-heading font-bold text-sm text-white leading-tight">AMEGA Travel Assistant</h4>
                    <p class="text-[11px] text-accent font-medium">Online · Typical reply < 2 mins</p>
                </div>
            </div>
            <button @click="chatOpen = false" class="text-white/70 hover:text-white p-1.5 rounded-full hover:bg-white/10 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Chat Thread / Messages -->
        <div id="chat-thread" class="p-4 space-y-3 overflow-y-auto flex-1 bg-gray-50/50 min-h-[260px] text-xs">
            <template x-for="(msg, idx) in chatMessages" :key="idx">
                <div :class="msg.sender === 'user' ? 'flex justify-end' : 'flex justify-start'">
                    <div 
                        :class="msg.sender === 'user' ? 'bg-primary text-white rounded-2xl rounded-br-none px-4 py-2.5 max-w-[80%] shadow-sm font-medium' : 'bg-white text-dark border border-gray-200/80 rounded-2xl rounded-bl-none px-4 py-2.5 max-w-[85%] shadow-sm'"
                        x-text="msg.text"
                    ></div>
                </div>
            </template>

            <!-- Typing indicator -->
            <div x-show="isTyping" class="flex justify-start" x-cloak>
                <div class="bg-white border border-gray-200/80 rounded-2xl rounded-bl-none px-4 py-2.5 text-gray-400 flex items-center gap-1">
                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce"></span>
                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce [animation-delay:0.2s]"></span>
                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce [animation-delay:0.4s]"></span>
                </div>
            </div>
        </div>

        <!-- Quick Prompts / Chips -->
        <div class="px-3 py-2 bg-white border-t border-gray-100 flex flex-wrap gap-1.5 text-[11px]">
            <button @click="sendMessage('Tell me about Tour Packages')" class="px-2.5 py-1 bg-primary/10 text-primary hover:bg-primary hover:text-white rounded-full font-medium transition-colors">
                🌴 Tour Packages
            </button>
            <button @click="sendMessage('Visa Assistance options')" class="px-2.5 py-1 bg-accent/20 text-dark hover:bg-accent rounded-full font-medium transition-colors">
                🛂 Visa Inquiry
            </button>
            <button @click="openBookingModal('General Inquiry')" class="px-2.5 py-1 bg-gray-100 text-dark/70 hover:bg-gray-200 rounded-full font-medium transition-colors">
                📝 Book Now
            </button>
        </div>

        <!-- Chat Input Form -->
        <form @submit.prevent="sendMessage()" class="p-3 bg-white border-t border-gray-100 flex items-center gap-2">
            <input 
                type="text" 
                x-model="newMessage" 
                placeholder="Type a message..." 
                class="flex-1 px-3 py-2 text-xs rounded-xl border border-gray-200 focus:border-primary focus:ring-1 focus:ring-primary outline-none"
            >
            <button type="submit" class="p-2 bg-primary text-white rounded-xl hover:bg-primary-dark transition-colors shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
            </button>
        </form>
    </div>
</div>
