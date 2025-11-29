<div class="main-menu">
    <div class="logo-box">
        <a href="{{ url('/') }}" class="logo-light">
            <!-- <img src="{{ asset('images/logo-light.png') }}" alt="logo" class="logo-lg" height="28"> -->
            <!-- <img src="{{ asset('images/logo-sm.png') }}" alt="small logo" class="logo-sm" height="28"> -->
        </a>
        <a href="{{ url('/') }}" class="logo-dark">
            <!-- <img src="{{ asset('images/logo-dark.png') }}" alt="dark logo" class="logo-lg" height="28"> -->
            <!-- <img src="{{ asset('images/logo-sm.png') }}" alt="small logo" class="logo-sm" height="28"> -->
        </a>
    </div>

    <div data-simplebar>
        <ul class="app-menu">

            <li class="menu-title">Menu</li>

            {{-- DASHBOARD untuk semua role --}}
            <!-- <li class="menu-item">
                <a href="{{ url('/beranda') }}" class="menu-link">
                    <span class="menu-icon"><i class="bx bx-home-smile"></i></span>
                    <span class="menu-text"> Dashboard </span>
                </a>
            </li> -->


            {{-- ============================ --}}
           {{-- ROLE PELANGGAN --}}
            @if(auth()->user()->role === 'pelanggan')

                {{-- Produk --}}
                @php $is_active = request()->segment(2) == 'dashboard'; @endphp
                <li class="menu-item {{ $is_active ? 'active' : '' }}">
                    <a href="{{ route('pelanggan.dashboard') }}" class="menu-link">
                        <span class="menu-icon"><i class="bx bx-box"></i></span>
                        <span class="menu-text"> Produk </span>
                    </a>
                </li>

                {{-- Histori Pembelian --}}
                @php $is_active = request()->segment(2) == 'histori'; @endphp
                <li class="menu-item {{ $is_active ? 'active' : '' }}">
                    <a href="{{ route('pelanggan.histori') }}" class="menu-link">
                        <span class="menu-icon"><i class="bx bx-history"></i></span>
                        <span class="menu-text"> Histori Pembelian </span>
                    </a>
                </li>

            @endif

            {{-- ============================ --}}
            {{-- ROLE CS LAYER 1 --}}
            {{-- ============================ --}}
            @if(auth()->user()->role === 'cs1')
                <li class="menu-item">
                    <a href="{{ route('pembelian.index') }}" class="menu-link">
                        <span class="menu-icon"><i class="bx bx-check-circle"></i></span>
                        <span class="menu-text"> Konfirmasi </span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="{{ route('pembelian.historiCancel') }}" class="menu-link">
                        <span class="menu-icon"><i class="bx bx-x-circle"></i></span>
                        <span class="menu-text"> Histori Cancel </span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="{{ route('pembelian.histori') }}" class="menu-link">
                        <span class="menu-icon"><i class="bx bx-history"></i></span>
                        <span class="menu-text"> Histori Konfirmasi </span>
                    </a>
                </li>
            @endif

            {{-- ============================ --}}
            {{-- ROLE CS LAYER 2 --}}
            {{-- ============================ --}}
            @if(auth()->user()->role === 'cs2')
                <li class="menu-item">
                    <a href="{{ route('pengiriman.index') }}" class="menu-link">
                        <span class="menu-icon"><i class="bx bx-send"></i></span>
                        <span class="menu-text"> Pengiriman </span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="{{ route('pengiriman.histori') }}" class="menu-link">
                        <span class="menu-icon"><i class="bx bx-history"></i></span>
                        <span class="menu-text"> Histori Pengiriman </span>
                    </a>
                </li>
            @endif



            {{-- ============================ --}}
            {{-- ROLE ADMIN --}}
            {{-- ============================ --}}
            @if(auth()->user()->role === 'admin')

                @php
                    $segment1 = request()->segment(1);
                    $is_master_active = in_array($segment1, ['kategoribarang', 'barang']);
                @endphp

                <li class="menu-item {{ $is_master_active ? 'active' : '' }}">
                    <a href="#menu_master" data-bs-toggle="collapse" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="bx bx-folder"></i></span>
                        <span class="menu-text">Master Data</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse {{ $is_master_active ? 'show' : '' }}" id="menu_master">
                        <ul class="sub-menu">
                            <li class="menu-item">
                                <a href="{{ route('kategoribarang.index') }}" 
                                   class="menu-link {{ $segment1 == 'kategoribarang' ? 'active' : '' }}">
                                    <span class="menu-text">Kategori Barang</span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('barang.index') }}" 
                                   class="menu-link {{ $segment1 == 'barang' ? 'active' : '' }}">
                                    <span class="menu-text">Barang</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>


                <li class="menu-item">
                    <a href="{{ route('admin.index') }}" class="menu-link">
                        <span class="menu-icon"><i class="bx bx-user"></i></span>
                        <span class="menu-text"> Data Akun </span>
                    </a>
                </li>

            @endif

        </ul>
    </div>
</div>
