<x-app-layout>
    <!-- Khu vực này sẽ tự động lọt vào biến $slot ở file app.blade.php phía trên -->
    
    <!-- Đây sẽ là chỗ chứa ô "Bạn đang nghĩ gì?" -->
    <div class="bg-white rounded-2xl shadow-sm p-6 mb-6">
        <h2 class="text-xl font-bold text-sakura-500 mb-4">Xin chào, {{ Auth::user()->name }}!</h2>
        <div class="text-gray-500 text-sm">Form đăng bài sẽ nằm ở đây...</div>
    </div>

    <!-- Đây sẽ là chỗ chứa danh sách bài viết -->
    <div class="space-y-4">
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <div class="text-gray-500 text-center py-10">
                Chưa có bài viết nào. Hãy là người đầu tiên đăng bài!
            </div>
        </div>
    </div>
</x-app-layout>