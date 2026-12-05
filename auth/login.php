


<!DOCTYPE html>
<html lang="vi" data-bs-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>[PLACEHOLDER: pageTitle]—Thư Viện Sách</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet"
	href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap">
<link rel="stylesheet"
	href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
<link rel="stylesheet"
	href="../public/css/style.css">
</head>
<body>
	<div class="min-vh-100 d-flex flex-column">

		<!-- PLACEHOLDER: iftest="[PLACEHOLDER: not empty success]" -->
			<div class="toast" id="flashToast" role="status">
				<i class="bi bi-check-circle-fill"></i> <span>[PLACEHOLDER: success]</span>
				<button type="button" aria-label="Đóng thông báo"
					onclick="this.parentElement.remove()">
					<i class="bi bi-x-lg"></i>
				</button>
			</div>
		
		<!-- PLACEHOLDER: iftest="[PLACEHOLDER: not empty error]" -->
			<div class="toast error-toast" id="flashToast" role="status">
				<i class="bi bi-exclamation-circle-fill"></i> <span>[PLACEHOLDER: error]</span>
				<button type="button" aria-label="Đóng thông báo"
					onclick="this.parentElement.remove()">
					<i class="bi bi-x-lg"></i>
				</button>
			</div>
		

		<main class="flex-grow-1 d-flex flex-column align-items-center justify-content-center py-5 px-3">
			<a class="auth-back" href="../books/index.php">
				<i class="bi bi-arrow-left"></i> Quay về trang chủ
			</a>

			<section class="card shadow-sm p-4 w-100 mx-auto" style="max-width: 425px;">
				<a href="../books/index.php"
					class="auth-brand"> <span class="brand-icon"> <i
						class="bi bi-book-half"></i>
				</span> Thư Viện Sách
				</a>

				<h1>Chào mừng trở lại</h1>
				<p>Đăng nhập để tiếp tục khám phá thế giới sách.</p>

				<form class="d-flex flex-column gap-3" action="../auth/login.php"
					method="post">
					<label class="d-flex flex-column gap-2 form-label"> Tên đăng nhập <input class="form-control" type="text" name="username"
						required autofocus placeholder="Nhập tên đăng nhập"
						autocomplete="username" />
					</label> <label class="d-flex flex-column gap-2 form-label"> Mật khẩu <input class="form-control" type="password" name="password"
						required placeholder="Nhập mật khẩu"
						autocomplete="current-password" />
					</label>

					<button class="btn btn-primary w-100 py-2" type="submit">
						Đăng nhập <i class="bi bi-arrow-right"></i>
					</button>
				</form>

				<div class="auth-switch">
					Chưa có tài khoản? <a
						href="../auth/register.php">Đăng ký
						ngay</a>
				</div>

				<div class="mockup-note">
					<i class="bi bi-shield-check"></i> Tài khoản mặc định: admin /
					admin123
				</div>
			</section>
		</main>

		<footer class="bg-white border-top d-flex align-items-center justify-content-between gap-4 mt-auto py-4 px-4 small text-secondary">
			<div>
				<span><i class="bi bi-book-half"></i> Thư Viện Sách</span>
				<p>Kết nối tri thức. Nuôi dưỡng tương lai.</p>
			</div>
			<p>
				Created by <strong>Ngô Đức Hải</strong><span
					class="footer-separator"> · </span>24211TT2856
			</p>
			<span class="footer-year">© 2026 Thư Viện Sách</span>
		</footer>
	</div>
	<script src="../public/js/scripts.js"></script>
</body>
</html>
