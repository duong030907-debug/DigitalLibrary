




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

		<main class="container flex-grow-1 pb-5">
			<div class="d-flex align-items-center gap-2 text-secondary small my-4">
				<i class="bi bi-house-door"></i> <span>/</span> <span>Thống
					kê &amp; Báo cáo</span>
			</div>

			<div class="d-flex justify-content-between align-items-center gap-3 mb-4">
				<div>
					<div class="eyebrow">TỔNG QUAN THƯ VIỆN</div>
					<h1>Thống kê &amp; Báo cáo</h1>
					<p>Theo dõi hoạt động mượn trả và tình trạng kho sách.</p>
				</div>
				<div class="year-select">
					<i class="bi bi-calendar3"></i> <span>Tháng
						[PLACEHOLDER: monthly['month']]</span>
				</div>
			</div>

			<!-- 4 Thẻ thống kê chính -->
			<div class="stat-grid">
				<div class="stat-card">
					<span class="stat-icon blue"> <i class="bi bi-book"></i>
					</span>
					<p>Tổng đầu sách</p>
					<strong>[PLACEHOLDER: inventory['totalTitles']]</strong> <small>Còn
						[PLACEHOLDER: inventory['availableCopies']] / [PLACEHOLDER: inventory['totalCopies']] bản
						trong kho</small>
				</div>

				<div class="stat-card">
					<span class="stat-icon green"> <i
						class="bi bi-arrow-left-right"></i>
					</span>
					<p>Đang cho mượn</p>
					<strong>[PLACEHOLDER: inventory['borrowedCopies']]</strong> <small>Hoạt
						động hiện tại</small>
				</div>

				<a href="[PLACEHOLDER: pageContext.request.contextPath]/borrow/overdue"
					class="stat-card"> <span class="stat-icon red"> <i
						class="bi bi-exclamation-triangle"></i>
				</span>
					<p>Đang quá hạn</p> <strong>[PLACEHOLDER: overdueCount]</strong> <small>
						Xem danh sách <i class="bi bi-arrow-right"></i>
				</small>
				</a>

				<div class="stat-card">
					<span class="stat-icon amber"> <i class="bi bi-cash-coin"></i>
					</span>
					<p>Tổng tiền phạt đã thu</p>
					<strong> <fmt:formatNumber
							value="[PLACEHOLDER: revenue['totalFinesCollected']]" type="number"
							maxFractionDigits="0" /> <span>₫</span>
					</strong> <small>Từ tất cả bản ghi đã thanh toán</small>
				</div>
			</div>

			<!-- Báo cáo hoạt động & Bảng xếp hạng -->
			<div class="report-grid">
				<section class="card p-4">
					<div class="panel-heading">
						<h2>
							<i class="bi bi-bar-chart"></i> Hoạt động mượn trả
						</h2>
						<span class="muted">Tháng [PLACEHOLDER: monthly['month']]</span>
					</div>

					<div class="chart-legend">
						<span> <b class="legend-dot"></b> Lượt mượn
							([PLACEHOLDER: monthly['totalBorrows']])
						</span> <span> <b class="legend-dot returns"></b> Lượt trả
							([PLACEHOLDER: monthly['totalReturns']])
						</span>
					</div>

					<div class="bar-chart">
						<div class="bar-column">
							<div class="bar-pair">
								<div class="bar borrow-bar" style="height: 35%"></div>
								<div class="bar return-bar" style="height: 28%"></div>
							</div>
							<small>T1</small>
						</div>
						<div class="bar-column">
							<div class="bar-pair">
								<div class="bar borrow-bar" style="height: 48%"></div>
								<div class="bar return-bar" style="height: 40%"></div>
							</div>
							<small>T2</small>
						</div>
						<div class="bar-column">
							<div class="bar-pair">
								<div class="bar borrow-bar" style="height: 42%"></div>
								<div class="bar return-bar" style="height: 36%"></div>
							</div>
							<small>T3</small>
						</div>
						<div class="bar-column">
							<div class="bar-pair">
								<div class="bar borrow-bar" style="height: 60%"></div>
								<div class="bar return-bar" style="height: 52%"></div>
							</div>
							<small>T4</small>
						</div>
						<div class="bar-column">
							<div class="bar-pair">
								<div class="bar borrow-bar" style="height: 54%"></div>
								<div class="bar return-bar" style="height: 46%"></div>
							</div>
							<small>T5</small>
						</div>
						<div class="bar-column">
							<div class="bar-pair">
								<div class="bar borrow-bar" style="height: 75%"></div>
								<div class="bar return-bar" style="height: 66%"></div>
							</div>
							<small>T6</small>
						</div>
						<div class="bar-column">
							<div class="bar-pair">
								<div class="bar borrow-bar" style="height: 58%"></div>
								<div class="bar return-bar" style="height: 50%"></div>
							</div>
							<small>T7</small>
						</div>
						<div class="bar-column">
							<div class="bar-pair">
								<div class="bar borrow-bar" style="height: 68%"></div>
								<div class="bar return-bar" style="height: 58%"></div>
							</div>
							<small>T8</small>
						</div>
						<div class="bar-column">
							<div class="bar-pair">
								<div class="bar borrow-bar" style="height: 82%"></div>
								<div class="bar return-bar" style="height: 72%"></div>
							</div>
							<small>T9</small>
						</div>
						<div class="bar-column">
							<div class="bar-pair">
								<div class="bar borrow-bar" style="height: 64%"></div>
								<div class="bar return-bar" style="height: 56%"></div>
							</div>
							<small>T10</small>
						</div>
						<div class="bar-column">
							<div class="bar-pair">
								<div class="bar borrow-bar" style="height: 88%"></div>
								<div class="bar return-bar" style="height: 76%"></div>
							</div>
							<small>T11</small>
						</div>
						<div class="bar-column">
							<div class="bar-pair">
								<div class="bar borrow-bar" style="height: 72%"></div>
								<div class="bar return-bar" style="height: 64%"></div>
							</div>
							<small>T12</small>
						</div>
					</div>

					<p class="chart-caption">
						Tháng [PLACEHOLDER: monthly['month']]: <strong>[PLACEHOLDER: monthly['totalBorrows']]</strong>
						lượt mượn &middot; <strong>[PLACEHOLDER: monthly['totalReturns']]</strong>
						lượt trả &middot; <strong>[PLACEHOLDER: monthly['currentOverdue']]</strong>
						đang quá hạn
					</p>
				</section>

				<section class="card p-4">
					<div class="panel-heading">
						<h2>
							<i class="bi bi-trophy"></i> Sách được yêu thích
						</h2>
						<span class="pill blue">TOP [PLACEHOLDER: fn:length(mostBorrowed)]</span>
					</div>

					<!-- PLACEHOLDER: iftest="[PLACEHOLDER: empty mostBorrowed]" -->
						<div class="d-flex flex-column align-items-center justify-content-center text-center gap-3 p-5 text-secondary" style="padding: 40px 10px;">
							<i class="bi bi-trophy"></i>
							<p>Chưa có dữ liệu mượn sách.</p>
						</div>
					

					<!-- PLACEHOLDER: iftest="[PLACEHOLDER: not empty mostBorrowed]" -->
						<div class="ranking-list">
							<!-- PLACEHOLDER: forEachvar="stat" items="[PLACEHOLDER: mostBorrowed]" varStatus="s" -->
								<div class="ranking-item">
									<span class="rank rank-[PLACEHOLDER: s.index]"> [PLACEHOLDER: s.index + 1 < 10 ? '0' : ''][PLACEHOLDER: s.index + 1]
									</span>
									<div>
										<strong>[PLACEHOLDER: stat['title']]</strong> <small>[PLACEHOLDER: stat['author']]</small>
									</div>
									<span class="rank-count"> [PLACEHOLDER: stat['borrowCount']] <small>lượt
											mượn</small>
									</span>
								</div>
							
						</div>
					
				</section>
			</div>

			<!-- Tồn kho sách tổng hợp -->
			<section class="table-panel">
				<div class="panel-heading">
					<h2>
						<i class="bi bi-archive"></i> Tổng quan tồn kho thư viện
					</h2>
					<span class="muted">[PLACEHOLDER: inventory['totalTitles']] đầu sách</span>
				</div>
				<table class="table table-hover align-middle mb-0">
					<thead>
						<tr>
							<th>Chỉ tiêu</th>
							<th>Số lượng</th>
							<th>Trạng thái</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td class="table-title">Tổng số đầu sách</td>
							<td>[PLACEHOLDER: inventory['totalTitles']]đầu sách</td>
							<td><span class="pill blue">Danh mục hiện hành</span></td>
						</tr>
						<tr>
							<td class="table-title">Tổng số bản sách</td>
							<td>[PLACEHOLDER: inventory['totalCopies']]bản</td>
							<td><span class="pill blue">Toàn thư viện</span></td>
						</tr>
						<tr>
							<td class="table-title">Số bản sẵn có trên kệ</td>
							<td class="green-text">[PLACEHOLDER: inventory['availableCopies']]bản</td>
							<td><span class="pill green">Sẵn sàng cho mượn</span></td>
						</tr>
						<tr>
							<td class="table-title">Số bản đang cho mượn</td>
							<td>[PLACEHOLDER: inventory['borrowedCopies']]bản</td>
							<td><span class="pill amber">Đang lưu hành</span></td>
						</tr>
					</tbody>
				</table>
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
