@extends('layouts.app')
@section('content')
<div class="wrapper">

  <header class="main-header">
<a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
    <span class="icon-bar"></span>
    <span class="icon-bar"></span>
    <span class="icon-bar"></span>
</a>
      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
          <li class="dropdown user user-menu">
            <ul class="dropdown-menu">
              <li class="user-header">
                <img src="{{ asset('storage/upload/default-avatar.jpg') }}" class="img-circle" alt="User">
                <p>Admin - Quản trị viên</p>
              </li>
              <li class="user-footer">
                <div class="pull-left">
                  <a href="#" class="btn btn-default btn-flat">Profile</a>
                </div>
                <div class="pull-right">
                  <a href="{{ url('/logout') }}" class="btn btn-default btn-flat">Sign out</a>
                </div>
              </li>
            </ul>
          </li>
        </ul>
      </div>
  </header>
  <aside class="main-sidebar">
    <section class="sidebar">
      <ul class="sidebar-menu" data-widget="tree">
        <li><a href="{{ url('/home_admin') }}"><i class="bi bi-speedometer2"></i> <span>Dashboard</span></a></li>
        <li><a href="{{ url('/category') }}"><i class="bi bi-list-task"></i> <span>Quản lý Danh mục</span></a></li>
        <li><a href="{{ url('/news/tinchuaduyet') }}"><i class="bi bi-hourglass-split"></i> <span>Tin chờ duyệt</span></a></li>
        <li><a href="{{ url('/news') }}?status=approved"><i class="bi bi-check-circle"></i> <span>Tin đã duyệt</span></a></li>
        <li><a href="{{ url('/comments/binhluanchuaduyet') }}"><i class="bi bi-chat-left-text"></i> <span>Báo cáo bình luận</span></a></li>
        <li><a href="{{ url('/comments') }}"><i class="bi bi-chat-left-text-fill"></i> <span>Bình luận</span></a></li>
        <li><a href="{{ url('/user') }}"><i class="bi bi-people-fill"></i> <span>Quản lý người dùng</span></a></li>
        <li><a href="{{ url('/search') }}"><i class="bi bi-search"></i> <span>Quản lý từ khóa tìm kiếm</span></a></li>
        <li><a href="{{ url('/statistics') }}"><i class="bi bi-bar-chart-line"></i> <span>Thống kê</span></a></li>
      </ul>
    </section>
  </aside>
  <div class="content-wrapper">
    <section class="content-header">
      <h1>Dashboard</h1>
    </section>
    <section class="content">
      <div class="row">
        <div class="col-lg-3 col-xs-6">
          <div class="small-box bg-aqua">
            <div class="inner">
              <h3>120</h3>
              <p>Tổng bài viết</p>
            </div>
            <div class="icon"><i class="bi bi-list-task"></i></div>
          </div>
        </div>
        <div class="col-lg-3 col-xs-6">
          <div class="small-box bg-green">
            <div class="inner">
              <h3>15</h3>
              <p>Bài viết chờ duyệt</p>
            </div>
            <div class="icon"><i class="bi bi-hourglass-split"></i></div>
          </div>
        </div>
        <div class="col-lg-3 col-xs-6">
          <div class="small-box bg-yellow">
            <div class="inner">
              <h3>200</h3>
              <p>Lượt xem</p>
            </div>
            <div class="icon"><i class="bi bi-eye"></i></div>
          </div>
        </div>
        <div class="col-lg-3 col-xs-6">
          <div class="small-box bg-red">
            <div class="inner">
              <h3>50</h3>
              <p>Người dùng mới</p>
            </div>
            <div class="icon"><i class="bi bi-people-fill"></i></div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-6">
          <div class="box box-primary">
            <div class="box-header with-border"><h3 class="box-title">Bài viết theo tháng</h3></div>
            <div class="box-body">
              <canvas id="barChart" style="height:250px"></canvas>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="box box-success">
            <div class="box-header with-border"><h3 class="box-title">Tỉ lệ bài viết</h3></div>
            <div class="box-body">
              <canvas id="pieChart" style="height:250px"></canvas>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <footer class="main-footer">
    <div class="pull-right hidden-xs">AdminLTE 2</div>
    <strong>&copy; 2025 <a href="#">Your Company</a>.</strong> All rights reserved.
  </footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@2.4.18/dist/js/adminlte.min.js"></script>

<script>
const barCtx = document.getElementById('barChart').getContext('2d');
new Chart(barCtx, {
    type: 'bar',
    data: {
        labels: ['Tháng 1','Tháng 2','Tháng 3','Tháng 4'],
        datasets: [{
            label: 'Bài viết đã duyệt',
            data: [12, 19, 3, 5],
            backgroundColor: 'rgba(54, 162, 235, 0.7)'
        }]
    }
});

const pieCtx = document.getElementById('pieChart').getContext('2d');
new Chart(pieCtx, {
    type: 'pie',
    data: {
        labels: ['Chờ duyệt','Đã duyệt','Bị báo cáo'],
        datasets: [{
            data: [15, 120, 5],
            backgroundColor: ['#f39c12','#00a65a','#dd4b39']
        }]
    }
});
</script>
@endsection
