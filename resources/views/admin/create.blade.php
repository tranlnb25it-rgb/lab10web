@extends('admin_layout')
@section('title', 'Thêm bài viết')
@section('admin_content')
<div class="panel-box">
    <h3 style="margin-top:0">Thêm bài viết (Validation form)</h3>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- 8.5: hien thi tat ca loi o dau form --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul style="margin:0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="post" action="{{ url('/admin/create') }}" novalidate>
        @csrf
        {{-- 8.6: hien thi loi ngay duoi tung o nhap bang $errors->first() --}}
        <div class="form-group {{ $errors->has('title') ? 'has-error' : '' }}">
            <label>Tiêu đề</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}">
            <span class="help-block">{{ $errors->first('title') }}</span>
        </div>
        <div class="form-group {{ $errors->has('email') ? 'has-error' : '' }}">
            <label>Email</label>
            <input type="text" name="email" class="form-control" value="{{ old('email') }}">
            <span class="help-block">{{ $errors->first('email') }}</span>
        </div>
        <div class="form-group {{ $errors->has('description') ? 'has-error' : '' }}">
            <label>Mô tả</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
            <span class="help-block">{{ $errors->first('description') }}</span>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
@endsection
