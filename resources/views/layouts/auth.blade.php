@extends('layouts.app')

@section('content')

<div class="auth-page">

    <div class="auth-wrapper">

        <section class="auth-hero">

            <div class="brand">

                <div class="brand-logo">
                    KR
                </div>

                <div>

                    <h3>PT PDAM Kerta Raharja</h3>

                    <small>
                        Sistem Informasi Pengaduan Pelanggan
                    </small>

                </div>

            </div>

            <span class="hero-tag">
                Smart Water Service
            </span>

            <h1>

                Pengaduan Air
                Lebih Cepat,
                Lebih Transparan.

            </h1>

            <p>

                Laporkan gangguan distribusi air, kebocoran,
                kualitas air, maupun kendala layanan secara online.
                Pantau progres penanganan secara real-time
                tanpa harus datang ke kantor PDAM.

            </p>

            <div class="hero-feature">

                <div class="feature-item">

                    <div class="feature-icon">
                        💧
                    </div>

                    <div>

                        <strong>Pelaporan Online</strong>

                        <small>
                            Kirim pengaduan kapan saja.
                        </small>

                    </div>

                </div>

                <div class="feature-item">

                    <div class="feature-icon">
                        📍
                    </div>

                    <div>

                        <strong>Status Real-time</strong>

                        <small>
                            Pantau proses penanganan.
                        </small>

                    </div>

                </div>

                <div class="feature-item">

                    <div class="feature-icon">
                        ⭐
                    </div>

                    <div>

                        <strong>Rating Pelayanan</strong>

                        <small>
                            Berikan penilaian setelah selesai.
                        </small>

                    </div>

                </div>

            </div>

        </section>

        <section class="auth-card fade-up">

            @yield('auth-content')

        </section>

    </div>

</div>

@endsection