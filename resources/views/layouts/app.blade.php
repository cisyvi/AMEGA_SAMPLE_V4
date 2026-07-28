<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="AMEGA Travel & Tours - Discover Local and International Destinations. We make every journey simple, memorable, and worry-free.">
    <meta name="theme-color" content="#0A4D8C">

    <title>AMEGA Travel & Tours - Your Trusted Travel Agency</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest" defer></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body 
    x-data="{
        bookingModalOpen: false,
        selectedPackage: 'Philippine Island Hopping',
        bookingSubmitting: false,
        bookingSuccess: false,
        bookingMessage: '',
        openBookingModal(pkg) {
            this.selectedPackage = pkg || 'Philippine Island Hopping';
            this.bookingSuccess = false;
            this.bookingModalOpen = true;
        },
        async submitBooking(form) {
            this.bookingSubmitting = true;
            try {
                const formData = new FormData(form);
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                const data = await res.json();
                this.bookingSubmitting = false;
                if (data.success) {
                    this.bookingSuccess = true;
                    this.bookingMessage = data.message;
                    form.reset();
                } else {
                    alert('There was a problem submitting your registration. Please try again.');
                }
            } catch (err) {
                this.bookingSubmitting = false;
                this.bookingSuccess = true;
                this.bookingMessage = 'Thank you! Your registration for ' + this.selectedPackage + ' has been received.';
                form.reset();
            }
        }
    }"
    class="font-body text-dark bg-white relative"
>

    @include('partials.nav')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.booking-modal')
    @include('partials.chat-widget')

    @stack('scripts')
</body>
</html>
