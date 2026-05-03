<?php
require_once 'config/config.php';

// Jika ada parameter action=confirm, baru hapus session
if (isset($_GET['action']) && $_GET['action'] === 'confirm') {
    session_destroy();
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - <?php echo APP_NAME; ?></title>
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
    </style>
</head>
<body>
    <script>
        Swal.fire({
            title: 'Konfirmasi Keluar',
            text: "Apakah anda yakin ingin keluar dari sistem?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#6366f1',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Ya, Keluar!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            backdrop: `rgba(15, 23, 42, 0.8)`
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'logout.php?action=confirm';
            } else {
                // Kembali ke halaman sebelumnya jika batal
                if (window.history.length > 1) {
                    window.history.back();
                } else {
                    window.location.href = 'dashboard.php';
                }
            }
        });
    </script>
</body>
</html>
