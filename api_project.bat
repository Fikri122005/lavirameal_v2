@echo off
echo Memulai pembuatan folder dan file API...

:: Membuat folder api
mkdir api
cd api

:: Membuat file-file kosong
type nul > config.php
type nul > db.sql
type nul > debug_log.txt
type nul > login.php
type nul > migrate_image_blob.php
type nul > orders.php
type nul > products.php
type nul > register.php

echo Folder 'api' berhasil dibuat di htdocs/p5/
echo.

:: Inisialisasi Git
echo Menginisialisasi Git...
cd ..
git init
git add .
git commit -m "Initial commit: Struktur folder API backend dari script"

echo.
echo SELESAI! Folder API sudah siap dan sudah masuk ke Git.
pause