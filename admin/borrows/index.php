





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
						<h1>Mượn và trả</h1>
						<p>Quản lý và theo dõi hoạt động thư viện.</p>
					</div>
					<span class="pill blue"><i class="bi bi-shield-check"></i>
						[PLACEHOLDER: account.role]</span>
				</div>
				<section id="borrowing" class="admin-section">
					<div class="admin-section-head">
						<div>
							<div class="eyebrow">LƯU HÀNH SÁCH</div>
							<h2>Quản lý mượn và trả</h2>
							<p>Danh sách phiếu đang mở, quá hạn và toàn bộ lịch sử mượn
								trả.</p>
						</div>
						<div class="admin-actions"><span class="pill [PLACEHOLDER: overdueCount gt 0 ? 'red' : 'green']">[PLACEHOLDER: overdueCount] quá hạn</span><a class="btn btn-primary" href="form.php">Tạo phiếu mượn</a></div>
					</div>
					<div class="card p-3 admin-table-wrap">
						<h3>Phiếu đang mượn / quá hạn</h3>
						<table class="table table-hover align-middle mb-0">
							<thead>
								<tr>
									<th>Người mượn</th>
									<th>Sách</th>
									<th>Ngày mượn</th>
									<th>Hạn trả</th>
									<th>Trạng thái</th>
									<th class="align-right">Xử lý</th>
								</tr>
							</thead>
							<tbody>
								<!-- PLACEHOLDER: forEachvar="r" items="[PLACEHOLDER: activeRecords]" -->
									<tr>
										<td><strong>[PLACEHOLDER: r.accountName]</strong>
										<div class="admin-mini">
												[PLACEHOLDER: r.account.username]
											</div></td>
										<td>[PLACEHOLDER: r.bookTitle]</td>
										<td>[PLACEHOLDER: r.borrowDate]</td>
										<td>[PLACEHOLDER: r.dueDate]</td>
										<td><!-- PLACEHOLDER: choose -->
												<!-- PLACEHOLDER: whentest="[PLACEHOLDER: r.overdue]" -->
													<span class="pill red">Quá hạn [PLACEHOLDER: r.overdueDays] ngày</span>
												
												<!-- PLACEHOLDER: otherwise -->
													<span class="pill blue">Đang mượn</span>
												
											</td>
										<td class="align-right"><form
												action="[PLACEHOLDER: pageContext.request.contextPath]/admin/borrowing/[PLACEHOLDER: r.id]/delete" method="post"><button class="icon-button danger" type="submit" title="Xóa phiếu"><i class="bi bi-trash"></i></button></form><a class="text-button" href="form.php?id=[PLACEHOLDER: r.id]">Sửa</a><form action="[PLACEHOLDER: pageContext.request.contextPath]/borrow/return/[PLACEHOLDER: r.id]"
												method="post"
												onsubmit="return confirm('Xác nhận đã nhận lại sách?')">
												<button class="btn btn-primary" type="submit">Xác
													nhận trả</button>
											</form></td>
									</tr>
								
								<!-- PLACEHOLDER: iftest="[PLACEHOLDER: empty activeRecords]" -->
									<tr>
										<td colspan="6" class="admin-empty">Không có phiếu mượn
											đang mở.</td>
									</tr>
								
							</tbody>
						</table>
					</div>
					<div class="card p-3 admin-table-wrap" style="margin-top: 16px">
						<h3>Lịch sử mượn trả và tiền phạt</h3>
						<table class="table table-hover align-middle mb-0">
							<thead>
								<tr>
									<th>Người mượn</th>
									<th>Sách</th>
									<th>Mượn</th>
									<th>Trả</th>
									<th>Trạng thái</th>
									<th>Tiền phạt</th>
									<th>Chi tiết</th>
								</tr>
							</thead>
							<tbody>
								<!-- PLACEHOLDER: forEachvar="r" items="[PLACEHOLDER: allRecords]" -->
									<tr>
										<td>[PLACEHOLDER: r.accountName]</td>
										<td>[PLACEHOLDER: r.bookTitle]</td>
										<td>[PLACEHOLDER: r.borrowDate]</td>
										<td>[PLACEHOLDER: empty r.returnDate ? '—' : r.returnDate]</td>
										<td><!-- PLACEHOLDER: choose -->
												<!-- PLACEHOLDER: whentest="[PLACEHOLDER: r.overdue]" -->
													<span class="pill red">Quá hạn</span>
												
												<!-- PLACEHOLDER: whentest="[PLACEHOLDER: r.status eq 'ACTIVE']" -->
													<span class="pill blue">Đang mượn</span>
												
												<!-- PLACEHOLDER: whentest="[PLACEHOLDER: r.status eq 'RETURNED_LATE']" -->
													<span class="pill amber">Trả trễ</span>
												
												<!-- PLACEHOLDER: otherwise -->
													<span class="pill green">Đã trả</span>
												
											</td>
										<td><!-- PLACEHOLDER: iftest="[PLACEHOLDER: r.fineAmount gt 0]" -->
												<fmt:formatNumber value="[PLACEHOLDER: r.fineAmount]"
													maxFractionDigits="0" /> ₫ <!-- PLACEHOLDER: choose -->
													<!-- PLACEHOLDER: whentest="[PLACEHOLDER: r.finePaid]" -->
														<span class="pill green">Đã thu</span>
													
													<!-- PLACEHOLDER: otherwise -->
														<span class="pill red">Chưa thu</span>
													
												
											
											<!-- PLACEHOLDER: iftest="[PLACEHOLDER: r.fineAmount le 0]" -->—</td>
										<td><!-- PLACEHOLDER: iftest="[PLACEHOLDER: r.status eq 'ACTIVE']" -->[PLACEHOLDER: '']<a class="text-button" href="form.php?id=[PLACEHOLDER: r.id]">Sửa</a><a class="text-button" href="[PLACEHOLDER: pageContext.request.contextPath]/borrow/detail/[PLACEHOLDER: r.id]">Xem</a><form style="display:inline" method="post" action="[PLACEHOLDER: pageContext.request.contextPath]/admin/borrowing/[PLACEHOLDER: r.id]/delete"><button class="text-button danger" type="submit">Xóa</button></form>
										<!-- PLACEHOLDER: iftest="[PLACEHOLDER: r.fineAmount gt 0 and not r.finePaid]" -->
												<form style="display: inline" method="post"
													action="[PLACEHOLDER: pageContext.request.contextPath]/borrow/pay-fine/[PLACEHOLDER: r.id]">
													<button class="text-button" type="submit">Thu phạt</button>
												</form>
											</td>
									</tr>
								
								<!-- PLACEHOLDER: iftest="[PLACEHOLDER: empty allRecords]" -->
									<tr>
										<td colspan="7" class="admin-empty">Chưa có lịch sử mượn.</td>
									</tr>
								
							</tbody>
						</table>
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
	<script src="../../public/js/scripts.js"></script>
</body>
</html>
