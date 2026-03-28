<?php

class RememberToken {
    public $username;
    public $lastLogin;

    // Magic method vô tình có hành vi “nhạy cảm”
    public function __wakeup() {
        // Demo mô phỏng hành vi ghi log
        file_put_contents(
            "login_log.txt",
            "Auto-login for user: {$this->username} at ".date("Y-m-d H:i:s")."\n",
            FILE_APPEND
        );
    }
}

// Giả lập database user
$valid_users = [
    "alice" => "123456",
    "bob"   => "password"
];

// Nếu có cookie remember
if (isset($_COOKIE['remember'])) {

    // ❌ LỖ HỔNG: unserialize() cookie do user tùy ý chỉnh sửa
    $token = unserialize($_COOKIE['remember']);

    $username = $token->username;
    echo "Xin chào lại, $username (tự động đăng nhập)<br>";
    exit;
}

// Nếu người dùng submit form login
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user = $_POST["username"] ?? "";
    $pass = $_POST["password"] ?? "";

    if (isset($valid_users[$user]) && $valid_users[$user] === $pass) {
        echo "Đăng nhập thành công!<br>";

        // Nếu có tick remember me → tạo token
        if (isset($_POST["remember"])) {
            $t = new RememberToken();
            $t->username = $user;
            $t->lastLogin = time();

            setcookie("remember", serialize($t), time() + 3600);
        }
    } else {
        echo "Sai username hoặc mật khẩu.";
    }
} else {
    // Form đăng nhập
    echo '
        <form method="POST">
            <input name="username" placeholder="Tên đăng nhập"><br>
            <input name="password" type="password" placeholder="Mật khẩu"><br>
            <label><input type="checkbox" name="remember"> Remember me</label><br>
            <button type="submit">Đăng nhập</button>
        </form>
    ';
}

?>
