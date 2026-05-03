@echo off
set "folder=lavira"

echo [1/4] Membuat Struktur Folder...
mkdir %folder%
cd %folder%

mkdir assets\css assets\js assets\img
mkdir config
mkdir database
mkdir layout
mkdir models
mkdir uploads

echo [2/4] Membuat Konfigurasi Database (PDO)...

echo ^<?php > config\database.php
echo class Database { >> config\database.php
echo    private $host = "localhost"; >> config\database.php
echo    private $db_name = "lavira"; >> config\database.php
echo    private $username = "root"; >> config\database.php
echo    private $password = ""; >> config\database.php
echo    public $conn; >> config\database.php
echo. >> config\database.php
echo    public function getConnection() { >> config\database.php
echo        $this->conn = null; >> config\database.php
echo        try { >> config\database.php
echo            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password); >> config\database.php
echo            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); >> config\database.php
echo        } catch(PDOException $exception) { >> config\database.php
echo            echo "Connection error: " . $exception->getMessage(); >> config\database.php
echo        } >> config\database.php
echo        return $this->conn; >> config\database.php
echo    } >> config\database.php
echo } >> config\database.php
echo ?^> >> config\database.php

echo [3/4] Membuat Layout & Model...

:: Header
echo ^<!DOCTYPE html^>^<html^>^<head^> > layout\header.php
echo ^<meta charset="UTF-8"^> >> layout\header.php
echo ^<meta name="viewport" content="width=device-width, initial-scale=1.0"^> >> layout\header.php
echo ^<title^>Lavira Dashboard^</title^> >> layout\header.php
echo ^<link rel="stylesheet" href="assets/css/style.css"^> >> layout\header.php
echo ^</head^>^<body^> >> layout\header.php

:: Footer
echo ^</body^>^</html^> > layout\footer.php

:: Sidebar
echo ^<div style="width:200px;float:left;background:#eee;height:100vh;padding:10px;"^> > layout\sidebar.php
echo ^<h3^>Lavira^</h3^> >> layout\sidebar.php
echo ^<a href="dashboard.php"^>Dashboard^</a^><br^> >> layout\sidebar.php
echo ^<a href="users.php"^>Users^</a^><br^> >> layout\sidebar.php
echo ^<a href="products.php"^>Products^</a^><br^> >> layout\sidebar.php
echo ^<a href="logout.php"^>Logout^</a^> >> layout\sidebar.php
echo ^</div^> >> layout\sidebar.php

:: Model User
echo ^<?php > models\User.php
echo class User { >> models\User.php
echo    private $conn; >> models\User.php
echo    private $table = "users"; >> models\User.php
echo    public function __construct($db) { >> models\User.php
echo        $this->conn = $db; >> models\User.php
echo    } >> models\User.php
echo    public function getAll() { >> models\User.php
echo        $query = "SELECT * FROM " . $this->table; >> models\User.php
echo        $stmt = $this->conn->prepare($query); >> models\User.php
echo        $stmt->execute(); >> models\User.php
echo        return $stmt; >> models\User.php
echo    } >> models\User.php
echo } >> models\User.php
echo ?^> >> models\User.php

echo [4/4] Membuat File Root...

echo ^<?php header("Location: dashboard.php"); ?^> > index.php

echo ^<?php include 'layout/header.php'; include 'layout/sidebar.php'; ?^> > dashboard.php
echo ^<div style="margin-left:220px;padding:20px;"^>^<h1^>Dashboard Lavira^</h1^>^</div^> >> dashboard.php
echo ^<?php include 'layout/footer.php'; ?^> >> dashboard.php

echo. > users.php
echo. > products.php
echo. > login.php
echo. > logout.php

echo. > assets\css\style.css
echo. > assets\js\script.js
echo. > database\lavira.sql
echo. > .gitignore
echo. > README.md

echo.
echo =====================================
echo  SELESAI! Project "lavira" berhasil dibuat.
echo =====================================
pause