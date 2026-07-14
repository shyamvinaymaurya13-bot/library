<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Star Library')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
</head>

<body>
    <!-- Top Navbar Start -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <!-- offcanvas trigger start -->
            <button class="navbar-toggler me-2" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasExample" aria-controls="offcanvasExample">
                <span class="navbar-toggler-icon"></span>
            </button>
            <!-- offcanvas trigger end -->

            <a class="navbar-brand text-uppercase fw-bold me-auto" href="{{ route('dashboard') }}">Star Library</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <form class="d-flex ms-auto" role="search">
                    <div class="input-group my-3 my-lg-0">
                        <input type="text" class="form-control" placeholder="search..."
                            aria-label="Recipient’s username" aria-describedby="button-addon2" />
                        <button class="btn btn-outline-secondary btn-primary text-white" type="button"
                            id="button-addon2">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>
                </form>
                <ul class="navbar-nav mb-2 mb-lg-0">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <img src="{{ asset('profile/shyam vinay - Copy.jpg') }}" alt="" class="user-icon" style="width: 40px; height: 40px;" />
                            {{ Auth::user()->name ?? 'Admin' }}
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('profile') }}">My Profile</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile') }}">Change Password</a></li>
                            <li>
                                <a class="dropdown-item text-danger" href="{{ route('logout') }}">Logout</a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- Top Navbar End -->

    <!-- Off Canvas start  -->
    <div class="offcanvas offcanvas-start bg-dark text-white sidebar-nav" tabindex="-1" id="offcanvasExample"
        aria-labelledby="offcanvasExampleLabel">
        <div class="offcanvas-body">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <div class="text-secondary small text-uppercase fw-bold">Core</div>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('dashboard') ? 'active' : '' }}" aria-current="page" href="{{ route('dashboard') }}">
                        <i class="fa-solid fa-gauge me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item my-0">
                    <hr />
                </li>
                <li class="nav-item">
                    <div class="text-secondary small text-uppercase fw-bold">
                        Inventory
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link sidebar-link {{ Request::is('books*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#booksMgmt" role="button"
                        aria-expanded="{{ Request::is('books*') ? 'true' : 'false' }}" aria-controls="booksMgmt">
                        <i class="fa-solid fa-book me-2"></i> Book Management
                        <span class="right-icon float-end"><i class="fa-solid fa-chevron-down"></i></span>
                    </a>
                    <div class="collapse {{ Request::is('books*') ? 'show' : '' }}" id="booksMgmt">
                        <div>
                            <ul class="navbar-nav ms-3">
                                <li>
                                    <a href="{{ route('books.create') }}" class="nav-link {{ Route::is('books.create') ? 'active' : '' }}">
                                        <i class="fa-solid fa-plus me-2"></i> Add New
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('books.index') }}" class="nav-link {{ Route::is('books.index') ? 'active' : '' }}">
                                        <i class="fas fa-list me-2"></i> Manage All
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link sidebar-link {{ Request::is('students*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#studentMgmt" role="button"
                        aria-expanded="{{ Request::is('students*') ? 'true' : 'false' }}" aria-controls="studentMgmt">
                        <i class="fa-solid fa-users me-2"></i> Student Management
                        <span class="right-icon float-end"><i class="fa-solid fa-chevron-down"></i></span>
                    </a>
                    <div class="collapse {{ Request::is('students*') ? 'show' : '' }}" id="studentMgmt">
                        <div>
                            <ul class="navbar-nav ms-3">
                                <li>
                                    <a href="{{ route('students.create') }}" class="nav-link {{ Route::is('students.create') ? 'active' : '' }}">
                                        <i class="fa-solid fa-plus me-2"></i> Add New
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('students.index') }}" class="nav-link {{ Route::is('students.index') ? 'active' : '' }}">
                                        <i class="fas fa-list me-2"></i> Manage All
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </li>

                <li class="nav-item my-0">
                    <hr />
                </li>
                <li class="nav-item">
                    <div class="text-secondary small text-uppercase fw-bold">
                        Business
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link sidebar-link {{ Request::is('loans*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#booksLoanMgmt" role="button"
                        aria-expanded="{{ Request::is('loans*') ? 'true' : 'false' }}" aria-controls="booksLoanMgmt">
                        <i class="fa-solid fa-hands-holding-child me-2"></i> Book Loan
                        <span class="right-icon float-end"><i class="fa-solid fa-chevron-down"></i></span>
                    </a>
                    <div class="collapse {{ Request::is('loans*') ? 'show' : '' }}" id="booksLoanMgmt">
                        <div>
                            <ul class="navbar-nav ms-3">
                                <li>
                                    <a href="{{ route('loans.create') }}" class="nav-link {{ Route::is('loans.create') ? 'active' : '' }}">
                                        <i class="fa-solid fa-plus me-2"></i> Add New
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('loans.index') }}" class="nav-link {{ Route::is('loans.index') ? 'active' : '' }}">
                                        <i class="fas fa-list me-2"></i> Manage All
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link sidebar-link {{ Request::is('subscriptions*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#subMgmt" role="button"
                        aria-expanded="{{ Request::is('subscriptions*') ? 'true' : 'false' }}" aria-controls="subMgmt">
                        <i class="fa-solid fa-indian-rupee-sign me-2"></i> Subscription
                        <span class="right-icon float-end"><i class="fa-solid fa-chevron-down"></i></span>
                    </a>
                    <div class="collapse {{ Request::is('subscriptions*') ? 'show' : '' }}" id="subMgmt">
                        <div>
                            <ul class="navbar-nav ms-3">
                                <li>
                                    <a href="{{ route('subscriptions.create') }}" class="nav-link {{ Route::is('subscriptions.create') ? 'active' : '' }}">
                                        <i class="fa-solid fa-plus me-2"></i> Add New
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('subscriptions.index') }}" class="nav-link {{ Route::is('subscriptions.index') ? 'active' : '' }}">
                                        <i class="fas fa-list me-2"></i> Manage All
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </li>
                <li class="nav-item my-0">
                    <hr />
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="{{ route('logout') }}">
                        <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <!-- Off Canvas end -->

    <!-- Main Content Start -->
    <main class="mt-1 pt-3">
        <div class="container-fluid">
            <!-- Dynamic Alert Notifications -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
                    <i class="fa-solid fa-circle-xmark me-2"></i> Please correct the errors below.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
    <!-- Main Content End -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
