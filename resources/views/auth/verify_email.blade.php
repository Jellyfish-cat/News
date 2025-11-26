@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="text-center mb-4">Nhập mã OTP đã gửi về email</h3>

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('verify.email.post') }}">
        @csrf

        <input type="hidden" name="user_id" value="{{ $user_id }}">

        <div class="mb-3">
            <label class="form-label">Mã OTP:</label>
            <input type="text" class="form-control" name="token" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Xác nhận</button>
    </form>
</div>
@endsection
s