<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// جلب جميع المنتجات
function getProducts() {
    $query = 'SELECT * FROM project';
    $result = $conn->query($query);
    $products = array();
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    return $products;
}

// إضافة منتج جديد
function addProduct($name, $description) {
    $query = 'INSERT INTO project (name, description) VALUES (?, ?)';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ss', $name, $description);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// تحديث منتج
function updateProduct($id, $name, $description) {
    $query = 'UPDATE project SET name = ?, description = ? WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ssi', $name, $description, $id);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// حذف منتج
function deleteProduct($id) {
    $query = 'DELETE FROM project WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// واجهة برمجة تطبيقات REST
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $products = getProducts();
    echo json_encode($products);
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    if (addProduct($name, $description)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'خطأ في عملية الإضافة']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    $id = $_PUT['id'];
    $name = $_PUT['name'];
    $description = $_PUT['description'];
    if (updateProduct($id, $name, $description)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'خطأ في عملية التحديث']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    $id = $_DELETE['id'];
    if (deleteProduct($id)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'خطأ في عملية الحذف']);
    }
}
?>