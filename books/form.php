



<!DOCTYPE html>
<html lang="vi" data-bs-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>[PLACEHOLDER: pageTitle]—Thư Viện Sách</title>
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
				<i class="bi bi-house-door"></i> <span>/</span> <a
					href="../books/index.php">Sách</a> <span>/</span>
				<span>[PLACEHOLDER: empty book.id ? 'Thêm sách mới' : 'Cập nhật sách']</span>
			</div>

			<div class="d-flex justify-content-between align-items-center gap-3 mb-4">
				<div>
					<div class="eyebrow">QUẢN LÝ KHO SÁCH</div>
					<h1>[PLACEHOLDER: empty book.id ? 'Thêm sách mới' : 'Cập nhật thông tin sách']</h1>
					<p>Bổ sung và cập nhật những trang sách mới cho thư viện.</p>
				</div>
				<a href="../books/index.php"
					class="btn btn-outline-secondary"> <i class="bi bi-arrow-left"></i> Quay
					lại kho sách
				</a>
			</div>

			<div
				style="display:grid;grid-template-columns:[PLACEHOLDER: not empty book.id ? '1.35fr 0.85fr' : 'minmax(0, 680px)'];gap:24px;align-items:start;">
				<section class="card p-4">
					<div class="modal-heading">
						<span class="eyebrow">THÔNG TIN SÁCH</span>
						<h2>[PLACEHOLDER: empty book.id ? 'Nhập thông tin sách mới' : book.title]</h2>
						<p>Điền đầy đủ các trường bắt buộc được đánh dấu (*).</p>
					</div>

					
					<form action="[PLACEHOLDER: action]" method="post" class="d-flex flex-column gap-3">
						<label class="d-flex flex-column gap-2 small"> Tiêu đề <span>*</span> <input class="form-control" type="text"
							name="title" required value="[PLACEHOLDER: fn:escapeXml(book.title)]"
							placeholder="Nhập tên sách" />
						</label> <label class="d-flex flex-column gap-2 small"> Tác giả <span>*</span> <input class="form-control" type="text"
							name="author" required value="[PLACEHOLDER: fn:escapeXml(book.author)]"
							placeholder="Nhập tên tác giả" />
						</label>

						<div class="row row-cols-1 row-cols-md-2 g-3">
							<label class="d-flex flex-column gap-2 small"> Thể loại / Danh mục <input class="form-control" type="text"
								name="category" value="[PLACEHOLDER: fn:escapeXml(book.category)]"
								placeholder="Văn học, Kỹ năng sống, CNTT..." />
							</label> <label class="d-flex flex-column gap-2 small"> Số lượng bản <span>*</span> <input class="form-control" type="number"
								name="totalCopies" required min="1"
								value="[PLACEHOLDER: empty book.totalCopies ? 1 : book.totalCopies]" />
							</label>
						</div>

						<label class="d-flex flex-column gap-2 small"> Đường dẫn ảnh bìa <input class="form-control" type="url" name="imagePath"
							value="[PLACEHOLDER: fn:escapeXml(book.imagePath)]"
							placeholder="https://example.com/book-cover.jpg" />
							<small class="field-help">Để trống để sử dụng bìa mặc định hiển thị tên sách và tác giả.</small>
						</label>

						<div class="row row-cols-1 row-cols-md-2 g-3">
							<label class="d-flex flex-column gap-2 small"> Nhà xuất bản <input class="form-control" type="text" name="publisher"
								value="[PLACEHOLDER: fn:escapeXml(book.publisher)]"
								placeholder="NXB Trẻ, NXB Tri Thức..." />
							</label> <label class="d-flex flex-column gap-2 small"> Năm xuất bản <input class="form-control" type="number"
								name="publishYear" value="[PLACEHOLDER: book.publishYear]"
								placeholder="2026" />
							</label>
						</div>

						<label class="d-flex flex-column gap-2 small"> Mô tả <textarea class="form-control" name="description" rows="4"
								placeholder="Giới thiệu ngắn về cuốn sách...">[PLACEHOLDER: book.description]</textarea>
						</label>

						<div class="d-flex justify-content-end gap-2 mt-3">
							<a href="../books/index.php"
								class="btn btn-outline-secondary">Hủy</a>
							<button type="submit" class="btn btn-primary">
								<i class="bi bi-check-lg"></i> Lưu sách
							</button>
						</div>
					</form>
				</section>

				<!-- PLACEHOLDER: iftest="[PLACEHOLDER: not empty book.id]" -->
					<section class="card p-4">
						<div class="modal-heading">
							<span class="eyebrow">HÌNH ẢNH MINH HỌA</span>
							<h2>Ảnh bìa sách</h2>
							<p>Tải lên ảnh bìa thực tế hoặc sử dụng bìa nghệ thuật mặc
								định của thư viện.</p>
						</div>

						<div
							style="margin-bottom: 20px; border-radius: 10px; overflow: hidden; border: 1px solid var(--border);">
							<!-- PLACEHOLDER: choose -->
								<!-- PLACEHOLDER: whentest="[PLACEHOLDER: book.hasCover]" -->
									<img
										src="[PLACEHOLDER: pageContext.request.contextPath]/books/[PLACEHOLDER: book.id]/cover"
										class="book-cover-img" style="height: 260px;" alt="Ảnh bìa" />
								
								<!-- PLACEHOLDER: otherwise -->
									<div class="book-cover forest" style="height: 240px;">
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
										<div class="cover-publisher">TỦ SÁCH TRI THỨC</div>
									</div>
								
							
						</div>

						<form
							action="[PLACEHOLDER: pageContext.request.contextPath]/books/[PLACEHOLDER: book.id]/cover"
							method="post" enctype="multipart/form-data" class="d-flex flex-column gap-3">
							<label class="upload-field d-flex flex-column gap-2 small"> <i class="bi bi-image"></i>
								<span>Chọn file ảnh bìa mới</span> <input class="form-control" type="file"
								name="file" accept="image/*" required /> <small>Định
									dạng JPG, PNG, WEBP</small>
							</label>
							<button type="submit" class="btn btn-primary" style="width: 100%;">
								<i class="bi bi-cloud-arrow-up"></i> [PLACEHOLDER: book.hasCover ? 'Đổi ảnh bìa' : 'Tải ảnh bìa lên']
							</button>
						</form>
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
	<script src="../public/js/scripts.js"></script>
</body>
</html>
