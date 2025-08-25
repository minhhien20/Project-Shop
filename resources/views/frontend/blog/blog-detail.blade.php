@extends('frontend.layout.no-side')

@section('content')
<section>
    <style>
        .blog-detail-title {
            font-size: 32px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        .blog-detail-meta {
            font-size: 14px;
            color: #777;
            margin-bottom: 20px;
            display: flex;
        }

        .blog-detail-content p {
            margin-bottom: 20px;
        }

        .rate {
            margin-left: 10px;
        }

        .blog-navigation {
            display: flex;
            justify-content: end;
        }

        .blog-navigation a {
            min-width: 70px;
            text-align: center;
            padding: 8px 16px;
            margin-right: 10px;
            background-color: #f5f5f0;
            border: none;
            font-weight: bold;
            transition: 0.2s;
            text-decoration: none;
        }

        .blog-navigation a:hover {
            background-color: #e0e0d1;
            text-decoration: none;
        }

        .reply-list {
            padding-left: 20px;
        }

        .rounded-circle {
            border-radius: 50%;
            object-fit: cover;
        }
    </style>
    <div class="container">
        <div class="row">
            <div class="col-sm-3">
                <div class="left-sidebar">
                    <h2>Category</h2>
                    <div class="panel-group category-products" id="accordian"><!--category-productsr-->
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title">
                                    <a data-toggle="collapse" data-parent="#accordian" href="#sportswear">
                                        <span class="badge pull-right"><i class="fa fa-plus"></i></span>
                                        Sportswear
                                    </a>
                                </h4>
                            </div>
                            <div id="sportswear" class="panel-collapse collapse">
                                <div class="panel-body">
                                    <ul>
                                        <li><a href="">Nike </a></li>
                                        <li><a href="">Under Armour </a></li>
                                        <li><a href="">Adidas </a></li>
                                        <li><a href="">Puma</a></li>
                                        <li><a href="">ASICS </a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title">
                                    <a data-toggle="collapse" data-parent="#accordian" href="#mens">
                                        <span class="badge pull-right"><i class="fa fa-plus"></i></span>
                                        Mens
                                    </a>
                                </h4>
                            </div>
                            <div id="mens" class="panel-collapse collapse">
                                <div class="panel-body">
                                    <ul>
                                        <li><a href="">Fendi</a></li>
                                        <li><a href="">Guess</a></li>
                                        <li><a href="">Valentino</a></li>
                                        <li><a href="">Dior</a></li>
                                        <li><a href="">Versace</a></li>
                                        <li><a href="">Armani</a></li>
                                        <li><a href="">Prada</a></li>
                                        <li><a href="">Dolce and Gabbana</a></li>
                                        <li><a href="">Chanel</a></li>
                                        <li><a href="">Gucci</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title">
                                    <a data-toggle="collapse" data-parent="#accordian" href="#womens">
                                        <span class="badge pull-right"><i class="fa fa-plus"></i></span>
                                        Womens
                                    </a>
                                </h4>
                            </div>
                            <div id="womens" class="panel-collapse collapse">
                                <div class="panel-body">
                                    <ul>
                                        <li><a href="">Fendi</a></li>
                                        <li><a href="">Guess</a></li>
                                        <li><a href="">Valentino</a></li>
                                        <li><a href="">Dior</a></li>
                                        <li><a href="">Versace</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title"><a href="#">Kids</a></h4>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title"><a href="#">Fashion</a></h4>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title"><a href="#">Households</a></h4>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title"><a href="#">Interiors</a></h4>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title"><a href="#">Clothing</a></h4>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title"><a href="#">Bags</a></h4>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title"><a href="#">Shoes</a></h4>
                            </div>
                        </div>
                    </div><!--/category-products-->

                    <div class="brands_products"><!--brands_products-->
                        <h2>Brands</h2>
                        <div class="brands-name">
                            <ul class="nav nav-pills nav-stacked">
                                <li><a href=""> <span class="pull-right">(50)</span>Acne</a></li>
                                <li><a href=""> <span class="pull-right">(56)</span>Grüne Erde</a></li>
                                <li><a href=""> <span class="pull-right">(27)</span>Albiro</a></li>
                                <li><a href=""> <span class="pull-right">(32)</span>Ronhill</a></li>
                                <li><a href=""> <span class="pull-right">(5)</span>Oddmolly</a></li>
                                <li><a href=""> <span class="pull-right">(9)</span>Boudestijn</a></li>
                                <li><a href=""> <span class="pull-right">(4)</span>Rösch creative culture</a></li>
                            </ul>
                        </div>
                    </div><!--/brands_products-->

                    <div class="price-range"><!--price-range-->
                        <h2>Price Range</h2>
                        <div class="well">
                            <input type="text" class="span2" value="" data-slider-min="0" data-slider-max="600" data-slider-step="5" data-slider-value="[250,450]" id="sl2"><br />
                            <b>$ 0</b> <b class="pull-right">$ 600</b>
                        </div>
                    </div><!--/price-range-->

                    <div class="shipping text-center"><!--shipping-->
                        <img src="images/home/shipping.jpg" alt="" />
                    </div><!--/shipping-->
                </div>
            </div>
            <div class="col-sm-9">
                <section class="blog-detail-container">
                    <h1 class="blog-detail-title">{{ $blog->title }}</h1>
                    <div class="blog-detail-meta">
                        <div class="group-inf">
                            <i class="fa fa-user"></i> {{ $blog->author ?? 'Admin' }} |
                            <i class="fa fa-calendar"></i> {{ $blog->created_at->format('d/m/Y') }} |
                            <i class="fa fa-clock-o"></i> {{ $blog->created_at->format('H:i') }}
                        </div>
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
            <img class="blog-detail-image" src="{{ asset('upload/admin/blog/' . ($blog->image ?? 'default.jpg')) }}" alt="{{ $blog->title }}">
            <div class="blog-detail-content">
                {!! $blog->content !!}
            </div>
            <div class="blog-navigation">
                @if ($previous)
                <a href="{{ route('frontend.member.blog-detail', $previous->id) }}" class="btn btn-light text-dark fw-bold shadow-sm">
                    PRE
                </a>
                @endif

                @if ($next)
                <a href="{{ route('frontend.member.blog-detail', $next->id) }}" class="btn btn-light text-dark fw-bold shadow-sm">
                    NEXT
                </a>
                @endif
            </div>
            <div class="blog-comments mt-5">
                <h4>Bình luận</h4>
                <div id="comment-list">
                    @foreach ($blog->comments->where('parent_id', null) as $comment)
                    <div class="comment-item border-bottom pb-2 mb-3 d-flex gap-2" data-id="{{ $comment->id }}">
                        <img src="{{ $comment->user->avatar_url ?? asset('images/default-avatar.png') }}" width="40" height="40" class="rounded-circle" alt="Avatar">

                        <div>
                            <strong>{{ $comment->user->name ?? 'Ẩn danh' }}</strong> ·
                            <small>{{ $comment->created_at->format('d/m/Y H:i') }}</small>
                            <p>{{ $comment->content }}</p>
                            <a href="#" class="reply-btn text-primary" data-id="{{ $comment->id }}">Trả lời</a>

                            {{-- Danh sách reply --}}
                            <div class="reply-list">
                                @foreach ($comment->replies as $reply)
                                <div class="ms-4 mt-2 border-start ps-3 d-flex gap-2">
                                    <img src="{{ $reply->user->avatar_url ?? asset('images/default-avatar.png') }}" width="35" height="35" class="rounded-circle">
                                    <div>
                                        <strong>{{ $reply->user->name ?? 'Ẩn danh' }}</strong> ·
                                        <small>{{ $reply->created_at->format('d/m/Y H:i') }}</small>
                                        <p>{{ $reply->content }}</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            {{-- Form reply --}}
                            <form class="reply-form mt-2" style="display: none;">
                                @csrf
                                <input type="hidden" name="blog_id" value="{{ $blog->id }}">
                                <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                <textarea name="content" rows="2" class="form-control" placeholder="Nhập trả lời..."></textarea>
                                <button type="submit" class="btn btn-sm btn-primary mt-1">Gửi</button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Form comment gốc --}}
                <form id="comment-form" class="mt-4">
                    @csrf
                    <input type="hidden" name="blog_id" value="{{ $blog->id }}">
                    <input type="hidden" name="parent_id" id="parent_id" value="">
                    <div class="form-group">
                        <textarea name="content" rows="3" class="form-control" placeholder="Nhập bình luận..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary mt-2">Gửi bình luận</button>
                </form>
                @auth

                @else
                <p class="mt-4">Bạn cần <a href="{{ route('frontend.member.login') }}">đăng nhập</a> để bình luận.</p>
                @endauth

