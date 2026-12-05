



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
	href="[PLACEHOLDER: pageContext.request.contextPath]/static/app.css?v=20261129-book-cover-url">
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

		
		
		<!-- PLACEHOLDER: forEachvar="b" items="[PLACEHOLDER: books]" -->
			
			
		

		<main class="main-container">
			<div class="breadcrumb">
				<i class="bi bi-house-door"></i> <span>/</span> <span>Sách</span>
			</div>

			<div class="page-heading">
				<div>
					<div class="eyebrow">MỖI TRANG SÁCH, MỘT THẾ GIỚI MỚI</div>
					<h1>Khám phá kho sách</h1>
					<p>Tìm cuốn sách tiếp theo, mở ra những chân trời tri thức mới.</p>
				</div>
				<!-- PLACEHOLDER: iftest="[PLACEHOLDER: sessionScope.currentUser != null and sessionScope.currentUser.canManage()]" -->
					<a href="[PLACEHOLDER: pageContext.request.contextPath]/books/add"
						class="button primary"> <i class="bi bi-plus-lg"></i> Thêm
						sách
					</a>
				
			</div>

			<div class="library-summary">
				<div class="summary-intro">
					<span class="summary-icon"> <i class="bi bi-book"></i>
					</span>
					<div>
						<strong>Tri thức luôn ở quanh bạn</strong>
						<p>Một cuốn sách hay có thể thay đổi cả một hành trình.</p>
					</div>
				</div>
				<div class="summary-stat">
					<strong>[PLACEHOLDER: fn:length(books) < 10 ? '0' : ''][PLACEHOLDER: fn:length(books)]</strong>
					<span>Đầu sách</span>
				</div>
				<div class="summary-stat">
					<strong>[PLACEHOLDER: totalCopiesSum < 10 ? '0' : ''][PLACEHOLDER: totalCopiesSum]</strong>
					<span>Tổng số bản</span>
				</div>
				<div class="summary-stat">
					<strong>[PLACEHOLDER: totalAvailableSum < 10 ? '0' : ''][PLACEHOLDER: totalAvailableSum]</strong>
					<span>Bản sẵn có</span>
				</div>
				<i class="bi bi-stars summary-stars"></i>
			</div>

			<!-- Bộ lọc & Tìm kiếm -->
			<div class="filter-panel">
				<form action="[PLACEHOLDER: pageContext.request.contextPath]/books" method="get"
					class="search-field">
					<i class="bi bi-search"></i> <input type="text" name="keyword"
						aria-label="Tìm sách"
						placeholder="Tìm theo tên sách hoặc tác giả..."
						value="[PLACEHOLDER: fn:escapeXml(keyword)]" />
					<!-- PLACEHOLDER: iftest="[PLACEHOLDER: not empty keyword]" -->
						<a href="[PLACEHOLDER: pageContext.request.contextPath]/books"
							aria-label="Xóa tìm kiếm"
							style="color: #8a96a8; display: inline-flex;"> <i
							class="bi bi-x"></i>
						</a>
					
				</form>

				<div class="filter-divider"></div>

				<form action="[PLACEHOLDER: pageContext.request.contextPath]/books" method="get"
					class="select-field">
					<i class="bi bi-funnel"></i> <input type="text" name="category"
						aria-label="Lọc theo danh mục"
						placeholder="Lọc theo thể loại (Enter)..."
						value="[PLACEHOLDER: fn:escapeXml(selectedCat)]" />
				</form>

				<div class="filter-divider"></div>

				<a
					href="[PLACEHOLDER: pageContext.request.contextPath]/books?availableOnly=[PLACEHOLDER: availableOnly ? 'false' : 'true']"
					class="availability-toggle [PLACEHOLDER: availableOnly ? 'selected' : '']">
					<span class="toggle-track"> <span></span>
				</span> Chỉ hiện sách còn bản
				</a>
			</div>

			<!-- Thanh kết quả & Chế độ hiển thị -->
			<div class="results-bar">
				<p>
					Tìm thấy <strong>[PLACEHOLDER: fn:length(books)] cuốn sách</strong>
					<!-- PLACEHOLDER: iftest="[PLACEHOLDER: not empty keyword or not empty selectedCat or availableOnly]" -->
						<a href="[PLACEHOLDER: pageContext.request.contextPath]/books"
							class="text-button"> Xóa bộ lọc <i class="bi bi-x"></i>
						</a>
					
				</p>
				<div class="view-control">
					<span>Hiển thị</span>
					<button type="button" id="gridViewBtn" aria-label="Dạng lưới"
						class="selected" onclick="setBookView('grid')">
						<i class="bi bi-grid"></i>
					</button>
					<button type="button" id="listViewBtn" aria-label="Dạng danh sách"
						onclick="setBookView('list')">
						<i class="bi bi-list-ul"></i>
					</button>
				</div>
			</div>

			<!-- Danh sách sách -->
			<!-- PLACEHOLDER: iftest="[PLACEHOLDER: not empty books]" -->
				<div class="books-grid" id="booksGrid">
					<!-- PLACEHOLDER: forEachvar="book" items="[PLACEHOLDER: books]" varStatus="st" -->
						
						<!-- PLACEHOLDER: choose -->
							<!-- PLACEHOLDER: whentest="[PLACEHOLDER: themeMod == 0]" -->
								
							
							<!-- PLACEHOLDER: whentest="[PLACEHOLDER: themeMod == 1]" -->
								
							
							<!-- PLACEHOLDER: whentest="[PLACEHOLDER: themeMod == 2]" -->
								
							
							<!-- PLACEHOLDER: whentest="[PLACEHOLDER: themeMod == 3]" -->
								
							
							<!-- PLACEHOLDER: whentest="[PLACEHOLDER: themeMod == 4]" -->
								
							
							<!-- PLACEHOLDER: otherwise -->
								
							
						
						

						<article class="book-card" data-id="[PLACEHOLDER: book.id]"
							data-title="[PLACEHOLDER: fn:escapeXml(book.title)]"
							data-author="[PLACEHOLDER: fn:escapeXml(book.author)]"
							data-category="[PLACEHOLDER: fn:escapeXml(empty book.category ? 'Thư viện' : book.category)]"
							data-publisher="[PLACEHOLDER: fn:escapeXml(empty book.publisher ? 'TỦ SÁCH TRI THỨC' : book.publisher)]"
							data-year="[PLACEHOLDER: fn:escapeXml(book.publishYear)]"
							data-description="[PLACEHOLDER: fn:escapeXml(empty book.description ? 'Chưa có mô tả cho cuốn sách này.' : book.description)]"
							data-available="[PLACEHOLDER: book.availableCopies]"
							data-total="[PLACEHOLDER: book.totalCopies]" data-hascover="[PLACEHOLDER: book.hasCover]" data-hasimage="[PLACEHOLDER: book.hasImage]" data-imagepath="[PLACEHOLDER: fn:escapeXml(book.imagePath)]"
							data-coverstyle="[PLACEHOLDER: coverStyle]" data-borrowed="[PLACEHOLDER: isBorrowed]">

							<button type="button" class="cover-button"
								onclick="openBookDetail(this.closest('.book-card'))"
								aria-label="Xem [PLACEHOLDER: fn:escapeXml(book.title)]">
								<!-- PLACEHOLDER: choose -->
									<!-- PLACEHOLDER: whentest="[PLACEHOLDER: book.hasImage]" -->
										<img
											src="[PLACEHOLDER: not empty book.imagePath ? fn:escapeXml(book.imagePath) : pageContext.request.contextPath.concat('/books/').concat(book.id).concat('/cover')]"
											class="book-cover-img" alt="[PLACEHOLDER: fn:escapeXml(book.title)]" />
									
									<!-- PLACEHOLDER: otherwise -->
										<div class="book-cover [PLACEHOLDER: coverStyle]">
											<div class="cover-art"></div>
											<div class="cover-top">
												[PLACEHOLDER: book.author]
											</div>
											<div class="cover-title">
												[PLACEHOLDER: book.title]
											</div>
											<div class="cover-subtitle">
												[PLACEHOLDER: empty book.category ? 'THƯ VIỆN SÁCH' : book.category]
											</div>
											<div class="cover-publisher">
												[PLACEHOLDER: empty book.publisher ? 'TỦ SÁCH TRI THỨC' : book.publisher]
											</div>
										</div>
									
								
								<span class="cover-preview"> <i class="bi bi-eye"></i>
									Xem chi tiết
								</span>
								<!-- PLACEHOLDER: iftest="[PLACEHOLDER: book.availableCopies <= 0]" -->
									<span class="cover-unavailable">Tạm hết bản</span>
								
							</button>

							<div class="book-content">
								<div class="book-meta">
									<span class="genre-tag genre-[PLACEHOLDER: st.index % 4]"> [PLACEHOLDER: empty book.category ? 'Sách chung' : book.category]
									</span>
									<div style="display: flex; align-items: center; gap: 2px;">
										<!-- PLACEHOLDER: iftest="[PLACEHOLDER: book.hasCover]" -->
											<a
												href="[PLACEHOLDER: pageContext.request.contextPath]/books/[PLACEHOLDER: book.id]/cover?download=true"
												class="icon-button" title="Tải ảnh bìa"> <i
												class="bi bi-image"></i>
											</a>
										
										<!-- PLACEHOLDER: iftest="[PLACEHOLDER: sessionScope.currentUser != null and sessionScope.currentUser.canManage()]" -->
											<a
												href="[PLACEHOLDER: pageContext.request.contextPath]/books/edit/[PLACEHOLDER: book.id]"
												class="icon-button" title="Chỉnh sửa sách"> <i
												class="bi bi-pencil"></i>
											</a>
											<form
												action="[PLACEHOLDER: pageContext.request.contextPath]/books/delete/[PLACEHOLDER: book.id]"
												method="post" style="display: inline;"
												onsubmit="return confirm('Xác nhận xóa cuốn sách này?')">
												<button type="submit" class="icon-button danger"
													title="Xóa sách">
													<i class="bi bi-trash3"></i>
												</button>
											</form>
										
									</div>
								</div>

								<button type="button" class="title-button"
									onclick="openBookDetail(this.closest('.book-card'))">
									<h2>
										[PLACEHOLDER: book.title]
									</h2>
								</button>

								<p class="author">
									<i class="bi bi-person"></i>
									[PLACEHOLDER: book.author]
									<!-- PLACEHOLDER: iftest="[PLACEHOLDER: not empty book.publishYear]" -->
										<span>&middot; [PLACEHOLDER: book.publishYear]</span>
									
								</p>

								<p class="book-description">
									[PLACEHOLDER: empty book.description ? 'Khám phá nội dung cuốn sách tại thư viện.' : book.description]
								</p>

								<div class="book-footer">
									<span
										class="stock [PLACEHOLDER: book.availableCopies <= 0 ? 'out-of-stock' : '']">
										<span class="status-dot"></span> <!-- PLACEHOLDER: choose -->
											<!-- PLACEHOLDER: whentest="[PLACEHOLDER: book.availableCopies --> 0]">Còn [PLACEHOLDER: book.availableCopies]/[PLACEHOLDER: book.totalCopies] bản
											<!-- PLACEHOLDER: otherwise -->Hết bản
										
									</span>

									<!-- PLACEHOLDER: choose -->
										<!-- PLACEHOLDER: whentest="[PLACEHOLDER: isBorrowed]" -->
											<button type="button" class="borrow-button" disabled>
												<i class="bi bi-bookmark-check"></i> Đang mượn
											</button>
										
										<!-- PLACEHOLDER: whentest="[PLACEHOLDER: book.availableCopies <= 0]" -->
											<button type="button" class="borrow-button" disabled>
												<i class="bi bi-bookmark-plus"></i> Hết bản
											</button>
										
										<!-- PLACEHOLDER: whentest="[PLACEHOLDER: sessionScope.currentUser != null]" -->
											<form
												action="[PLACEHOLDER: pageContext.request.contextPath]/borrow/request"
												method="post" style="margin: 0;">
												<input type="hidden" name="bookId" value="[PLACEHOLDER: book.id]" />
												<button type="submit" class="borrow-button">
													<i class="bi bi-bookmark-plus"></i> Mượn sách
												</button>
											</form>
										
										<!-- PLACEHOLDER: otherwise -->
											<a href="[PLACEHOLDER: pageContext.request.contextPath]/login"
												class="borrow-button"> <i class="bi bi-bookmark-plus"></i>
												Mượn sách
											</a>
										
									
								</div>
							</div>
						</article>
					
				</div>

				<div class="catalog-end">
					<span></span> Bạn đã xem tất cả [PLACEHOLDER: fn:length(books)] cuốn sách <span></span>
				</div>
			

			<!-- PLACEHOLDER: iftest="[PLACEHOLDER: empty books]" -->
				<div class="empty-state panel">
					<i class="bi bi-search"></i>
					<h3>Không tìm thấy sách nào</h3>
					<p>Thử một từ khóa khác hoặc xóa bộ lọc.</p>
					<!-- PLACEHOLDER: iftest="[PLACEHOLDER: not empty keyword or not empty selectedCat or availableOnly]" -->
						<a href="[PLACEHOLDER: pageContext.request.contextPath]/books"
							class="button secondary"> Xóa bộ lọc </a>
					
				</div>
			
		</main>

		<!-- Modal Xem Chi Tiết Sách -->
		<div class="modal-backdrop" id="bookDetailModal"
			onclick="closeBookDetail()">
			<section class="modal detail-modal" role="dialog" aria-modal="true"
				aria-label="Thông tin chi tiết sách"
				onclick="event.stopPropagation()">
				<button type="button" class="modal-close icon-button"
					aria-label="Đóng" onclick="closeBookDetail()">
					<i class="bi bi-x-lg"></i>
				</button>
				<div id="modalCoverContainer"></div>
				<div class="detail-content">
					<span class="genre-tag" id="modalCategory"></span>
					<h1 id="modalTitle"></h1>
					<p class="author">
						<i class="bi bi-person"></i> <span id="modalAuthor"></span>
					</p>
					<p id="modalDescription"></p>
					<div class="notice">
						<i class="bi bi-info-circle"></i> <span>Thời gian mượn tiêu
							chuẩn: <strong>14 ngày</strong>
						</span>
					</div>
					<span class="stock" id="modalStock"></span>
					<div id="modalActionContainer"
						style="margin-top: auto; display: flex; gap: 10px; flex-wrap: wrap;"></div>
				</div>
			</section>
		</div>

		<script>
  var ctxPath = '[PLACEHOLDER: pageContext.request.contextPath]';
  var isLoggedIn = [PLACEHOLDER: sessionScope.currentUser != null];
  var canManageBooks = [PLACEHOLDER: sessionScope.currentUser != null and sessionScope.currentUser.canManage()];

  function setBookView(mode) {
    var grid = document.getElementById('booksGrid');
    var gridBtn = document.getElementById('gridViewBtn');
    var listBtn = document.getElementById('listViewBtn');
    if (!grid) return;
    if (mode === 'list') {
      grid.classList.add('list-view');
      listBtn.classList.add('selected');
      gridBtn.classList.remove('selected');
    } else {
      grid.classList.remove('list-view');
      gridBtn.classList.add('selected');
      listBtn.classList.remove('selected');
    }
  }

  function openBookDetail(card) {
    if (!card) return;
    var id = card.getAttribute('data-id');
    var title = card.getAttribute('data-title');
    var author = card.getAttribute('data-author');
    var category = card.getAttribute('data-category');
    var publisher = card.getAttribute('data-publisher');
    var year = card.getAttribute('data-year');
    var description = card.getAttribute('data-description');
    var available = parseInt(card.getAttribute('data-available') || '0', 10);
    var total = parseInt(card.getAttribute('data-total') || '0', 10);
    var hasImage = card.getAttribute('data-hasimage') === 'true';
    var imagePath = card.getAttribute('data-imagepath') || '';
    var coverStyle = card.getAttribute('data-coverstyle') || 'forest';
    var borrowed = card.getAttribute('data-borrowed') === 'true';

    document.getElementById('modalCategory').textContent = category;
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('modalAuthor').textContent = author + (year ? ' · ' + year : '') + (publisher ? ' · ' + publisher : '');
    document.getElementById('modalDescription').textContent = description;

    var stockEl = document.getElementById('modalStock');
    stockEl.className = 'stock' + (available <= 0 ? ' out-of-stock' : '');
    stockEl.innerHTML = '<span class="status-dot"></span>' + (available > 0 ? ('Còn ' + available + '/' + total + ' bản sẵn có') : 'Tạm hết bản');

    var coverContainer = document.getElementById('modalCoverContainer');
    coverContainer.innerHTML = '';
    if (hasImage) {
      var img = document.createElement('img');
      img.src = imagePath || (ctxPath + '/books/' + id + '/cover');
      img.className = 'book-cover-img';
      img.style.height = '100%';
      img.style.minHeight = '420px';
      img.alt = title;
      coverContainer.appendChild(img);
    } else {
      var cov = document.createElement('div');
      cov.className = 'book-cover ' + coverStyle;
      cov.style.height = '100%';
      cov.style.minHeight = '420px';
      var art = document.createElement('div');
      art.className = 'cover-art';
      var top = document.createElement('div');
      top.className = 'cover-top';
      top.textContent = author;
      var tit = document.createElement('div');
      tit.className = 'cover-title';
      tit.textContent = title;
      var sub = document.createElement('div');
      sub.className = 'cover-subtitle';
      sub.textContent = category;
      var pub = document.createElement('div');
      pub.className = 'cover-publisher';
      pub.textContent = publisher;
      cov.appendChild(art);
      cov.appendChild(top);
      cov.appendChild(tit);
      cov.appendChild(sub);
      cov.appendChild(pub);
      coverContainer.appendChild(cov);
    }

    var actionContainer = document.getElementById('modalActionContainer');
    actionContainer.innerHTML = '';
    if (borrowed) {
      actionContainer.innerHTML = '<button type="button" class="button primary" disabled style="flex:1;"><i class="bi bi-bookmark-check"></i> Bạn đang mượn cuốn sách này</button>';
    } else if (available <= 0) {
      actionContainer.innerHTML = '<button type="button" class="button primary" disabled style="flex:1;"><i class="bi bi-bookmark-plus"></i> Tạm hết bản</button>';
    } else if (isLoggedIn) {
      actionContainer.innerHTML = '<form action="' + ctxPath + '/borrow/request" method="post" style="flex:1;display:flex;margin:0;">' +
        '<input type="hidden" name="bookId" value="' + id + '"/>' +
        '<button type="submit" class="button primary" style="width:100%;"><i class="bi bi-bookmark-plus"></i> Mượn sách ngay</button>' +
        '</form>';
    } else {
      actionContainer.innerHTML = '<a href="' + ctxPath + '/login" class="button primary" style="flex:1;"><i class="bi bi-box-arrow-in-right"></i> Đăng nhập để mượn sách</a>';
    }

    if (canManageBooks) {
      var editLink = document.createElement('a');
      editLink.href = ctxPath + '/books/edit/' + id;
      editLink.className = 'button secondary';
      editLink.innerHTML = '<i class="bi bi-pencil"></i> Sửa';
      actionContainer.appendChild(editLink);
    }

    document.getElementById('bookDetailModal').classList.add('open');
  }

  function closeBookDetail() {
    var modal = document.getElementById('bookDetailModal');
    if (modal) modal.classList.remove('open');
  }

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeBookDetail();
  });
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
