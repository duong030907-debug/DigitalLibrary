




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
				<i class="bi bi-house-door"></i> <span>/</span> <span>Tài
					liệu số</span>
			</div>

			<div class="page-heading">
				<div>
					<div class="eyebrow">THƯ VIỆN TRỰC TUYẾN</div>
					<h1>Tài liệu số</h1>
					<p>Kho tài liệu học tập và nghiên cứu, luôn sẵn sàng để khám
						phá.</p>
				</div>
				<!-- PLACEHOLDER: iftest="[PLACEHOLDER: sessionScope.currentUser != null]" -->
					<a href="[PLACEHOLDER: pageContext.request.contextPath]/documents/upload"
						class="button primary"> <i class="bi bi-cloud-arrow-up"></i>
						Upload tài liệu
					</a>
				
			</div>

			<div class="filter-panel">
				<label class="search-field"> <i class="bi bi-search"></i> <input
					type="text" id="docSearchInput" oninput="filterDocuments()"
					placeholder="Tìm kiếm tài liệu theo tiêu đề hoặc tác giả..."
					aria-label="Tìm tài liệu" />
				</label>
				<div class="filter-divider"></div>
				<label class="select-field"> <i class="bi bi-folder"></i> <select
					id="docTypeSelect" onchange="filterDocuments()"
					aria-label="Loại tài liệu">
						<option value="">Tất cả danh mục</option>
						<option value="TEXTBOOK">Giáo trình (TEXTBOOK)</option>
						<option value="THESIS">Luận văn / Báo cáo (THESIS)</option>
						<option value="OTHER">Tài liệu khác (OTHER)</option>
				</select>
				</label>
			</div>

			<div class="results-bar">
				<p>
					Tìm thấy <strong id="docCountLabel">[PLACEHOLDER: fn:length(documents)]
						tài liệu</strong>
				</p>
				<span class="muted">Tài nguyên số dành cho bạn</span>
			</div>

			<!-- PLACEHOLDER: iftest="[PLACEHOLDER: not empty documents]" -->
				<div class="documents-grid" id="documentsGrid">
					<!-- PLACEHOLDER: forEachvar="doc" items="[PLACEHOLDER: documents]" -->
						
						<article class="document-card"
							data-title="[PLACEHOLDER: fn:escapeXml(fn:toLowerCase(doc.title))] [PLACEHOLDER: fn:escapeXml(fn:toLowerCase(doc.author))]"
							data-type="[PLACEHOLDER: fn:escapeXml(doc.documentType)]">
							<div class="document-top">
								<span class="file-icon [PLACEHOLDER: isPdf ? 'pdf' : 'docx']"> <i
									class="bi [PLACEHOLDER: isPdf ? 'bi-file-earmark-pdf' : 'bi-file-earmark-word']"></i>
								</span>
								<!-- PLACEHOLDER: iftest="[PLACEHOLDER: sessionScope.currentUser != null and sessionScope.currentUser.canManage()]" -->
									<form
										action="[PLACEHOLDER: pageContext.request.contextPath]/documents/delete/[PLACEHOLDER: doc.id]"
										method="post" style="margin: 0;"
										onsubmit="return confirm('Xóa tài liệu này?')">
										<button type="submit" class="icon-button danger"
											title="Xóa tài liệu">
											<i class="bi bi-trash3"></i>
										</button>
									</form>
								
							</div>

							<span class="genre-tag"> <!-- PLACEHOLDER: choose -->
									<!-- PLACEHOLDER: whentest="[PLACEHOLDER: doc.documentType eq 'TEXTBOOK']" -->Giáo trình
									<!-- PLACEHOLDER: whentest="[PLACEHOLDER: doc.documentType eq 'THESIS']" -->Luận văn / Báo cáo
									<!-- PLACEHOLDER: otherwise -->Tài liệu chung
								
							</span>

							<h2>
								[PLACEHOLDER: doc.title]
							</h2>

							<p>
								<!-- PLACEHOLDER: choose -->
									<!-- PLACEHOLDER: whentest="[PLACEHOLDER: not empty doc.description]" -->
										[PLACEHOLDER: doc.description]
									
									<!-- PLACEHOLDER: otherwise -->
                Tài liệu chia sẻ trong hệ thống thư viện số.
              
								
							</p>

							<div class="file-meta">
								<!-- PLACEHOLDER: iftest="[PLACEHOLDER: not empty doc.author]" -->
									<span><i class="bi bi-person"></i> [PLACEHOLDER: doc.author]</span>
									<span>&middot;</span>
								
								<span>[PLACEHOLDER: doc.fileName]</span>
								<!-- PLACEHOLDER: iftest="[PLACEHOLDER: not empty doc.fileSize]" -->
									<span>&middot;</span>
									<span><fmt:formatNumber value="[PLACEHOLDER: doc.fileSize / 1024]"
											maxFractionDigits="1" /> KB</span>
								
								<span>&middot;</span> <span><i class="bi bi-download"></i>
									[PLACEHOLDER: doc.downloadCount] lượt tải</span>
							</div>

							<div class="document-actions">
								<a
									href="[PLACEHOLDER: pageContext.request.contextPath]/documents/download/[PLACEHOLDER: doc.id]"
									class="button soft"> <i class="bi bi-download"></i> Tải
									xuống / Xem
								</a>
							</div>
						</article>
					
				</div>
			

			<!-- PLACEHOLDER: iftest="[PLACEHOLDER: empty documents]" -->
				<div class="empty-state panel">
					<i class="bi bi-file-earmark-text"></i>
					<h3>Chưa có tài liệu số nào</h3>
					<p>Hãy là người đầu tiên chia sẻ tài liệu hữu ích lên thư viện.</p>
					<!-- PLACEHOLDER: iftest="[PLACEHOLDER: sessionScope.currentUser != null]" -->
						<a href="[PLACEHOLDER: pageContext.request.contextPath]/documents/upload"
							class="button primary"> <i class="bi bi-cloud-arrow-up"></i>
							Upload tài liệu
						</a>
					
				</div>
			
		</main>

		<script>
			function filterDocuments() {
				var q = (document.getElementById('docSearchInput').value || '')
						.toLowerCase().trim();
				var t = document.getElementById('docTypeSelect').value || '';
				var cards = document
						.querySelectorAll('#documentsGrid .document-card');
				var visible = 0;
				cards.forEach(function(card) {
					var title = card.getAttribute('data-title') || '';
					var type = card.getAttribute('data-type') || '';
					var matchQ = !q || title.indexOf(q) !== -1;
					var matchT = !t || type === t;
					if (matchQ && matchT) {
						card.style.display = '';
						visible++;
					} else {
						card.style.display = 'none';
					}
				});
				var label = document.getElementById('docCountLabel');
				if (label)
					label.textContent = visible + ' tài liệu';
			}
		</script>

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
