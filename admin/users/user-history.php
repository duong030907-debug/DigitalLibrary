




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
				<a class="admin-side-link"
					href="[PLACEHOLDER: pageContext.request.contextPath]/admin"><i
					class="bi bi-grid-1x2"></i><span>Tổng quan</span></a>
				<div class="admin-sidebar-label">QUẢN LÝ THƯ VIỆN</div>
				<a class="admin-side-link"
					href="[PLACEHOLDER: pageContext.request.contextPath]/admin/books"><i
					class="bi bi-book"></i><span>Kho sách</span></a><a
					class="admin-side-link"
					href="[PLACEHOLDER: pageContext.request.contextPath]/admin/borrowing"><i
					class="bi bi-arrow-left-right"></i><span>Mượn và trả</span></a><a
					class="admin-side-link active"
					href="[PLACEHOLDER: pageContext.request.contextPath]/admin/users"><i
					class="bi bi-people"></i><span>Người dùng</span></a><a
					class="admin-side-link"
					href="[PLACEHOLDER: pageContext.request.contextPath]/admin/documents"><i
					class="bi bi-file-earmark-text"></i><span>Tài liệu số</span></a>
				<div class="admin-sidebar-label">PHÂN TÍCH</div>
				<a class="admin-side-link"
					href="[PLACEHOLDER: pageContext.request.contextPath]/admin/reports"><i
					class="bi bi-graph-up-arrow"></i><span>Báo cáo</span></a>
				<div class="admin-sidebar-bottom">
					<a href="[PLACEHOLDER: pageContext.request.contextPath]/books"><i
						class="bi bi-arrow-left"></i> Về trang thư viện</a>
				</div>
			</aside>
			<div class="admin-content">
				<div class="breadcrumb">
					<i class="bi bi-house-door"></i> <span>/</span> <a
						href="[PLACEHOLDER: pageContext.request.contextPath]/admin/users">Người
						dùng</a> <span>/</span> <span>Lịch sử người dùng</span>
				</div>

				<div class="page-heading">
					<div>
						<div class="eyebrow">HÀNH TRÌNH TRI THỨC</div>
						<h1>
							Lịch sử mượn —
							[PLACEHOLDER: targetUser.fullName]
						</h1>
						<p>
							Danh sách các lượt mượn sách của tài khoản <strong>[PLACEHOLDER: targetUser.username]</strong> ([PLACEHOLDER: fn:length(records)] bản
							ghi).
						</p>
					</div>
					<a href="[PLACEHOLDER: pageContext.request.contextPath]/admin/users"
						class="button secondary"> <i class="bi bi-arrow-left"></i>
						Quay lại
					</a>
				</div>

				<!-- PLACEHOLDER: iftest="[PLACEHOLDER: not empty records]" -->
					<div class="table-panel">
						<table>
							<thead>
								<tr>
									<th>#</th>
									<th>Tên sách</th>
									<th>Ngày mượn</th>
									<th>Hạn trả</th>
									<th>Ngày trả</th>
									<th>Trạng thái</th>
									<th>Tiền phạt</th>
									<th class="align-right">Chi tiết</th>
								</tr>
							</thead>
							<tbody>
								<!-- PLACEHOLDER: forEachvar="r" items="[PLACEHOLDER: records]" varStatus="s" -->
									<tr>
										<td>[PLACEHOLDER: s.index + 1]</td>
										<td class="table-title">[PLACEHOLDER: r.book.title]
											<div class="muted" style="margin-top: 3px;">
												[PLACEHOLDER: r.book.author]
											</div></td>
										<td>[PLACEHOLDER: r.borrowDate]</td>
										<td>[PLACEHOLDER: r.dueDate]</td>
										<td>[PLACEHOLDER: empty r.returnDate ? '—' : r.returnDate]</td>
										<td><!-- PLACEHOLDER: choose -->
												<!-- PLACEHOLDER: whentest="[PLACEHOLDER: r.status eq 'ACTIVE' and r.overdue]" -->
													<span class="pill red">Quá hạn</span>
												
												<!-- PLACEHOLDER: whentest="[PLACEHOLDER: r.status eq 'ACTIVE']" -->
													<span class="pill blue">Đang mượn</span>
												
												<!-- PLACEHOLDER: whentest="[PLACEHOLDER: r.status eq 'RETURNED']" -->
													<span class="pill green">Đã trả</span>
												
												<!-- PLACEHOLDER: whentest="[PLACEHOLDER: r.status eq 'RETURNED_LATE']" -->
													<span class="pill amber">Trả trễ</span>
												
											</td>
										<td><!-- PLACEHOLDER: choose -->
												<!-- PLACEHOLDER: whentest="[PLACEHOLDER: r.fineAmount --> 0]">
													<span class="pill [PLACEHOLDER: r.finePaid ? 'green' : 'red']">
														<fmt:formatNumber value="[PLACEHOLDER: r.fineAmount]" type="number"
															maxFractionDigits="0" /> ₫
													</span>
												
												<!-- PLACEHOLDER: otherwise -->—
											</td>
										<td class="align-right"><a
											href="[PLACEHOLDER: pageContext.request.contextPath]/borrow/detail/[PLACEHOLDER: r.id]"
											class="text-button"> <i class="bi bi-eye"></i> Xem
										</a></td>
									</tr>
								
							</tbody>
						</table>
					</div>
				

				<!-- PLACEHOLDER: iftest="[PLACEHOLDER: empty records]" -->
					<div class="empty-state panel">
						<i class="bi bi-clock-history"></i>
						<h3>Người dùng này chưa có lịch sử mượn</h3>
						<p>Các lượt mượn sách của thành viên sẽ hiển thị tại đây.</p>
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
