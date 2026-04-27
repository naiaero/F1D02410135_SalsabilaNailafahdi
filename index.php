<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Informatika</title>
    <link rel="stylesheet" href="style-index.css">
    <script src="script.js"></script>
</head>
<body>
    <div class="register-container">
        <form id="registerForm" action="register_process.php" method="POST">
            <h2>Buat Akun Baru</h2>
            <p>Silakan isi data di bawah ini.</p>
            
            <div class="input-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" required placeholder="Salsabila Nailafahdi">
            </div>

            <div class="input-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required placeholder="contoh@email.com">
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="Minimal 8 karakter">
            </div>

            <button type="submit" class="btn-register">Daftar Sekarang</button>
            <div id="error-message" class="error-msg"></div>
        </form>
    </div>

    <script src="script.js"></script>
</body>
</html>