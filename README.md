# Quản lý bộ nhận diện thương hiệu – Diamond Bay Golf & Villas

Trang web quản lý tập trung bộ nhận diện thương hiệu DMB. Gồm 5 trang trong một file `index.html`:

| Trang | Dùng để |
|---|---|
| **Checklist** | 149 hạng mục nhận diện chia 17 nhóm, kèm hình, link, kích thước, cách làm |
| **Việc cần làm** | Danh sách việc, lọc theo ngày / tuần / tháng / năm, bảng Kanban, việc con, hình ảnh |
| **Link & hình ảnh** | Kho link (Drive, Figma, Canva…) kèm ảnh minh họa |
| **Kích thước in ấn** | Kích thước, chất liệu, giá, vị trí đặt của từng ấn phẩm, chia theo nhóm |
| **Thư mục lưu trữ** | Cây thư mục và file thiết kế trên máy tính, SSD, HDD, Cloud |

Mọi trang đều có Xuất Excel, Nhập Excel (kèm file mẫu), Xuất ảnh PNG. Tất cả chạy ngay trong trình duyệt, không cần cài gì thêm, không cần internet để đọc/ghi Excel.

## Chạy online trong 3 bước

1. **Đưa thư mục này lên GitHub**: tạo repository mới, kéo thả toàn bộ file vào.
2. **Bật GitHub Pages**: *Settings → Pages → Deploy from a branch → `main` / `(root)` → Save*.
3. Mở link dạng `https://<tên-tài-khoản>.github.io/<tên-repo>/`.

Muốn **dữ liệu dùng chung cho cả nhóm** (mọi máy cùng thấy, có mật khẩu chỉnh sửa), hãy đưa thư mục lên **hosting có PHP** (cPanel, DirectAdmin…). Trang tự nhận ra `api.php` và chuyển sang lưu trên máy chủ.

Hướng dẫn chi tiết từng bước (GitHub Pages, hosting PHP, Netlify): **[HUONG-DAN-SETUP.md](HUONG-DAN-SETUP.md)**.

## Hai chế độ lưu dữ liệu

| | Lưu trong trình duyệt | Lưu trên máy chủ (PHP) |
|---|---|---|
| Chạy ở đâu | GitHub Pages, Netlify, Vercel, mọi hosting, hoặc mở file trên máy | Hosting có PHP 7.2+ |
| Dữ liệu nằm ở | Trình duyệt của từng máy (mỗi máy một bản) | Thư mục `data/` và `uploads/` trên hosting |
| Dùng chung nhiều người | Không (chuyển bằng file sao lưu .json) | Có |
| Mật khẩu | Không | Mật khẩu chỉnh sửa + mật khẩu xem (không bắt buộc) |
| Bản lưu cũ | Tự sao lưu bằng nút "Sao lưu toàn bộ (.json)" | Máy chủ tự giữ 30 bản gần nhất trong `data/backups/` |

## Cấu trúc thư mục

```
index.html            Trang chính (toàn bộ giao diện và chức năng)
config.js             Cấu hình nơi lưu dữ liệu (auto / local / server)
api.php               API lưu dữ liệu cho hosting PHP (GitHub Pages bỏ qua file này)
data/                 Dữ liệu trên hosting PHP (được chặn truy cập trực tiếp)
uploads/              Hình ảnh trên hosting PHP
favicon.ico, *.png    Biểu tượng và logo
.htaccess             Cấu hình bảo vệ cho hosting Apache / LiteSpeed
.nojekyll             Để GitHub Pages phục vụ nguyên trạng các file
HUONG-DAN-SETUP.md    Hướng dẫn cài đặt chi tiết
```

## Chuyển dữ liệu từ bản trên claude.ai hoặc bản offline

Ở bản cũ, cuối trang bấm **Sao lưu toàn bộ (.json)**. Ở bản web mới, cuối trang bấm **Khôi phục từ file sao lưu** và chọn file đó. Hình ảnh đi kèm trong file sao lưu cũng được chuyển theo.
