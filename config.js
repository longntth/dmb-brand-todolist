// Cấu hình bản web "Quản lý bộ nhận diện thương hiệu DMB".
// Sửa file này bằng Notepad / TextEdit / trình sửa file của GitHub hoặc hosting.
window.DMB_CONFIG = {
  // Nơi lưu dữ liệu:
  //   'auto'   : tự nhận. Hosting có PHP chạy được api.php thì lưu trên máy chủ (dùng chung mọi máy),
  //              còn lại (GitHub Pages, Netlify, Vercel…) thì lưu trong trình duyệt của từng máy.
  //   'local'  : luôn lưu trong trình duyệt của từng máy.
  //   'server' : luôn lưu trên máy chủ qua api.php (báo lỗi nếu api.php không chạy).
  storage: 'auto',

  // Đường dẫn tới api.php (chỉ dùng khi lưu trên máy chủ). Thường để nguyên.
  api: 'api.php'
};
