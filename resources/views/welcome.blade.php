<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Hotel Management System') }} — Premium Stays in India</title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

    <!-- Top Announcement Bar -->
    <div class="bg-slate-900 text-slate-300 text-xs py-2 px-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <span>📞 +91 98000 12345</span>
                <span class="hidden sm:inline">✉️ support@hotelmanagementsystem.in</span>
                <span class="hidden md:inline">📍 HMS Complex, Central Avenue, New Delhi, India</span>
            </div>
            <div>
                @auth
                    <a href="{{ route('hotel.dashboard') }}" class="text-amber-400 hover:text-amber-300 font-medium">Go to Hotel Dashboard →</a>
                @else
                    <a href="{{ route('login') }}" class="text-amber-400 hover:text-amber-300 font-medium flex items-center space-x-1">
                        <span>Staff & Admin Login</span>
                        <span>→</span>
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <header class="bg-white/95 backdrop-blur-md sticky top-0 z-40 border-b border-gray-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Hotel Logo -->
                <a href="/" class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-600 flex items-center justify-center text-white font-bold text-xl shadow-md">
                        🏨
                    </div>
                    <div>
                        <span class="text-2xl font-extrabold text-slate-900 tracking-tight font-serif block leading-none">HMS Hotel</span>
                        <span class="text-[10px] tracking-widest text-amber-700 uppercase font-semibold">Hotel Management System</span>
                    </div>
                </a>

                <!-- Desktop Menu -->
                <nav class="hidden md:flex items-center space-x-8 text-sm font-medium text-gray-700">
                    <a href="#home" class="hover:text-amber-600 transition">Home</a>
                    <a href="#rooms" class="hover:text-amber-600 transition">Rooms & Suites</a>
                    <a href="#facilities" class="hover:text-amber-600 transition">Facilities</a>
                    <a href="#contact" class="hover:text-amber-600 transition">Contact</a>
                </nav>

                <!-- Action Button -->
                <div class="flex items-center space-x-3">
                    @auth
                        <a href="{{ route('hotel.dashboard') }}" class="bg-slate-900 text-white px-5 py-2.5 rounded-lg text-sm font-semibold hover:bg-slate-800 shadow transition">
                            Dashboard
                        </a>
                    @else
                        <a href="#rooms" class="bg-amber-600 text-white px-5 py-2.5 rounded-lg text-sm font-semibold hover:bg-amber-700 shadow-md transition">
                            Book a Room
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="relative bg-slate-950 text-white py-24 sm:py-32 overflow-hidden">
        <!-- Background Gradient -->
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-900 to-amber-950 opacity-90"></div>
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 text-xs font-semibold tracking-wider uppercase mb-6 border border-amber-500/30">
                    ★ ★ ★ ★ ★ Luxury Hospitality in India
                </span>
                <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight font-serif leading-tight mb-6">
                    Experience world-class luxury & comfort.
                </h1>
                <p class="text-lg text-slate-300 mb-8 leading-relaxed">
                    Welcome to Hotel Management System (HMS Hotel). Whether you are traveling for business or leisure, enjoy elegantly furnished rooms, curated dining, and unmatched Indian hospitality.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="#rooms" class="bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold px-7 py-3.5 rounded-xl shadow-lg transition">
                        View Rooms & Rates
                    </a>
                    <a href="#contact" class="bg-white/10 hover:bg-white/20 text-white font-semibold px-7 py-3.5 rounded-xl border border-white/20 transition">
                        Contact Front Desk
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Highlights Bar -->
    <section class="bg-white border-b border-gray-200 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                <div>
                    <p class="text-3xl font-extrabold text-amber-600">25+</p>
                    <p class="text-sm text-gray-500 mt-1">Luxury Rooms</p>
                </div>
                <div>
                    <p class="text-3xl font-extrabold text-amber-600">4.9 ★</p>
                    <p class="text-sm text-gray-500 mt-1">Customer Rating</p>
                </div>
                <div>
                    <p class="text-3xl font-extrabold text-amber-600">24/7</p>
                    <p class="text-sm text-gray-500 mt-1">Front Desk & Room Service</p>
                </div>
                <div>
                    <p class="text-3xl font-extrabold text-amber-600">100%</p>
                    <p class="text-sm text-gray-500 mt-1">Verified Cleanliness</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Rooms & Pricing Section -->
    <section id="rooms" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-amber-600 text-xs font-bold uppercase tracking-widest">Our Accommodations</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 font-serif mt-2">
                    Elegantly Designed Rooms & Suites
                </h2>
                <p class="text-gray-600 mt-4">
                    Choose from our wide variety of rooms designed to give you the most comfortable stay at affordable Indian prices.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @php
                    $roomTypes = \App\Models\RoomType::where('is_active', true)->orderBy('base_price')->get();
                @endphp

                @forelse($roomTypes as $type)
                    <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col justify-between">
                        <div>
                            <!-- Header / Badge -->
                            <div class="p-6 bg-gradient-to-br from-slate-900 to-slate-800 text-white relative">
                                <span class="text-xs text-amber-400 font-semibold uppercase tracking-wider block mb-1">Up to {{ $type->capacity }} Guests</span>
                                <h3 class="text-xl font-bold font-serif">{{ $type->name }}</h3>
                                <div class="mt-4 flex items-baseline">
                                    <span class="text-3xl font-extrabold text-amber-400">₹{{ number_format($type->base_price, 0) }}</span>
                                    <span class="text-slate-300 text-xs ml-1 font-normal">/ night</span>
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="p-6">
                                <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                                    {{ $type->description ?? 'Comfortable and spacious living space equipped with modern amenities.' }}
                                </p>

                                <!-- Amenities List -->
                                <h4 class="text-xs font-bold text-gray-900 uppercase tracking-wider mb-3">Room Features:</h4>
                                <ul class="space-y-2 text-xs text-gray-600 mb-6">
                                    @if($type->amenities && is_array($type->amenities))
                                        @foreach($type->amenities as $amenity)
                                            <li class="flex items-center">
                                                <span class="text-emerald-500 mr-2 font-bold">✓</span>
                                                {{ $amenity }}
                                            </li>
                                        @endforeach
                                    @else
                                        <li class="flex items-center"><span class="text-emerald-500 mr-2">✓</span> High-speed Wi-Fi</li>
                                        <li class="flex items-center"><span class="text-emerald-500 mr-2">✓</span> Air Conditioning</li>
                                        <li class="flex items-center"><span class="text-emerald-500 mr-2">✓</span> Smart LED TV</li>
                                    @endif
                                </ul>
                            </div>
                        </div>

                        <!-- Footer CTA -->
                        <div class="p-6 pt-0 border-t border-gray-50">
                            <a href="tel:+919876543210" class="w-full text-center block bg-slate-900 hover:bg-amber-600 text-white font-semibold py-2.5 px-4 rounded-xl text-sm transition">
                                Call to Reserve
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-4 text-center py-12 text-gray-500">
                        No rooms configured yet. Please check back soon!
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Amenities Section -->
    <section id="facilities" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-amber-600 text-xs font-bold uppercase tracking-widest">Why Choose Us</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 font-serif mt-2">
                    Hotel Facilities
                </h2>
                <p class="text-gray-600 mt-4">
                    Enjoy comprehensive services designed to make your journey pleasant, relaxing, and hassle-free.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-8 rounded-2xl bg-gray-50 border border-gray-100 hover:border-amber-200 transition">
                    <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-2xl mb-5">
                        📶
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">High-Speed Wi-Fi</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Stay connected with complimentary high-speed optical fiber internet throughout the premises.
                    </p>
                </div>

                <div class="p-8 rounded-2xl bg-gray-50 border border-gray-100 hover:border-amber-200 transition">
                    <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-2xl mb-5">
                        🍽️
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Multi-Cuisine Dining</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Delicious Indian, Continental, and local cuisines prepared fresh by our expert chefs.
                    </p>
                </div>

                <div class="p-8 rounded-2xl bg-gray-50 border border-gray-100 hover:border-amber-200 transition">
                    <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-2xl mb-5">
                        🛎️
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">24/7 Room Service</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Round-the-clock front desk assistance, quick housekeeping, and room dining at any hour.
                    </p>
                </div>

                <div class="p-8 rounded-2xl bg-gray-50 border border-gray-100 hover:border-amber-200 transition">
                    <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-2xl mb-5">
                        🅿️
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Valet Parking</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Secure indoor and outdoor parking space with 24/7 CCTV surveillance and valet service.
                    </p>
                </div>

                <div class="p-8 rounded-2xl bg-gray-50 border border-gray-100 hover:border-amber-200 transition">
                    <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-2xl mb-5">
                        💳
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Easy Payments & UPI</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Seamless cashless payments via Google Pay, PhonePe, Paytm, Debit/Credit Cards or Net Banking.
                    </p>
                </div>

                <div class="p-8 rounded-2xl bg-gray-50 border border-gray-100 hover:border-amber-200 transition">
                    <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-2xl mb-5">
                        ❄️
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Full Climate Control</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Individually controlled air conditioning and heating in all rooms for your maximum comfort.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact & Booking Help Section -->
    <section id="contact" class="py-20 bg-slate-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="text-amber-400 text-xs font-bold uppercase tracking-widest">Get In Touch</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold font-serif mt-2 mb-6">
                        Need Assistance or Quick Booking?
                    </h2>
                    <p class="text-slate-300 mb-8 leading-relaxed">
                        Our reservation desk is available 24 hours a day to answer queries, arrange airport pickups, or take immediate room bookings.
                    </p>

                    <div class="space-y-4 text-slate-300 text-sm">
                        <div class="flex items-center space-x-3">
                            <span class="text-xl">📍</span>
                            <span>Hotel Management System (HMS), Central Ring Road, New Delhi 110001, India</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <span class="text-xl">📞</span>
                            <span>+91 98000 12345 / 1800-120-4678</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <span class="text-xl">✉️</span>
                            <span>support@hotelmanagementsystem.in / reservations@hotelmanagementsystem.in</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white text-gray-800 p-8 rounded-2xl shadow-xl">
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Book Your Stay Today</h3>
                    <p class="text-sm text-gray-600 mb-6">Contact our front desk directly for instant room confirmation and best available rates.</p>

                    <div class="space-y-4">
                        <a href="tel:+919800012345" class="block w-full text-center bg-amber-600 hover:bg-amber-700 text-white font-bold py-3 px-6 rounded-xl transition shadow">
                            📞 Call Us: +91 98000 12345
                        </a>
                        <a href="mailto:support@hotelmanagementsystem.in" class="block w-full text-center bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold py-3 px-6 rounded-xl transition">
                            ✉️ Send Email Inquiry
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-950 text-slate-500 py-10 text-xs border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-4">
            <p>© {{ date('Y') }} Hotel Management System (HMS). All rights reserved.</p>
            <div class="flex items-center space-x-6">
                <a href="{{ route('login') }}" class="text-slate-400 hover:text-amber-400 transition">
                    Staff & Admin Portal
                </a>
            </div>
        </div>
    </footer>

</body>
</html>
