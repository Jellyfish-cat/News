@extends('layouts.app')
@section('content')
<div class="wrapper">

  <header class="main-header">
<a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
    <span class="icon-bar"></span>
    <span class="icon-bar"></span>
    <span class="icon-bar"></span>
</a>
  </header>
  <div class="content-wrapper">
    <section class="content-header">
      <h3 class="text-info">Thống kê</h3>
    </section>
    <section class="content ">
      <div class="row ">
    <!-- Tổng bài viết -->
    <div class="col-lg-3 col-xs-6">
      <div class="small-box bg-aqua">
        <div class="inner">
          <h3>{{ $totalNews }}</h3>
          <p>Tổng bài viết</p>
        </div>
        <div class="icon">
          <i class="bi bi-journal-richtext"></i>
        </div>
      </div>
    </div>
    <!-- Bài viết đã duyệt -->
    <div class="col-lg-3 col-xs-6">
      <div class="small-box bg-green">
        <div class="inner">
          <h3>{{ $tindaduyet }}</h3>
          <p>Bài viết đã duyệt</p>
        </div>
        <div class="icon">
          <i class="bi bi-check-circle-fill"></i>
        </div>
      </div>
    </div>
    <!-- Bài viết chờ duyệt -->
    <div class="col-lg-3 col-xs-6">
      <div class="small-box bg-yellow">
        <div class="inner">
          <h3>{{ $tinchuaduyet }}</h3>
          <p>Bài viết chờ duyệt</p>
        </div>
        <div class="icon">
          <i class="bi bi-hourglass-split"></i>
        </div>
      </div>
    </div>
        <!-- Tổng lượt xem -->
    <div class="col-lg-3 col-xs-6">
      <div class="small-box bg-light-blue">
        <div class="inner">
          <h3>{{ $totalViews }}</h3>
          <p>Tổng lượt xem</p>
        </div>
        <div class="icon">
          <i class="bi bi-eye-fill"></i>
        </div>
      </div>
    </div>
    <!-- Bình luận hợp lệ -->
    <div class="col-lg-3 col-xs-6">
      <div class="small-box" style="background:#605ca8; color:white;">
        <div class="inner">
          <h3>{{ $totalComments }}</h3>
          <p>Bình luận hợp lệ</p>
        </div>
        <div class="icon">
          <i class="bi bi-chat-dots-fill"></i>
        </div>
      </div>
    </div>

    <!-- Bình luận bị báo cáo -->
    <div class="col-lg-3 col-xs-6">
      <div class="small-box bg-red">
        <div class="inner">
          <h3>{{ $commentbaocao }}</h3>
          <p>Bình luận bị ẩn</p>
        </div>
        <div class="icon">
          <i class="bi bi-flag-fill"></i>
        </div>
      </div>
    </div>
    <!-- Tổng lượt tìm kiếm -->
    <div class="col-lg-3 col-xs-6">
      <div class="small-box bg-teal">
        <div class="inner">
          <h3>{{ $totalSearches }}</h3>
          <p>Tổng lượt tìm kiếm</p>
        </div>
        <div class="icon">
          <i class="bi bi-search-heart-fill"></i>
        </div>
      </div>
    </div>

    <!-- Tổng người dùng -->
    <div class="col-lg-3 col-xs-6">
      <div class="small-box bg-navy">
        <div class="inner">
          <h3>{{ $totalUsers }}</h3>
          <p>Tổng người dùng</p>
        </div>
        <div class="icon">
          <i class="bi bi-people-fill"></i>
        </div>
      </div>
    </div>
     <div class="row">
    <!-- TỈ LỆ BÀI VIẾT -->
    <div class="col-lg-4 col-md-5 col-sm-6">
      <div class="box box-success">
        <div class="box-header with-border">
          <h3 class="box-title">Tỉ lệ bài viết</h3>
        </div>
        <div class="box-body">
          <canvas id="pieChart" style="height:250px"></canvas>
        </div>
      </div>
    </div>
    <!-- TỈ LỆ BÌNH LUẬN -->
   <div class="col-lg-4 col-md-5 col-sm-6">
      <div class="box box-danger">
        <div class="box-header with-border">
          <h3 class="box-title">Tỉ lệ bình luận</h3>
        </div>
        <div class="box-body">
          <canvas id="pieChartCM" style="height:250px"></canvas>
        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-5 col-sm-6">
      <div class="box box-warning">
        <div class="box-header with-border">
          <h3 class="box-title">Tỉ lệ người dùng</h3>
        </div>
        <div class="box-body">
          <canvas id="pieChartU" style="height:250px"></canvas>
        </div>
      </div>
    </div>
    <div class="col-lg-6 col-md-5 col-sm-6">
      <div class="box box-danger">
        <div class="box-header with-border">
          <h3 class="box-title">Tỉ lệ lượt xem bài viết</h3>
        </div>
        <div class="box-body">
          <canvas id="pieChartV" style="height:250px"></canvas>
        </div>
      </div>
    </div>
    
    <div class="col-lg-6 col-md-5 col-sm-6">
      <div class="box box-danger">
        <div class="box-header with-border">
          <h3 class="box-title">Tỉ lệ bài viết được yêu thích</h3>
        </div>
        <div class="box-body">
          <canvas id="pieChartF2" style="height:250px"></canvas>
        </div>
      </div>
    </div>
