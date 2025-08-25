@extends('frontend.layout.no-side')
@section('content')
<section>
	<style>
		.pagination {
			display: flex;
			justify-content: end;
			padding: 15px 0;
		}

		.page-item {
			margin: 0 5px;
		}

		.page-link {
			color: #fe980f;
			background-color: #fff;
			border: 1px solid #ddd;
			padding: 8px 14px;
			transition: 0.3s;
		}

		.page-link:hover {
			background-color: #fe980f;
			color: white;
			text-decoration: none;
			border-color: #fe980f;
		}

		.page-item.active .page-link {
			background-color: #fe980f;
			color: white;
			border-color: #fe980f;
		}
	</style>
	<div class="container">
		<div class="row">
			<div class="col-sm-3">
				@include('frontend.layout.left-sidebar')
			</div>
			<div class="col-sm-9">
				<div class="blog-post-area">
					<h2 class="title text-center">Latest From our Blog</h2>

					@foreach ($blogs as $blog)
					<div class="single-blog-post">
						<h3>{{ $blog->title }}</h3>
						<div class="post-meta">
							<ul>
								<li><i class="fa fa-user"></i>{{ $blog->author ?? 'Admin' }}</li>
								<li><i class="fa fa-clock-o"></i>{{ $blog->created_at->format('h:i a') }}</li>
								<li><i class="fa fa-calendar"></i>{{ $blog->created_at->format('M d, Y') }}</li>
							</ul>
							<div class="rate">
								<div class="vote" data-id="{{ $blog->id }}">
									@for ($i = 1; $i <= 5; $i++)
										<div class="ratings_stars {{ round($blog->avg_rate ?? 0) >= $i ? 'ratings_over' : '' }}" data-value="{{ $i }}">
										<input type="hidden" value="{{ $i }}">
									</div>
									@endfor
								<span class="rate-np">{{ round($blog->avg_rate ?? 0, 1) }}</span>
							</div>
						</div>
					</div>

					<a href="">
						<img src="{{ asset('upload/admin/blog/' . ($blog->image ?? 'default.jpg')) }}" alt="{{ $blog->title }}">
					</a>
					<p>{{ $blog->description }}</p>
					<a class="btn btn-primary" href="{{ route('frontend.member.blog-detail', $blog->id) }}">Read More</a>
				</div>
				@endforeach
				<div class="d-flex justify-content-end mt-3">
					{!! $blogs->links('pagination::bootstrap-4') !!}
				</div>
			</div>
		</div>
	</div>
	</div>
	<script>
		// Đợi toàn bộ DOM được tải xong
		document.addEventListener("DOMContentLoaded", function() {

			// Lấy tất cả phần tử có class "vote" (mỗi blog 1 vote box)
			const allVotes = document.querySelectorAll(".vote");

			// Lặp qua từng blog vote box
			allVotes.forEach(voteBox => {

				// Lấy danh sách các ngôi sao trong voteBox hiện tại
				const stars = voteBox.querySelectorAll(".ratings_stars");

				// Lấy ID của blog từ thuộc tính data-id
				const id_blog = voteBox.dataset.id;

				// Lấy phần tử hiển thị điểm trung bình (số bên cạnh sao)
				const rateNp = voteBox.querySelector(".rate-np");

				stars.forEach(star => {

					star.addEventListener("mouseenter", function() {
						const value = parseInt(this.dataset.value);

						stars.forEach(s => {
							s.classList.remove("ratings_hover");
							if (parseInt(s.dataset.value) <= value) {
								s.classList.add("ratings_hover");
							}
						});
					});

					// Khi chuột rời khỏi ngôi sao
					star.addEventListener("mouseleave", function() {
						// Gỡ tô màu hover ra
						stars.forEach(s => s.classList.remove("ratings_hover"));
					});

					// Khi click vào 1 ngôi sao
					star.addEventListener("click", function() {
						const value = this.querySelector("input").value; // Lấy giá trị của sao (1-5)

						// Kiểm tra đã đăng nhập chưa (Laravel Blade sẽ render true/false)
						const isLoggedIn = "{{ Auth::check() ? 'true' : 'false' }}";

						if (isLoggedIn === 'true') {
							// Gửi AJAX đánh giá nếu đã đăng nhập
							$.ajax({
								url: '{{ route("member.blog-rate.ajax") }}',
								type: 'POST',
								data: {
									id_blog: id_blog,
									rate: value
								},
								headers: {

									'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
								},

								// Nếu đánh giá thành công
								success: function(res) {
									alert("Đánh giá thành công: " + value + " sao");


									stars.forEach(s => {
										s.classList.remove("ratings_over");
										if (parseInt(s.dataset.value) <= value) {
											s.classList.add("ratings_over");
										}
									});

									rateNp.textContent = res.average;
								},

								// Nếu có lỗi khi gửi đánh giá
								error: function() {
									alert("Lỗi khi đánh giá. Vui lòng thử lại.");
								}
							});
						} else {
							// Nếu chưa đăng nhập thì cảnh báo
							alert("Bạn cần đăng nhập để đánh giá!");
						}
					});
				});
			});
		});
	</script>

</section>

@endsection