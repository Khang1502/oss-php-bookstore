# PHP Bookstore - Câu 1

- Website cửa hàng sách PHP (danh sách ba sách mẫu, chưa có giỏ hàng/thanh toán).
- Chạy bằng Docker: `docker compose up -d --build` và mở http://localhost:8082.
- Render: tạo Web Service cho repo này, Language= Docker, branch main; tắt Auto-Deploy (Off). Đặt secret GitHub Actions `RENDER_DEPLOY_HOOK_URL` là hook tại Render > Settings > Deploy Hook.
- Push main kích hoạt GitHub Actions kiểm tra cú pháp và gọi hook để Render deploy.
