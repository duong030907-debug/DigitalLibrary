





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
<link rel="stylesheet"
	href="[PLACEHOLDER: pageContext.request.contextPath]/static/app.css?v=20261129-admin-layout">
</head>
<body>
	<div class="app">
		<header class="header">
			<div class="nav-container">
				<a class="brand" href="[PLACEHOLDER: pageContext.request.contextPath]/books"><span
					class="brand-icon"><i class="bi bi-book-half"></i></span><span>Thư
						Viện<span class="brand-light"> Sách</span>
				</span></a>
				<button class="mobile-toggle" type="button"
					aria-label="Mở điều hướng" onclick="toggleMobileNav()">
					<i class="bi bi-list"></i>
				</button>
				<nav class="main-nav" id="mainNav">
					<a href="[PLACEHOLDER: pageContext.request.contextPath]/books" class="nav-link"><i
						class="bi bi-journals"></i>Sách</a><a
						href="[PLACEHOLDER: pageContext.request.contextPath]/documents"
						class="nav-link"><i class="bi bi-file-earmark-text"></i>Tài
						liệu số</a>
					<!-- PLACEHOLDER: iftest="[PLACEHOLDER: sessionScope.currentUser != null]" -->
						<a href="[PLACEHOLDER: pageContext.request.contextPath]/borrow/active"
							class="nav-link"><i class="bi bi-bookmark-check"></i>Đang
							mượn</a>
						<a href="[PLACEHOLDER: pageContext.request.contextPath]/borrow/history"
							class="nav-link"><i class="bi bi-clock-history"></i>Lịch sử</a>
						<!-- PLACEHOLDER: iftest="[PLACEHOLDER: sessionScope.currentUser.canManage()]" -->
							<a href="[PLACEHOLDER: pageContext.request.contextPath]/admin"
								class="nav-link"><i class="bi bi-grid"></i>Trung tâm quản
								trị</a>
						
					
				</nav>
				<div class="account dropdown">
					<!-- PLACEHOLDER: choose -->
						<!-- PLACEHOLDER: whentest="[PLACEHOLDER: sessionScope.currentUser != null]" -->
							<button type="button" class="account-button"
								onclick="toggleDropdown('accountDropdown', event)">
								<span class="avatar" aria-hidden="true"><i class="bi bi-person-fill"></i></span><span
									class="account-info"><strong>[PLACEHOLDER: sessionScope.currentUser.fullName]</strong><small>[PLACEHOLDER: sessionScope.currentUser.role]</small></span><i
									class="bi bi-chevron-down"></i>
							</button>
							<div class="dropdown-menu right" id="accountDropdown">
								<a href="[PLACEHOLDER: pageContext.request.contextPath]/profile"><i
									class="bi bi-person"></i>Tài khoản</a><a
									href="[PLACEHOLDER: pageContext.request.contextPath]/logout"><i
									class="bi bi-box-arrow-right"></i>Đăng xuất</a>
							</div>
						
						<!-- PLACEHOLDER: otherwise -->
							<a href="[PLACEHOLDER: pageContext.request.contextPath]/login"
								class="button light">Đăng nhập</a>
							<a href="[PLACEHOLDER: pageContext.request.contextPath]/register"
								class="button primary">Đăng ký</a>
						
					
				</div>
			</div>
		</header>

		<main class="admin-shell">
			<aside class="admin-sidebar">
				<div class="admin-sidebar-label">WORKSPACE</div>
				<a
					class="admin-side-link [PLACEHOLDER: activeAdminPage eq 'overview' ? 'active' : '']"
					href="[PLACEHOLDER: pageContext.request.contextPath]/admin"><i
					class="bi bi-grid-1x2"></i><span>Tổng quan</span></a>
				<div class="admin-sidebar-label">QUẢN LÝ THƯ VIỆN</div>
				<a
					class="admin-side-link [PLACEHOLDER: activeAdminPage eq 'books' ? 'active' : '']"
					href="[PLACEHOLDER: pageContext.request.contextPath]/admin/users"><i
					class="bi bi-book"></i><span>Kho sách</span></a> <a
					class="admin-side-link [PLACEHOLDER: activeAdminPage eq 'borrowing' ? 'active' : '']"
					href="[PLACEHOLDER: pageContext.request.contextPath]/admin/borrowing"><i
					class="bi bi-arrow-left-right"></i><span>Mượn và trả</span>
				<!-- PLACEHOLDER: iftest="[PLACEHOLDER: overdueCount gt 0]" -->
						<span class="admin-side-count">[PLACEHOLDER: overdueCount]</span>
					</a> <a
					class="admin-side-link [PLACEHOLDER: activeAdminPage eq 'users' ? 'active' : '']"
					href="[PLACEHOLDER: pageContext.request.contextPath]/admin/users"><i
					class="bi bi-people"></i><span>Người dùng</span></a> <a
					class="admin-side-link [PLACEHOLDER: activeAdminPage eq 'documents' ? 'active' : '']"
					href="[PLACEHOLDER: pageContext.request.contextPath]/admin/documents"><i
					class="bi bi-file-earmark-text"></i><span>Tài liệu số</span></a>
				<div class="admin-sidebar-label">PHÂN TÍCH</div>
				<a
					class="admin-side-link [PLACEHOLDER: activeAdminPage eq 'reports' ? 'active' : '']"
					href="[PLACEHOLDER: pageContext.request.contextPath]/admin/reports"><i
					class="bi bi-graph-up-arrow"></i><span>Báo cáo</span></a>
				<div class="admin-sidebar-bottom">
					<a href="[PLACEHOLDER: pageContext.request.contextPath]/books"><i
						class="bi bi-arrow-left"></i> Về trang thư viện</a>
				</div>
			</aside>
			<div class="admin-content">
				<div class="admin-content-top">
					<div>
						<span class="eyebrow">LIBRARY CONTROL CENTER</span>
						<h1>Tài Khoản Người Dùng</h1>
						<p>[PLACEHOLDER: empty editBook ? 'Nhập thông tin để thêm đầu sách vào thư viện.' : 'Cập nhật thông tin đầu sách trong thư viện.']</p>
					</div>
					<span class="pill blue"><i class="bi bi-shield-check"></i> [PLACEHOLDER: account.role]</span>
				</div>
				<section class="admin-section"><div class="admin-section-head"><div><div class="eyebrow">TÀI KHOẢN & PHÂN QUYỀN</div><h2>[PLACEHOLDER: empty editUser ? 'Tạo tài khoản' : 'Sửa tài khoản']</h2></div><a class="button secondary" href="[PLACEHOLDER: pageContext.request.contextPath]/admin/users">Quay lại danh sách</a></div><div class="admin-panel" style="max-width:900px"><form method="post" class="edit-form" action="[PLACEHOLDER: pageContext.request.contextPath][PLACEHOLDER: empty editUser ? '/admin/users/create' : '/admin/users/'.concat(editUser.id).concat('/update')]"><div class="admin-form-grid"><label>Tên đăng nhập<input name="username" required minlength="3" maxlength="50" [PLACEHOLDER: not empty editUser ? 'readonly' : ''] value="[PLACEHOLDER: fn:escapeXml(editUser.username)]" /></label><label>Họ tên<input name="fullName" required value="[PLACEHOLDER: fn:escapeXml(editUser.fullName)]" /></label><label>Email<input type="email" name="email" value="[PLACEHOLDER: fn:escapeXml(editUser.email)]" /></label><label>Mật khẩu<input type="password" name="password" [PLACEHOLDER: empty editUser ? 'required minlength="6"' : 'minlength="6"'] placeholder="[PLACEHOLDER: empty editUser ? 'Ít nhất 6 ký tự' : 'Để trống nếu giữ nguyên']" /></label><label>Vai trò<select name="role"><option value="STUDENT" [PLACEHOLDER: empty editUser or editUser.role eq 'STUDENT' ? 'selected' : '']>Thành viên</option><option value="LIBRARIAN" [PLACEHOLDER: editUser.role eq 'LIBRARIAN' ? 'selected' : '']>Thủ thư</option><option value="ADMIN" [PLACEHOLDER: editUser.role eq 'ADMIN' ? 'selected' : '']>Quản trị viên</option></select></label></div><div class="form-actions"><button class="button primary" type="submit">[PLACEHOLDER: empty editUser ? 'Tạo tài khoản' : 'Lưu thay đổi']</button></div></form></div></section>
			</div>
			</div>
		</main>
		<footer class="footer">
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
	<script src="[PLACEHOLDER: pageContext.request.contextPath]/static/app.js"></script>
</body>
</html>
