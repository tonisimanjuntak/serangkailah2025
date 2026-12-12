<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Informasi Barang Habis Pakai Sekolah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-teal: #00e5c9;
            --primary-cyan: #00e5ff;
            --primary-blue: #0066ff;
            --accent-glow: rgba(0, 229, 201, 0.4);
            --card-bg: rgba(10, 22, 28, 0.78);
            --card-border: rgba(0, 229, 201, 0.22);
            --text-main: #ffffff;
            --text-muted: #94abb8;
            --input-bg: rgba(7, 16, 21, 0.65);
            --input-border: rgba(0, 229, 201, 0.25);
            --input-border-focus: #00e5c9;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            width: 100%; height: 100%;
            overflow: hidden;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #071217;
            color: var(--text-main);
        }

        /* ===== VIEWPORT CONTAINER ===== */
        .login-viewport {
            position: fixed;
            inset: 0;
            overflow: hidden;
        }

        /* Background artwork */
        .login-viewport .bg-image {
            position: absolute;
            inset: 0;
            width: 100%; height: 100%;
            object-fit: cover;
            object-position: center right;
            user-select: none;
            pointer-events: none;
        }

        /* Ambient subtle vignette to enhance card legibility */
        .login-viewport .bg-overlay {
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 25% 50%, rgba(7, 18, 23, 0.4) 0%, rgba(7, 18, 23, 0.1) 60%, rgba(0,0,0,0.4) 100%);
            pointer-events: none;
        }

        /* ===== FLOATING ELEGANT CARD ===== */
        /* Berada di area kosong sebelah kiri agak ke tengah */
        .card-container {
            position: absolute;
            left: 7%;
            top: 60%;
            transform: translateY(-50%);
            width: 100%;
            max-width: 440px;
            z-index: 5;
        }

        .login-card {
            position: relative;
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 22px;
            padding: 30px 32px 26px;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 
                0 25px 60px rgba(0, 0, 0, 0.6),
                0 0 35px rgba(0, 229, 201, 0.12),
                inset 0 1px 0 rgba(255, 255, 255, 0.12);
            transition: all 0.3s ease;
            overflow: hidden;
        }

        /* Top decorative line accent */
        .login-card::before {
            content: '';
            position: absolute;
            top: 0; left: 15%; right: 15%;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--primary-teal), var(--primary-cyan), transparent);
            box-shadow: 0 0 12px var(--primary-teal);
        }

        /* Card Header */
        .login-card-header {
            text-align: center;
            margin-bottom: 12px;
        }

        .logo-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            margin-bottom: 8px;
            background: rgba(0, 229, 201, 0.08);
            border: 1px solid rgba(0, 229, 201, 0.3);
            border-radius: 14px;
            box-shadow: 0 0 20px rgba(0, 229, 201, 0.2);
            padding: 6px;
        }

        .logo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: drop-shadow(0 2px 6px rgba(0,0,0,0.4));
        }

        .badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 14px;
            background: rgba(0, 229, 201, 0.1);
            border: 1px solid rgba(0, 229, 201, 0.35);
            border-radius: 20px;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 1.2px;
            color: var(--primary-teal);
            text-transform: uppercase;
            box-shadow: 0 0 16px rgba(0, 229, 201, 0.18);
        }

        /* Alert error */
        .alert-error {
            background: rgba(239, 68, 68, 0.16);
            border: 1px solid rgba(239, 68, 68, 0.45);
            color: #fca5a5;
            padding: 10px 14px;
            border-radius: 12px;
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 16px;
            backdrop-filter: blur(8px);
        }

        .alert-error i { color: #ef4444; font-size: 14px; flex-shrink: 0; }

        /* Form Inputs */
        .input-group-row {
            margin-bottom: 14px;
        }

        .input-label {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 6px;
        }

        .input-label i { color: var(--primary-teal); font-size: 10.5px; }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper input {
            width: 100%;
            height: 42px;
            background: var(--input-bg);
            border: 1px solid var(--input-border);
            border-radius: 11px;
            padding: 0 38px 0 14px;
            color: #fff;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 500;
            outline: none;
            transition: all 0.25s ease;
            backdrop-filter: blur(8px);
        }

        .input-wrapper input::placeholder {
            color: rgba(148, 171, 184, 0.45);
            font-weight: 400;
        }

        .input-wrapper input:focus {
            background: rgba(10, 24, 32, 0.9);
            border-color: var(--input-border-focus);
            box-shadow: 0 0 0 3px rgba(0, 229, 201, 0.18), 0 0 20px rgba(0, 229, 201, 0.12);
        }

        /* Remove number spinner */
        input[type=number] { -moz-appearance: textfield; }
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; }

        /* Toggle password eye */
        .btn-toggle-eye {
            position: absolute;
            right: 11px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: rgba(148, 171, 184, 0.6);
            cursor: pointer;
            padding: 4px;
            font-size: 13.5px;
            transition: color 0.2s;
        }

        .btn-toggle-eye:hover { color: var(--primary-teal); }

        /* reCAPTCHA centering */
        .recaptcha-holder {
            display: flex;
            justify-content: center;
            margin: 12px 0 16px;
        }

        /* Submit Button */
        .btn-submit {
            width: 100%;
            height: 46px;
            background: linear-gradient(135deg, #009988 0%, #00e5c9 50%, #00b4d8 100%);
            background-size: 200% auto;
            border: none;
            border-radius: 12px;
            color: #06171b;
            font-family: inherit;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 0.5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            transition: all 0.3s ease;
            box-shadow: 0 6px 22px rgba(0, 229, 201, 0.35);
        }

        .btn-submit:hover {
            background-position: right center;
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0, 229, 201, 0.55);
            filter: brightness(1.05);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-submit i {
            transition: transform 0.25s ease;
            font-size: 13px;
        }

        .btn-submit:hover i {
            transform: translateX(4px);
        }

        /* ===== GLOBAL PAGE FOOTER ===== */
        .page-footer {
            position: absolute;
            bottom: 14px;
            left: 0;
            width: 100%;
            text-align: center;
            font-size: 11px;
            color: rgba(255, 255, 255, 0.65);
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.8);
            line-height: 1.5;
            z-index: 10;
            pointer-events: none;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1200px) {
            .card-container {
                left: 5%;
                max-width: 410px;
                top: 58%;
            }
        }

        @media (max-width: 900px) {
            html, body {
                overflow-y: auto;
                height: auto;
                min-height: 100%;
            }

            .login-viewport {
                position: relative;
                min-height: 100vh;
                height: auto;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 30px 18px 60px;
            }

            .login-viewport .bg-image {
                position: fixed;
            }

            .card-container {
                position: relative;
                left: auto;
                top: auto;
                transform: none;
                max-width: 440px;
                margin-bottom: 20px;
            }

            .login-card {
                padding: 24px 20px 20px;
                background: rgba(10, 22, 28, 0.88);
            }

            .page-footer {
                position: relative;
                bottom: auto;
                margin-top: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="login-viewport">
        <!-- Background Artwork -->
        <img src="<?php echo base_url('images/bgloginnew2.jpeg'); ?>" alt="Background" class="bg-image">
        <div class="bg-overlay"></div>

        <!-- Floating Card Form di sisi kiri tengah -->
        <div class="card-container">
            <div class="login-card">
                <div class="login-card-header">
                    <div class="logo-wrap">
                        <img src="<?php echo base_url('images/tutwurihandayani.png'); ?>" alt="Tut Wuri Handayani">
                    </div>
                    <div>
                        <div class="badge-pill">
                            <i class="fa-solid fa-shield-halved"></i>
                            <span>SERANGKAILAH &bull; <?php echo date('Y'); ?></span>
                        </div>
                    </div>
                </div>

                <?php if ($this->session->flashdata('pesan')) : ?>
                    <div class="alert-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span><?php echo strip_tags($this->session->flashdata('pesan')); ?></span>
                    </div>
                <?php endif; ?>

                <form action="<?php echo site_url('Login/cek_login'); ?>" method="POST" autocomplete="off">

                    <div class="input-group-row">
                        <label for="username" class="input-label"><i class="fa-solid fa-user"></i> Username</label>
                        <div class="input-wrapper">
                            <input type="text" id="username" name="username" placeholder="Masukkan username" required autofocus>
                        </div>
                    </div>

                    <div class="input-group-row">
                        <label for="password" class="input-label"><i class="fa-solid fa-lock"></i> Password</label>
                        <div class="input-wrapper">
                            <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                            <button type="button" class="btn-toggle-eye" id="togglePassword" aria-label="Lihat Password" tabindex="-1">
                                <i class="fa-solid fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="input-group-row">
                        <label for="tahunanggaran" class="input-label"><i class="fa-solid fa-calendar-days"></i> Tahun Anggaran</label>
                        <div class="input-wrapper">
                            <input type="number" id="tahunanggaran" name="tahunanggaran" min="2025" max="2100" value="<?php echo date('Y'); ?>" required>
                        </div>
                    </div>

                    <div class="recaptcha-holder">
                        <div class="g-recaptcha" data-sitekey="6LcE3MkrAAAAAI9sZwJw6Ziy1RuWw4kKZcYx2Ldh"></div>
                    </div>

                    <button type="submit" class="btn-submit">
                        <span>Masuk ke Sistem</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Global Page Footer -->
        <footer class="page-footer">
            &copy; <?php echo date('Y'); ?> Dinas Pendidikan Kab. Deli Serdang &bull; Sistem Informasi Persediaan Sekolah
        </footer>
    </div>

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var toggleBtn = document.getElementById('togglePassword');
            var pwInput = document.getElementById('password');
            var eyeIcon = document.getElementById('eyeIcon');
            if (toggleBtn && pwInput && eyeIcon) {
                toggleBtn.addEventListener('click', function () {
                    if (pwInput.type === 'password') {
                        pwInput.type = 'text';
                        eyeIcon.classList.replace('fa-eye', 'fa-eye-slash');
                    } else {
                        pwInput.type = 'password';
                        eyeIcon.classList.replace('fa-eye-slash', 'fa-eye');
                    }
                });
            }
        });
    </script>
</body>
</html>
