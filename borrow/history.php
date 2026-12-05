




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
				<i class="bi bi-house-door"></i> <span>/</span> <span>Lịch sử</span>
			</div>

			<div class="d-flex justify-content-between align-items-center gap-3 mb-4">
				<div>
					<div class="eyebrow">HÀNH TRÌNH TRI THỨC</div>
					<h1>Lịch sử mượn sách</h1>
					<p>Nhìn lại những cuốn sách đã đồng hành cùng bạn.</p>
				</div>
				<a href="../borrow/active.php"
					class="btn btn-outline-secondary"> <i class="bi bi-bookmark-check"></i>
					Sách đang mượn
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
								<th class="align-right">Hành động</th>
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
												<span class="pill [PLACEHOLDER: r.finePaid ? 'green' : 'red']"> <fmt:formatNumber
														value="[PLACEHOLDER: r.fineAmount]" type="number"
														maxFractionDigits="0" /> ₫ ([PLACEHOLDER: r.finePaid ? 'Đã nộp' : 'Chưa nộp'])
												</span>
											
											<!-- PLACEHOLDER: otherwise -->—
										</td>
									<td class="align-right">
										<div
											style="display: inline-flex; gap: 8px; align-items: center;">
											<a
												href="[PLACEHOLDER: pageContext.request.contextPath]/borrow/detail/[PLACEHOLDER: r.id]"
												class="text-button"> <i class="bi bi-eye"></i> Chi tiết
											</a>
											<!-- PLACEHOLDER: iftest="[PLACEHOLDER: r.fineAmount --> 0 and not r.finePaid]">
												<form
													action="[PLACEHOLDER: pageContext.request.contextPath]/borrow/pay-fine/[PLACEHOLDER: r.id]"
													method="post" style="margin: 0; display: inline;"
													onsubmit="return confirm('Xác nhận thanh toán tiền phạt?')">
													<button type="submit" class="btn btn-light text-primary"
														style="min-height: 30px; padding: 5px 10px;">
														<i class="bi bi-cash-coin"></i> Nộp phạt
													</button>
												</form>
											
										</div>
									</td>
								</tr>
							
						</tbody>
					</table>
				</div>
			

			<!-- PLACEHOLDER: iftest="[PLACEHOLDER: empty records]" -->
				<div class="d-flex flex-column align-items-center justify-content-center text-center gap-3 p-5 text-secondary card p-4">
					<i class="bi bi-clock-history"></i>
					<h3>Chưa có lịch sử mượn nào</h3>
					<p>Những cuốn sách bạn mượn sẽ được lưu lại tại đây.</p>
					<a href="../books/index.php"
						class="btn btn-primary"> Khám phá kho sách </a>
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
