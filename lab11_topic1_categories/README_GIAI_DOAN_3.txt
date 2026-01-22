LAB 11 - Topic 1 - Giai đoạn 3: CRUD + Search

URL:
- List + Search: http://localhost/lab11_topic1_categories/public/index.php?page=categories/index
- Create:        http://localhost/lab11_topic1_categories/public/index.php?page=categories/create
- Edit:          http://localhost/lab11_topic1_categories/public/index.php?page=categories/edit&id=1

Ghi chú:
- Đã dùng PDO prepared statements trong search + CRUD.
- Validate hiện tại chỉ tối thiểu (không rỗng).
- Giai đoạn 4 sẽ thêm:
  + regex slug ^[a-z0-9-]{3,100}$
  + name 3-100
  + slug unique (create + edit exclude current)
  + hiển thị lỗi chuẩn dưới input + giữ dữ liệu