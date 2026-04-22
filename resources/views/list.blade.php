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
                <button class="category {{ !isset($category) ? 'active' : '' }}">Tất cả</button>
            </a>
            @foreach ($categories as $cat)
                <a href="{{ route('category.show', $cat->id) }}">
                    <button class="category {{ isset($category) && $category->id == $cat->id ? 'active' : '' }}">
                        {{ $cat->name }}
                    </button>
                </a>
            @endforeach
        </div>
    </div>

    <section class="news-list-section">

        @if (isset($category))
            <div class="lists-header">
                <h3>{{ $category->name }}</h3>
            </div>
        @endif

        @forelse ($posts as $post)
            <a href="{{ route('post.show', $post->id) }}" class="list-item-container">
                <div class="image-box" style="position: relative;">
                    <img src="{{ $post->thumbnail }}" alt="{{ $post->title }}">
                    <i class="fa-regular fa-heart heart-icon like-btn {{ $post->likePosts->contains(auth()->id()) ? 'liked' : '' }}"
                        data-post-id="{{ $post->id }}"></i>
                </div>
                <div class="list-content">
                    <h4>{{ $post->title }}</h4>
                    <p class="list-meta">
                        <span>{{ $post->categories->name ?? '' }}</span>
                        <b>{{ $post->like_posts_count ?? 0 }} lượt thích - {{ $post->users->name ?? '' }} -</b>
                        {{ $post->created_at->format('d/m/Y') }}
                    </p>
                    <p>{{ $post->description ?? $post->content }}</p>
                </div>
            </a>
        @empty
            <p style="text-align:center; padding:40px; color:#888;">Chưa có bài viết nào trong chuyên mục này.</p>
        @endforelse

        <div class="news-title" style="margin-top: 24px;">
            {{ $posts->links() }}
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
                        self.classList.toggle('fa-solid', data.liked);
                        self.classList.toggle('fa-regular', !data.liked);
                    } else if (data.redirect) {
                        window.location.href = data.redirect;
                    }
                });
        });
    });
</script>