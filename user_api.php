<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

$koneksi = new mysqli("localhost", "root", "", "db_hotel"); // ubah db_hotel sesuai nama database kamu

if ($koneksi->connect_error) {
    die(json_encode(["message" => "Koneksi gagal: " . $koneksi->connect_error]));
}

$method = $_SERVER['REQUEST_METHOD'];

// --- CREATE (POST) ---
if ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    if (!isset($data['username'], $data['email'], $data['password'])) {
        echo json_encode(["message" => "Data tidak lengkap!"]);
        exit;
    }

    $username = $koneksi->real_escape_string($data['username']);
    $email = $koneksi->real_escape_string($data['email']);
    $password = password_hash($data['password'], PASSWORD_BCRYPT);

    $query = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
    if ($koneksi->query($query)) {
        echo json_encode(["message" => "User berhasil ditambahkan"]);
    } else {
        echo json_encode(["message" => "Gagal menambah user: " . $koneksi->error]);
    }
}

// --- READ (GET) ---
elseif ($method === 'GET') {
    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $query = "SELECT id, username, email FROM users WHERE id = $id";
        $result = $koneksi->query($query);
        echo json_encode($result->fetch_assoc());
    } else {
        $result = $koneksi->query("SELECT id, username, email FROM users");
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        echo json_encode($users);
    }
}

// --- UPDATE (PUT) ---
elseif ($method === 'PUT') {
    parse_str(file_get_contents("php://input"), $data);
    if (!isset($data['id'], $data['username'], $data['email'], $data['password'])) {
        echo json_encode(["message" => "Data tidak lengkap!"]);
        exit;
    }

    $id = intval($data['id']);
    $username = $koneksi->real_escape_string($data['username']);
    $email = $koneksi->real_escape_string($data['email']);
    $password = password_hash($data['password'], PASSWORD_BCRYPT);

    $query = "UPDATE users SET username='$username', email='$email', password='$password' WHERE id=$id";
    if ($koneksi->query($query)) {
        echo json_encode(["message" => "User berhasil diupdate"]);
    } else {
        echo json_encode(["message" => "Gagal mengupdate user: " . $koneksi->error]);
    }
}

// --- DELETE (DELETE) ---
elseif ($method === 'DELETE') {
    parse_str(file_get_contents("php://input"), $data);
    if (!isset($data['id'])) {
        echo json_encode(["message" => "ID tidak dikirim!"]);
        exit;
    }

    $id = intval($data['id']);
    $query = "DELETE FROM users WHERE id = $id";
    if ($koneksi->query($query)) {
        echo json_encode(["message" => "User berhasil dihapus"]);
    } else {
        echo json_encode(["message" => "Gagal menghapus user: " . $koneksi->error]);
    }
}

// --- METHOD TIDAK DUKUNG ---
else {
    echo json_encode(["message" => "Metode HTTP tidak didukung"]);
}

$koneksi->close();
?>