@extends('dashboard.admin.layouts.master')

@section('content')
<div class="container" >
    <h1>إضافة مقال جديد</h1>
    <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('dashboard.admin.articles.form')
        <button class="btn btn-success mt-3">حفظ</button>
    </form>
</div>
@endsection
