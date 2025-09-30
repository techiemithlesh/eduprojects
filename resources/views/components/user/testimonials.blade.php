@php
    $testimonials = [
        [
            'quote' => "SchoolExcel has completely transformed the way we manage our school. From admissions to parent communication, everything feels seamless and efficient.",
            'name' => "Priya Sharma",
            'role' => "Principal, Little Angels School",
            'image' => "https://randomuser.me/api/portraits/women/44.jpg",
            'stars' => 5
        ],
        [
            'quote' => "We’ve boosted enrollment and saved countless hours of manual work. Parents also love the transparency and regular updates.",
            'name' => "Arjun Mehta",
            'role' => "Director, Bright Future Academy",
            'image' => "https://randomuser.me/api/portraits/men/36.jpg",
            'stars' => 5
        ],
        [
            'quote' => "As a parent, I love being connected to my child’s learning journey. SchoolExcel makes communication simple and effective.",
            'name' => "Neha Gupta",
            'role' => "Parent",
            'image' => "https://randomuser.me/api/portraits/women/65.jpg",
            'stars' => 5
        ],

        [
            'quote' => "As a parent, I love being connected to my child’s learning journey. SchoolExcel makes communication simple and effective.",
            'name' => "Mithlesh Patel",
            'role' => "Teacher",
            'image' => "https://randomuser.me/api/portraits/men/36.jpg",
            'stars' => 3
        ],
    ];
@endphp

<div class="bg-white py-20 border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">
        <!-- Heading -->
        <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-6">
            What Our Customers Say
        </h2>
        <p class="text-gray-600 max-w-2xl mx-auto mb-12">
            Trusted by schools, childcare centers, and parents worldwide 🌍
        </p>

        <!-- Swiper -->
        <div class="swiper testimonialSwiper">
            <div class="swiper-wrapper">
                @foreach ($testimonials as $t)
                    <div class="swiper-slide">
                        <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition p-6 max-w-md mx-auto flex flex-col h-full">
                            <p class="text-gray-700 text-base leading-relaxed mb-4">
                                “{{ $t['quote'] }}”
                            </p>
                            <div class="flex items-center space-x-4 mt-auto">
                                <img src="{{ $t['image'] }}" class="w-12 h-12 rounded-full object-cover">
                                <div class="text-left">
                                    <h3 class="font-semibold text-gray-900">{{ $t['name'] }}</h3>
                                    <p class="text-sm text-gray-500">{{ $t['role'] }}</p>
                                    <div class="text-yellow-400 text-sm">
                                        {{ str_repeat('⭐', $t['stars']) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination dots -->
            <div class="swiper-pagination mt-8"></div>
        </div>
    </div>
</div>