</section>
</div> <!-- end col-sm-9 -->
</div> <!-- end row -->
</div> <!-- end container -->
</section>



</div>
</div>
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
<script>
    $(document).ready(function() {
        // =================== JS đánh giá sao ====================
        // Tìm phần tử .vote (chỉ có 1 vì là trang chi tiết blog)
        const voteBox = document.querySelector(".vote");
        if (!voteBox) return;

        // Lấy tất cả các ngôi sao trong phần vote
        const stars = voteBox.querySelectorAll(".ratings_stars");

        // Lấy ID của bài viết từ thuộc tính data-id
        const id_blog = voteBox.dataset.id;

        // Lấy phần tử hiển thị điểm trung bình (bên phải sao)
        const rateNp = voteBox.querySelector(".rate-np");

        stars.forEach(star => {

            star.addEventListener("mouseenter", function() {
                const value = parseInt(this.dataset.value); // Giá trị ngôi sao đang di chuột vào
                stars.forEach(s => {
                    s.classList.remove("ratings_hover");
                    if (parseInt(s.dataset.value) <= value) {
                        s.classList.add("ratings_hover");
                    }
                });
            });

            star.addEventListener("mouseleave", function() {
                // Gỡ màu hover của tất cả sao
                stars.forEach(s => s.classList.remove("ratings_hover"));
            });
            // Khi click vào 1 sao (đánh giá)
            star.addEventListener("click", function() {
                const value = this.querySelector("input").value;
                const isLoggedIn = "{{ Auth::check() ? 'true' : 'false' }}";

                if (isLoggedIn === 'true') {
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
                        success: function(res) {
                            alert("Đánh giá thành công: " + value + " sao");
                            // Tô lại các sao được đánh giá (từ 1 đến sao vừa chọn)
                            stars.forEach(s => {
                                s.classList.remove("ratings_over");
                                if (parseInt(s.dataset.value) <= value) {
                                    s.classList.add("ratings_over");
                                }
                            });
                            // Cập nhật điểm trung bình mới được server trả về
                            rateNp.textContent = res.average;
                        },
                        error: function() {
                            alert("Lỗi khi đánh giá. Vui lòng thử lại.");
                        }
                    });
                } else {
                    alert("Bạn cần đăng nhập để đánh giá!");
                }
            });
        });
        // ================== End JS đánh giá sao ===================
        // =================== JS Comment ====================
        $('#comment-form').submit(function(e) {
            e.preventDefault();

            const content = $(this).find('textarea[name="content"]').val().trim();
            const blogId = $(this).find('input[name="blog_id"]').val();
            const parentId = $(this).find('#parent_id').val();
            const token = $(this).find('input[name="_token"]').val();

            if (!content) {
                alert('Vui lòng nhập nội dung bình luận.');
                return;
            }

            $.ajax({
                url: "{{ route('member.blog-comment.ajax') }}",
                method: "POST",
                headers: {
                    'X-CSRF-TOKEN': token
                },
                data: {
                    _token: token,
                    blog_id: blogId,
                    parent_id: parentId,
                    content: content
                },
                dataType: "json",
                success: function(res) {
                    if (res.comment) {
                        const c = res.comment;
                        const avatar = c.user?.avatar ?
                            `/upload/user/avatar/${c.user.avatar}` :
                            "{{ asset('/upload/user/avatar/default-avatar.png') }}";

                        const html = parentId ?
                            `
                        <div class="ms-4 mt-2 border-start ps-3 d-flex gap-2">
                            <img src="${avatar}" width="35" height="35" class="rounded-circle" alt="Avatar">
                            <div>
                                <strong>${c.user?.name ?? 'Ẩn danh'}</strong> · 
                                <small>${new Date(c.created_at).toLocaleString()}</small>
                                <p>${c.content}</p>
                            </div>
                        </div>
                    ` :
                            `
                        <div class="comment-item border-bottom pb-2 mb-3 d-flex gap-2" data-id="${c.id}">
                            <img src="${avatar}" width="35" height="35" class="rounded-circle" alt="Avatar">
                            <div>
                                <strong>${c.user?.name ?? 'Ẩn danh'}</strong> · 
                                <small>${new Date(c.created_at).toLocaleString()}</small>
                                <p>${c.content}</p>
                                <a href="#" class="reply-btn text-primary" data-id="${c.id}">Trả lời</a>
                                <div class="reply-list"></div>
                                <form class="reply-form mt-2" style="display:none;">
                                    @csrf
                                    <input type="hidden" name="blog_id" value="{{ $blog->id }}">
                                    <input type="hidden" name="parent_id" value="${c.id}">
                                    <textarea name="content" rows="2" class="form-control" placeholder="Nhập trả lời..."></textarea>
                                    <button type="submit" class="btn btn-sm btn-primary mt-1">Gửi</button>
                                </form>
                            </div>
                        </div>
                    `;

                        if (parentId) {
                            const parent = $(`[data-id="${parentId}"]`);
                            parent.find('.reply-list').append(html);
                            parent.find('.reply-form').hide(); // Ẩn form reply sau khi gửi
                        } else {
                            $('#comment-list').append(html);
                        }

                        // Reset form comment gốc
                        $('#comment-form')[0].reset();
                        $('#parent_id').val('');
                    }
                }
            });
        });

        // Khi bấm "Trả lời"
        $(document).on('click', '.reply-btn', function(e) {
            e.preventDefault();
            const commentItem = $(this).closest('.comment-item');

            const replyForm = commentItem.find('.reply-form');
            if (replyForm.is(':visible')) {
                replyForm.hide();
            } else {
                // Ẩn tất cả form reply khác
                $('.reply-form').not(replyForm).hide();
                // Hiện form reply của comment này
                replyForm.show().find('textarea').focus();
            }
        });

        // Submit form reply
        $(document).on('submit', '.reply-form', function(e) {
            e.preventDefault();

            const form = $(this);
            const content = form.find('textarea[name="content"]').val().trim();
            const blogId = form.find('input[name="blog_id"]').val();
            const parentId = form.find('input[name="parent_id"]').val();
            const token = form.find('input[name="_token"]').val();

            if (!content) {
                alert('Vui lòng nhập nội dung.');
                return;
            }

            $.ajax({
                url: "{{ route('member.blog-comment.ajax') }}",
                method: "POST",
                headers: {
                    'X-CSRF-TOKEN': token
                },
                data: {
                    _token: token,
                    blog_id: blogId,
                    parent_id: parentId,
                    content: content
                },
                dataType: "json",
                success: function(res) {
                    if (res.comment) {
                        const c = res.comment;
                        const avatar = c.user?.avatar ?
                            `/upload/user/avatar/${c.user.avatar}` :
                            "{{ asset('/upload/user/avatar/default-avatar.png') }}";

                        const replyHtml = `
                            <div class="ms-4 mt-2 border-start ps-3 d-flex gap-2">
                                <img src="${avatar}" width="35" height="35" class="rounded-circle" alt="Avatar">
                                <div>
                                    <strong>${c.user?.name ?? 'Ẩn danh'}</strong> · 
                                    <small>${new Date(c.created_at).toLocaleString()}</small>
                                    <p>${c.content}</p>
                                </div>
                            </div>
                        `;

                        // Thêm vào reply-list của comment cha
                        form.closest('.comment-item').find('.reply-list').append(replyHtml);

                        // Reset nội dung textarea để có thể reply tiếp
                        form.find('textarea[name="content"]').val('');
                    }
                }
            });
        });
        // =================== End JS Comment ====================
    });
</script>


@endsection