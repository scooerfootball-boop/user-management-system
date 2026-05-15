<?php
session_start();

// التحقق من تسجيل الدخول
if(!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

require_once 'config/database.php';

// جلب جميع المستخدمين
$database = new Database();
$db = $database->getConnection();

$query = "SELECT id, username, email, created_at FROM users ORDER BY id DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$users = $stmt->fetchAll();

// معالجة رسائل النجاح والخطأ
$success = '';
$error = '';

if(isset($_GET['success'])) {
    $success = $_GET['success'];
}

if(isset($_GET['error'])) {
    $error = $_GET['error'];
}
?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - نظام إدارة المستخدمين</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <div class="dashboard">
            <div class="header">
                <h1>لوحة التحكم</h1>
                <div class="user-info">
                    <span>مرحباً، <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <a href="logout.php" class="btn btn-danger">تسجيل الخروج</a>
                </div>
            </div>
            
            <?php if($success != ''): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <?php if($error != ''): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <div class="actions">
                <a href="add_user.php" class="btn btn-success">إضافة مستخدم جديد</a>
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>المعرف</th>
                            <th>اسم المستخدم</th>
                            <th>البريد الإلكتروني</th>
                            <th>تاريخ الإنشاء</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($users) > 0): ?>
                            <?php foreach($users as $user): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><?php echo $user['created_at']; ?></td>
                                    <td class="action-buttons">
                                        <a href="edit_user.php?id=<?php echo $user['id']; ?>" 
                                           class="btn btn-warning">تعديل</a>
                                        <button onclick="deleteUser(<?php echo $user['id']; ?>)"
                                                class="btn btn-danger">حذف</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center;">لا يوجد مستخدمين</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
 <script>
function deleteUser(id) {
    if(confirm('هل أنت متأكد من حذف هذا المستخدم؟')) {
        
        var xhr = new XMLHttpRequest();
        xhr.open('GET', 'api/users.php?id=' + id, true);
        
        xhr.onload = function() {
            if(xhr.status == 200) {
                try {
                    var data = JSON.parse(xhr.responseText);
                    
                    if(data.success) {
                        alert(data.message);
                        window.location.reload();
                    } else {
                        alert('خطأ: ' + data.message);
                    }
                } catch(e) {
                    alert('حدث خطأ في معالجة الرد من السيرفر');
                    console.log('الرد المستلم:', xhr.responseText);
                }
            } else {
                alert('خطأ في الاتصال بالسيرفر. الرمز: ' + xhr.status);
            }
        };
        
        xhr.onerror = function() {
            alert('فشل الاتصال بالسيرفر. تأكد من أن السيرفر يعمل.');
        };
        
        xhr.send();
    }
}
</script>
</body>
</html>