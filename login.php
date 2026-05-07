<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Kasir Mini</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>

    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>

    <div class="container">
        <div class="card-top">
            <div class="brand-row">
                <div class="brand-icon">
                    <i class="ti ti-building-store"></i>
                </div>
                <div>
                    <div class="brand-name">Kasir Mini</div>
                    <div class="brand-tagline">Sistem Point of Sale</div>
                </div>
            </div>
            <h1>Selamat Datang 👋</h1>
            <p>Masuk untuk mulai mengelola transaksi Anda</p>
        </div>

        <div class="card-body">

            <?php if (isset($_GET['error'])): ?>
            <div class="alert-error">
                <i class="ti ti-alert-circle"></i>
                Username atau password salah. Silakan coba lagi.
            </div>
            <?php endif; ?>

            <form method="POST" action="proses-login.php">
                <div class="field">
                    <label><i class="ti ti-user-circle"></i> Username</label>
                    <div class="input-wrap">
                        <i class="ti ti-id-badge input-icon"></i>
                        <input type="text" name="username" placeholder="Masukkan username Anda" required>
                    </div>
                </div>

                <div class="field">
                    <label><i class="ti ti-lock-password"></i> Password</label>
                    <div class="input-wrap">
                        <i class="ti ti-key input-icon"></i>
                        <input type="password" name="password" id="password" placeholder="Masukkan password Anda" required>
                        <i class="ti ti-eye input-eye" id="togglePwd" onclick="togglePassword()"></i>
                    </div>
                </div>

                <div class="row-extras">
                    <label class="remember">
                        <input type="checkbox" name="remember"> Ingat saya
                    </label>
                    <a href="lupa-password.php" class="forgot">Lupa password?</a>
                </div>

                <button type="submit" class="btn-login">
                    <i class="ti ti-login-2"></i>
                    Masuk ke Sistem
                </button>
            </form>

            <div class="divider">
                <div class="divider-line"></div>
                <span class="divider-text">Kasir Mini v1.0</span>
                <div class="divider-line"></div>
            </div>

            <p class="footer-note">Butuh bantuan? <a href="mailto:admin@example.com">Hubungi admin</a></p>

            <div class="badge-row">
                <span class="badge"><i class="ti ti-shield-check"></i> Aman & Terenkripsi</span>
                <span class="badge"><i class="ti ti-device-desktop"></i> Multi Device</span>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const pwd = document.getElementById('password');
            const icon = document.getElementById('togglePwd');
            if (pwd.type === 'password') {
                pwd.type = 'text';
                icon.classList.replace('ti-eye', 'ti-eye-off');
            } else {
                pwd.type = 'password';
                icon.classList.replace('ti-eye-off', 'ti-eye');
            }
        }
    </script>

</body>
</html
