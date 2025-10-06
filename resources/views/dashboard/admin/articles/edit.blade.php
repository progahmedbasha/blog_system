@extends('dashboard.admin.layouts.master')

@section('content')
<div class="container" style="direction: rtl; !important">
    <h1>تعديل مقال</h1>
    <form action="{{ route('articles.update', $article) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('dashboard.admin.articles.form')
        <button class="btn btn-success mt-3">تحديث</button>
    </form>
</div>
@endsection
