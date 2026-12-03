# Hướng dẫn cài đặt bản web – Quản lý bộ nhận diện DMB

Tài liệu này hướng dẫn đưa trang lên mạng để mở từ bất kỳ máy nào. Có 3 cách, chọn 1:

| Cách | Phù hợp khi | Dữ liệu |
|---|---|---|
| **A. GitHub Pages** (miễn phí) | Dùng một mình, hoặc mỗi người tự quản lý | Lưu trong trình duyệt của từng máy |
| **B. Hosting có PHP** (cPanel, DirectAdmin…) | Cả nhóm dùng chung một bộ dữ liệu | Lưu trên hosting, có mật khẩu |
| **C. Netlify / Vercel** (miễn phí, kéo thả) | Muốn có link nhanh, không dùng GitHub | Lưu trong trình duyệt của từng máy |

Không cần sửa file nào để chạy. File `config.js` để mặc định `storage: 'auto'`: trang tự nhận ra hosting có PHP hay không.

---

## Trước khi bắt đầu: chuyển dữ liệu đang có

Nếu bạn đã nhập dữ liệu ở bản trên claude.ai hoặc bản offline:

1. Mở bản cũ, kéo xuống cuối trang, bấm **Sao lưu toàn bộ (.json)**. Bạn nhận được file `DMB_saoluu_YYYY-MM-DD.json` (đã kèm toàn bộ hình ảnh).
2. Sau khi bản web chạy xong, mở bản web, kéo xuống cuối trang, bấm **Khôi phục từ file sao lưu**, chọn file vừa tải.
   - Chế độ lưu trong trình duyệt: dữ liệu được ghi ngay.
   - Chế độ máy chủ: trang tự tải hình lên hosting rồi ghi dữ liệu khi bạn bấm **Lưu**.

---

## Cách A. GitHub Pages

### A1. Tạo repository

