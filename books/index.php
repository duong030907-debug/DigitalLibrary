<?php
require_once '../app/config/database.php';
spl_autoload_register(function ($className) {
    require_once "../app/models/$className.php";
});

// Connect to database
$connection = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

$bookModel = new Book();

$books = $bookModel->all();
?>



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

		
		
		<!-- PLACEHOLDER: forEachvar="b" items="[PLACEHOLDER: books]" -->
			
			
		

		<main class="container flex-grow-1 pb-5">
			<div class="d-flex align-items-center gap-2 text-secondary small my-4">
				<i class="bi bi-house-door"></i> <span>/</span> <span>Sách</span>
			</div>

			<div class="d-flex justify-content-between align-items-center gap-3 mb-4">
				<div>
					<div class="eyebrow">MỖI TRANG SÁCH, MỘT THẾ GIỚI MỚI</div>
					<h1>Khám phá kho sách</h1>
					<p>Tìm cuốn sách tiếp theo, mở ra những chân trời tri thức mới.</p>
				</div>
				<!-- PLACEHOLDER: iftest="[PLACEHOLDER: sessionScope.currentUser != null and sessionScope.currentUser.canManage()]" -->
					<a href="form.php"
						class="btn btn-primary"> <i class="bi bi-plus-lg"></i> Thêm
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
			<div class="d-flex align-items-center gap-3 p-3 border rounded-3 bg-white shadow-sm flex-wrap">
				<form action="../books/index.php" method="get"
					class="input-group flex-grow-1">
					<span class="input-group-text"><i class="bi bi-search"></i></span> <input class="form-control" type="text" name="keyword"
						aria-label="Tìm sách"
						placeholder="Tìm theo tên sách hoặc tác giả..."
						value="[PLACEHOLDER: fn:escapeXml(keyword)]" />
					<!-- PLACEHOLDER: iftest="[PLACEHOLDER: not empty keyword]" -->
						<a href="../books/index.php"
							aria-label="Xóa tìm kiếm"
							class="btn btn-outline-secondary"> <i
							class="bi bi-x"></i>
						</a>
					
				</form>

				<div class="d-none d-md-block border-start align-self-stretch"></div>

				<form action="../books/index.php" method="get"
					class="input-group flex-grow-1">
					<span class="input-group-text"><i class="bi bi-funnel"></i></span> <input class="form-control" type="text" name="category"
						aria-label="Lọc theo danh mục"
						placeholder="Lọc theo thể loại (Enter)..."
						value="[PLACEHOLDER: fn:escapeXml(selectedCat)]" />
				</form>

				<div class="filter-divider"></div>

				<a
					href="index.php?availableOnly=[PLACEHOLDER: availableOnly ? 'false' : 'true']"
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
						<a href="../books/index.php"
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
			<?php
