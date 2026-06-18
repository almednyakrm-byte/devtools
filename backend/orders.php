<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// جلب جميع الطلبات
function getOrders() {
    $query = 'SELECT * FROM project_module';
    $result = $conn->query($query);
    $orders = array();
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    return $orders;
}

// إضافة طلب جديد
function addOrder($project_id, $module_id) {
    $query = 'INSERT INTO project_module (project_id, module_id) VALUES (?, ?)';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ii', $project_id, $module_id);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// تحديث طلب
function updateOrder($id, $project_id, $module_id) {
    $query = 'UPDATE project_module SET project_id = ?, module_id = ? WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('iii', $project_id, $module_id, $id);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// حذف طلب
function deleteOrder($id) {
    $query = 'DELETE FROM project_module WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// واجهة برمجة تطبيقات REST
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $orders = getOrders();
    echo json_encode($orders);
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $project_id = $_POST['project_id'];
    $module_id = $_POST['module_id'];
    if (addOrder($project_id, $module_id)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'خطأ في عملية الإضافة']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    $id = $_PUT['id'];
    $project_id = $_PUT['project_id'];
    $module_id = $_PUT['module_id'];
    if (updateOrder($id, $project_id, $module_id)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'خطأ في عملية التحديث']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    $id = $_DELETE['id'];
    if (deleteOrder($id)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'خطأ في عملية الحذف']);
    }
}
?>