1. Đăng nhập [github.com](https://github.com) (chưa có tài khoản thì bấm **Sign up**, miễn phí).
2. Góc trên bên phải bấm **+** → **New repository**.
3. Điền:
   - **Repository name**: ví dụ `dmb-brand` (chỉ dùng chữ không dấu, số, gạch ngang).
   - **Public** hoặc **Private**:
     - GitHub Pages miễn phí chỉ chạy với repository **Public**: ai có link đều mở được trang (nhưng không thấy dữ liệu bạn nhập, vì dữ liệu nằm trong trình duyệt của bạn).
     - Repository **Private** cần gói GitHub Pro trở lên mới bật được Pages.
   - Không cần tick *Add a README file*.
4. Bấm **Create repository**.

### A2. Đưa file lên (không cần dùng lệnh)

1. Trong trang repository vừa tạo, bấm dòng chữ **uploading an existing file** (hoặc **Add file → Upload files**).
2. Mở thư mục `DMB_Web_GitHub` trên máy, chọn **tất cả** file và thư mục bên trong (Cmd + A trên Mac, Ctrl + A trên Windows), kéo thả vào khung upload của GitHub.
   - Lưu ý: kéo các file **bên trong** thư mục, không kéo chính thư mục `DMB_Web_GitHub`, để `index.html` nằm ngay ở gốc repository.
   - Mac ẩn các file bắt đầu bằng dấu chấm (`.nojekyll`, `.gitignore`, `.htaccess`). Nhấn **Cmd + Shift + .** trong Finder để hiện chúng ra trước khi chọn. Thiếu các file này trang vẫn chạy được.
3. Kéo xuống dưới, bấm **Commit changes**.

### A3. Bật GitHub Pages

1. Trong repository, bấm tab **Settings** → menu bên trái chọn **Pages**.
2. Mục **Build and deployment**:
   - **Source**: `Deploy from a branch`
   - **Branch**: `main` và thư mục `/ (root)` → bấm **Save**.
3. Đợi 1–2 phút, tải lại trang Settings → Pages. Dòng **Your site is live at** hiện link dạng:
   `https://<tên-tài-khoản>.github.io/dmb-brand/`
4. Mở link đó. Cuối trang có dòng **Đang lưu trong trình duyệt** là đã chạy đúng.

### A4. Cập nhật phiên bản mới sau này

Vào repository → **Add file → Upload files** → kéo các file mới vào (trùng tên sẽ được ghi đè) → **Commit changes**. Dữ liệu bạn đã nhập không bị mất vì nằm trong trình duyệt, không nằm trong file.

### A5. (Không bắt buộc) Dùng lệnh git

```bash
cd DMB_Web_GitHub
git init
git add .
git commit -m "Bản web quản lý bộ nhận diện DMB"
git branch -M main
git remote add origin https://github.com/<tên-tài-khoản>/dmb-brand.git
git push -u origin main
```

### A6. (Không bắt buộc) Tên miền riêng

Settings → Pages → **Custom domain**, nhập ví dụ `brand.diamondbay.vn`, rồi tạo bản ghi DNS `CNAME brand → <tên-tài-khoản>.github.io` ở nơi quản lý tên miền. Tick **Enforce HTTPS** sau khi GitHub cấp chứng chỉ.

---

## Cách B. Hosting có PHP (dữ liệu dùng chung cho cả nhóm)

Yêu cầu: hosting chạy **PHP 7.2 trở lên** (hầu hết hosting cPanel / DirectAdmin ở Việt Nam đều có). Không cần cơ sở dữ liệu MySQL.

### B1. Tải file lên hosting

1. Đăng nhập **cPanel** (hoặc DirectAdmin) → mở **File Manager**.
2. Vào thư mục web:
   - Chạy ở tên miền chính: `public_html/`
   - Chạy ở thư mục con: tạo `public_html/brand/` → link sẽ là `https://ten-mien.vn/brand/`
   - Chạy ở tên miền phụ (subdomain): tạo subdomain trong cPanel (vd. `brand.ten-mien.vn`), rồi vào thư mục gốc của subdomain đó.
3. Bấm **Upload**, chọn file nén `DMB_Web_GitHub.zip`. Upload xong, chuột phải vào file zip → **Extract**.
   - Kiểm tra `index.html`, `api.php`, `config.js` nằm ngay trong thư mục web (không bị lồng thêm một thư mục `DMB_Web_GitHub/` bên trong). Nếu bị lồng, chọn hết file bên trong và **Move** ra ngoài.
4. Kiểm tra quyền thư mục `data` và `uploads`: chuột phải → **Change Permissions** → **755** (nếu báo lỗi ghi thì thử **775**).

### B2. Đặt mật khẩu lần đầu

1. Mở link trang (vd. `https://ten-mien.vn/brand/`). Vì hosting chạy được `api.php`, trang hiện hộp **Tạo mật khẩu cho trang**.
2. Nhập:
   - **Mật khẩu chỉnh sửa** (bắt buộc, ít nhất 6 ký tự): người có mật khẩu này được thêm, sửa, xóa, lưu.
   - **Mật khẩu xem** (không bắt buộc): để trống thì ai có link cũng xem được. Điền thì người xem phải nhập mật khẩu này (hoặc mật khẩu chỉnh sửa).
3. Bấm **Tiếp tục**. Cuối trang hiện **Đang lưu trên máy chủ** là đã xong.
4. Bấm **Lưu** một lần để ghi dữ liệu mẫu (149 hạng mục) lên máy chủ, hoặc khôi phục từ file sao lưu như phần đầu tài liệu.

> Hãy làm bước B2 **ngay sau khi upload**, vì người đầu tiên mở trang sẽ là người đặt mật khẩu.

### B3. Dùng hằng ngày

- Mọi máy mở link đều thấy cùng một dữ liệu. Ai có mật khẩu chỉnh sửa thì bấm **Đăng nhập để sửa** ở cuối trang.
- Khi hai người cùng sửa: người lưu sau sẽ được hỏi trước khi ghi đè bản của người kia.
- Quay lại tab trang, dữ liệu mới nhất từ máy khác được tự cập nhật (nếu bạn không có thay đổi chưa lưu).
- **Đăng xuất trên máy này** (cuối trang) khi dùng máy lạ.

### B4. Sao lưu và khôi phục trên hosting

- Mỗi lần lưu, máy chủ tự giữ bản trước đó trong `data/backups/` (30 bản gần nhất).
- Khôi phục một bản cũ: trong File Manager, mở `data/backups/`, chép file mong muốn đè lên `data/state.php`.
- Nên tải thư mục `data/` và `uploads/` về máy định kỳ, hoặc bấm **Sao lưu toàn bộ (.json)** ở cuối trang.

### B5. Quên mật khẩu / đổi mật khẩu

Trong File Manager xóa file `data/secret.php`, rồi mở lại trang để đặt mật khẩu mới. Dữ liệu không bị mất.

### B6. Lỗi thường gặp

| Hiện tượng | Cách xử lý |
|---|---|
| Không hiện hộp tạo mật khẩu, cuối trang ghi "Đang lưu trong trình duyệt" | Hosting chưa chạy PHP cho `api.php`. Mở thử `https://.../api.php?a=ping`: phải thấy chữ `"app":"DMB-brand"`. Nếu thấy mã nguồn PHP hoặc tải file về, hosting chưa bật PHP. |
| Báo "chưa có quyền ghi" | Đặt quyền 755 (hoặc 775) cho thư mục `data` và `uploads`. |
| Tải hình lên báo lỗi dung lượng | Hosting giới hạn `upload_max_filesize`. Tăng trong cPanel → **Select PHP Version → Options** (hoặc **MultiPHP INI Editor**) lên 12M, `post_max_size` lên 48M. |
| Muốn bắt buộc lưu trên máy chủ | Sửa `config.js`: `storage: 'server'`. Khi đó nếu api.php lỗi, trang sẽ báo rõ thay vì tự chuyển sang lưu trong trình duyệt. |

> Hosting dùng **Nginx** (không có `.htaccess`) vẫn an toàn: các file dữ liệu trong `data/` có đuôi `.php` và dòng chặn đầu file, nên không ai tải trực tiếp được.

---

## Cách C. Netlify (hoặc Vercel)

1. Vào [app.netlify.com/drop](https://app.netlify.com/drop), đăng nhập.
2. Kéo thả cả thư mục `DMB_Web_GitHub` vào trang.
3. Netlify cấp link dạng `https://ten-ngau-nhien.netlify.app`. Đổi tên trong **Site configuration → Change site name**.

Dữ liệu lưu trong trình duyệt của từng máy, như GitHub Pages.

---

## Lưu ý quan trọng

- **Chế độ lưu trong trình duyệt**: dữ liệu nằm trong trình duyệt của máy đang dùng. Xóa dữ liệu duyệt web, dùng tab ẩn danh, hoặc đổi trình duyệt sẽ không thấy dữ liệu cũ. Hãy bấm **Sao lưu toàn bộ (.json)** thường xuyên.
- **Repository Public**: mã nguồn trang và danh sách 149 hạng mục mẫu ai cũng xem được; dữ liệu bạn nhập trên trang thì không nằm trên GitHub.
- **Không đưa thư mục `data/` và `uploads/` của hosting lên GitHub** (file `.gitignore` đã chặn sẵn khi dùng git).
- Trang dùng font Be Vietnam Pro từ Google Fonts; không có mạng thì trang vẫn chạy với font hệ thống.

## Cấu hình `config.js`

```js
window.DMB_CONFIG = {
  storage: 'auto',   // 'auto' | 'local' | 'server'
  api: 'api.php'     // đường dẫn tới api.php
};
```

Cấu hình trong `api.php` (mở bằng trình sửa file của hosting, các dòng đầu file):

| Hằng số | Mặc định | Ý nghĩa |
|---|---|---|
| `MAX_UPLOAD_MB` | 10 | Dung lượng tối đa mỗi hình |
| `MAX_STATE_MB` | 40 | Dung lượng tối đa của dữ liệu (không tính hình) |
| `KEEP_BACKUPS` | 30 | Số bản lưu cũ giữ lại |