// Expected variables before rendering:
// $books (array of book arrays/records), $currentUser (array|null), $borrowedBookIds (array of book IDs, optional)
$borrowedBookIds = $borrowedBookIds ?? [];
$coverStyles = ['cover-theme-0', 'cover-theme-1', 'cover-theme-2', 'cover-theme-3', 'cover-theme-4'];
$canManage = !empty($currentUser) && in_array(strtoupper($currentUser['role'] ?? ''), ['ADMIN', 'LIBRARIAN'], true);
?>
<?php if (is_array($books)): ?>
	<div class="books-grid" id="booksGrid">
		<?php foreach ($books as $st => $book): ?>
			<?php
			$bookId = (int) ($book['id'] ?? 0);
			$title = (string) ($book['title'] ?? '');
			$author = (string) ($book['author'] ?? '');
			$category = trim((string) ($book['category'] ?? ''));
			$publisher = trim((string) ($book['publisher'] ?? ''));
			$description = trim((string) ($book['description'] ?? ''));
			$imagePath = trim((string) ($book['image_path'] ?? $book['imagePath'] ?? ''));
			$publishYear = $book['publish_year'] ?? $book['publishYear'] ?? null;
			$totalCopies = (int) ($book['total_copies'] ?? $book['totalCopies'] ?? 1);
			$availableCopies = (int) ($book['available_copies'] ?? $book['availableCopies'] ?? 0);
			$hasCover = !empty($book['has_cover']) || !empty($book['hasCover']) || !empty($book['cover_image']) || !empty($book['coverImage']);
			$hasImage = $hasCover || $imagePath !== '';
			$isBorrowed = in_array($bookId, $borrowedBookIds, true) || !empty($book['is_borrowed']) || !empty($book['isBorrowed']);

			$themeMod = $st % 5;
			$coverStyle = $coverStyles[$themeMod] ?? 'cover-theme-0';
			$genreIndex = $st % 4;

			$displayCategory = $category !== '' ? $category : 'Thư viện';
			$displayGenre = $category !== '' ? $category : 'Sách chung';
			$displayPublisher = $publisher !== '' ? $publisher : 'TỦ SÁCH TRI THỨC';
			$displayDescription = $description !== '' ? $description : 'Chưa có mô tả cho cuốn sách này.';
			$displayCardDescription = $description !== '' ? $description : 'Khám phá nội dung cuốn sách tại thư viện.';
			$coverSrc = $imagePath !== '' ? $imagePath : "/books/{$bookId}/cover";
			?>
			<article class="book-card"
				data-id="<?= htmlspecialchars((string) $bookId, ENT_QUOTES, 'UTF-8') ?>"
				data-title="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>"
				data-author="<?= htmlspecialchars($author, ENT_QUOTES, 'UTF-8') ?>"
				data-category="<?= htmlspecialchars($displayCategory, ENT_QUOTES, 'UTF-8') ?>"
				data-publisher="<?= htmlspecialchars($displayPublisher, ENT_QUOTES, 'UTF-8') ?>"
				data-year="<?= htmlspecialchars((string) ($publishYear ?? ''), ENT_QUOTES, 'UTF-8') ?>"
				data-description="<?= htmlspecialchars($displayDescription, ENT_QUOTES, 'UTF-8') ?>"
				data-available="<?= htmlspecialchars((string) $availableCopies, ENT_QUOTES, 'UTF-8') ?>"
				data-total="<?= htmlspecialchars((string) $totalCopies, ENT_QUOTES, 'UTF-8') ?>"
				data-hascover="<?= $hasCover ? 'true' : 'false' ?>"
				data-hasimage="<?= $hasImage ? 'true' : 'false' ?>"
				data-imagepath="<?= htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8') ?>"
				data-coverstyle="<?= htmlspecialchars($coverStyle, ENT_QUOTES, 'UTF-8') ?>"
				data-borrowed="<?= $isBorrowed ? 'true' : 'false' ?>">

				<button type="button" class="cover-button"
					onclick="openBookDetail(this.closest('.book-card'))"
					aria-label="Xem <?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>">
					<?php if ($hasImage): ?>
						<img
							src="../public/images<?= htmlspecialchars($coverSrc, ENT_QUOTES, 'UTF-8') ?>"
							class="book-cover-img bg-primary-subtle text-primary"
							alt="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>" />
					<?php else: ?>
						<div class="book-cover <?= htmlspecialchars($coverStyle, ENT_QUOTES, 'UTF-8') ?> bg-primary-subtle text-primary">
							<div class="cover-art"></div>
							<div class="cover-top">
								<?= htmlspecialchars($author, ENT_QUOTES, 'UTF-8') ?>
							</div>
							<div class="cover-title">
								<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>
							</div>
							<div class="cover-subtitle">
								<?= htmlspecialchars($displayCategory, ENT_QUOTES, 'UTF-8') ?>
							</div>
							<div class="cover-publisher">
								<?= htmlspecialchars($displayPublisher, ENT_QUOTES, 'UTF-8') ?>
							</div>
						</div>
					<?php endif; ?>

					<span class="cover-preview">
						<i class="bi bi-eye"></i> Xem chi tiết
					</span>

					<?php if ($availableCopies <= 0): ?>
						<span class="cover-unavailable">Tạm hết bản</span>
					<?php endif; ?>
				</button>

				<div class="book-content">
					<div class="book-meta">
						<span class="genre-tag genre-<?= $genreIndex ?>">
							<?= htmlspecialchars($displayGenre, ENT_QUOTES, 'UTF-8') ?>
						</span>
						<div style="display: flex; align-items: center; gap: 2px;">
							<?php if ($hasCover): ?>
								<a href="/books/<?= $bookId ?>/cover?download=true"
									class="icon-button" title="Tải ảnh bìa">
									<i class="bi bi-image"></i>
								</a>
							<?php endif; ?>

							<?php if ($canManage): ?>
								<a href="form.php?id=<?= $bookId ?>"
									class="icon-button" title="Chỉnh sửa sách">
									<i class="bi bi-pencil"></i>
								</a>
								<form action="/books/delete/<?= $bookId ?>"
									method="post" style="display: inline;"
									onsubmit="return confirm('Xác nhận xóa cuốn sách này?')">
									<button type="submit" class="icon-button danger" title="Xóa sách">
										<i class="bi bi-trash3"></i>
									</button>
								</form>
							<?php endif; ?>
						</div>
					</div>

					<button type="button" class="title-button"
						onclick="openBookDetail(this.closest('.book-card'))">
						<h2><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h2>
					</button>

					<p class="author">
						<i class="bi bi-person"></i>
						<?= htmlspecialchars($author, ENT_QUOTES, 'UTF-8') ?>
						<?php if (!empty($publishYear)): ?>
							<span>&middot; <?= htmlspecialchars((string) $publishYear, ENT_QUOTES, 'UTF-8') ?></span>
						<?php endif; ?>
					</p>

					<p class="book-description">
						<?= htmlspecialchars($displayCardDescription, ENT_QUOTES, 'UTF-8') ?>
					</p>

					<div class="book-footer">
						<span class="stock <?= $availableCopies <= 0 ? 'out-of-stock' : '' ?>">
							<span class="status-dot"></span>
							<?php if ($availableCopies > 0): ?>
								Còn <?= $availableCopies ?>/<?= $totalCopies ?> bản
							<?php else: ?>
								Hết bản
							<?php endif; ?>
						</span>

						<?php if ($isBorrowed): ?>
							<button type="button" class="borrow-button" disabled>
								<i class="bi bi-bookmark-check"></i> Đang mượn
							</button>
						<?php elseif ($availableCopies <= 0): ?>
							<button type="button" class="borrow-button" disabled>
								<i class="bi bi-bookmark-plus"></i> Hết bản
							</button>
						<?php elseif (!empty($currentUser)): ?>
							<form action="/borrow/request" method="post" style="margin: 0;">
								<input type="hidden" name="bookId" value="<?= $bookId ?>" />
								<button type="submit" class="borrow-button">
									<i class="bi bi-bookmark-plus"></i> Mượn sách
								</button>
							</form>
						<?php else: ?>
							<a href="../auth/login.php" class="borrow-button">
								<i class="bi bi-bookmark-plus"></i> Mượn sách
							</a>
						<?php endif; ?>
					</div>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
