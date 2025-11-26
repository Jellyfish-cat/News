@extends('layouts.app')
@section('content')
<div class="container mt-5">
    <h3 class="fw-bold mb-4">Lịch sử tìm kiếm của bạn</h3>

    @if($search->count() > 0)
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3">
        @foreach($search as $item)
        <div class="col">
            <div class="card shadow-sm border-0 position-relative hover-card">
                <div class="card-body d-flex justify-content-between align-items-center p-2">
                    <a href="{{ url('/news/' . $item->news_id) }}" class="text-decoration-none text-dark flex-grow-1">
                        <i class="bi bi-search me-2"></i>{{ Str::limit($item->keyword, 30) }}
                    </a>
                    <form action="{{ route('search.delete', $item->id) }}" method="GET" class="ms-2">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-delete btn-sm rounded-circle d-flex align-items-center justify-content-center" 
            style="width:28px; height:28px;" title="Xóa">
        <i class="bi bi-x-lg"></i>
    </button>
</form>
                </div>
                <small class="text-muted ms-2 mb-1 d-block">{{ $item->created_at->diffForHumans() }}</small>
            </div>
        </div>
        @endforeach
    </div>
    @else
        <div class="text-center text-muted py-5">
            <i class="bi bi-clock-history fs-1 mb-2"></i>
            <p>Chưa có lịch sử tìm kiếm nào.</p>
        </div>  
    @endif
</div>
<style>
.btn.btn-delete:hover {
    color: #fff; 
    background-color: #c82333; 
}

.hover-card {
    transition: transform 0.2s, box-shadow 0.2s;
}
.hover-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 .5rem 1rem rgba(0,0,0,.15);
}
.card-body a:hover {
    text-decoration: underline;
}
</style>
@endsection
