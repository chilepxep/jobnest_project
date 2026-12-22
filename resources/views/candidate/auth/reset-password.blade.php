@extends('layouts.candidate')
@section('title', 'Đặt lại mật khẩu mới')
@section('content')
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                @include('auth.partials.reset-password-form')
            </div>
        </div>
    </div>
</section>
@endsection