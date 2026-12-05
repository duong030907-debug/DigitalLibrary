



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
				<i class="bi bi-house-door"></i> <span>/</span> <span>Đang
					mượn</span>
			</div>

			<div class="d-flex justify-content-between align-items-center gap-3 mb-4">
				<div>
					<div class="eyebrow">GÓC ĐỌC CỦA BẠN</div>
					<h1>Sách đang mượn</h1>
					<p>Tiếp tục hành trình đọc và đừng quên trả sách đúng hạn.</p>
				</div>
				<a href="../borrow/history.php"
					class="btn btn-outline-secondary"> <i class="bi bi-clock-history"></i>
					Xem lịch sử
				</a>
			</div>

			<div class="alert alert-primary d-flex align-items-center gap-2 mb-4">
				<i class="bi bi-info-circle"></i> <span> Đang có <strong>[PLACEHOLDER: fn:length(records)]
						cuốn sách</strong> trong danh sách đang mượn. Thời gian mượn tiêu chuẩn là
					14 ngày.
				</span>
			</div>

			<!-- PLACEHOLDER: iftest="[PLACEHOLDER: not empty records]" -->
				<div class="loan-grid">
					<!-- PLACEHOLDER: forEachvar="r" items="[PLACEHOLDER: records]" -->
						
						<!-- PLACEHOLDER: choose -->
							<!-- PLACEHOLDER: whentest="[PLACEHOLDER: themeMod == 0]" -->
								
							
							<!-- PLACEHOLDER: whentest="[PLACEHOLDER: themeMod == 1]" -->
								
							
							<!-- PLACEHOLDER: whentest="[PLACEHOLDER: themeMod == 2]" -->
								
							
							<!-- PLACEHOLDER: whentest="[PLACEHOLDER: themeMod == 3]" -->
								
							
							<!-- PLACEHOLDER: whentest="[PLACEHOLDER: themeMod == 4]" -->
								
							
							<!-- PLACEHOLDER: otherwise -->
								
							
						

						<article class="loan-card">
							<!-- PLACEHOLDER: choose -->
								<!-- PLACEHOLDER: whentest="[PLACEHOLDER: r.book.hasCover]" -->
									<img
										src="[PLACEHOLDER: pageContext.request.contextPath]/books/[PLACEHOLDER: r.book.id]/cover"
										class="small-cover-img" alt="[PLACEHOLDER: fn:escapeXml(r.book.title)]" />
								
								<!-- PLACEHOLDER: otherwise -->
									<div class="book-cover [PLACEHOLDER: coverStyle] small-cover bg-primary-subtle text-primary">
										<div class="cover-art"></div>
										<div class="cover-top">
											[PLACEHOLDER: r.book.author]
										</div>
										<div class="cover-title">
											[PLACEHOLDER: r.book.title]
										</div>
										<div class="cover-subtitle">
											[PLACEHOLDER: empty r.book.category ? 'THƯ VIỆN SÁCH' : r.book.category]
										</div>
										<div class="cover-publisher">TỦ SÁCH TRI THỨC</div>
									</div>
								
							

							<div class="loan-content">
								<!-- PLACEHOLDER: choose -->
									<!-- PLACEHOLDER: whentest="[PLACEHOLDER: r.overdue]" -->
										<span class="pill red" style="width: fit-content;">QUÁ
											HẠN</span>
									
									<!-- PLACEHOLDER: otherwise -->
										<span class="genre-tag">ĐANG MƯỢN</span>
									
								

								<h2>
									[PLACEHOLDER: r.book.title]
								</h2>
								<p class="author">
									<i class="bi bi-person"></i>
									[PLACEHOLDER: r.book.author]
								</p>

								<!-- PLACEHOLDER: iftest="[PLACEHOLDER: sessionScope.currentUser.canManage()]" -->
									<p>
										<i class="bi bi-person-badge"></i> Người mượn: <strong>[PLACEHOLDER: r.account.fullName]</strong> (
										[PLACEHOLDER: r.account.username]
										)
									</p>
								

								<p>
									<i class="bi bi-calendar3"></i> Mượn: [PLACEHOLDER: r.borrowDate]
								</p>
								<p>
									<i class="bi bi-calendar-check"></i> Hạn trả: <strong
										style="[PLACEHOLDER: r.overdue ? 'color:#dc7777;' : '']">
										[PLACEHOLDER: r.dueDate] </strong>
								</p>

								<div class="loan-actions">
									<a
										href="[PLACEHOLDER: pageContext.request.contextPath]/borrow/detail/[PLACEHOLDER: r.id]"
										class="btn btn-outline-secondary"> <i class="bi bi-eye"></i> Chi
										tiết
									</a>
									<!-- PLACEHOLDER: iftest="[PLACEHOLDER: sessionScope.currentUser.canManage()]" -->
										<form
											action="[PLACEHOLDER: pageContext.request.contextPath]/borrow/return/[PLACEHOLDER: r.id]"
											method="post" style="margin: 0;"
											onsubmit="return confirm('Xác nhận trả sách này?')">
											<button type="submit" class="btn btn-primary">
												<i class="bi bi-arrow-return-left"></i> Trả sách
											</button>
										</form>
									
								</div>
							</div>
						</article>
					
				</div>
			

			<!-- PLACEHOLDER: iftest="[PLACEHOLDER: empty records]" -->
				<div class="d-flex flex-column align-items-center justify-content-center text-center gap-3 p-5 text-secondary card p-4">
					<i class="bi bi-book"></i>
					<h3>Chưa có cuốn sách nào đang được mượn</h3>
					<p>Khám phá kho sách và chọn một cuốn sách yêu thích.</p>
					<a href="../books/index.php"
						class="btn btn-primary"> Xem danh sách sách </a>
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
