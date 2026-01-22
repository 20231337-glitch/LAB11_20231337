LAB 11 - Topic 1 (Categories) - Giai đoạn 2: DB + Seed + Test DB

A) Import DB
1) Mở phpMyAdmin -> tab Import
2) Chọn file: C:\xampp\htdocs\lab11_topic1_categories\database.sql
3) Go -> kiểm tra đã có DB: lab11_topic1 và bảng categories có dữ liệu

B) Test kết nối
- Mở: http://localhost/lab11_topic1_categories/public/test_db.php
- Thử search: ao, vay, giay ...

Nếu lỗi:
- Kiểm tra app/config/db.php (DB_USER/DB_PASS)
- Kiểm tra MySQL đang chạy trong XAMPP