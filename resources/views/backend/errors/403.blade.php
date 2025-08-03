@extends('layouts.admin')

@section('title', 'Không có quyền truy cập')

@section('content')
    <div id="content" class="container-fluid">
        <div class="card">
            <div class="container text-center d-flex flex-column justify-content-center align-items-center" style="height: 50vh">
                <h1 class="text-danger">403</h1>
                <h2>Bạn không có quyền truy cập vào trang này!</h2>
                <h3>Vui lòng liên hệ Admin để biết thêm chi tiết!</h3>
            </div>
        </div>
    </div>
    
@endsection
