<?php
// ============================================
// بدء الجلسة لتتبع حالة تسجيل الدخول
// ============================================
session_start();

// ============================================
// استدعاء ملف الاتصال بقاعدة البيانات
// ============================================
require_once 'config/database.php';

// ============================================
// إذا كان المستخدم مسجل دخوله بالفعل، توجيهه للوحة التحكم
// ============================================
if(isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

// ============================================
// متغير لتخزين رسائل الخطأ
// ============================================
$error = '';

// ============================================
// معالجة طلب تسجيل الدخول عند الضغط على زر "دخول"
// ============================================
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // استقبال البيانات من النموذج
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    // ============================================
    // التحقق من أن الحقول غير فارغة
    // ============================================
    if($username == '' || $password == '') {
        $error = 'جميع الحقول مطلوبة';
    } else {
        
        // ============================================
        // إنشاء اتصال بقاعدة البيانات
        // ============================================
        $database = new Database();
        $db = $database->getConnection();
        
        // ============================================
        // البحث عن المستخدم في قاعدة البيانات
        // ============================================
        $query = "SELECT id, username, password FROM users WHERE username = :username";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        // ============================================
        // التحقق من وجود المستخدم
        // ============================================
        if($stmt->rowCount() > 0) {
            
            // جلب بيانات المستخدم
            $user = $stmt->fetch();
            
            // ============================================
            // مقارنة كلمة المرور المدخلة مع المخزنة في قاعدة البيانات
            // نستخدم md5 لأن الإصدار القديم من PHP لا يدعم password_verify
            // ============================================
            if(md5($password) == $user['password']) {
                
                // تخزين بيانات المستخدم في الجلسة
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                
                // توجيه المستخدم إلى لوحة التحكم
                header('Location: dashboard.php');
                exit();
                
            } else {
                // كلمة المرور غير صحيحة
                $error = 'كلمة المرور غير صحيحة';
            }
            
        } else {
            // اسم المستخدم غير موجود
            $error = 'اسم المستخدم غير موجود';
        }
    }
}
?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - نظام إدارة المستخدمين</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <div class="login-form">
            
            <!-- عنوان الصفحة -->
            <h2>تسجيل الدخول</h2>
            
            <!-- عرض رسالة الخطأ إذا وجدت -->
            <?php if($error != ''): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <!-- نموذج تسجيل الدخول -->
            <form method="POST" action=""><!-- حقل اسم المستخدم -->
                <div class="form-group">
                    <label for="username">اسم المستخدم:</label>
                    <input type="text" id="username" name="username" required>
                </div>
                
                <!-- حقل كلمة المرور -->
                <div class="form-group">
                    <label for="password">كلمة المرور:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <!-- زر تسجيل الدخول -->
                <button type="submit" class="btn btn-primary">دخول</button>
                
            </form>
            
            <!-- معلومات التجربة -->
            <p style="margin-top: 15px; font-size: 14px; color: #666;">
                للتجربة: اسم المستخدم: admin، كلمة المرور: 123456
            </p>
            
        </div>
    </div>
</body>
</html>