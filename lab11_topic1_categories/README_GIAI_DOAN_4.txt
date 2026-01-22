LAB 11 - Topic 1 (Categories) - Giai đoạn 4: Validate + Unique + Safe Error

ĐÃ HOÀN THIỆN:
- Validate server-side:
  + name: 3–100 ký tự
  + slug: ^[a-z0-9-]{3,100}$
  + slug unique:
    * Create: slug chưa tồn tại
    * Edit: slug unique (exclude id hiện tại)
  + status: 0/1
- PDO prepared statements toàn bộ CRUD + search
- Không lộ lỗi SQL ra UI:
  + hiển thị thông báo chung
  + ghi log: /storage/logs/app.log
- Giữ dữ liệu form khi lỗi + hiển thị lỗi dưới input
- Escape output XSS bằng e()

URL kiểm tra:
- List/Search: http://localhost/lab11_topic1_categories/public/index.php?page=categories/index
- Create:      http://localhost/lab11_topic1_categories/public/index.php?page=categories/create
- Edit:        http://localhost/lab11_topic1_categories/public/index.php?page=categories/edit&id=1

Ảnh chụp gợi ý nộp:
1) List + search
2) Create: nhập sai (name <3 hoặc slug sai regex) -> hiện lỗi + giữ dữ liệu
3) Create: nhập slug trùng -> báo 'Slug đã tồn tại'
4) Edit: đổi slug trùng -> báo lỗi unique
5) Delete: confirm + xóa thành công