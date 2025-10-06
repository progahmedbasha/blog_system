<aside id="sidebar" class="sidebar">

  <ul class="sidebar-nav" id="sidebar-nav">

    <li class="nav-item">
      <a class="nav-link " href="{{ route('dashboard') }}">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
      </a>
    </li><!-- End Dashboard Nav -->



    <li class="nav-heading">Pages</li>

    <li class="nav-item">
      <a class="nav-link collapsed" href="{{ route('articles.index') }}">
        <i class="bi bi-person"></i>
        <span>Articles</span>
      </a>
    </li><!-- End Articles Page Nav -->

    <li class="nav-item">
      <a class="nav-link collapsed" href="{{ route('books.index') }}">
        <i class="bi bi-person"></i>
        <span>Books</span>
      </a>
    </li><!-- End Books Page Nav -->

    <li class="nav-item">
      <a class="nav-link collapsed" href="{{ route('pages.index') }}">
        <i class="bi bi-person"></i>
        <span>Pages</span>
      </a>
    </li><!-- End Pages Page Nav -->


</aside><!-- End Sidebar-->