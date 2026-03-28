<?php

// Lớp này mô phỏng hành động nguy hiểm (ở bản demo chỉ là ghi file log)
class Logger {
    public $msg;
    public $logfile;

    public function __construct($msg, $logfile) {
        $this->msg = $msg;
        $this->logfile = $logfile;
    }

    // Magic method bị gọi khi unserialize()
    public function __wakeup() {
        // Giả lập hành vi nguy hiểm: ghi vào file log mà attacker kiểm soát
        file_put_contents("demo_log.txt", "WAKEUP: " . $this->msg . "\n", FILE_APPEND);
    }

    // Magic method bị gọi khi object bị hủy
    public function __destruct() {
        file_put_contents("demo_log.txt", "DESTRUCT: " . $this->msg . "\n", FILE_APPEND);
    }

    // Magic method gọi khi object cast sang string
    public function __toString() {
        return "TOSTRING: " . $this->msg;
    }
}

// LỖ HỔNG: user-controlled unserialize()
if (isset($_GET['data'])) {
    $payload = $_GET['data'];
    $obj = unserialize($payload); // điểm khai thác POI
    echo "Đã unserialize xong.<br>";

    // Trigger __toString()
    echo $obj;
} else {
    echo "Chưa có payload.";
}

?>
