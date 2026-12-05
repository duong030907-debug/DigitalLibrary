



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
				<i class="bi bi-house-door"></i> <span>/</span> <span>Mượn
					quá hạn</span>
			</div>

			<div class="d-flex justify-content-between align-items-center gap-3 mb-4">
				<div>
					<div class="eyebrow">QUẢN LÝ MƯỢN TRẢ</div>
					<h1>Danh sách mượn quá hạn</h1>
					<p>Theo dõi những cuốn sách đã quá hạn cần được hoàn trả.</p>
				</div>
				<a href="../admin/stats.php"
					class="btn btn-outline-secondary"> <i class="bi bi-arrow-left"></i> Quay
					lại thống kê
				</a>
			</div>

			<!-- PLACEHOLDER: iftest="[PLACEHOLDER: empty records]" -->
				<div class="d-flex flex-column align-items-center justify-content-center text-center gap-3 p-5 text-secondary card p-4">
					<i class="bi bi-check-circle"></i>
					<h3>Không có sách nào đang quá hạn!</h3>
					<p>Tất cả các lượt mượn đều đang trong thời hạn tiêu chuẩn.</p>
				</div>
			

			<!-- PLACEHOLDER: iftest="[PLACEHOLDER: not empty records]" -->
				<div class="table-panel">
					<table>
						<thead>
							<tr>
								<th>#</th>
								<th>Tên sách</th>
								<th>Người mượn</th>
								<th>Ngày mượn</th>
								<th>Hạn trả</th>
								<th>Trạng thái</th>
								<th>Tiền phạt dự kiến</th>
								<th class="align-right">Thao tác</th>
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
									<td><strong>[PLACEHOLDER: r.account.fullName]</strong>
										<div class="muted" style="margin-top: 3px;">
											[PLACEHOLDER: r.account.username]
										</div></td>
									<td>[PLACEHOLDER: r.borrowDate]</td>
									<td style="color: #dc7777; font-weight: 600;">[PLACEHOLDER: r.dueDate]</td>
									<td><span class="pill red">Quá hạn</span></td>
									<td class="muted">2.000 ₫ / ngày trễ</td>
									<td class="align-right">
										<div
											style="display: inline-flex; gap: 8px; align-items: center;">
											<a
												href="[PLACEHOLDER: pageContext.request.contextPath]/borrow/detail/[PLACEHOLDER: r.id]"
												class="text-button"> <i class="bi bi-eye"></i> Chi tiết
											</a>
											<form
												action="[PLACEHOLDER: pageContext.request.contextPath]/borrow/return/[PLACEHOLDER: r.id]"
												method="post" style="margin: 0; display: inline;"
												onsubmit="return confirm('Xác nhận trả sách và tính phí phạt quá hạn?')">
												<button type="submit" class="btn btn-primary"
													style="min-height: 32px; padding: 6px 12px;">
													<i class="bi bi-arrow-return-left"></i> Trả + tính phạt
												</button>
											</form>
										</div>
									</td>
								</tr>
							
						</tbody>
					</table>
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