<?php endif; ?>
				<div class="catalog-end">
					<span></span> Bạn đã xem tất cả [PLACEHOLDER: fn:length(books)] cuốn sách <span></span>
				</div>
			

			<!-- PLACEHOLDER: iftest="[PLACEHOLDER: empty books]" -->
				<div class="d-flex flex-column align-items-center justify-content-center text-center gap-3 p-5 text-secondary card p-4">
					<i class="bi bi-search"></i>
					<h3>Không tìm thấy sách nào</h3>
					<p>Thử một từ khóa khác hoặc xóa bộ lọc.</p>
					<!-- PLACEHOLDER: iftest="[PLACEHOLDER: not empty keyword or not empty selectedCat or availableOnly]" -->
						<a href="../books/index.php"
							class="btn btn-outline-secondary"> Xóa bộ lọc </a>
					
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
					<div class="alert alert-primary d-flex align-items-center gap-2 mb-4">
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
  //var ctxPath = '[PLACEHOLDER: pageContext.request.contextPath]';
  //var isLoggedIn = [PLACEHOLDER: sessionScope.currentUser != null];
  //var canManageBooks = [PLACEHOLDER: sessionScope.currentUser != null and sessionScope.currentUser.canManage()];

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
      actionContainer.innerHTML = '<button type="button" class="btn btn-primary" disabled style="flex:1;"><i class="bi bi-bookmark-check"></i> Bạn đang mượn cuốn sách này</button>';
    } else if (available <= 0) {
      actionContainer.innerHTML = '<button type="button" class="btn btn-primary" disabled style="flex:1;"><i class="bi bi-bookmark-plus"></i> Tạm hết bản</button>';
    } else if (isLoggedIn) {
      actionContainer.innerHTML = '<form action="' + ctxPath + '/borrow/request" method="post" style="flex:1;display:flex;margin:0;">' +
        '<input type="hidden" name="bookId" value="' + id + '"/>' +
        '<button type="submit" class="btn btn-primary" style="width:100%;"><i class="bi bi-bookmark-plus"></i> Mượn sách ngay</button>' +
        '</form>';
    } else {
      actionContainer.innerHTML = '<a href="' + ctxPath + '/login" class="btn btn-primary" style="flex:1;"><i class="bi bi-box-arrow-in-right"></i> Đăng nhập để mượn sách</a>';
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

		<footer class="bg-white border-top d-flex align-items-center justify-content-between gap-4 mt-auto py-4 px-4 small text-secondary">
			<div>
				<span><i class="bi bi-book-half"></i> Thư Viện Sách</span>
				<p>Kết nối tri thức. Nuôi dưỡng tương lai.</p>
			</div>
			<p class="mb-0">Nhóm: Dương, Minh Hiếu, Khang</p>
			<span class="footer-year">© 2026 Thư Viện Sách</span>
		</footer>
	</div>
	<script src="../public/js/scripts.js"></script>
</body>
</html>
