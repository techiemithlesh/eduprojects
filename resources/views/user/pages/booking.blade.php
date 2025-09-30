@extends('user.layout.master')

@section('title', 'Book a Demo - SchoolExcel')

@section('content')
<section class="relative bg-gradient-to-b from-gray-50 to-white py-20">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
        <!-- Heading -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900">Book a Free Demo</h1>
            <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">
                Experience how <span class="font-semibold text-purple-600">SchoolExcel</span> can simplify childcare 
                & school management. Fill in your details and we’ll reach out soon.
            </p>
        </div>

        <!-- Card -->
        <div class="bg-white shadow-xl rounded-2xl grid grid-cols-1 lg:grid-cols-2 overflow-hidden">
            
            <!-- Left (Form) -->
            <div class="p-8 sm:p-10 lg:p-12">
                <form action="{{ route('demo.submit') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Row 1 -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Full Name</label>
                            <input type="text" name="name" required
                                class="mt-2 w-full px-4 py-2 text-base rounded-lg border border-gray-300 
                   focus:border-purple-500 focus:ring-purple-500 shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email Address</label>
                            <input type="email" name="email" required
                                class="mt-2 w-full px-4 py-2 text-base rounded-lg border border-gray-300 
                   focus:border-purple-500 focus:ring-purple-500 shadow-sm">
                        </div>
                    </div>

                    <!-- Row 2 -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Phone Number</label>
                            <input type="text" name="phone"
                                class="mt-2 w-full px-4 py-2 text-base rounded-lg border border-gray-300 
                   focus:border-purple-500 focus:ring-purple-500 shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">School / Organization</label>
                            <input type="text" name="organization"
                                class="mt-2 w-full px-4 py-2 text-base rounded-lg border border-gray-300 
                   focus:border-purple-500 focus:ring-purple-500 shadow-sm">
                        </div>
                    </div>

                    <!-- Role -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Your Role</label>
                        <select name="role"
                            class="mt-2 w-full px-4 py-2 text-base rounded-lg border border-gray-300 
                   focus:border-purple-500 focus:ring-purple-500 shadow-sm">
                            <option value="">Select role</option>
                            <option value="Principal">Principal</option>
                            <option value="Teacher">Teacher</option>
                            <option value="Administrator">Administrator</option>
                            <option value="Parent">Parent</option>
                        </select>
                    </div>

                    <!-- Preferred Date -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Preferred Date & Time</label>
                        <input type="datetime-local" name="preferred_time"
                            class="mt-2 w-full px-4 py-2 text-base rounded-lg border border-gray-300 
                   focus:border-purple-500 focus:ring-purple-500 shadow-sm">
                    </div>

                    <!-- Message -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Message</label>
                        <textarea name="message" rows="3"
                            class="mt-2 w-full px-4 py-2 text-base rounded-lg border border-gray-300 
                   focus:border-purple-500 focus:ring-purple-500 shadow-sm"></textarea>
                    </div>

                    <!-- Submit -->
                    <div>
                        <button type="submit"
                            class="w-full py-2 px-4 text-white font-semibold rounded-lg shadow-lg
                                   bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 transition">
                            🚀 Book My Demo
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right (Illustration / Image) -->
            <div class="hidden lg:flex items-center justify-center bg-gradient-to-br from-purple-50 to-purple-100 p-12">
                <img src="https://cdn-icons-png.flaticon.com/512/1048/1048953.png"
                     alt="Book Demo" class="w-72 h-72 object-contain drop-shadow-lg">
            </div>
        </div>
    </div>
</section>
@endsection
