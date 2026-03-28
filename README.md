# Task07 - Thực hành Insecure Deserialization và POI

## 1. Mục tiêu dự án
Dự án này được xây dựng cho mục đích học tập và thực hành một số kỹ thuật an ninh mạng xoay quanh lỗi deserialization không an toàn, gồm:
- Hiểu cách dữ liệu do người dùng kiểm soát có thể bị lạm dụng khi ứng dụng gọi `unserialize()` hoặc cơ chế tương đương.
- Quan sát tác động của các magic method trong PHP (`__wakeup`, `__destruct`, `__toString`) khi đối tượng bị khôi phục từ dữ liệu đầu vào.
- Mô phỏng rủi ro trong Java deserialization thông qua `readObject()`.
- Nhận biết rủi ro tương tự trong Python khi dùng `pickle.loads()` với dữ liệu không tin cậy.
- Từ đó đề xuất cách phòng thủ và chuẩn hóa quy trình kiểm thử bảo mật ở môi trường nội bộ.

## 2. Phạm vi thực hành
Phạm vi của dự án tập trung vào môi trường cục bộ, có kiểm soát, phục vụ việc học:
- Không phục vụ tấn công vào hệ thống thật.
- Không sử dụng trên dữ liệu hoặc hạ tầng của bên thứ ba khi chưa được cấp phép.
- Không triển khai công khai các endpoint đang chứa lỗ hổng.

## 3. Cấu trúc thư mục
- `index.php`: Demo PHP Object Injection cơ bản qua `unserialize($_GET['data'])`.
- `demo.php`: Demo rõ hơn về tác động của magic method (`__wakeup`, `__destruct`, `__toString`).
- `login.php`: Mô phỏng cơ chế "remember me" không an toàn khi unserialize cookie.
- `auth.php`: Mô phỏng xác thực dựa trên object trong cookie/session.
- `exploit.php`: Tạo payload serialize mẫu dạng mảng để tham khảo.
- `demo_log.txt`, `login_log.txt`: File log được ghi ra trong quá trình demo.
- `unserialize.py`: Ví dụ Python sử dụng `pickle` với payload có thể thực thi lệnh hệ thống.
- `java-deserialization/`:
  - `SerializeDemo.java`: Serialize object vào `object.ser`.
  - `DeserializeDemo.java`: Deserialize object từ `object.ser`.
  - `Evil.java`: Class có `readObject()` chứa hành vi nguy hiểm (mô phỏng RCE cục bộ).
  - `User.java`: Class dữ liệu an toàn hơn để đối chiếu.

## 4. Những gì dự án đang làm
### 4.1 Nhánh PHP
- Cung cấp các tình huống thực tế nhỏ để quan sát hậu quả của việc unserialize dữ liệu không tin cậy.
- Cho thấy attacker có thể điều khiển dữ liệu object và kích hoạt các hành vi không mong muốn qua magic method.
- Minh họa rủi ro khi lưu object trong cookie rồi unserialize trực tiếp ở request sau.

### 4.2 Nhánh Java
- Cho thấy quá trình deserialization có thể kích hoạt mã trong `readObject()` nếu object độc hại được nạp.
- Mô tả rõ chuỗi hành vi: tạo object -> ghi `object.ser` -> đọc lại và kích hoạt hành vi trong lúc deserialize.

### 4.3 Nhánh Python
- Minh họa rằng `pickle.loads()` với dữ liệu không tin cậy có thể dẫn đến thực thi lệnh hệ thống.
- Nhấn mạnh điểm chung giữa nhiều ngôn ngữ: deserialization là bề mặt tấn công nếu thiếu kiểm soát nguồn dữ liệu.

## 5. Những gì có thể làm thêm
Bạn có thể mở rộng dự án theo hướng phòng thủ và kiểm thử:
- Thay `serialize/unserialize` bằng JSON cho dữ liệu đơn giản.
- Bật cơ chế giới hạn class khi deserialization (nếu bắt buộc phải dùng object).
- Ký số hoặc mã hóa token trước khi lưu cookie.
- Thiết kế bộ test xác thực đầu vào và test hồi quy bảo mật.
- Bổ sung logging có cấu trúc và cảnh báo khi phát hiện payload bất thường.
- Tách riêng môi trường lab và môi trường production để tránh triển khai nhầm mã demo.

## 6. Yêu cầu môi trường
- Windows với XAMPP (Apache + PHP) để chạy các file PHP.
- Java JDK (khuyến nghị JDK 8+).
- Python 3.
- Trình duyệt để thao tác cookie và gửi request.

## 7. Hướng dẫn chạy nhanh
### 7.1 Chạy phần PHP (XAMPP)
1. Chép thư mục `task07` vào `htdocs` (đã đúng theo cấu trúc hiện tại).
2. Bật Apache trong XAMPP Control Panel.
3. Truy cập:
   - `http://localhost/task07/login.php`
   - `http://localhost/task07/auth.php`
   - `http://localhost/task07/demo.php`
   - `http://localhost/task07/index.php`
4. Theo dõi thay đổi trong `demo_log.txt` và `login_log.txt` sau mỗi lần thử payload.

### 7.2 Chạy phần Java
Mở terminal tại thư mục `java-deserialization` và chạy:

```powershell
javac *.java
java SerializeDemo
java DeserializeDemo
```

Kỳ vọng:
- Sau `java SerializeDemo`, file `object.ser` được tạo hoặc cập nhật.
- Khi `java DeserializeDemo` đọc object độc hại, hàm `readObject()` trong `Evil` được kích hoạt.

### 7.3 Chạy phần Python
Mở terminal tại thư mục gốc dự án và chạy:

```powershell
python unserialize.py
```

Kỳ vọng:
- Script minh họa việc `pickle.loads()` có thể gọi lệnh hệ thống từ payload.

## 8. Kết quả học tập mong đợi
Sau khi hoàn thành thực hành, bạn có thể:
- Giải thích vì sao insecure deserialization là lỗ hổng nghiêm trọng.
- Nhận diện các điểm nguy hiểm trong code xử lý object từ dữ liệu người dùng.
- Mô tả tác động thực tế của magic method và callback deserialize.
- Đề xuất biện pháp giảm thiểu phù hợp cho PHP, Java và Python.

## 9. Khuyến nghị phòng thủ cốt lõi
- Không deserialize dữ liệu từ người dùng nếu không thật sự cần thiết.
- Nếu bắt buộc, áp dụng kiểm soát chặt chẽ kiểu dữ liệu, danh sách class cho phép và chữ ký dữ liệu.
- Không đặt hành vi nhạy cảm trong magic method hoặc callback deserialize.
- Luôn xác thực và kiểm tra toàn vẹn cookie/token trước khi sử dụng.
- Theo dõi log, bổ sung cảnh báo và kiểm thử bảo mật định kỳ.

## 10. Lưu ý đạo đức và pháp lý
Mọi nội dung trong dự án chỉ dành cho học tập và nghiên cứu trong môi trường được ủy quyền. Người sử dụng tự chịu trách nhiệm tuân thủ pháp luật, chính sách tổ chức và chuẩn mực đạo đức an ninh mạng.
