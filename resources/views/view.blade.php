@include('layout.head')

<body class="antialiased">
    <section class="posts-section">

        <div class="posts-header">
            <a href="{{ url()->previous() }}">
                <i style="font-size: 12px" class="fa-solid fa-chevron-left"></i>
                <p style="color: #d93c23;"> Quay lại</p>
            </a>

            <div class="group-category">
                <h3>Chuyên mục: </h3>
                @if ($post->categories)
                    <a href="{{ route('category.show', $post->categories->id) }}">
                        <button class="btn-category">{{ $post->categories->name }}</button>
                    </a>
                @endif
            </div>

        </div>

        <div class="posts-content">
            <h2>{{ $post->title }}</h2>
        </div>

        <div class="posts-header-meta">
            <p class="list-meta">
                @if ($post->categories)
                    <span>{{ $post->categories->name }}</span>
                @endif
                <b>- {{ $post->users->name ?? 'Ẩn danh' }} -</b>
                {{ $post->created_at->format('d/m/Y') }}
            </p>
            <div class="group-category">
                <a href="#">
                    <button class="btn btn-mail">
                        <i style="font-size: 20px;" class="fa-solid fa-envelope"></i> Gửi mail
                    </button>
                </a>
                <a href="#" target="_blank">
                    <button class="btn btn-share">
                        <i style="font-size: 20px;" class="fa-brands fa-facebook"></i> Chia sẻ
                    </button>
                </a>
                <button id="like-btn" class="btn btn-save {{ $isLiked ? 'liked' : '' }}" data-post-id="{{ $post->id }}">
                    <i style="font-size: 20px;" class="fa-{{ $isLiked ? 'solid' : 'regular' }} fa-heart"></i>
                    Lưu <span id="like-count">({{ $likeCount }})</span>
                </button>
            </div>
        </div>

        <div class="posts-body">
            @if ($post->thumbnail)
                <div class="posts-cover">
                    <img src="{{ $post->thumbnail }}" alt="{{ $post->title }}">
                </div>
            @endif
            <div class="posts-text">
                {!! $post->content !!}
            </div>

            @if ($post->tags)
                <div class="posts-tags">
                    <a href="{{ route('home', ['tag' => $post->tags->id]) }}">
                        <span class="tag-item">#{{ $post->tags->name }}</span>
                    </a>
                </div>
            @endif
        </div>

    </section>

    <section class="news-list-section">
        <div class="posts-header">
            <div class="group-category">
                <p style="font-size: 18px;line-height: 27px;color: #3B4144;"> Tin cùng chuyên mục</p>
                @if ($post->categories)
                    <a href="{{ route('category.show', $post->categories->id) }}">
                        <button class="btn-category" style="width: 116px;height: 29px; font-size: 14px;">
                            {{ $post->categories->name }}
                        </button>
                    </a>
                @endif
            </div>
            @if ($post->categories)
                <a href="{{ route('category.show', $post->categories->id) }}">
                    <p style="font-weight:400;font-size:15px;line-height:22px;color:#3B4144;">Xem tất cả</p>
                </a>
            @endif
        </div>

        @forelse ($relatedPosts as $related)
            <a href="{{ route('post.show', $related->id) }}" class="list-item-container">
                <img src="{{ $related->thumbnail }}" alt="{{ $related->title }}">
                <div class="list-content">
                    <h4>{{ $related->title }}</h4>
                    <p class="list-meta">
                        <span>{{ $related->categories->name ?? '' }}</span>
                        <b>- {{ $related->users->name ?? '' }} -</b>
                        {{ $related->created_at->format('d/m/Y') }}
                    </p>
                    <p>{{ $related->description ?? $related->content }}</p>
                </div>
            </a>
        @empty
            <p class="empty-message">Không có bài viết cùng chuyên mục.</p>
        @endforelse

        <div class="posts-header" style="margin-top: 24px;">
            <p style="font-size: 18px;line-height: 27px;color: #3B4144;"> Tin thịnh hành</p>
            <a href="{{ route('home') }}">
                <p style="font-weight:400;font-size:15px;line-height:22px;color:#3B4144;">Xem tất cả</p>
            </a>
        </div>

        @forelse ($trendingPosts as $trending)
            <a href="{{ route('post.show', $trending->id) }}" class="list-item-container">
                <img src="{{ $trending->thumbnail }}" alt="{{ $trending->title }}">
                <div class="list-content">
                    <h4>{{ $trending->title }}</h4>
                    <p class="list-meta">
                        <span>{{ $trending->categories->name ?? '' }}</span>
                        <b>- {{ $trending->users->name ?? '' }} -</b>
                        {{ $trending->created_at->format('d/m/Y') }}
                    </p>
                    <p>{{ $trending->description ?? $trending->content }}</p>
                </div>
            </a>
        @empty
            <p class="empty-message">Chưa có dữ liệu.</p>
        @endforelse

    </section>

</body>

</html>

<script>
    var likeBtn = document.getElementById('like-btn');
    if (likeBtn) {
        likeBtn.addEventListener('click', function () {
            var postId = this.dataset.postId;
            fetch('/post/' + postId + '/like', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        var icon = likeBtn.querySelector('i');
                        var count = document.getElementById('like-count');
                        if (data.liked) {
                            icon.classList.replace('fa-regular', 'fa-solid');
                            likeBtn.classList.add('liked');
                        } else {
                            icon.classList.replace('fa-solid', 'fa-regular');
                            likeBtn.classList.remove('liked');
                        }
                        count.textContent = '(' + data.count + ')';
                    } else if (data.redirect) {
                        window.location.href = data.redirect;
                    }
                });
        });
    }
</script>