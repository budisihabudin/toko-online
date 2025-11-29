<div class="navbar-custom">
    <div class="topbar">
        <div class="topbar-menu d-flex align-items-center gap-lg-2 gap-1">
            <div class="logo-box">
                <a href="{{ url('/') }}" class="logo-light">
                    <!-- <img src="{{ asset('images/logo-light.png') }}" alt="logo" class="logo-lg" height="22">
                    <img src="{{ asset('images/logo-sm.png') }}" alt="small logo" class="logo-sm" height="22"> -->
                </a>
                <a href="{{ url('/') }}" class="logo-dark">
                    <!-- <img src="{{ asset('images/logo-dark.png') }}" alt="dark logo" class="logo-lg" height="22">
                    <img src="{{ asset('images/logo-sm.png') }}" alt="small logo" class="logo-sm" height="22"> -->
                </a>
            </div>
            <button class="button-toggle-menu">
                <i class="mdi mdi-menu"></i>
            </button>
        </div>

        <ul class="topbar-menu d-flex align-items-center gap-4">
            <li class="d-none d-md-inline-block">
                <a class="nav-link" href="#" data-bs-toggle="fullscreen">
                    <i class="mdi mdi-fullscreen font-size-24"></i>
                </a>
            </li>
            <li class="nav-link" id="theme-mode">
                <i class="bx bx-moon font-size-24"></i>
            </li>
            <li class="dropdown">
                <a class="nav-link dropdown-toggle nav-user me-0 waves-effect waves-light" data-bs-toggle="dropdown" href="#">
                    <!-- <img src="{{ asset('images/users/avatar-4.jpg') }}" alt="user-image" class="rounded-circle"> -->
                    <span class="ms-1 d-none d-md-inline-block">
                        {{ Auth::user()->username }} <i class="mdi mdi-chevron-down"></i>
                    </span>


                </a>
                <div class="dropdown-menu dropdown-menu-end profile-dropdown ">
                    <div class="dropdown-header noti-title">
                        <h6 class="text-overflow m-0">Welcome !</h6>
                    </div>
                    <!-- <a href="javascript:void(0);" class="dropdown-item notify-item">
                        <i class="fe-user"></i>
                        <span>Lihat Profil</span>
                    </a> -->
                    <div class="dropdown-divider"></div>

                    <!-- LOGOUT (SUDAH BENAR POST) -->
                    <a href="#" class="dropdown-item notify-item"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fe-log-out"></i>
                        <span>Logout</span>
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                    <!-- END LOGOUT -->

                </div>
            </li>
        </ul>
    </div>
</div>
