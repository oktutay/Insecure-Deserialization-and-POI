<?php

// Bước 1: Định nghĩa lớp và phương thức có thể bị ảnh hưởng bởi POI
class MyClass {
    public $data;
    public $file;

    public function __construct($data, $file) {
        $this->data = $data;
        $this->file = $file;
    }

    // Phương thức này sẽ được gọi khi đối tượng được unserialize
    public function __destruct() {
        echo "Lỗi nghiêm trọng! Dữ liệu của bạn là: " . $this->data;
        // Kẻ tấn công có thể khai thác ở đây (vd: ghi file, gọi hệ thống, ...).
        // Bạn có thể thay đổi phương thức này để thực hiện những hành động nguy hiểm hơn.
    }
}

// Bước 2: Hàm thực hiện unserialize dữ liệu (điểm yếu của POI)
if (isset($_GET['data'])) {
    $data = $_GET['data'];
    $object = unserialize($data); // Lỗ hổng POI nằm ở đây
    echo "Dữ liệu đã được unserialize.";
} else {
    echo "Chưa có dữ liệu để unserialize.";
}

?>
