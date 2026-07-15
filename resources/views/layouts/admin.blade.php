@extends('layouts.app')

@section('content')

<div class="admin-layout">

    <aside class="sidebar">

        <div class="sidebar-header">

            <div class="sidebar-logo">
                KR
            </div>

            <div>

                <h3>PDAM</h3>

                <small>Kerta Raharja</small>

            </div>

        </div>

        <nav class="sidebar-menu">

            <a href="{{ route('admin.dashboard') }}"
               class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                <span>🏠</span>

                Dashboard

            </a>

            <a href="{{ route('admin.pengaduan.index') }}"
               class="menu-item">

                <span>📄</span>

                Pengaduan

            </a>

            <a href="{{ route('admin.kategori.index') }}"
               class="menu-item">

                <span>📂</span>

                Kategori

            </a>

            <a href="{{ route('admin.users.index') }}"
               class="menu-item">

                <span>👥</span>

                Pelanggan

            </a>

        </nav>

    </aside>

    <main class="admin-main">

        <header class="topbar">

            <div>

                <h2>
                    @yield('page-title')
                </h2>

                <small>
                    Selamat datang kembali,
                    {{ auth()->user()->name }}
                </small>

            </div>

            <form action="{{ route('logout') }}"
                  method="POST">

                @csrf

                <button class="btn btn-primary">

                    Logout

                </button>

            </form>

        </header>

        <section class="page-content">

            @yield('page-content')

        </section>

    </main>

</div>

@endsection