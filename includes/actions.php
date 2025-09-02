<?php
include("config.php"); // include DB connection
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// --- SELECT PRODUCTS ---
function getProducts($conn) {
    $sql = "SELECT * FROM Product ORDER BY id DESC"; // fetch all products
    $result = mysqli_query($conn, $sql);
    $products = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $products[] = $row;
        }
    }
    return $products;
}
function getProductById($conn, $id) {
    $id = intval($id);
    $sql = "SELECT * FROM Product WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result); 
}
function deleteProduct($conn, $id) {
    // 1. Get image path before deleting
    $sql = "SELECT image FROM Product WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($result);

    if ($product && !empty($product['image'])) {
        $imagePath = __DIR__ . "/../uploads/" . ltrim($product['image'], "/"); 
        if (file_exists($imagePath)) {
            unlink($imagePath); // delete the image file
        }
    }

    // 2. Delete product from DB
    $sql = "DELETE FROM Product WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}
    
// Handle delete POST request
if (isset($_POST['delete_id'])) {
    $id = intval($_POST['delete_id']);
    deleteProduct($conn, $id);
}

function insertProduct($conn, $title, $description, $price, $image) {
    // Upload folder inside includes/
    $targetDir = __DIR__ . "/../uploads/"; // absolute path
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true); // create if not exists
    }

    // Save image
    $fileName = time() . "_" . basename($image["name"]);
    $targetFile = $targetDir . $fileName;
    move_uploaded_file($image["tmp_name"], $targetFile);

    // Store relative path for display in DB
    $dbPath = "/" . $fileName;

    // Insert query
    $sql = "INSERT INTO Product (title, description, price, image) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssds", $title, $description, $price, $dbPath);
    mysqli_stmt_execute($stmt);
}


// --- HANDLE FORM SUBMISSION ---
if (isset($_POST['title'], $_POST['description'], $_POST['price'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = floatval($_POST['price']);
    $image = $_FILES['image'] ?? null;

    if (!empty($_POST['id'])) {
        // UPDATE
        $id = intval($_POST['id']);
        updateProduct($conn, $id, $title, $description, $price, $image);
        echo "<script>alert('update');</script>";
    } else {
        // INSERT
        insertProduct($conn, $title, $description, $price, $image);
        echo "<script>alert('insert');</script>";
    }

    header("Location: /dashborad/index.php");
    exit();
}

function updateProduct($conn, $id, $title, $description, $price, $image = null) {
    $sql = "UPDATE Product SET title=?, description=?, price=?";
    $params = [$title, $description, $price];
    $types = "ssd";

    if ($image && $image['size'] > 0) {
        $targetDir = __DIR__ . "/../uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $fileName = time() . "_" . basename($image["name"]);
        $targetFile = $targetDir . $fileName;
        move_uploaded_file($image["tmp_name"], $targetFile);

        $dbPath = "/" . $fileName; 

        $sql .= ", image=?";
        $types .= "s";
        $params[] = $dbPath;
    }

    $sql .= " WHERE id=?";
    $types .= "i";
    $params[] = $id;

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, $types, ...$params);
    mysqli_stmt_execute($stmt);
}





?>