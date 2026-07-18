<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'KawaSpace') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=nunito:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Bắt buộc phải có thẻ này để Livewire hoạt động -->
        @livewireStyles
    </head>
    <!-- Thêm class font-nunito và background màu sakura nhạt nhất -->
    <body class="font-nunito antialiased bg-sakura-50 text-gray-800">
        <div class="min-h-screen">
            <!-- Header (Thanh điều hướng trên cùng) -->
            @include('layouts.navigation')

            <!-- Container chính: Cấu trúc Grid 3 cột -->
            <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    
                    <!-- Cột trái: Menu Sidebar (Chiếm 1 phần) -->
                    <div class="hidden md:block col-span-1">
                        <div class="bg-white rounded-2xl shadow-sm p-4 sticky top-6">
                            <ul class="space-y-4">
                                <li>
                                    <!-- Nút menu bo góc, hover đổi màu hồng -->
                                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-sakura-100 text-gray-700 hover:text-sakura-600 transition">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                        <span class="font-bold">Bảng tin</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="flex items-center gap-3 p-3 rounded-xl hover:bg-sakura-100 text-gray-700 hover:text-sakura-600 transition">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        <span class="font-bold">Hồ sơ của tôi</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="flex items-center gap-3 p-3 rounded-xl hover:bg-sakura-100 text-gray-700 hover:text-sakura-600 transition">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                        <span class="font-bold">Tin nhắn</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Cột giữa: Nội dung chính (Chiếm 2 phần). Biến $slot của Blade sẽ đổ nội dung vào đây -->
                    <div class="col-span-1 md:col-span-2 space-y-6">
                        {{ $slot }}
                    </div>

                    <!-- Cột phải: Gợi ý kết bạn (Chiếm 1 phần) -->
                    <div class="hidden md:block col-span-1">
                        <div class="bg-white rounded-2xl shadow-sm p-4 sticky top-6">
                            <h3 class="font-bold text-gray-500 mb-4">Gợi ý theo dõi</h3>
                            <!-- Chỗ này sau này chúng ta sẽ dùng Livewire để đổ data ra -->
                            <div class="text-sm text-gray-400 italic">Tính năng đang xây dựng...</div>
                        </div>
                    </div>

                </div>
            </main>
        </div>
        
        <!-- Bắt buộc phải có thẻ này để Livewire hoạt động -->
        @livewireScripts
    </body>
</html>