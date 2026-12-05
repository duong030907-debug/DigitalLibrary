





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
	href="../public/css/style.css?v=20261129-admin-layout">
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
								<span class="avatar" aria-hidden="true"><i class="bi bi-person-fill"></i></span><span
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

		<main class="admin-shell">
			<aside class="admin-sidebar">
				<div class="admin-sidebar-label">WORKSPACE</div>
				<a
					class="admin-side-link [PLACEHOLDER: activeAdminPage eq 'overview' ? 'active' : '']"
					href="../admin/dashboard.php"><i
					class="bi bi-grid-1x2"></i><span>Tổng quan</span></a>
				<div class="admin-sidebar-label">QUẢN LÝ THƯ VIỆN</div>
				<a
					class="admin-side-link [PLACEHOLDER: activeAdminPage eq 'books' ? 'active' : '']"
					href="../admin/books/index.php"><i
					class="bi bi-book"></i><span>Kho sách</span></a> <a
					class="admin-side-link [PLACEHOLDER: activeAdminPage eq 'borrowing' ? 'active' : '']"
					href="../admin/borrows/index.php"><i
					class="bi bi-arrow-left-right"></i><span>Mượn và trả</span>
				<!-- PLACEHOLDER: iftest="[PLACEHOLDER: overdueCount gt 0]" -->
						<span class="admin-side-count">[PLACEHOLDER: overdueCount]</span>
					</a> <a
					class="admin-side-link [PLACEHOLDER: activeAdminPage eq 'users' ? 'active' : '']"
					href="../admin/users/index.php"><i
					class="bi bi-people"></i><span>Người dùng</span></a> <a
					class="admin-side-link [PLACEHOLDER: activeAdminPage eq 'documents' ? 'active' : '']"
					href="../admin/documents/index.php"><i
					class="bi bi-file-earmark-text"></i><span>Tài liệu số</span></a>
				<div class="admin-sidebar-label">PHÂN TÍCH</div>
				<a
					class="admin-side-link [PLACEHOLDER: activeAdminPage eq 'reports' ? 'active' : '']"
					href="../admin/reports.php"><i
					class="bi bi-graph-up-arrow"></i><span>Báo cáo</span></a>
				<div class="admin-sidebar-bottom">
					<a href="../books/index.php"><i
						class="bi bi-arrow-left"></i> Về trang thư viện</a>
				</div>
			</aside>
			<div class="admin-content">
				<div class="admin-content-top">
					<div>
						<span class="eyebrow">LIBRARY CONTROL CENTER</span>
						<h1>Tổng quan</h1>
						<p>Quản lý và theo dõi hoạt động thư viện.</p>
					</div>
					<span class="pill blue"><i class="bi bi-shield-check"></i>
						[PLACEHOLDER: account.role]</span>
				</div>
				<section id="overview" class="admin-section">
					<div class="admin-section-head">
						<div>
							<div class="eyebrow">TỔNG QUAN</div>
							<h2>Hoạt động thư viện</h2>
							<p>Tháng [PLACEHOLDER: monthly['month']]</p>
						</div>
					</div>
					<div class="admin-kpis">
						<div class="admin-kpi">
							<small><i class="bi bi-journals"></i> Đầu sách</small><strong>[PLACEHOLDER: inventory['totalTitles']]</strong><small>[PLACEHOLDER: inventory['totalCopies']]
								bản trong kho</small>
						</div>
						<div class="admin-kpi">
							<small><i class="bi bi-book-half"></i> Đang được mượn</small><strong>[PLACEHOLDER: inventory['borrowedCopies']]</strong><small>[PLACEHOLDER: inventory['availableCopies']]
								bản còn sẵn</small>
						</div>
						<div class="admin-kpi">
							<small><i class="bi bi-exclamation-triangle"></i> Quá hạn</small><strong>[PLACEHOLDER: overdueCount]</strong><small>Cần
								xử lý trả sách</small>
						</div>
						<div class="admin-kpi">
							<small><i class="bi bi-people"></i> Tài khoản</small><strong>[PLACEHOLDER: fn:length(users)]</strong><small>Thành
								viên và nhân viên</small>
						</div>
					</div>
					<div class="admin-two-col" style="margin-top: 18px">
						<div class="card p-3">
							<h3>Việc cần xử lý</h3>
							<p>
								<a href="../admin/borrows/index.php">[PLACEHOLDER: fn:length(activeRecords)]
									phiếu đang mượn</a>
							</p>
							<p>
								<a href="../admin/borrows/index.php">[PLACEHOLDER: overdueCount]
									phiếu quá hạn</a>
							</p>
							<p>
								<a href="../admin/users/index.php">[PLACEHOLDER: fn:length(users)]
									tài khoản trong hệ thống</a>
							</p>
							<p>
								<a href="../admin/documents/index.php">[PLACEHOLDER: fn:length(documents)]
									tài liệu số</a>
							</p>
						</div>
						<div class="card p-3">
							<h3>Truy cập nhanh</h3>
							<div class="admin-actions" style="justify-content: flex-start">
								<a class="btn btn-primary"
									href="../admin/books/index.php"><i
									class="bi bi-plus-lg"></i> Thêm sách</a> <a
									class="btn btn-outline-secondary"
									href="../admin/documents/index.php"><i
									class="bi bi-cloud-upload"></i> Upload tài liệu</a> <a
									class="btn btn-outline-secondary"
									href="../admin/users/index.php"><i
									class="bi bi-person-gear"></i> Quản lý tài khoản</a>
							</div>
						</div>
					</div>
				</section>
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
	<script src="../public/js/scripts.js"></script>
</body>
</html>
