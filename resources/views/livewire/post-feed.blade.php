<div>
    <!-- Khu vực 1: Form Đăng Bài -->
    <div class="bg-white rounded-2xl shadow-sm p-6 mb-6">
        
        <!-- Hiển thị thông báo thành công -->
        @if (session()->has('message'))
            <div class="mb-4 text-sakura-600 font-bold bg-sakura-50 p-3 rounded-lg">
                {{ session('message') }}
            </div>
        @endif

        <!-- Bắt sự kiện submit form và gọi hàm savePost ở Backend -->
        <form wire:submit.prevent="savePost">
            <!-- wire:model="content" giúp đồng bộ dữ liệu ô nhập này với biến $content trong PHP -->
            <textarea 
                wire:model="content" 
                class="w-full rounded-xl border-gray-200 focus:border-sakura-400 focus:ring-sakura-400 resize-none transition" 
                rows="3" 
                placeholder="Bạn đang nghĩ gì thế, {{ Auth::user()->name }}?"></textarea>
            
            <!-- Hiển thị lỗi nếu nhập sai luật (ví dụ: quá ngắn) -->
            @error('content') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
            
            <div class="mt-3 flex justify-end">
                <!-- Nút Submit tông màu hồng Kawaii -->
                <button type="submit" class="bg-sakura-400 hover:bg-sakura-500 text-white font-bold py-2 px-6 rounded-xl transition shadow-md shadow-sakura-200">
                    Đăng bài
                </button>
            </div>
        </form>
    </div>

    <!-- Khu vực 2: Danh sách Bài Viết (Feed) -->
    <div class="space-y-4">
        @forelse ($posts as $post)
            <!-- Mỗi bài viết là một cục bo góc -->
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <!-- Header của bài viết (Avatar + Tên + Thời gian) -->
                <div class="flex items-center gap-3 mb-4">
                    <!-- Avatar giả lập bằng chữ cái đầu của tên -->
                    <div class="w-10 h-10 bg-sakura-100 rounded-full flex items-center justify-center font-bold text-sakura-600 text-lg">
                        {{ strtoupper(substr($post->user->name, 0, 1)) }}
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-800">{{ $post->user->name }}</h4>
                        <!-- Hàm diffForHumans() sẽ hiển thị dạng "1 phút trước", "2 ngày trước"... -->
                        <span class="text-xs text-gray-400">{{ $post->created_at->diffForHumans() }}</span>
                    </div>
                </div>
                
                <!-- Nội dung bài viết -->
                <p class="text-gray-700 whitespace-pre-wrap">{{ $post->content }}</p>
            </div>
        @empty
            <!-- Nếu chưa có bài viết nào -->
            <div class="bg-white rounded-2xl shadow-sm p-6 text-center text-gray-500 py-10">
                Không gian này đang trống trải. Hãy là người đầu tiên đăng bài nhé!
            </div>
        @endforelse
    </div>
</div>