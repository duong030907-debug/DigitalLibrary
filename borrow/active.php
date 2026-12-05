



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
	href="[PLACEHOLDER: pageContext.request.contextPath]/static/app.css">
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
								<span class="avatar">[PLACEHOLDER: sessionScope.currentUser.fullName]</span><span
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

		<main class="main-container">
			<div class="breadcrumb">
				<i class="bi bi-house-door"></i> <span>/</span> <span>Đang
					mượn</span>
			</div>

			<div class="page-heading">
				<div>
					<div class="eyebrow">GÓC ĐỌC CỦA BẠN</div>
					<h1>Sách đang mượn</h1>
					<p>Tiếp tục hành trình đọc và đừng quên trả sách đúng hạn.</p>
				</div>
				<a href="[PLACEHOLDER: pageContext.request.contextPath]/borrow/history"
					class="button secondary"> <i class="bi bi-clock-history"></i>
					Xem lịch sử
				</a>
			</div>

			<div class="notice">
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
									<div class="book-cover [PLACEHOLDER: coverStyle] small-cover">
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
										class="button secondary"> <i class="bi bi-eye"></i> Chi
										tiết
									</a>
									<!-- PLACEHOLDER: iftest="[PLACEHOLDER: sessionScope.currentUser.canManage()]" -->
										<form
											action="[PLACEHOLDER: pageContext.request.contextPath]/borrow/return/[PLACEHOLDER: r.id]"
											method="post" style="margin: 0;"
											onsubmit="return confirm('Xác nhận trả sách này?')">
											<button type="submit" class="button primary">
												<i class="bi bi-arrow-return-left"></i> Trả sách
											</button>
										</form>
									
								</div>
							</div>
						</article>
					
				</div>
			

			<!-- PLACEHOLDER: iftest="[PLACEHOLDER: empty records]" -->
				<div class="empty-state panel">
					<i class="bi bi-book"></i>
					<h3>Chưa có cuốn sách nào đang được mượn</h3>
					<p>Khám phá kho sách và chọn một cuốn sách yêu thích.</p>
					<a href="[PLACEHOLDER: pageContext.request.contextPath]/books"
						class="button primary"> Xem danh sách sách </a>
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
