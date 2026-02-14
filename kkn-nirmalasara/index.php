<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KKN Nirmalasara 70</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <!-- LOGO PNG -->
                <div class="logo">
                    <img src="assets/images/logo.png" alt="KKN Nirmalasara Logo" style="width: 100%; height: 100%; object-fit: contain;">
                </div>
                <h1>KKN NIRMALASARA 70</h1>
                <p>UIN Malang | Desa Plandi, Wonosari, Malang</p>
                <p class="countdown-subtitle">23 Des 2025 - 4 Feb 2026</p>
            </div>

            <form action="login.php" method="POST">
                <div class="form-group">
                    <label for="username"><i class="fas fa-user"></i> Username </label>
                    <input type="text"
                        id="username"
                        name="username"
                        class="form-control"
                        placeholder="Masukkan username "
                        required>
                </div>

                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> Password </label>
                    <input type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password "
                        required>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>

            <div style="text-align: center; margin: 20px 0;">
                <span style="color: #858796;">ATAU</span>
            </div>

            <form action="login.php" method="POST">
                <input type="hidden" name="tamu" value="yes">
                <button type="submit" class="btn btn-secondary">
                    <i class="fas fa-eye"></i> Masuk sebagai Tamu
                </button>
            </form>

            <div class="login-footer" style="margin-top: 10px; text-align: center; font-size: 0.9rem; color: #858796;">
                <p><i class="fas fa-users"></i> 15 Anggota</p>
            </div>
        </div>
    </div>
</body>

</html>