<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <!-- Dashboard Nav -->
        <li class="nav-heading">Dashboard</li>
        <li class="nav-item">
            <a class="nav-link {{ str_contains(strtolower($title), 'dashboard') ? '' : 'collapsed' }}"
                href="{{ route('home') }}">
                <i class="bi bi-house-door-fill"></i>
                <span>Dashboard</span>
            </a>
        </li><!-- End Dashboard Nav -->

        <!-- Master Nav -->
        <li class="nav-heading">Master</li>
        @if(auth()->check() && auth()->user()->role === 'admin')
        <li class="nav-item">
            <a class="nav-link {{ str_contains(strtolower($title), 'User') ? '' : 'collapsed' }}"
                href="{{ route('user.index') }}">
                <i class="bi bi-person-circle"></i><span style="color :#000000">User</span><i></i>
            </a>
        </li>
        @endif
        <li class="nav-item">
            <a class="nav-link {{ str_contains(strtolower($title), 'Category') ? '' : 'collapsed' }}"
                href="{{ route('category.index') }}">
                <i class="bi bi-wallet-fill"></i><span style="color :#000000">Category</span><i></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ str_contains(strtolower($title), 'Book') ? '' : 'collapsed' }}"
                href="{{ route('book.index') }}">
                <i class="bi bi-book-half me-2"></i><span style="color :#000000">Book</span><i></i>
            </a>
        </li>

        <li class="nav-heading">Settings</li>        
        <li class="nav-item">
            <a class="nav-link collapsed" href="{{ route('logout') }}">
                <i class="bi bi-box-arrow-in-left"></i>
                <span style="color :#000000">Logout</span>
            </a>
        </li>
        <!-- End Blank Page Nav -->
    </ul>

</aside><!-- End Sidebar-->

<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
        class="bi bi-arrow-up-short"></i></a>

<script>
    var title = document.title;
    console.log(title);
</script>