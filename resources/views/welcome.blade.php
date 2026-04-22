@include('layout.head')

<body class="antialiased">
    <div class="slider-container">

        <div class="slides">
            <img src="https://cdn.apartmenttherapy.info/image/upload/f_auto,q_auto:eco,c_fit,w_730,h_487/at/style/2024-09/color-analysis/color-analysis-5"
                class="slide">
            <img src="https://cdn.apartmenttherapy.info/image/upload/f_auto,q_auto:eco,c_fit,w_730,h_487/at/style/2024-09/color-analysis/color-analysis-5"
                class="slide">
            <img src="https://cdn.apartmenttherapy.info/image/upload/f_auto,q_auto:eco,c_fit,w_730,h_487/at/style/2024-09/color-analysis/color-analysis-5"
                class="slide">
        </div>

        <div class="dots">
            <span>.</span>
            <span>.</span>
            <span>.</span>
        </div>

    </div>


    <div class="category-section">
        <div class="category-container">
            <a href="{{ route('home') }}">
                <button class="category active">Tất cả</button>
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('category.show', $category->id) }}">
                    <button class="category">
                        {{ $category->name }}
                    </button>
                </a>
            @endforeach
        </div>
    </div>
    <section class="news-section">
        <div class="news-title">
            <i class="fa-solid fa-newspaper"></i>
            <h2>Tin tức</h2>
        </div>
        <div class="news-container">
            @if ($featuredPosts->isNotEmpty())
                @php $mainPost = $featuredPosts->first(); @endphp
                <div class="news-main">
                    <a href="{{ route('post.show', $mainPost->id) }}">
                        <div class="image-box">
                            <img src="{{ $mainPost->thumbnail }}" alt="{{ $mainPost->title }}">
                            <i class="fa-regular fa-heart heart-icon like-btn {{ $mainPost->likePosts->contains(auth()->id()) ? 'liked' : '' }}"
                                data-post-id="{{ $mainPost->id }}"></i>
                        </div>
                        <div class="news-main-text">
                            <h3>{{ $mainPost->title }}</h3>
                            <p class="list-meta">
                                <span>{{ $mainPost->categories->name ?? '' }}</span>
                                <b>{{ $mainPost->like_posts_count }} lượt thích - {{ $mainPost->users->name ?? '' }} -</b>
                                {{ $mainPost->created_at->format('d/m/Y') }}
                            </p>
                            <p>{{ $mainPost->description ?? $mainPost->content }}</p>
                        </div>
                    </a>
                </div>
            @endif
            <div class="news-side">
                @foreach ($featuredPosts->skip(1) as $sidePost)
                    <div class="news-item">
                        <a href="{{ route('post.show', $sidePost->id) }}">
                            <div class="image-box">
                                <img src="{{ $sidePost->thumbnail }}" alt="{{ $sidePost->title }}">
                                <i class="fa-regular fa-heart heart-icon like-btn" data-post-id="{{ $sidePost->id }}"></i>
                            </div>
                            <h3>{{ $sidePost->title }}</h3>
                            <p class="list-meta">
                                <span>{{ $sidePost->categories->name ?? '' }}</span>
                                <b>{{ $sidePost->like_posts_count }} lượt thích - {{ $sidePost->users->name ?? '' }} -</b>
                                {{ $sidePost->created_at->format('d/m/Y') }}
                            </p>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="video-section">
        <div class="video-header">
            <h3>Video</h3>
            @if($videoCat)
                <a href="{{ route('category.show', $videoCat->id) }}">Xem tất cả</a>
            @endif
        </div>
        <div class="video-container">
            @if ($videoPosts->isNotEmpty())
                @php $mainVideo = $videoPosts->first(); @endphp
                <div class="video-main">
                    <a href="{{ route('post.show', $mainVideo->id) }}">
                        <img src="{{ $mainVideo->thumbnail }}" alt="{{ $mainVideo->title }}">
                        <div class="video-overlay">
                            <h3>{{ $mainVideo->title }}</h3>
                            <p>
                                <b>{{ $mainVideo->like_posts_count }} lượt thích - {{ $mainVideo->users->name ?? '' }} -</b>
                                {{ $mainVideo->created_at->format('d/m/Y') }}
                            </p>
                        </div>
                    </a>
                </div>
                <div class="video-side">
                    @foreach ($videoPosts->skip(1) as $videoItem)
                        <div class="video-item">
                            <a href="{{ route('post.show', $videoItem->id) }}">
                                <img src="{{ $videoItem->thumbnail }}" alt="{{ $videoItem->title }}">
                                <h3>{{ $videoItem->title }}</h3>
                                <p class="list-meta">
                                    <b style="font-size:12px">{{ $videoItem->like_posts_count }} lượt thích -</b>
                                    {{ $videoItem->created_at->format('d/m/Y') }}
                                </p>
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="news-list-section">
        <div class="lists-header">
            <h3>Danh sách tin</h3>
        </div>

        @forelse ($latestPosts as $post)
            <a href="{{ route('post.show', $post->id) }}" class="list-item-container">
                <img src="{{ $post->thumbnail }}" alt="{{ $post->title }}">
                <div class="list-content">
                    <h4>{{ $post->title }}</h4>
                    <p class="list-meta">
                        <span>{{ $post->categories->name ?? '' }}</span>
                        <b>{{ $post->like_posts_count }} lượt thích - {{ $post->users->name ?? '' }} -</b>
                        {{ $post->created_at->format('d/m/Y') }}
                    </p>
                    <p>{{ $post->description ?? $post->content }}</p>
                </div>
            </a>
        @empty
            <p style="text-align:center; padding:40px; color:#888;">Chưa có bài viết nào.</p>
        @endforelse

        <div class="news-title">
            {{ $latestPosts->appends(request()->query())->links() }}
            <!-- phân trang -->
        </div>
    </section>

</body>

</html>

<script>
    document.querySelectorAll('.like-btn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            var postId = this.dataset.postId;
            var self = this;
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
                        self.classList.toggle('liked', data.liked);
                    } else if (data.redirect) {
                        window.location.href = data.redirect;
                    }
                });
        });
    });
</script>