</div>
<div class="row">
    <!-- BIỂU ĐỒ BÀI VIẾT THEO THÁNG -->
    <div class="col-md-12">
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title">Bài viết theo tháng</h3>
        </div>
        <div class="box-body">
          <canvas id="barChart" style="height:250px"></canvas>
        </div>
      </div>
    </div>

</div>
      </div>
    </section>
  @include('layouts.footer')
</div>

<script>
const barCtx = document.getElementById('barChart').getContext('2d');
new Chart(barCtx, {
    type: 'bar',
    data: {
        labels: @json($labels),
        datasets: [{
            label: 'Bài viết đã duyệt',
            data: @json($daduyet),
            backgroundColor: 'rgba(54, 162, 235, 0.7)'
        },
      {
            label: 'Bài viết chưa duyệt',
            data: @json($chuaduyet),
            backgroundColor: 'rgba(255, 206, 86, 0.7)'
        }]
    },
    
});

const pieCtx = document.getElementById('pieChart').getContext('2d');
new Chart(pieCtx, {
    type: 'pie',
    data: {
        labels: ['Chờ duyệt','Đã duyệt'],
        datasets: [{
            data: [{{$tinchuaduyet}}, {{$tindaduyet}}],
            backgroundColor: ['#f39c12','#00a65a']
        }]
    }
});
const dataFavorite = [
    @foreach($news as $item)
        {{ $saved->where('news_id', $item->id)->count() }},
    @endforeach
];
 const labels = [
        @foreach($news as $item)
            "{{ $item->title }}",
        @endforeach
    ];

const dataViews = [
        @foreach($news as $item)
            {{ $item->view }},
        @endforeach
    ];
const pieF = document.getElementById('pieChartF2').getContext('2d');

    new Chart(pieF, {
        type: 'pie',
        data: {
            labels: labels,
            datasets: [{
                data: dataFavorite,
                backgroundColor: [
                    @foreach($news as $item)
                        '#' + Math.floor(Math.random()*16777215).toString(16),
                    @endforeach
                ]
            }]
        }
    });
const pieV = document.getElementById('pieChartV').getContext('2d');

    new Chart(pieV, {
        type: 'pie',
        data: {
            labels: labels,
            datasets: [{
                data: dataViews,
                backgroundColor: [
                    @foreach($news as $item)
                        '#' + Math.floor(Math.random()*16777215).toString(16),
                    @endforeach
                ]
            }]
        }
    });
const pieCM = document.getElementById('pieChartCM').getContext('2d');
new Chart(pieCM, {
    type: 'pie',
    data: {
        labels: ['Bình luận bị ẩn','Bình luận hợp lệ'],
        datasets: [{
            data: [{{$commentbaocao}}, {{$totalComments}}],
            backgroundColor: ['#f39c12','#00a65a']
        }]
    }
});
const pieU = document.getElementById('pieChartU').getContext('2d');
new Chart(pieU, {
    type: 'pie',
    data: {
        labels: ['Admin','Độc giả','Tác giả'],
        datasets: [{
            data: [{{$admin}}, {{$user}},{{$writer}}],
            backgroundColor: ['#f39c12','#00a65a',"#0073b7"]
        }]
    }
});
</script>
@endsection
