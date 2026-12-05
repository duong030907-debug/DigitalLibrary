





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
	href="../../public/css/style.css?v=20261129-admin-layout">
</head>
<body>
	<div class="min-vh-100 d-flex flex-column">
		<header class="bg-white border-bottom position-relative py-3">
			<div class="container-fluid d-flex align-items-center gap-4 px-4">
				<a class="d-flex align-items-center gap-2 text-decoration-none text-nowrap fw-bold text-primary-emphasis" href="../../books/index.php"><span
					class="brand-icon"><i class="bi bi-book-half"></i></span><span>Thư
						Viện<span class="fw-normal"> Sách</span>
				</span></a>
				<button class="btn btn-outline-secondary d-lg-none" type="button"
					aria-label="Mở điều hướng" onclick="toggleMobileNav()">
					<i class="bi bi-list"></i>
				</button>
				<nav class="main-nav" id="mainNav">
					<a href="../../books/index.php" class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-2 small fw-medium text-secondary"><i
						class="bi bi-journals"></i>Sách</a><a
						href="../../documents/index.php"
						class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-2 small fw-medium text-secondary"><i class="bi bi-file-earmark-text"></i>Tài
						liệu số</a>
					<!-- PLACEHOLDER: iftest="[PLACEHOLDER: sessionScope.currentUser != null]" -->
						<a href="../../borrow/active.php"
							class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-2 small fw-medium text-secondary"><i class="bi bi-bookmark-check"></i>Đang
							mượn</a>
						<a href="../../borrow/history.php"
							class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-2 small fw-medium text-secondary"><i class="bi bi-clock-history"></i>Lịch sử</a>
						<!-- PLACEHOLDER: iftest="[PLACEHOLDER: sessionScope.currentUser.canManage()]" -->
							<a href="../../admin/dashboard.php"
								class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-2 small fw-medium text-secondary"><i class="bi bi-grid"></i>Trung tâm quản
								trị</a>
						
					
				</nav>
				<div class="ms-auto d-flex align-items-center gap-2 dropdown">
					<!-- PLACEHOLDER: choose -->
						<!-- PLACEHOLDER: whentest="[PLACEHOLDER: sessionScope.currentUser != null]" -->
							<button type="button" class="btn btn-link d-flex align-items-center gap-2 p-0 text-decoration-none text-dark"
								onclick="toggleDropdown('accountDropdown', event)">
								<span class="avatar" aria-hidden="true"><i class="bi bi-person-fill"></i></span><span
									class="d-flex flex-column text-start"><strong>[PLACEHOLDER: sessionScope.currentUser.fullName]</strong><small>[PLACEHOLDER: sessionScope.currentUser.role]</small></span><i
									class="bi bi-chevron-down"></i>
							</button>
							<div class="dropdown-menu right" id="accountDropdown">
								<a href="../../auth/profile.php"><i
									class="bi bi-person"></i>Tài khoản</a><a
									href="[PLACEHOLDER: pageContext.request.contextPath]/logout"><i
									class="bi bi-box-arrow-right"></i>Đăng xuất</a>
							</div>
						
						<!-- PLACEHOLDER: otherwise -->
							<a href="../../auth/login.php"
								class="btn btn-light text-primary">Đăng nhập</a>
							<a href="../../auth/register.php"
								class="btn btn-primary">Đăng ký</a>
						
					
				</div>
			</div>
		</header>

		<main class="admin-shell">
			<aside class="admin-sidebar">
				<div class="admin-sidebar-label">WORKSPACE</div>
				<a
					class="admin-side-link [PLACEHOLDER: activeAdminPage eq 'overview' ? 'active' : '']"
					href="../../admin/dashboard.php"><i
					class="bi bi-grid-1x2"></i><span>Tổng quan</span></a>
				<div class="admin-sidebar-label">QUẢN LÝ THƯ VIỆN</div>
				<a
					class="admin-side-link [PLACEHOLDER: activeAdminPage eq 'books' ? 'active' : '']"
					href="../../admin/books/index.php"><i
					class="bi bi-book"></i><span>Kho sách</span></a> <a
					class="admin-side-link [PLACEHOLDER: activeAdminPage eq 'borrowing' ? 'active' : '']"
					href="../../admin/borrows/index.php"><i
					class="bi bi-arrow-left-right"></i><span>Mượn và trả</span>
				<!-- PLACEHOLDER: iftest="[PLACEHOLDER: overdueCount gt 0]" -->
						<span class="admin-side-count">[PLACEHOLDER: overdueCount]</span>
					</a> <a
					class="admin-side-link [PLACEHOLDER: activeAdminPage eq 'users' ? 'active' : '']"
					href="../../admin/users/index.php"><i
					class="bi bi-people"></i><span>Người dùng</span></a> <a
					class="admin-side-link [PLACEHOLDER: activeAdminPage eq 'documents' ? 'active' : '']"
					href="../../admin/documents/index.php"><i
					class="bi bi-file-earmark-text"></i><span>Tài liệu số</span></a>
				<div class="admin-sidebar-label">PHÂN TÍCH</div>
				<a
					class="admin-side-link [PLACEHOLDER: activeAdminPage eq 'reports' ? 'active' : '']"
					href="../../admin/reports.php"><i
					class="bi bi-graph-up-arrow"></i><span>Báo cáo</span></a>
				<div class="admin-sidebar-bottom">
					<a href="../../books/index.php"><i
						class="bi bi-arrow-left"></i> Về trang thư viện</a>
				</div>
			</aside>
			<div class="admin-content">
				<div class="admin-content-top">
					<div>
						<span class="eyebrow">LIBRARY CONTROL CENTER</span>
						<h1>[PLACEHOLDER: empty editBook ? 'Thêm sách mới' : 'Chỉnh sửa sách']</h1>
						<p>[PLACEHOLDER: empty editBook ? 'Nhập thông tin để thêm đầu sách vào thư viện.' : 'Cập nhật thông tin đầu sách trong thư viện.']</p>
					</div>
					<span class="pill blue"><i class="bi bi-shield-check"></i> [PLACEHOLDER: account.role]</span>
				</div>
				<section class="admin-section">
					<div class="admin-section-head">
						<div><div class="eyebrow">THÔNG TIN SÁCH</div><h2>Thông tin đầu sách</h2></div>
						<a class="btn btn-outline-secondary" href="../../admin/books/index.php"><i class="bi bi-arrow-left"></i> Về danh mục</a>
					</div>
					<div class="card p-3" style="max-width:900px">
						<form action="[PLACEHOLDER: pageContext.request.contextPath][PLACEHOLDER: empty editBook ? '/admin/books/create' : '/admin/books/'.concat(editBook.id).concat('/update')]" method="post" class="d-flex flex-column gap-3">
							<div class="admin-form-grid">
								<label class="wide d-flex flex-column gap-2 small">Tên sách *<input class="form-control" name="title" required value="[PLACEHOLDER: fn:escapeXml(editBook.title)]" placeholder="Tên sách" /></label>
								<label class="d-flex flex-column gap-2 small">Tác giả *<input class="form-control" name="author" required value="[PLACEHOLDER: fn:escapeXml(editBook.author)]" placeholder="Tác giả" /></label>
								<label class="d-flex flex-column gap-2 small">Thể loại<input class="form-control" name="category" value="[PLACEHOLDER: fn:escapeXml(editBook.category)]" placeholder="Thể loại" /></label>
								<label class="d-flex flex-column gap-2 small">Nhà xuất bản<input class="form-control" name="publisher" value="[PLACEHOLDER: fn:escapeXml(editBook.publisher)]" /></label>
								<label class="d-flex flex-column gap-2 small">Năm xuất bản<input class="form-control" type="number" name="publishYear" value="[PLACEHOLDER: editBook.publishYear]" /></label>
								<label class="d-flex flex-column gap-2 small">Số lượng bản *<input class="form-control" type="number" name="totalCopies" min="1" required value="[PLACEHOLDER: empty editBook.totalCopies ? 1 : editBook.totalCopies]" /></label>
								<label class="wide d-flex flex-column gap-2 small">Đường dẫn ảnh bìa<input class="form-control" type="url" name="imagePath" value="[PLACEHOLDER: fn:escapeXml(editBook.imagePath)]" placeholder="https://example.com/book-cover.jpg" /><small class="field-help">Để trống để dùng bìa mặc định.</small></label>
								<label class="wide d-flex flex-column gap-2 small">Mô tả<textarea class="form-control" name="description" rows="4">[PLACEHOLDER: editBook.description]</textarea></label>
							</div>
							<div class="d-flex justify-content-end gap-2 mt-3">
								<a class="btn btn-outline-secondary" href="../../admin/books/index.php">Hủy</a>
								<button class="btn btn-primary" type="submit"><i class="bi bi-check-lg"></i> [PLACEHOLDER: empty editBook ? 'Thêm sách' : 'Lưu thay đổi']</button>
							</div>
						</form>
						<!-- PLACEHOLDER: iftest="[PLACEHOLDER: not empty editBook]" -->
							<hr style="border:0;border-top:1px solid var(--border);margin:24px 0" />
							<h3>Ảnh bìa: [PLACEHOLDER: editBook.title]</h3>
							<form action="[PLACEHOLDER: pageContext.request.contextPath]/books/[PLACEHOLDER: editBook.id]/cover" method="post" enctype="multipart/form-data" class="d-flex flex-column gap-3">
								<label class="d-flex flex-column gap-2 small">Chọn ảnh bìa<input class="form-control" type="file" name="file" accept="image/*" required /></label>
								<button class="btn btn-outline-secondary" type="submit"><i class="bi bi-image"></i> Tải ảnh bìa lên</button>
							</form>
						
					</div>
				</section>
			</div>
			</div>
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
	<script src="../../public/js/scripts.js"></script>
</body>
</html>
