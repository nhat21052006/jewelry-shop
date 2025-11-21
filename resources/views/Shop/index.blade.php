    <!DOCTYPE html>
    <html lang="vi">
    <head>
        <meta charset="UTF-8">
        <title>Trang chủ - Jewelry Shop</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">    
        <style>
    .card-img-top {
        width: 100%;
        height: 250px; /* Chiều cao chuẩn cho tất cả sản phẩm */
        object-fit: cover; /* Giữ tỉ lệ hình ảnh và crop nếu cần */
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 0.5rem;
    }

    .card:hover .card-img-top {
        transform: scale(1.05);
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }

    /* Nút hover đẹp hơn */
    .btn-outline-info:hover, .btn-primary:hover, .btn-outline-danger:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 15px rgba(0,0,0,0.2);
        transition: all 0.25s ease;
    }
    </style>

    </head> 
    <body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('shop.index') }}">Jewelry Shop</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-3">
                        <a class="nav-link" href="{{ route('shop.cart') }}">
                            <i class="fa fa-shopping-cart"></i> Giỏ hàng
                            <span class="badge bg-primary" id="cart-count">
                                {{ session('cart') ? count(session('cart')) : 0 }}
                            </span>
                        </a>
                    </li>
                    <li class="nav-item me-3">
                        <a class="nav-link" href="{{ route('shop.wishlist') }}">
                            <i class="fa fa-heart"></i> Yêu thích
                            <span class="badge bg-danger" id="wishlist-count">{{ count(session('wishlist', [])) }}</span>
                        </a>
                    </li>
                    @guest
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Đăng nhập</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Đăng ký</a></li>
                    @else
                        <li class="nav-item"><span class="nav-link">Xin chào, {{ Auth::user()->name }}</span></li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                Đăng xuất
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>
    <!-- Carousel giới thiệu sản phẩm -->
    <div id="featuredProductsCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
    <div class="carousel-inner">
        @foreach($featuredProducts as $index => $product)
        <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
        <img src="{{ asset($product->image_url) }}" class="d-block w-100" style="height: 400px; object-fit: cover;" alt="{{ $product->name }}">
        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-2">
            <h5>{{ $product->name }}</h5>
            <p>{{ number_format($product->price, 2) }} $</p>
            <a href="{{ route('shop.product.show', $product->id) }}" class="btn btn-info btn-sm text-white">Xem chi tiết</a>
        </div>
        </div>
        @endforeach
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#featuredProductsCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#featuredProductsCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
        <span class="visually-hidden">Next</span>
    </button>
    </div>
    <!-- Toolbar -->
    <div class="container mt-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <h1>Danh sách sản phẩm</h1>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <!-- Tìm kiếm -->
                <form action="{{ route('shop.index') }}" method="GET" class="d-flex">
                    <input type="text" name="search" class="form-control me-2" placeholder="Tìm kiếm sản phẩm..." value="{{ request('search') }}">
                    <button class="btn btn-outline-primary" type="submit">Tìm</button>
                </form>

                <!-- Lọc giá -->
                <form action="{{ route('shop.index') }}" method="GET" class="d-flex">
                    <select name="sort" class="form-select">
                        <option value="">Sắp xếp</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Giá: thấp → cao</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Giá: cao → thấp</option>
                    </select>
                    <button class="btn btn-outline-secondary ms-2" type="submit">Lọc</button>
                </form>

                <!-- Lọc danh mục -->
                <form action="{{ route('shop.index') }}" method="GET" class="d-flex">
                    <select name="category" class="form-select">
                        <option value="">Tất cả danh mục</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    <button class="btn btn-outline-secondary ms-2" type="submit">Lọc</button>
                </form>

                <!-- Thanh toán nhanh -->
                @if(session('cart') && count(session('cart')) > 0)
                    <a href="{{ route('shop.checkout') }}" class="btn btn-success ms-2">
                        Thanh toán nhanh ({{ count(session('cart')) }} sản phẩm)
                    </a>
                @endif
            </div>
        </div>

        <!-- Product Grid -->
        <div class="row">
            @foreach($products as $product)
                <div class="col-md-4">
                    <div class="card mb-4 h-100">
                        <img src="{{ asset($product->image_url) }}" class="card-img-top" alt="{{ $product->name }}">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="card-text">{{ $product->description }}</p>
                                <p class="card-text"><strong>{{ number_format($product->price, 2) }} $</strong></p>
                            </div>
                            <div class="d-flex justify-content-between mt-3">
                                <a href="{{ route('shop.product.show', ['id' => $product->id]) }}" class="btn btn-outline-info">Xem chi tiết</a>
                                <button class="btn btn-primary add-to-cart" data-id="{{ $product->id }}">Thêm vào giỏ</button>
                                <button class="btn btn-outline-danger btn-wishlist" data-id="{{ $product->id }}">
                                    <i class="fa fa-heart {{ in_array($product->id, session('wishlist', [])) ? 'text-danger' : '' }}"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div> 

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script>
    $(document).ready(function() {
        // Thêm vào giỏ hàng
        $('.add-to-cart').click(function() {
            let id = $(this).data('id');
            $.post('{{ route("shop.addToCart") }}', {_token: '{{ csrf_token() }}', id: id}, function(res) {
                alert('Thêm thành công! Số lượng sản phẩm trong giỏ: ' + res.cart_count);
                $('#cart-count').text(res.cart_count);
                location.reload();
            });
        });

        // Toggle Wishlist
        $('.btn-wishlist').click(function() {
            let id = $(this).data('id');
            let icon = $(this).find('i');

            $.post('{{ route("shop.addToWishlist") }}', {_token: '{{ csrf_token() }}', id: id}, function(res) {
                icon.toggleClass('text-danger');
                $('#wishlist-count').text(res.wishlist_count);
            });
        });
    });
    </script>

    <!-- Footer -->
    <footer class="bg-light mt-12 py-4 border-top">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <h5>Về chúng tôi</h5>
                    <p>Cửa hàng trang sức cao cấp, mang lại sản phẩm chất lượng và dịch vụ tốt nhất.</p>
                </div>
                <div class="col-md-3">
                    <h5>Danh mục</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Vòng cổ</a></li>
                        <li><a href="#">Nhẫn</a></li>
                        <li><a href="#">Bông tai</a></li>
                        <li><a href="#">Vòng tay</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Liên hệ</h5>
                    <ul class="list-unstyled">
                        <li>Email: support@example.com</li>
                        <li>Điện thoại: 0123 456 789</li>
                        <li>Địa chỉ: Hà Nội, Việt Nam</li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Theo dõi</h5>
                    <ul class="list-unstyled d-flex gap-2">
                        <li><a href="#">Facebook</a></li>
                        <li><a href="#">Instagram</a></li>
                        <li><a href="#">TikTok</a></li>
                    </ul>
                </div>
            </div>
            <div class="text-center mt-3">
                &copy; {{ date('Y') }} Jewelry Shop. All rights reserved.
            </div>
        </div>
    </footer>

    </body>
    </html>
