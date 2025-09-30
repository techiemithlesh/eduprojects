@props(['menu', 'mobile' => false])

@if($mobile ?? false)
    {{-- Mobile Version --}}
    <div x-data="{ open: false }" class="border-b border-gray-100 last:border-b-0">
        @if(!empty($menu['url']))
            {{-- Simple link for mobile --}}
            <a href="{{ $menu['url'] }}" class="block py-3 font-medium text-gray-700 hover:text-blue-600">
                {{ $menu['title'] }}
            </a>
        @else
            {{-- Expandable menu for mobile --}}
            <button @click="open = !open"
                class="w-full text-left py-3 font-medium text-gray-700 hover:text-blue-600 flex items-center justify-between">
                <span>{{ $menu['title'] }}</span>
                @if(!empty($menu['items']))
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform duration-200"
                        :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                @endif
            </button>

            @if(!empty($menu['items']))
                <div x-show="open" x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-2" class="pb-3 space-y-3 bg-gray-50">

                    {{-- Optional Header for mobile --}}
                    @if(!empty($menu['heading']) || !empty($menu['description']))
                        <div class="px-4 pt-3 pb-2 border-b border-gray-200">
                            @if(!empty($menu['heading']))
                                <h4 class="text-lg font-bold text-gray-900">{{ $menu['heading'] }}</h4>
                            @endif
                            @if(!empty($menu['description']))
                                <p class="text-sm text-gray-600 mt-1">{{ $menu['description'] }}</p>
                            @endif
                        </div>
                    @endif

                    {{-- Menu items --}}
                    @foreach($menu['items'] as $item)
                        <div class="px-4 py-2 hover:bg-white rounded-lg mx-2 cursor-pointer">
                            <div class="flex items-start space-x-3">
                                <span class="text-xl flex-shrink-0">{{ $item['icon'] }}</span>
                                <div class="flex-1">
                                    <h5 class="font-semibold text-gray-900 text-sm">{{ $item['title'] }}</h5>
                                    <p class="text-gray-600 text-xs mt-1 leading-relaxed">{{ $item['desc'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @endif
    </div>
@else
    {{-- Desktop Version --}}
    <div x-data="{ open: false }" class="relative">
        {{-- If link only (like pricing) --}}
        @if(!empty($menu['url']))
            <a href="{{ $menu['url'] }}" class="py-3 font-medium flex items-center space-x-2 hover:text-blue-600">
                <span>{{ $menu['title'] }}</span>
            </a>
        @else
            {{-- Button with dropdown --}}
            <button @mouseenter="open = true"
                @mouseleave="setTimeout(() => { if (!$refs.dropdown.matches(':hover')) open = false }, 100)"
                class="py-3 font-medium flex items-center space-x-2 hover:text-blue-600 transition-colors">
                <span>{{ $menu['title'] }}</span>
                @if(!empty($menu['items']))
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform duration-200"
                        :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                @endif
            </button>

            {{-- Dropdown --}}
            @if(!empty($menu['items']))
                <div x-show="open" x-ref="dropdown" @mouseenter="open = true" @mouseleave="open = false"
                    x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-1"
                    class="fixed left-12 right-12 bg-white shadow-2xl border-t border-gray-100 z-50"
                    :style="`top: ${$el.closest('nav').offsetHeight}px;`">
                    <div class="container mx-auto px-6 py-8">
                        {{-- Optional Header --}}
                        @if(!empty($menu['heading']) || !empty($menu['description']))
                            <div class="mb-8">
                                @if(!empty($menu['heading']))
                                    <h3 class="text-2xl font-bold text-gray-900">{{ $menu['heading'] }}</h3>
                                @endif
                                @if(!empty($menu['description']))
                                    <p class="text-gray-600 mt-2 text-lg">{{ $menu['description'] }}</p>
                                @endif
                            </div>
                        @endif

                        {{-- Items --}}
                        <div class="grid md:grid-cols-3 gap-8">
                            @foreach($menu['items'] as $item)
                                <div
                                    class="flex items-start space-x-4 p-4 rounded-xl hover:bg-gray-50 transition-colors duration-150 cursor-pointer group">
                                    <span
                                        class="text-3xl flex-shrink-0 group-hover:scale-110 transition-transform duration-150">{{ $item['icon'] }}</span>
                                    <div>
                                        <h4 class="font-semibold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors">
                                            {{ $item['title'] }}</h4>
                                        <p class="text-gray-600 text-sm leading-relaxed">{{ $item['desc'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        @endif
    </div>
@endif