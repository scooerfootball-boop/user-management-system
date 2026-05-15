<?php
session_start();

// التحقق من تسجيل الدخول
if(!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

require_once 'config/database.php';

$error = '';
$success = '';

// معالجة طلب إضافة مستخدم
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // ============================================
    // التحقق من الحقول الفارغة - بدون استخدام empty()
    // ============================================
    if($username == '' && $email == '' && $password == '') {
        $error = 'جميع الحقول مطلوبة';
    }
    
    // ============================================
    // التحقق من تطابق كلمتي المرور
    // ============================================
    if($error == '' && $password !== $confirm_password) {
        $error = 'كلمتا المرور غير متطابقتين';
    }
    
    // ============================================
    // التحقق من طول كلمة المرور
    // ============================================
    if($error == '' && strlen($password) < 6) {
        $error = 'كلمة المرور يجب أن تكون 6 أحرف على الأقل';
    }
    
    // ============================================
    // التحقق من صحة البريد الإلكتروني
    // ============================================
    if($error == '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'صيغة البريد الإلكتروني غير صحيحة';
    }
    
    // ============================================
    // إذا لم يكن هناك أي خطأ، قم بإضافة المستخدم
    // ============================================
    if($error == '') {
        $database = new Database();
        $db = $database->getConnection();
        
        try {
            // تشفير كلمة المرور
             $hashed_password = md5($password);
            
            // إضافة المستخدم
            $query = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hashed_password);
            
            if($stmt->execute()) {
                header('Location: dashboard.php?success=تم إضافة المستخدم بنجاح');
                exit();
            }
        } catch(PDOException $e) {
            if($e->getCode() == 23000) {
                $error = 'اسم المستخدم أو البريد الإلكتروني موجود مسبقاً';
            } else {
                $error = 'حدث خطأ أثناء الإضافة: ' . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة مستخدم - نظام إدارة المستخدمين</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2>إضافة مستخدم جديد</h2>
            
            <?php if($error != ''): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">اسم المستخدم:</label>
                    <input type="text" id="username" name="username" required
                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">البريد الإلكتروني:</label>
                    <input type="email" id="email" name="email" requiredvalue="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="password">كلمة المرور:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">تأكيد كلمة المرور:</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                
                <button type="submit" class="btn btn-primary">إضافة</button>
                <a href="dashboard.php" class="btn btn-secondary">عودة</a>
            </form>
        </div>
    </div>
</body>
</html>