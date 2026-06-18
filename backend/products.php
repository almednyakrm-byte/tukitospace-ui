<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// جلب جميع المنتجات
function getProducts() {
    // استعلام لجلب جميع المنتجات
    $query = 'SELECT * FROM product';
    $result = $conn->query($query);
    $products = array();
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    return $products;
}

// إضافة منتج جديد
function addProduct($name, $price) {
    // استعلام لإضافة منتج جديد
    $query = 'INSERT INTO product (name, price) VALUES (?, ?)';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ss', $name, $price);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// تحديث منتج
function updateProduct($id, $name, $price) {
    // استعلام لتحديث منتج
    $query = 'UPDATE product SET name = ?, price = ? WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sss', $name, $price, $id);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// حذف منتج
function deleteProduct($id) {
    // استعلام لحذف منتج
    $query = 'DELETE FROM product WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $id);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// واجهة برمجة تطبيقات REST
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $products = getProducts();
    echo json_encode($products);
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    if (addProduct($name, $price)) {
        echo json_encode(['message' => 'Product added successfully']);
    } else {
        echo json_encode(['message' => 'Failed to add product']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    $id = $_PUT['id'];
    $name = $_PUT['name'];
    $price = $_PUT['price'];
    if (updateProduct($id, $name, $price)) {
        echo json_encode(['message' => 'Product updated successfully']);
    } else {
        echo json_encode(['message' => 'Failed to update product']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    $id = $_DELETE['id'];
    if (deleteProduct($id)) {
        echo json_encode(['message' => 'Product deleted successfully']);
    } else {
        echo json_encode(['message' => 'Failed to delete product']);
    }
}
?>