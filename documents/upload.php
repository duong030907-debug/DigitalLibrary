


<!DOCTYPE html>
<html lang="vi" data-bs-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>[PLACEHOLDER: pageTitle]— Thư Viện Sách</title>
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
		<header class="bg-white border-bottom position-relative py-3">
			<div class="container-fluid d-flex align-items-center gap-4 px-4">
				<a class="d-flex align-items-center gap-2 text-decoration-none text-nowrap fw-bold text-primary-emphasis" href="../books/index.php"><span
					class="brand-icon"><i class="bi bi-book-half"></i></span><span>Thư
						Viện<span class="fw-normal"> Sách</span>
				</span></a>
				<button class="btn btn-outline-secondary d-lg-none" type="button"
					aria-label="Mở điều hướng" onclick="toggleMobileNav()">
					<i class="bi bi-list"></i>
				</button>
				<nav class="main-nav" id="mainNav">
					<a href="../books/index.php" class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-2 small fw-medium text-secondary"><i
						class="bi bi-journals"></i>Sách</a><a
						href="../documents/index.php"
						class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-2 small fw-medium text-secondary"><i class="bi bi-file-earmark-text"></i>Tài
						liệu số</a>
					<!-- PLACEHOLDER: iftest="[PLACEHOLDER: sessionScope.currentUser != null]" -->
						<a href="../borrow/active.php"
							class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-2 small fw-medium text-secondary"><i class="bi bi-bookmark-check"></i>Đang
							mượn</a>
						<a href="../borrow/history.php"
							class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-2 small fw-medium text-secondary"><i class="bi bi-clock-history"></i>Lịch sử</a>
						<!-- PLACEHOLDER: iftest="[PLACEHOLDER: sessionScope.currentUser.canManage()]" -->
							<a href="../admin/dashboard.php"
								class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-2 small fw-medium text-secondary"><i class="bi bi-grid"></i>Trung tâm quản
								trị</a>
						
					
				</nav>
				<div class="ms-auto d-flex align-items-center gap-2 dropdown">
					<!-- PLACEHOLDER: choose -->
						<!-- PLACEHOLDER: whentest="[PLACEHOLDER: sessionScope.currentUser != null]" -->
							<button type="button" class="btn btn-link d-flex align-items-center gap-2 p-0 text-decoration-none text-dark"
								onclick="toggleDropdown('accountDropdown', event)">
								<span class="avatar">[PLACEHOLDER: sessionScope.currentUser.fullName]</span><span
									class="d-flex flex-column text-start"><strong>[PLACEHOLDER: sessionScope.currentUser.fullName]</strong><small>[PLACEHOLDER: sessionScope.currentUser.role]</small></span><i
									class="bi bi-chevron-down"></i>
							</button>
							<div class="dropdown-menu right" id="accountDropdown">
								<a href="../auth/profile.php"><i
									class="bi bi-person"></i>Tài khoản</a><a
									href="[PLACEHOLDER: pageContext.request.contextPath]/logout"><i
									class="bi bi-box-arrow-right"></i>Đăng xuất</a>
							</div>
						
						<!-- PLACEHOLDER: otherwise -->
							<a href="../auth/login.php"
								class="btn btn-light text-primary">Đăng nhập</a>
							<a href="../auth/register.php"
								class="btn btn-primary">Đăng ký</a>
						
					
				</div>
			</div>
		</header>

		<main class="container flex-grow-1 pb-5">
			<div class="d-flex align-items-center gap-2 text-secondary small my-4">
				<i class="bi bi-house-door"></i> <span>/</span> <a
					href="../documents/index.php">Tài liệu số</a>
				<span>/</span> <span>Upload tài liệu</span>
			</div>

			<div class="d-flex justify-content-between align-items-center gap-3 mb-4">
				<div>
					<div class="eyebrow">THƯ VIỆN TRỰC TUYẾN</div>
					<h1>Upload tài liệu số</h1>
					<p>Chia sẻ tài nguyên học tập và nghiên cứu với cộng đồng.</p>
				</div>
				<a href="../documents/index.php"
					class="btn btn-outline-secondary"> <i class="bi bi-arrow-left"></i> Quay
					lại danh sách
				</a>
			</div>

			<section class="card p-4" style="max-width: 620px; margin: 0 auto;">
				<div class="modal-heading">
					<span class="eyebrow">THÔNG TIN TÀI LIỆU</span>
					<h2>Tải tệp tài liệu mới lên hệ thống</h2>
					<p>Hỗ trợ các định dạng văn bản phổ biến (PDF, DOC, DOCX) dung
						lượng tối đa 50MB.</p>
				</div>

				<form action="[PLACEHOLDER: pageContext.request.contextPath]/documents/upload"
					method="post" enctype="multipart/form-data" class="d-flex flex-column gap-3">
					<label class="upload-field d-flex flex-column gap-2 small"> <i
						class="bi bi-cloud-arrow-up"></i> <span>Chọn file tài liệu
							<span>*</span>
					</span> <input class="form-control" type="file" name="file" required accept=".pdf,.doc,.docx" />
						<small>Chấp nhận: PDF, DOC, DOCX &middot; Tối đa 50MB</small>
					</label> <label class="d-flex flex-column gap-2 small"> Tiêu đề tài liệu <span>*</span> <input class="form-control" type="text"
						name="title" required placeholder="Nhập tiêu đề tài liệu" />
					</label>

					<div class="row row-cols-1 row-cols-md-2 g-3">
						<label class="d-flex flex-column gap-2 small"> Tác giả <input class="form-control" type="text" name="author"
							placeholder="Tên tác giả / người biên soạn" />
						</label> <label class="d-flex flex-column gap-2 small"> Danh mục / Loại tài liệu <select class="form-select"
							name="documentType">
								<option value="TEXTBOOK">Giáo trình</option>
								<option value="THESIS">Luận văn / Báo cáo</option>
								<option value="OTHER">Khác</option>
						</select>
						</label>
					</div>

					<label class="d-flex flex-column gap-2 small"> Mô tả <textarea class="form-control" name="description" rows="3"
							placeholder="Mô tả ngắn về nội dung tài liệu..."></textarea>
					</label>

					<div class="d-flex justify-content-end gap-2 mt-3">
						<a href="../documents/index.php"
							class="btn btn-outline-secondary">Hủy</a>
						<button type="submit" class="btn btn-primary">
							<i class="bi bi-cloud-arrow-up"></i> Lưu tài liệu
						</button>
					</div>
				</form>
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
