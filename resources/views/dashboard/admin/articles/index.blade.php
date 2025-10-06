@extends('dashboard.admin.layouts.master')
@section('content')
<main id="main" class="main">
   <div class="pagetitle">
      <h1>Articles</h1>
      <nav>
         <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
            <li class="breadcrumb-item">Pages</li>
            <li class="breadcrumb-item active">Articles</li>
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
                        <a href="{{ route('articles.create') }}" class="btn  btn-outline-primary">Add</a>
                     </div>
                     <div class="col mb-3">
                        <form method="get" class="form-inline" action="http://127.0.0.1:8000/admin/countries"
                           style="margin-left: 45%;">
                           <input class=" form-control form-control-solid w-250px ps-15" name="search"
                              type="text" placeholder="Search Articles" required="">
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
                              <th>العنوان</th>
                              <th>الصورة</th>
                              <th>تاريخ الإنشاء</th>
                              <th>التحكم</th>
                           </tr>
                        </thead>
                        <tbody>
                           @foreach ($articles as $article)
                           <tr>
                              <td>{{ $article->title }}</td>
                              <td>
                                 @if ($article->image_url)
                                 <img src="{{ $article->image_url }}" width="80">
                                 @endif
                              </td>
                              <td>{{ $article->created_at->format('Y-m-d') }}</td>
                              <td>
                                 <a href="{{ route('articles.edit', $article) }}" class="btn btn-sm btn-warning">تعديل</a>
                                 <form action="{{ route('articles.destroy', $article) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('تأكيد الحذف؟')">حذف</button>
                                 </form>
                              </td>
                           </tr>
                           @endforeach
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