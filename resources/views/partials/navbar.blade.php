<nav class="navbar w-100 navbar-expand-lg shadow-sm">
    <div class="container">
        <!-- Logo → Homepage -->
        <a class="navbar-brand d-flex align-items-center justify-content-center rounded-circle shadow" style="width: 60px;" href="{{ route('home') }}">
            <img src="{{ asset('images/logo-2.png') }}" alt="logo" width="50" class="rounded-circle">
        </a>

        <!-- Menu Items -->
        <div class="d-flex align-items-center ms-4 fw-bold fs-6">
            <img width="35px" class="me-3" src="{{ asset('images/cart.png') }}" alt="">
            <a class="nav-link me-3" href="{{ route('category.index') }}">Menu</a>
            <a class="nav-link" href="{{ route('cart.index') }}">Order</a>
        </div>

        <!-- Search Bar -->
        <form class="ms-auto me-3 d-flex align-items-center">
            <input id="search" name="search" type="text" placeholder="Search" class="form-control rounded-pill px-4" style="width: 250px; background-color: rgb(203, 199, 199);">
            <i id="search-icon" class='bi bi-search position-absolute text-black' style="margin-left: 215px; cursor: pointer;"></i>
        </form>

        <!-- Profile / Sign In -->
        <div class="d-flex align-items-center gap-2">
            @if(session('login_id'))
                @if(session('staff_name'))
                    <a href="{{ route('userinfo') }}" class="text-dark text-decoration-none">
                        Hello, {{ session('staff_name') }}!
                    </a>
                @elseif(session('member_first_name'))
                    <a href="{{ route('userinfo') }}" class="text-dark text-decoration-none">
                        Hello, {{ session('member_first_name') }} {{ session('member_last_name') }}!
                    </a>
                @endif
                <a href="{{ route('logout') }}" class="btn btn-outline-dark">Logout</a>
            @else
                <a href="#" class="text-dark text-decoration-none" data-bs-toggle="modal" data-bs-target="#loginModal">
                    <i class="bi bi-person-circle fs-1" style="cursor:pointer;"></i>
                </a>
                <button class="btn btn-dark rounded-pill px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#loginModal">
                    Sign In
                </button>
            @endif
        </div>
    </div>
</nav>
