<?php
session_start();

// التحقق من تسجيل الدخول
if(!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

$error = '';
$success = '';

// التحقق من وجود معرف المستخدم
if(!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit();
}

$id = $_GET['id'];

// جلب بيانات المستخدم
$query = "SELECT * FROM users WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $id);
$stmt->execute();

if($stmt->rowCount() == 0) {
    header('Location: dashboard.php?error=المستخدم غير موجود');
    exit();
}

$user = $stmt->fetch();

// معالجة طلب التعديل
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $new_password = $_POST['new_password'];
    
    if(empty($username) || empty($email)) {
        $error = 'اسم المستخدم والبريد الإلكتروني مطلوبان';
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'صيغة البريد الإلكتروني غير صحيحة';
    } else {
        try {
            // إذا تم إدخال كلمة مرور جديدة
            if(!empty($new_password)) {
                if(strlen($new_password) < 6) {
                    $error = 'كلمة المرور يجب أن تكون 6 أحرف على الأقل';
                } else {
                    $hashed_password = md5($new_password);
                    $query = "UPDATE users SET username = :username, email = :email, password = :password WHERE id = :id";
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':password', $hashed_password);
                }
            } else {
                $query = "UPDATE users SET username = :username, email = :email WHERE id = :id";
                $stmt = $db->prepare($query);
            }
            
            if(empty($error)) {
                $stmt->bindParam(':username', $username);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':id', $id);
                
                if($stmt->execute()) {
                    header('Location: dashboard.php?success=تم تحديث المستخدم بنجاح');
                    exit();
                }
            }
        } catch(PDOException $e) {
            if($e->getCode() == 23000) {
                $error = 'اسم المستخدم أو البريد الإلكتروني موجود مسبقاً';
            } else {
                $error = 'حدث خطأ أثناء التحديث';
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
    <title>تعديل مستخدم - نظام إدارة المستخدمين</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2>تعديل بيانات المستخدم</h2>
            
            <?php if($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">اسم المستخدم:</label>
                    <input type="text" id="username" name="username" required
                           value="<?php echo htmlspecialchars($user['username']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">البريد الإلكتروني:</label>
                    <input type="email" id="email" name="email" required
                           value="<?php echo htmlspecialchars($user['email']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="new_password">كلمة المرور الجديدة (اتركها فارغة للاحتفاظ بالحالية):</label><input type="password" id="new_password" name="new_password">
                </div>
                
                <button type="submit" class="btn btn-primary">تحديث</button>
                <a href="dashboard.php" class="btn btn-secondary">عودة</a>
            </form>
        </div>
    </div>
</body>
</html>