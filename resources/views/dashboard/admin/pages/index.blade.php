@extends('dashboard.admin.layouts.master')
@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Pages</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                <li class="breadcrumb-item">Pages</li>
                <li class="breadcrumb-item active">Pages</li>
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
                                <a href="{{ route('pages.create') }}" class="btn  btn-outline-primary">Add</a>
                            </div>
                            <div class="col mb-3">
                                <form method="get" class="form-inline" action="http://127.0.0.1:8000/admin/countries"
                                    style="margin-left: 45%;">
                                    <input class=" form-control form-control-solid w-250px ps-15" name="search"
                                        type="text" placeholder="Search Pages" required="">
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
                                        <th>الرابط (Slug)</th>
                                        <th>صورة</th>
                                        <th>تاريخ الإنشاء</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($pages as $page)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $page->title }}</td>
                                            <td>{{ $page->slug }}</td>
                                            <td>
                                                @if ($page->getFirstMediaUrl('images'))
                                                    <img src="{{ $page->getFirstMediaUrl('images') }}" width="80">
                                                @else
                                                    <span class="text-muted">لا توجد صورة</span>
                                                @endif
                                            </td>
                                            <td>{{ $page->created_at->format('Y-m-d') }}</td>
                                            <td>
                                                <a href="{{ route('pages.edit', $page) }}" class="btn btn-sm btn-warning">تعديل</a>
                                                <form action="{{ route('pages.destroy', $page) }}" method="POST" class="d-inline">
                                                    @csrf @method('DELETE')
                                                    <button class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="6" class="text-center">لا توجد صفحات بعد</td></tr>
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