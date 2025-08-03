@extends('layouts.admin')

@section('title', 'Dashboard - Cập nhật quyền')

@section('content')
    <div id="content" class="container-fluid">
        <div class="row">
            <div class="col-4">
                <div class="card sticky-top" style="top: 5rem;">
                    <div class="card-header fw-bold">
                        <h5 class="m-0 py-2">Cập nhật quyền</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('permission.update', $permission->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label for="name">Tên quyền</label>
                                <input class="form-control" type="text" name="name" id="name" value="{{old('name', $permission->name)}}" placeholder="Nhập tên quyền. VD: post.add">
                            </div>
                            <br>
                            <div class="form-group">
                                <label for="description">Mô tả</label>
                                <textarea class="form-control" type="text" name="description" id="description" placeholder="Nhập mô tả">{{old('description', $permission->description)}}</textarea>
                            </div>
                            <br>
                            <button type="submit" class="btn btn-primary">Cập nhật</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-8">
                <div class="card">
                    <div class="card-header fw-bold">
                        <h5 class="m-0 py-2">Danh sách quyền</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Tên quyền</th>
                                    <th>Mô tả</th>
                                    <th>Tác vụ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($permissions as $key => $permission)
                                    <tr>
                                        <td></td>
                                        <td colspan="3"><strong> {{ ucfirst($key) }}</strong></td>
                                    </tr>
                                    @foreach ($permission as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>|---{{ $item->name }}</td>
                                            <td>{{ $item->description }}</td>
                                            <td>
                                                <a href="{{ route('permission.edit', $item->id) }}"
                                                    class="btn btn-success btn-sm rounded-0 text-white" type="button"
                                                    data-toggle="tooltip" data-placement="top" title="Sửa"><i
                                                        class="bi bi-pencil-square"></i></a>

                                                <a href="{{ route('permission.destroy', $item->id) }}"
                                                    class="btn btn-danger btn-sm rounded-0 text-white" type="button"
                                                    data-toggle="tooltip" data-placement="top" title="Xóa"><i
                                                        class="bi bi-trash"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
