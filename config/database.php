<?php
// ============================================
// تعريف ثوابت الاتصال بقاعدة البيانات
// ============================================
define('DB_HOST', 'localhost');     // عنوان السيرفر (دائماً localhost في WAMP)
define('DB_NAME', 'user_management'); // اسم قاعدة البيانات التي أنشأناها
define('DB_USER', 'root');          // اسم المستخدم الافتراضي في WAMP
define('DB_PASS', '');              // كلمة المرور الافتراضية فارغة

class Database {
    private $host = DB_HOST;
    private $db_name = DB_NAME;
    private $username = DB_USER;
    private $password = DB_PASS;
    private $conn;  // متغير لتخزين الاتصال

    /**
     * دالة إنشاء الاتصال بقاعدة البيانات
     * @return PDO|null
     */
    public function getConnection() {
        $this->conn = null;  // إعادة تعيين الاتصال

        try {
            // إنشاء اتصال PDO جديد
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password
            );
            
            // تعيين طريقة معالجة الأخطاء (رمي استثناء عند الخطأ)
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // تعيين طريقة جلب البيانات الافتراضية (مصفوفة ارتباطية)
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            
        } catch(PDOException $e) {
            // إذا فشل الاتصال، اعرض رسالة الخطأ
            echo "❌ فشل الاتصال بقاعدة البيانات: " . $e->getMessage();
        }

        return $this->conn;  // إرجاع كائن الاتصال
    }
}
?>