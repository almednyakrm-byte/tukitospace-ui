<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// جلب جميع الطلبات
function getOrders() {
    // استعلام لجلب جميع الطلبات
    $query = 'SELECT * FROM order_table';
    $result = $conn->query($query);
    $orders = array();
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    return $orders;
}

// إضافة طلب جديد
function addOrder($customer_name, $order_date) {
    // استعلام لإضافة طلب جديد
    $query = 'INSERT INTO order_table (customer_name, order_date) VALUES (?, ?)';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ss', $customer_name, $order_date);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// تحديث طلب
function updateOrder($id, $customer_name, $order_date) {
    // استعلام لتحديث طلب
    $query = 'UPDATE order_table SET customer_name = ?, order_date = ? WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sss', $customer_name, $order_date, $id);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// حذف طلب
function deleteOrder($id) {
    // استعلام لحذف طلب
    $query = 'DELETE FROM order_table WHERE id = ?';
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
    $orders = getOrders();
    echo json_encode($orders);
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_name = $_POST['customer_name'];
    $order_date = $_POST['order_date'];
    if (addOrder($customer_name, $order_date)) {
        echo json_encode(['message' => 'Order added successfully']);
    } else {
        echo json_encode(['message' => 'Failed to add order']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    $id = $_PUT['id'];
    $customer_name = $_PUT['customer_name'];
    $order_date = $_PUT['order_date'];
    if (updateOrder($id, $customer_name, $order_date)) {
        echo json_encode(['message' => 'Order updated successfully']);
    } else {
        echo json_encode(['message' => 'Failed to update order']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    $id = $_DELETE['id'];
    if (deleteOrder($id)) {
        echo json_encode(['message' => 'Order deleted successfully']);
    } else {
        echo json_encode(['message' => 'Failed to delete order']);
    }
}
?>