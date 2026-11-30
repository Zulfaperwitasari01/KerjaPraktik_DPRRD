@extends('layouts.guest')

@section('content')

<div class="login-scene">

    <div class="login-bg" aria-hidden="true"></div>
    <div class="login-overlay" aria-hidden="true"></div>
    <div class="login-glow" aria-hidden="true"></div>
    <div class="login-glow secondary" aria-hidden="true"></div>

    <div class="login-shell">

        <section class="login-intro">

            <p class="login-kicker">
                <i class="fa-solid fa-landmark"></i>
                Pemerintah Kota Yogyakarta
            </p>

            <h1 class="login-title">NARASI</h1>
            <div class="login-rule"></div>

            <p class="login-subtitle">
                Sistem Informasi Arsip<br>
                Sekretariat DPRD Kota Yogyakarta
            </p>

            <p class="login-note">
            Jl. Ipda Tut Harsono No.43, Muja Muju, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55165.
            </p>

        </section>

        <div class="card glass border-0">

            <div class="card-body p-4 p-md-5">

                <div class="text-center mb-4">

                    <div class="login-logo">
                        <i class="fa-solid fa-box-archive"></i>
                    </div>

                    <h2 class="card-heading">
                        Masuk
                        <span>Gunakan akun yang sudah terdaftar</span>
                    </h2>

                </div>

                <form id="loginForm">

                    <div class="mb-3 field field-email">

                            <label class="form-label">
                                <i class="fa-solid fa-envelope me-1"></i> Email
                            </label>

                            <input
                                type="email"
                                id="email"
                                class="form-control"
                                placeholder="nama@email.com"
                                required>

                        </div>

                        <div class="mb-4 field field-password">

                            <label class="form-label">
                                <i class="fa-solid fa-lock me-1"></i> Password
                            </label>

                            <div class="input-group">

                                <input
                                    type="password"
                                    id="password"
                                    class="form-control"
                                    placeholder="Masukkan password"
                                    required>

                                <button
                                    type="button"
                                    class="btn btn-outline-secondary"
                                    id="togglePassword">

                                    <i class="fa-solid fa-eye"></i>

                                </button>

                            </div>

                        </div>

                        <button
                            type="submit"
                            id="loginBtn"
                            class="btn btn-login w-100 field field-submit">

                            <i class="fa-solid fa-right-to-bracket me-2"></i>
                            Masuk ke Sistem

                        </button>

                    </form>

                <p class="login-copy">
                    &copy; 2026 Sekretariat DPRD Kota Yogyakarta
                </p>

            </div>

        </div>

    </div>

    <p class="login-credit">
        Foto Tugu Yogyakarta oleh Chainwit. — Wikimedia Commons (CC BY 4.0)
    </p>

</div>

<script>

const form = document.getElementById('loginForm');

const loginBtn = document.getElementById('loginBtn');

const passwordInput = document.getElementById('password');

const togglePassword = document.getElementById('togglePassword');

togglePassword.addEventListener('click', () => {

    const type =
        passwordInput.getAttribute('type') === 'password'
        ? 'text'
        : 'password';

    passwordInput.setAttribute('type', type);

    togglePassword.querySelector('i').classList.toggle('fa-eye');
    togglePassword.querySelector('i').classList.toggle('fa-eye-slash');

});

form.addEventListener('submit', async function (e) {

    e.preventDefault();

    loginBtn.disabled = true;

    loginBtn.innerHTML =
        '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';

    const email =
        document.getElementById('email').value;

    const password =
        document.getElementById('password').value;

    try {

        const response = await fetch('/api/auth/login', {

            method: 'POST',

            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },

            body: JSON.stringify({
                email,
                password
            })

        });

        const data = await response.json();

        if (response.ok) {

            localStorage.setItem('token', data.token);

            localStorage.setItem(
                'user',
                JSON.stringify(data.user)
            );

            Swal.fire({
                icon: 'success',
                title: 'Login Berhasil',
                text: 'Selamat datang, ' + data.user.name,
                timer: 1500,
                showConfirmButton: false
            });

            setTimeout(() => {

                window.location.href = '/dashboard';

            }, 1500);

        } else {

            Swal.fire({
                icon: 'error',
                title: 'Login Gagal',
                text: data.message
            });

        }

    } catch (error) {

        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Tidak dapat terhubung ke server'
        });

        console.error(error);

    }

    loginBtn.disabled = false;

    loginBtn.innerHTML =
        '<i class="fa-solid fa-right-to-bracket me-2"></i>Masuk ke Sistem';

});

</script>

@endsection
