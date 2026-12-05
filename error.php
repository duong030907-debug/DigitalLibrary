


<!DOCTYPE html>
<html lang="vi" data-bs-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>[PLACEHOLDER: pageTitle]—Thư Viện Sách</title>
<link rel="stylesheet"
	href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap">
<link rel="stylesheet"
	href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
<link rel="stylesheet"
	href="public/css/style.css">
</head>
<body>
	<div class="app">
		<header class="header">
			<div class="nav-container">
				<a class="brand" href="books/index.php">Thư
					Viện Sách</a>
				<nav class="main-nav">
					<a class="nav-link" href="books/index.php">Sách</a><a
						class="nav-link"
						href="documents/index.php">Tài liệu
						số</a>
				</nav>
			</div>
		</header>

		<main class="main-container">
			<div class="breadcrumb">
				<i class="bi bi-house-door"></i> <span>/</span> <span>Lỗi
					[PLACEHOLDER: errorStatus]</span>
			</div>

			<div class="empty-state panel"
				style="max-width: 620px; margin: 20px auto;">
				<i class="bi bi-exclamation-triangle" style="color: #dc7777;"></i>
				<h3>Lỗi [PLACEHOLDER: errorStatus]</h3>
				<!-- PLACEHOLDER: iftest="[PLACEHOLDER: not empty errorPath]" -->
					<p class="muted">
						<i class="bi bi-link-45deg"></i>
						[PLACEHOLDER: errorPath]
					</p>
				
				<p style="max-width: 480px; line-height: 1.7;">
					[PLACEHOLDER: errorMessage]
				</p>
				<div style="display: flex; gap: 12px; margin-top: 8px;">
					<a href="books/index.php"
						class="button primary"> <i class="bi bi-house-door"></i> Về
						trang chủ
					</a>
					<button type="button" onclick="history.back()"
						class="button secondary">
						<i class="bi bi-arrow-left"></i> Quay lại
					</button>
				</div>
			</div>
		</main>

		<footer class="footer">
			<span>Thư Viện Sách · © 2026</span>
		</footer>
	</div>
	<script src="public/js/scripts.js"></script>
</body>
</html>
