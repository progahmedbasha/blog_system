@extends('dashboard.admin.layouts.master')
@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Books</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                <li class="breadcrumb-item">Pages</li>
                <li class="breadcrumb-item active">Books</li>
            </ol>
        </nav>
    </div>
    <!-- End Page Title -->
    <section class="section">
        <div class="row">
            <div class="col-xl-12 mb-30">
                <div class="card">
                    <div class="card-body">
                        <br>
                        <div class="row">
                            <div class="col mb-3">
                                <a href="{{ route('books.create') }}" class="btn  btn-outline-primary">Add</a>
                            </div>
                            <div class="col mb-3">
                                <form method="get" class="form-inline" action="http://127.0.0.1:8000/admin/countries"
                                    style="margin-left: 45%;">
                                    <input class=" form-control form-control-solid w-250px ps-15" name="search"
                                        type="text" placeholder="Search Books" required="">
                                    <button type="submit" class="btn btn-light-primary me-3"><i
                                            class="fa fa-search"></i></button>
                                    <a href="http://127.0.0.1:8000/admin/countries" class="btn btn-light-primary me-3"
                                        style="margin-top:0px;"><i class="fa fa-times"></i></a>
                                </form>
                            </div>
                        </div>
                        @if(Session::has('success'))
                        <script>
                            toastr.success(" {{ Session::get('success') }} ");
                        </script>
                        @endif
                        <div class="table-responsive" style="text-align:center;">
                            <table id="datatable" class="table table-striped table-bordered p-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>العنوان</th>
                                        <th>صورة الغلاف</th>
                                        <th>تاريخ الإنشاء</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($books as $book)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $book->title }}</td>
                                            <td>
                                                @if($book->first_cover_url)
                                                    <img src="{{ $book->first_cover_url  }}" width="80">
                                                @else
                                                    لا توجد صورة
                                                @endif
                                            </td>
                                            <td>{{ $book->created_at->format('Y-m-d') }}</td>
                                            <td>
                                                <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">تعديل</a>
                                                <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline">
                                                    @csrf @method('DELETE')
                                                    <button class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد؟')">حذف</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" class="text-center">لا توجد كتب بعد</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection