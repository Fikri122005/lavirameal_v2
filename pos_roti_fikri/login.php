<?php
require_once 'config/config.php';

// Jika sudah login, redirect ke dashboard
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error_message = '';

if ($_POST) {
    $username = sanitizeInput($_POST['username']);
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        $database = new Database();
        $db = $database->getConnection();

        $user = new User($db);

        if ($user->login($username, $password)) {
            $_SESSION['user_id'] = $user->id;
            $_SESSION['username'] = $user->username;
            $_SESSION['nama_lengkap'] = $user->nama_lengkap;
            $_SESSION['user_role'] = $user->role;
            $_SESSION['email'] = $user->email;

            header('Location: dashboard.php');
            exit();
        }
        else {
            $error_message = 'Username atau password salah!';
        }
    }
    else {
        $error_message = 'Username dan password harus diisi!';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dynamic.php">
    <style>
        .login-page {
            position: relative;
            overflow: hidden;
        }

        /* Subtle 3D Bakery Decorations */
        .bakery-3d-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
            perspective: 1000px;
        }

        .bakery-item {
            position: absolute;
            font-size: 4rem;
            opacity: 0.4;
            animation: float3D 15s infinite ease-in-out;
            user-select: none;
        }

        .bakery-item::before {
            content: attr(data-icon);
            display: block;
            /* 3D extrusion effect using text-shadow */
            text-shadow: 
                -1px 1px 0px #8d6e63,
                -2px 2px 0px #795548,
                -3px 3px 0px #6d4c41,
                -4px 4px 10px rgba(0,0,0,0.5);
        }

        @keyframes float3D {
            0%, 100% { transform: translate(0, 0) rotate(0deg) translateZ(0); }
            33% { transform: translate(30px, -50px) rotate(10deg) translateZ(100px); }
            66% { transform: translate(-20px, 30px) rotate(-10deg) translateZ(-50px); }
        }

        /* Position items randomly */
        .item-1 { top: 15%; left: 10%; animation-delay: 0s; }
        .item-2 { top: 20%; right: 15%; animation-delay: -5s; font-size: 5rem; }
        .item-3 { bottom: 25%; left: 15%; animation-delay: -10s; }
        .item-4 { bottom: 15%; right: 10%; animation-delay: -7s; font-size: 3rem; }

        .login-container {
            z-index: 1;
            position: relative;
        }

        .login-box {
            transform: perspective(1000px) rotateX(2deg);
            transition: transform 0.3s;
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2) !important;
        }

        .login-box:hover {
            transform: perspective(1000px) rotateX(0deg) scale(1.02);
        }
    </style>
</head>
<body class="login-page">
    <div class="bakery-3d-bg">
        <div class="bakery-item item-1" data-icon="🥐"></div>
        <div class="bakery-item item-2" data-icon="🍞"></div>
        <div class="bakery-item item-3" data-icon="🥖"></div>
        <div class="bakery-item item-4" data-icon="🥨"></div>
    </div>
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <h1><?php echo APP_NAME; ?></h1>
                <p>Silakan masuk dengan akun Anda</p>
            </div>

            <?php if ($error_message): ?>
                <div class="alert alert-error">
                    <?php echo $error_message; ?>
                </div>
            <?php
endif; ?>

            <form method="POST" class="login-form">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required 
                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-full">Masuk</button>
            </form>

            <div class="login-footer">
                <p><strong>Demo Account:</strong></p>
                <p>Admin: admin / password</p>
                <p>Kasir: kasir1 / password</p>
                <p>Gudang: gudang1 / password</p>
                <p style="margin-top: 15px;">
                    <a href="index.php" style="color: #007bff; text-decoration: none;">← Kembali ke Beranda</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
