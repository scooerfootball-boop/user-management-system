<?php
// تعيين رأس الاستجابة كـ JSON مع دعم العربية
header('Content-Type: application/json; charset=utf-8');

// استدعاء ملف الاتصال بقاعدة البيانات
require_once '../config/database.php';

// إنشاء اتصال بقاعدة البيانات
$database = new Database();
$db = $database->getConnection();

// الحصول على معرف المستخدم من الرابط
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// ============================================
// إذا كان هناك ID، قم بحذف المستخدم
// ============================================
if($id > 0) {
    
    $query = "DELETE FROM users WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $result = $stmt->execute();
    
    if($result && $stmt->rowCount() > 0) {
        $response = array(
            'success' => true,
            'message' => 'تم حذف المستخدم بنجاح'
        );
    } else {
        $response = array(
            'success' => false,
            'message' => 'المستخدم غير موجود'
        );
    }
    
    echo json_encode($response);
    exit;
}

// ============================================
// إذا لم يكن هناك ID، اعرض جميع المستخدمين
// ============================================
$query = "SELECT id, username, email, created_at FROM users ORDER BY id DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$users = $stmt->fetchAll();

$response = array(
    'success' => true,
    'data' => $users
);

// تم حذف JSON_UNESCAPED_UNICODE لأنه غير مدعوم في الإصدار القديم
echo json_encode($response);
?>