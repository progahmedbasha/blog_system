@extends('dashboard.admin.layouts.master')

@section('content')
<div class="container mt-4">
    <h2>إضافة كتاب جديد</h2>
    <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('dashboard.admin.books.form')
        <button class="btn btn-success mt-3">حفظ الكتاب</button>
    </form>
</div>
@endsection
