@extends('user.layout.master')

@section('title', 'Welcome to EduProject')

@section('content')
    <x-user.hero />
    <x-user.trusted-by />

    <!-- WHY SCHOOLEXCEL -->

    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <!-- Heading -->
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                SchoolExcel - Your All-in-One Childcare & School Management System
            </h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Streamline operations and grow with the most trusted daycare & school software for every institution.
            </p>

            <!-- Features Grid -->
            <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

                <!-- Card 1 -->
                <div class="bg-white shadow-md rounded-2xl p-6 hover:shadow-xl transition">
                    <div class="text-4xl mb-4">📈</div>
                    <h3 class="font-semibold text-lg">Amplify Your Revenue</h3>
                    <p class="text-gray-600 text-sm mt-2">
                        Boost enrollments and maximize profits with AI-driven insights.
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="bg-white shadow-md rounded-2xl p-6 hover:shadow-xl transition">
                    <div class="text-4xl mb-4">👩‍🏫</div>
                    <h3 class="font-semibold text-lg">Empower Your Staff</h3>
                    <p class="text-gray-600 text-sm mt-2">
                        Free up your staff’s time to focus on what truly matters—caring for children.
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="bg-white shadow-md rounded-2xl p-6 hover:shadow-xl transition">
                    <div class="text-4xl mb-4">⏰</div>
                    <h3 class="font-semibold text-lg">Build Parent Connections</h3>
                    <p class="text-gray-600 text-sm mt-2">
                        Keep parents involved at every step of their child’s journey.
                    </p>
                </div>

                <!-- Card 4 -->
                <div class="bg-white shadow-md rounded-2xl p-6 hover:shadow-xl transition">
                    <div class="text-4xl mb-4">🏆</div>
                    <h3 class="font-semibold text-lg">Become a World Class Brand</h3>
                    <p class="text-gray-600 text-sm mt-2">
                        Elevate your institution with innovation and operational excellence.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- TAB SECTIONS -->

    @php
        $tabs = [
            [
                'id' => 1,
                'title' => 'Enrollment',
                'heading' => 'Manage Enrollment From Inquiry to Admission',
                'description' => 'Meet your admission targets with ease using our daycare enrollment software.',
                'points' => [
                    'Capture inquiries from all sources and schedule tours',
                    'Manage waitlists efficiently and optimize your capacity',
                    'Run tailored marketing campaigns to attract more families',
                    'Simplify and digitize your entire enrollment journey'
                ],
                'image' => 'https://cdn.prod.website-files.com/66d29a238e58012365d58156/66d2ba4f17251ca9299839ab_Frame%203744%20(1).webp'
            ],
            [
                'id' => 2,
                'title' => 'Attendance',
                'heading' => 'Smart Attendance Tracking',
                'description' => 'Track attendance in real-time with RFID & mobile apps.',
                'points' => [],
                'image' => 'https://via.placeholder.com/500x350'
            ],
            [
                'id' => 3,
                'title' => 'Billing',
                'heading' => 'Automated Billing & Invoicing',
                'description' => 'Simplify fee collection with online payments & reminders.',
                'points' => [],
                'image' => 'https://via.placeholder.com/500x350'
            ],
            [
                'id' => 4,
                'title' => 'Communication',
                'heading' => 'Seamless Communication',
                'description' => 'Keep parents informed via SMS, email, and app notifications.',
                'points' => [],
                'image' => 'https://via.placeholder.com/500x350'
            ],
            [
                'id' => 5,
                'title' => 'Reports',
                'heading' => 'Insightful Reports',
                'description' => 'Generate detailed reports for better decision-making.',
                'points' => [],
                'image' => 'https://via.placeholder.com/500x350'
            ],
        ];
    @endphp

    <section class="bg-white py-12">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <h2 class="text-3xl md:text-4xl text-center font-bold text-gray-900 mb-4">
                Preschool Software That Adapts to Your Center’s Needs
            </h2>

            <p class="text-gray-600 max-w-2xl mx-auto">
                Support every role in your center with childcare software built for real, evolving needs.
            </p>

            <!-- Tabs Navigation -->
            <div x-data="{ activeTab: 1 }">
                <div class="flex flex-wrap justify-center border-b border-gray-200 mb-8 space-x-4">
                    @foreach ($tabs as $tab)
                        <button class="px-4 py-2 text-sm sm:text-base font-medium rounded-t-md"
                            :class="activeTab === {{ $tab['id'] }} ? 'text-purple-600 border-b-2 border-purple-600' : 'text-gray-500 hover:text-purple-600'"
                            @click="activeTab = {{ $tab['id'] }}">
                            {{ $tab['title'] }}
                        </button>
                    @endforeach
                </div>

                <!-- Tabs Content -->
                <div class="grid grid-cols-1 lg:grid-cols-2 items-center gap-10">
                    @foreach ($tabs as $tab)
                        <!-- Left Content -->
                        <div x-show="activeTab === {{ $tab['id'] }}" class="space-y-6">
                            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 leading-tight">
                                {{ $tab['heading'] }}
                            </h2>
                            <p class="text-lg text-gray-600 max-w-xl">{{ $tab['description'] }}</p>

                            @if (!empty($tab['points']))
                                <ul class="list-disc pl-6 text-gray-700 space-y-2 text-base">
                                    @foreach ($tab['points'] as $point)
                                        <li>{{ $point }}</li>
                                    @endforeach
                                </ul>
                            @endif

                            <div class="flex flex-wrap gap-4 pt-4">
                                <button
                                    class="px-6 py-3 bg-purple-600 text-white font-medium rounded-lg shadow hover:bg-purple-700 transition">
                                    Book Demo
                                </button>
                                <button
                                    class="px-6 py-3 border border-purple-600 text-purple-600 font-medium rounded-lg hover:bg-purple-50 transition">
                                    Explore Features
                                </button>
                            </div>
                        </div>

                        <!-- Right Image -->
                        <div x-show="activeTab === {{ $tab['id'] }}" class="flex justify-center">
                            <img src="{{ $tab['image'] }}" alt="{{ $tab['title'] }}"
                                class="rounded-2xl shadow-xl max-w-md lg:max-w-lg">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES -->
    @php
        $features = [
            [
                'icon' => '🌱', // You can replace with SVGs or images
                'title' => 'Crafted for Childcare',
                'desc' => 'Customizable features and dashboards tailored to your childcare’s needs.'
            ],
            [
                'icon' => '📍',
                'title' => 'Multi-center Ready',
                'desc' => 'Ensure consistent quality of care across all your centers.'
            ],
            [
                'icon' => '💲',
                'title' => 'Transparent Pricing',
                'desc' => 'Enjoy the lowest processing fees with no hidden charges.'
            ],
            [
                'icon' => '✅',
                'title' => 'Lifetime Access',
                'desc' => 'Unlimited media uploads and lifetime access to all your data.'
            ],
        ];
    @endphp

    <section class="py-16 bg-gradient-to-b from-white to-gray-50">
        <div class="max-w-6xl mx-auto px-6 lg:px-8">
            <h2 class="text-3xl sm:text-4xl font-bold text-center mb-12">
                Beyond Features: Why We’re the Best Daycare Software
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($features as $feature)
                    <div class="bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition">
                        <div class="flex items-center justify-center w-12 h-12 rounded-full bg-blue-100 mb-4 text-2xl">
                            {{ $feature['icon'] }}
                        </div>
                        <h3 class="font-semibold text-lg mb-2">{{ $feature['title'] }}</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            {{ $feature['desc'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>


    <!-- TESTIMONIALS -->

    <x-user.testimonials />

    <x-user.cta headline="The world’s first AI-powered childcare management app!"
        subtext="Join 3000+ customers worldwide in creating exceptional experiences." buttonText="Try SchoolExcel Now"
        buttonLink="/register" />






@endsection