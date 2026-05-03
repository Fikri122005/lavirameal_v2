<?php
// Allow from any origin
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Sertakan file koneksi database
include_once '../config/database.php';
// Inisialisasi objek database
$database = new Database();
$db = $database->getConnection();
// Dapatkan metode request yang digunakan
$requestMethod = $_SERVER["REQUEST_METHOD"];
// Routing sederhana berdasarkan metode
switch ($requestMethod) {
case 'GET':
    // Query untuk mengambil semua user
    $query = "SELECT id, name, email FROM users";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $users_arr = array();
    $users_arr["records"] = array();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    extract($row);
    $user_item = array(
    "id" => $id,
    "name" => $name,
    "email" => $email
    );
    array_push($users_arr["records"], $user_item);
    }
    http_response_code(200);
    echo json_encode($users_arr);
break;
case 'POST':
    $data = json_decode(file_get_contents("php://input"));
    if (!empty($data->name) && !empty($data->email)) {
    $query = "INSERT INTO users (name, email) VALUES (:name, :email)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":name", htmlspecialchars(strip_tags($data->name)));
    $stmt->bindParam(":email", htmlspecialchars(strip_tags($data->email)));
    if ($stmt->execute()) {
    http_response_code(201);
    echo json_encode(array("message" => "User berhasil dibuat."));
    } else {
    http_response_code(503);
    echo json_encode(array("message" => "Tidak bisa membuat user."));
    }
    } else {
    http_response_code(400);
    echo json_encode(array("message" => "Data tidak lengkap. Pastikan 'name' dan 'email' terisi."));
    }
break;
case 'DELETE':
    $id = isset($_GET["id"]) ? $_GET["id"] : die();
    $query = "DELETE FROM users WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $id);
    if ($stmt->execute()) {
    http_response_code(200);
    echo json_encode(array("message" => "User berhasil dihapus."));
    } else {
        http_response_code(503);
    echo json_encode(array("message" => "Tidak bisa menghapus user."));
    }
break;
default:
    http_response_code(405);
    echo json_encode(array("message" => "Method not allowed."));
break;
}
?>