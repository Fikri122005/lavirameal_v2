<?php 
// api.php 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// Tangani preflight request dari browser
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') { 
    http_response_code(200); 
    exit(); 
}

// Sertakan file koneksi
require_once 'koneksi.php'; 

// Fungsi untuk mengirim response JSON 
function sendResponse($success, $message, $data = null, $statusCode = 200) { 
    http_response_code($statusCode); 
    echo json_encode([ 
        "success" => $success, 
        "message" => $message, 
        "data" => $data 
    ]); 
    exit(); 
} 

$method = $_SERVER['REQUEST_METHOD']; 
$id = isset($_GET['id']) ? (int)$_GET['id'] : null; 

try { 
    switch ($method) { 
        case 'GET': 
            if ($id) { 
                $stmt = $pdo->prepare("SELECT * FROM barang WHERE id = ?"); 
                $stmt->execute([$id]); 
                $barang = $stmt->fetch(); 

                if ($barang) { 
                    sendResponse(true, "Barang ditemukan.", $barang); 
                } else { 
                    sendResponse(false, "Barang tidak ditemukan.", null, 404); 
                } 
            } else { 
                $stmt = $pdo->query("SELECT * FROM barang ORDER BY id DESC"); 
                $allBarang = $stmt->fetchAll(); 
                sendResponse(true, "Daftar barang berhasil diambil.", $allBarang); 
            } 
            break; 

        case 'POST': 
            $data = json_decode(file_get_contents("php://input")); 

            if (!$data || empty($data->kode_barang) || empty($data->nama_barang) || !isset($data->stok)) { 
                sendResponse(false, "Data tidak lengkap. Kode barang, nama barang, dan stok wajib diisi.", null, 400); 
            }

            $sql = "INSERT INTO barang (kode_barang, nama_barang, jenis, stok, tanggal_expired) VALUES (?, ?, ?, ?, ?)"; 
            $stmt = $pdo->prepare($sql); 
            
            $jenis = !empty($data->jenis) ? $data->jenis : null;
            $tanggal_expired = !empty($data->tanggal_expired) ? $data->tanggal_expired : null; 

            if ($stmt->execute([ 
                $data->kode_barang, 
                $data->nama_barang, 
                $jenis, 
                $data->stok, 
                $tanggal_expired 
            ])) {
                sendResponse(true, "Barang berhasil ditambahkan.", ["id" => $pdo->lastInsertId()], 201);
            } else {
                sendResponse(false, "Gagal menambahkan barang.", null, 500);
            }
            break;

        default:
            sendResponse(false, "Metode HTTP tidak didukung.", null, 405);
            break;
    } 
} catch (PDOException $e) {
    // Menangkap error database (misal: kode_barang duplikat)
    sendResponse(false, "Database Error: " . $e->getMessage(), null, 500);
}