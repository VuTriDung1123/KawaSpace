<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class PostFeed extends Component
{
    // Biến này sẽ được liên kết trực tiếp với ô nhập chữ trên giao diện
    public $content = '';

    // Khai báo luật kiểm tra dữ liệu (Validation)
    protected $rules = [
        'content' => 'required|min:3|max:1000',
    ];

    // Hàm thực thi khi người dùng bấm nút "Đăng bài"
    public function savePost()
    {
        // 1. Kiểm tra dữ liệu xem có hợp lệ không
        $this->validate();

        // 2. Lưu vào Database
        Post::create([
            'user_id' => Auth::id(),
            'content' => $this->content,
        ]);

        // 3. Xóa rỗng ô nhập chữ sau khi đăng thành công
        $this->content = '';

        // 4. Gửi một thông báo nho nhỏ
        session()->flash('message', 'Đã đăng bài thành công!');
    }

    public function render()
    {
        // Lấy danh sách bài viết, kèm theo thông tin người đăng (user), sắp xếp mới nhất lên đầu
        // (Sau này chúng ta sẽ sửa lại câu query này để chỉ lấy bài của người mình Follow)
        $posts = Post::with('user')->latest()->get();

        return view('livewire.post-feed', [
            'posts' => $posts
        ]);
    }
}