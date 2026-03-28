<?php
session_start();

class User {
    public $name;
    public $password;
    public $role;

    // Constructor để tạo đối tượng User
    public function __construct($name, $password, $role) {
        $this->name = $name;
        $this->password = $password;
        $this->role = $role;
    }

    // Phương thức kiểm tra xem user có quyền admin không
    public function isAdmin() {
        return $this->role === 'admin';
    }
}


// Kiểm tra session hoặc cookie
if (!isset($_SESSION['user']) && isset($_COOKIE['user_data'])) {
    // unserialize từ cookie
    $user = unserialize($_COOKIE['user_data']);

    if ($user && $user instanceof User) {
        $_SESSION['user'] = $user;
    } else {
        echo "Invalid user data!";
        exit;
    }
}

// Kiểm tra quyền admin
if (isset($_SESSION['user'])) {
    $user = $_SESSION['user'];

    if ($user->isAdmin()) {
        echo "Hello admin!";
    } else {
        echo "Hello user!";
    }
} else {
    echo "You are not logged in!";
}
?>
