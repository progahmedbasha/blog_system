@extends('dashboard.admin.layouts.master')

@section('content')
<main id="main" class="main">
   <div class="pagetitle">
      <h1>Dashboard</h1>
      <nav>
         <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
         </ol>
      </nav>
   </div>

   <section class="section dashboard">
      <div class="row">
         <div class="col-lg-12">
            <div class="card shadow-sm p-4 text-center">
               <h2 style="font-weight: 800; font-size: 2rem;">
                  👋 Welcome to Dashboard,
                  <span style="color: #007bff;">
                     {{ auth()->user()->name }}
                  </span>!
               </h2>
            </div>
         </div>
      </div>
   </section>
</main>
@endsection
