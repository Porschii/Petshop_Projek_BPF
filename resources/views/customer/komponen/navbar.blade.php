<nav class="customer-navbar">
    <div class="navbar-container">

        {{-- LOGO --}}
        <a href="{{ route('customer.beranda') }}" class="brand">
            <span class="brand-icon">🐾</span>
            <span>Petshop<span class="brand-dot">.</span></span>
        </a>

        {{-- MENU NAVIGASI --}}
        <div class="navbar-menu">
            <a href="{{ route('customer.beranda') }}">
                Beranda
            </a>

            <a href="{{ route('customer.produk.index') }}">
                Belanja
            </a>

            <a href="{{ route('customer.tentang') }}">
                Tentang Kami
            </a>

            <a href="{{ route('customer.pesanan.index') }}">
                Pesanan
            </a>
        </div>

        {{-- PENCARIAN DAN AKUN --}}
        <div class="navbar-actions">

            <form action="{{ route('customer.produk.index') }}" method="GET" class="navbar-search">
                <button type="submit" aria-label="Cari produk">⌕</button>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk...">
            </form>

            <a href="{{ route('customer.keranjang.index') }}" class="navbar-icon" title="Keranjang">
                🛒
            </a>

            <div class="navbar-account">
                <button type="button" class="account-button">
                    <span class="account-avatar">👤</span>
                    <span class="account-name">
                        {{ Auth::user()->name }}
                    </span>
                    <span>⌄</span>
                </button>

                <div class="account-dropdown">
                    <a href="{{ route('customer.alamat.index') }}">
                        Alamat Saya
                    </a>

                    <a href="{{ route('customer.pesanan.index') }}">
                        Pesanan Saya
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                </div>
            </div>

        </div>

        {{-- TOMBOL MOBILE --}}
        <button class="mobile-menu-button" type="button"
            onclick="document.querySelector('.navbar-menu').classList.toggle('show')">
            ☰
        </button>

    </div>
</nav>
