@extends('layouts.app')
@section('content')
<div class="container my-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb bg-light p-2 rounded">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Trang chủ</a></li>
            @if(isset($news->Category))
            <li class="breadcrumb-item"><a href="{{ route('tintucchude', ['id' => $news->Category->id]) }}">{{ $news->Category->name }}</a></li>
            @endif
            <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($news->title, 50) }}</li>
        </ol>
    </nav>

   <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5 col-md-8 mx-auto">
        @if($news->image)
       <img src="{{ asset('storage/upload/' . $news->image) }}" class="img-fluid" style="max-height:500px; object-fit:cover;" alt="{{ $news->title }}">
        @endif

        <div class="card-body px-4 py-5">
            <h1 class="fw-bold mb-2">{{ $news->title }}</h1>
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="text-muted small">
                    <span>{{ $news->created_at->format('d/m/Y H:i') }}</span>
                    @if(isset($news->Category))
                        | <span>{{ $news->Category->name }}</span>
                    @endif
                </div>
                
                @auth
                    @php
                    $isSaved = \App\Models\Saved_News::where('user_id', Auth::id())
                                                    ->where('news_id', $news->id)
                                                    ->exists();
                    @endphp
                    <button id="btnSaveNews" 
                            class="btn btn-sm {{ $isSaved ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-3"
                            onclick="toggleSaveNews({{ $news->id }})">
                        <i class="bi {{ $isSaved ? 'bi-bookmark-fill' : 'bi-bookmark' }} me-1" id="iconSave"></i> 
                        <span id="textSave">{{ $isSaved ? 'Đã lưu' : 'Lưu bài viết' }}</span>
                    </button>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                        <i class="bi bi-bookmark me-1"></i> Lưu bài viết
                    </a>
                @endauth
            </div>
            <div class="content-body mb-5" style="line-height: 1.8; font-size: 1.05rem;">
                {!! $news->content !!}
            </div>
            <div class="comments">
                <h5 class="fw-bold mb-3">Bình luận</h5>
                @if(Auth::user())
                <form id="commentForm">
    @csrf
      <div class="mb-3">
<label for="commentContent" class="form-label d-flex align-items-center cursor-pointer">
    @if(Auth::user()->avatar == null)
                                     <img  src="{{ asset('storage/upload/default-avatar.jpg') }}"  alt="Avatar" 
                                            style="height:40px; width:40px; object-fit:cover; border-radius:50%;">
                                    <span class="fw-bold text-dark lh-1 ms-2">{{ Auth::user()->name }}</span>
                                    @else
                                    <img src="{{ asset('storage/upload/' .  Auth::user()->avatar) }}"  alt="Avatar" 
                                            style="height:40px; width:40px; object-fit:cover; border-radius:50%;">
                                    <span class="fw-bold text-dark lh-1 ms-2">{{ Auth::user()->name }}</span>
                                    @endif
</label>
                            <textarea class="form-control" id="commentContent" name="content" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-send-fill me-1"></i> Gửi bình luận</button>
                </form>
</form>
@endif
                <hr style="border-top: 1px solid #000000; ">
                <!-- Danh sách bình luận -->
                @if($news->comments->count() > 0)
                  <ul class="list-group mb-4" id="commentList">
    @forelse($news->comments as $comment)
        @if($comment->status != 2)
        <li class="list-group-item position-relative">

    <strong>{{ $comment->user->name ?? 'Khách' }}</strong>
    <small class="text-muted float-end">{{ $comment->created_at->format('d/m/Y H:i') }}</small>
    <p class="mb-0 mt-1">{{ $comment->content }}</p>
    <div class="dropdown position-absolute top-0 end-0 mt-4 me-2">
        <button class="btn btn-sm border-0 bg-transparent text-secondary" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-three-dots-vertical fs-5"></i>
        </button>

        <ul class="dropdown-menu dropdown-menu-end">
           <li>
    <a class="dropdown-item text-danger" 
       href="{{ route('comment.baocao', ['id' => $comment->id]) }}">
        <i class="bi bi-flag-fill me-1"></i> Báo cáo
    </a>
</li>
        </ul>
    </div>
</li>
        @endif
    @empty
    @endforelse
</ul>
                @else
                    <p class="text-muted">Chưa có bình luận nào.</p>
                @endif
    @if(isset($relatedNews) && $relatedNews->count() > 0)
    <div class="mt-5">
        <h5 class="fw-bold mb-3">Bài viết liên quan</h5>
        <div class="row g-3">
            @foreach($relatedNews as $item)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm rounded-3 overflow-hidden">
                    @if($item->image)
                    <img src="{{ asset('storage/upload/' . $item->image) }}" class="card-img-top" style="height:200px; object-fit:cover;" alt="{{ $item->title }}">
                    @endif
                    <div class="card-body">
                        <h6 class="card-title">
                            <a href="{{ route('news.show', ['id' => $item->id]) }}" class="text-decoration-none text-dark">
                                {{ Str::limit($item->title, 50) }}
                            </a>
                        </h6>
                        <small class="text-muted">{{ $item->created_at->format('d/m/Y') }}</small>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<style>
    .content-body img { max-width: 100%; height: auto; border-radius: 0.5rem; margin: 1rem 0; }
    .breadcrumb a { text-decoration: none; }
    .content-body img {
    max-width: 100%;
    height: auto;
    display: block;
    margin-left: auto;
    margin-right: auto;
}
.content-body p {
    text-align: center;
}

</style>
<script>

    function toggleSaveNews(newsId) {
    const btn = document.getElementById('btnSaveNews');
    const icon = document.getElementById('iconSave');
    const text = document.getElementById('textSave');
    const token = document.querySelector('input[name="_token"]').value;
    btn.classList.add('disabled');
    fetch(`/news/saved/${newsId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token
        },
        body: JSON.stringify({})
    })
    .then(res => {
        if (!res.ok) {
            throw new Error("Lỗi server: " + res.status);
        }
        return res.json();
    })
    .then(data => {
        btn.classList.remove('disabled');
        if (data.status === 'saved') {
            btn.classList.remove('btn-outline-primary');
            btn.classList.add('btn-primary');
            icon.classList.remove('bi-bookmark');
            icon.classList.add('bi-bookmark-fill');
            text.innerText = 'Đã lưu';
        } else if (data.status === 'unsaved') {
            btn.classList.remove('btn-primary');
            btn.classList.add('btn-outline-primary');
            icon.classList.remove('bi-bookmark-fill');
            icon.classList.add('bi-bookmark');
            text.innerText = 'Lưu bài viết';
        }
    })
    .catch(err => {
        console.error(err);
        alert('Có lỗi xảy ra, vui lòng thử lại!');
        btn.classList.remove('disabled');
    });
}
document.getElementById('commentForm').addEventListener('submit', function(e){
    e.preventDefault();

    let content = document.getElementById('commentContent').value;
    let newsId = {{ $news->id }};
    let token = document.querySelector('input[name="_token"]').value;

    fetch(`/comments/create/${newsId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token
        },
        body: JSON.stringify({ content: content })
    })
    .then(res => res.json())
    .then(data => {
        if(data.success){
            let commentList = document.getElementById('commentList');
            if(commentList){
                commentList.insertAdjacentHTML('beforeend', `
                    <li class="list-group-item">
                        <strong>${data.user_name}</strong>
                        <small class="text-muted float-end">${data.created_at}</small>
                        <p class="mb-0 mt-1">${data.content}</p>
                    </li>
                `);
            }
            document.getElementById('commentContent').value = '';
        }
    })
    .catch(err => console.log(err));
});
</script>
    @endsection
