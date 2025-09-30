<footer class="bg-gray-900 text-gray-200 mt-12">
    <div class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">

        <!-- About -->
        <div>
            <h4 class="font-semibold text-lg mb-4 text-white">About Us</h4>
            <p class="text-sm leading-relaxed">
                We provide AI-powered childcare and school management solutions 
                that empower institutions to simplify operations, engage parents, 
                and improve learning outcomes.
            </p>
        </div>

        <!-- Quick Links -->
        <div>
            <h4 class="font-semibold text-lg mb-4 text-white">Quick Links</h4>
            <ul class="space-y-2 text-sm">
                <li><a href="{{ url('/features') }}" class="hover:text-purple-400 transition">Features</a></li>
                <li><a href="{{ url('/pricing') }}" class="hover:text-purple-400 transition">Pricing</a></li>
                <li><a href="{{ url('/contact') }}" class="hover:text-purple-400 transition">Contact</a></li>
                <li><a href="{{ url('/privacy-policy') }}" class="hover:text-purple-400 transition">Privacy Policy</a></li>
                <li><a href="{{ url('/terms-and-conditions') }}" class="hover:text-purple-400 transition">Terms & Conditions</a></li>
            </ul>
        </div>

        <!-- Contact -->
        <div>
            <h4 class="font-semibold text-lg mb-4 text-white">Contact</h4>
            <p class="text-sm mb-2">📧 support@schoolexcel.com</p>
            <p class="text-sm">📞 +91 98765 43210</p>
        </div>

        <!-- App Download -->
        <div>
            <h4 class="font-semibold text-lg mb-4 text-white">Get Our App</h4>
            <p class="text-sm mb-3">Download Schoolexcel App for seamless access:</p>
            <a href="https://play.google.com/store/apps/details?id=com.schoolexcel" target="_blank">
                <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg"
                     alt="Download on Playstore"
                     class="h-12 hover:scale-105 transition-transform">
            </a>
        </div>

    </div>

    <!-- Bottom Bar -->
    <div class="bg-gray-800 text-center py-4 text-sm border-t border-gray-700">
        <p>
            © {{ date('Y') }} <span class="font-semibold">{{ config('app.name') }}</span>. 
            All rights reserved.
        </p>
    </div>
</footer>
