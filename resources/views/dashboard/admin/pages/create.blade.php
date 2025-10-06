@extends('dashboard.admin.layouts.master')

@section('content')
<div class="container mt-4">
    <h2>إضافة صفحة جديدة</h2>

    <form action="{{ route('pages.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- العنوان --}}
        <div class="form-group mt-3">
            <label>عنوان الصفحة</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        {{-- المحتوى --}}
        <div class="form-group mt-3">
            <label>المحتوى</label>
            <textarea name="content" id="editor" class="form-control" rows="10">{{ old('content') }}</textarea>
        </div>

        {{-- الصورة --}}
        <div class="form-group mt-3">
            <label>صورة الصفحة</label>
            <input type="file" name="image" class="form-control">
        </div>

        <hr>

        {{-- SEO --}}
        <h5 class="mt-4">بيانات SEO</h5>
        <div class="form-group mt-2">
            <label>Meta Title</label>
            <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title') }}">
        </div>

        <div class="form-group mt-2">
            <label>Meta Description</label>
            <textarea name="meta_description" class="form-control" rows="3">{{ old('meta_description') }}</textarea>
        </div>

        <div class="form-group mt-2">
            <label>Meta Keywords</label>
            <input type="text" name="meta_keywords" class="form-control" value="{{ old('meta_keywords') }}">
        </div>

        <button class="btn btn-success mt-4">حفظ الصفحة</button>
        <a href="{{ route('pages.index') }}" class="btn btn-secondary mt-4">رجوع</a>
    </form>
</div>
@endsection

@section('scripts')
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('editor', {
        filebrowserUploadUrl: "{{ route('ckeditor.upload', ['_token' => csrf_token()]) }}",
        filebrowserUploadMethod: 'form'
    });
</script>

@endsection
