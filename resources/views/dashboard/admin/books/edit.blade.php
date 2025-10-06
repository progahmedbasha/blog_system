@extends('dashboard.admin.layouts.master')

@section('content')
<div class="container mt-4">
    <h2>تعديل كتاب</h2>
    <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('dashboard.admin.books.form')
        <button class="btn btn-success mt-3">تحديث الكتاب</button>
    </form>
</div>
@endsection
