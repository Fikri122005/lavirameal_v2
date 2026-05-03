@echo off
set "folder=pos_restoran"

echo [1/4] Membangun Arsitektur Utama...
mkdir %folder%
cd %folder%

:: Membuat Folder Backend & Assets
mkdir assets\css assets\js assets\img
mkdir config
mkdir database
mkdir layout
mkdir models
mkdir admin\modules
mkdir uploads

echo [2/4] Mengisi Logika Backend (PHP)...

:: 1. Config Database
echo ^<?php > config\database.php
echo $host = "localhost"; >> config\database.php
echo $user = "root"; >> config\database.php
echo $pass = ""; >> config\database.php
echo $db   = "db_pos_restoran"; >> config\database.php
echo $conn = mysqli_connect($host, $user, $pass, $db); >> config\database.php
echo if(!$conn){ die("Koneksi gagal"); } ?^> >> config\database.php

:: 2. Layout (Header) - Menggunakan Tailwind
echo ^<!DOCTYPE html^>^<html lang="en"^>^<head^> > layout\header.php
echo ^<meta charset="UTF-8"^>^<meta name="viewport" content="width=device-width, initial-scale=1.0"^> >> layout\header.php
echo ^<script src="https://cdn.tailwindcss.com"^>^</script^> >> layout\header.php
echo ^<title^>POS Rasa Nusantara^</title^>^</head^>^<body class="bg-gray-100"^> >> layout\header.php

:: 3. Layout (Footer)
echo ^<footer class="text-center p-4 mt-10 text-gray-500"^>^&copy; 2026 Rasa Nusantara^</footer^>^</body^>^</html^> > layout\footer.php

:: 4. Models (Logika Data Menu)
echo ^<?php > models\MenuModel.php
echo function get_all_menu($conn) { >> models\MenuModel.php
echo    return mysqli_query($conn, "SELECT * FROM menus"); >> models\MenuModel.php
echo } ?^> >> models\MenuModel.php

echo [3/4] Membuat File Utama di Root...

:: Membuat file-file di folder utama (Root)
echo ^<?php include 'config/database.php'; include 'layout/header.php'; ?^> > index.php
echo ^<div class="p-10"^>^<h1 class="text-3xl font-bold"^>Dashboard POS^</h1^>^</div^> >> index.php
echo ^<?php include 'layout/footer.php'; ?^> >> index.php

echo. > login.php
echo. > menu.php
echo. > transaksi.php
echo. > laporan.php
echo. > .installed

echo [4/4] SELESAI! Folder "%folder%" siap dikerjakan.
pause