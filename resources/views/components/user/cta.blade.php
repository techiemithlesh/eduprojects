@props([
    'headline' => "The world’s first AI-powered childcare management app!",
    'subtext' => "Join 3000+ customers worldwide in creating exceptional experiences.",
    'buttonText' => "Try SchoolExcel Now",
    'buttonLink' => "#"
])

<section class="bg-blue-50 py-16 relative overflow-hidden">
    <div class="max-w-4xl mx-auto text-center px-6">
        <!-- Headline -->
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-900 mb-4">
            {{ $headline }}
        </h2>

        <!-- Subtext -->
        <p class="text-gray-600 mb-8 text-lg">
            {{ $subtext }}
        </p>

        <!-- CTA Button -->
        <a href="{{ $buttonLink }}"
           class="inline-block px-8 py-4 text-white font-semibold rounded-lg shadow-md
                  bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 transition">
            {{ $buttonText }}
        </a>
    </div>

    <!-- Optional subtle gradient decoration -->
    <div class="absolute inset-0 pointer-events-none"
         style="background: radial-gradient(ellipse at bottom right, rgba(168,85,247,0.08), transparent 70%);">
    </div>
</section>
