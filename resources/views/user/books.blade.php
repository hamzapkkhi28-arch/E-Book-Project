@extends('mylayout.weblayout')

@section('content')

<style>
    /* 1. Modern Search Bar (Aapka purana wala) */
    .modern-search {
        border-radius: 50px;
        overflow: hidden;
        background: #fff;
        border: 2px solid transparent;
        box-shadow: 0 15px 35px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    .modern-search:focus-within {
        border-color: #3a5a40;
        box-shadow: 0 15px 40px rgba(58, 90, 64, 0.15);
        transform: translateY(-2px);
    }
    .modern-search input {
        background: transparent !important;
        box-shadow: none !important;
        font-weight: 500;
        color: #333;
    }
    .btn-search-custom {
        background-color: #3a5a40;
        color: white;
        border-radius: 0 50px 50px 0 !important;
        padding: 0 35px;
        font-weight: 600;
        letter-spacing: 1px;
        transition: 0.3s;
        border: none;
    }
    .btn-search-custom:hover {
        background-color: #2b4330;
        color: white;
    }

    /* 2. Category Filter Pills (Aapka purana wala) */
    .category-pills-wrap {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: center;
        padding: 20px 0;
    }
    .cat-pill {
        background: #fff;
        border: 1px solid #e5e7eb;
        color: #4b5563;
        padding: 8px 20px;
        border-radius: 30px;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.3s;
        cursor: pointer;
        box-shadow: 0 2px 10px rgba(0,0,0,0.02);
    }
    .cat-pill:hover, .cat-pill.active {
        background: #3a5a40;
        color: #fff;
        border-color: #3a5a40;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(58, 90, 64, 0.2);
    }

    /* 3. Bootstrap Book Card Fixes */
    .book-card-bs {
        border-radius: 15px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: 1px solid #f3f4f6;
    }
    .book-card-bs:hover {
        transform: translateY(-7px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }
    
    /* Image Box Taki stretch na ho */
    .book-img-box {
        height: 260px;
        background-color: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        padding: 15px;
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
    }
    .book-img-box img {
        max-height: 100%;
        max-width: 100%;
        object-fit: contain; /* MAGIC: Image stretch nahi hogi */
        transition: transform 0.4s ease;
    }
    .book-card-bs:hover .book-img-box img {
        transform: scale(1.06);
    }

    .price-badge-bs {
        position: absolute;
        top: 15px;
        right: 15px;
        background-color: #ff6600;
        color: white;
        padding: 6px 15px;
        border-radius: 30px;
        font-weight: bold;
        z-index: 10;
        font-size: 14px;
        box-shadow: 0 4px 10px rgba(255, 102, 0, 0.3);
    }

    .btn-view-bs {
        background-color: #3a5a40;
        color: white;
        border-radius: 25px;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-view-bs:hover {
        background-color: #ff6600;
        color: white;
    }
</style>

<section class="hero-wrap hero-wrap-2" style="background-image: url(website/images/bg_5.jpg);" data-stellar-background-ratio="0.5">
    <div class="overlay" style="background: linear-gradient(135deg, rgba(17, 24, 39, 0.9) 0%, rgba(17, 24, 39, 0.4) 100%);"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
            <div class="col-md-9 ftco-animate mb-0 text-center">
                <p class="breadcrumbs mb-0"><span class="mr-2"><a href="/">Home <i class="fa fa-chevron-right"></i></a></span> <span>Book Store <i class="fa fa-chevron-right"></i></span></p>
                <h1 class="mb-0 bread" style="font-family: 'Playfair Display', serif; font-weight: 700; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">Our Collection</h1>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section bg-light" style="padding-bottom: 80px;">
    
    <div class="container mb-2" style="margin-top: -80px; position: relative; z-index: 10;">
        <div class="row justify-content-center">
            <div class="col-md-9">
                <form action="{{ url('search_books') }}" method="GET" class="search-form">
                    <div class="input-group modern-search">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control border-0" placeholder="Search by Book Title or Author Name..." style="height: 65px; padding-left: 30px; font-size: 16px;">
                        <div class="input-group-append">
                            <button class="btn btn-search-custom" type="submit">
                                <i class="fa fa-search mr-2"></i> Search
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row">
            <div class="col-md-12">
     <div class="category-pills-wrap">
    <a href="{{ url('books') }}" class="cat-pill text-decoration-none {{ request('category') == '' ? 'active' : '' }}">All Books</a>
    
    
    <a href="{{ url('books?category=Business') }}" class="cat-pill text-decoration-none {{ request('category') == 'Business' ? 'active' : '' }}">Business</a>
    
    <a href="{{ url('books?category=Children') }}" class="cat-pill text-decoration-none {{ request('category') == 'Children' ? 'active' : '' }}">Children</a>
    
    <a href="{{ url('books?category=Cooking') }}" class="cat-pill text-decoration-none {{ request('category') == 'Cooking' ? 'active' : '' }}">Cooking</a>
    
    <a href="{{ url('books?category=History') }}" class="cat-pill text-decoration-none {{ request('category') == 'History' ? 'active' : '' }}">History</a>
    
    <a href="{{ url('books?category=Science Fiction') }}" class="cat-pill text-decoration-none {{ request('category') == 'Science Fiction' ? 'active' : '' }}">Science Fiction</a>
</div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-md-5">
        <div class="row">
            
            @forelse ($books as $book)
                <div class="col-md-6 col-lg-3 mb-4 d-flex align-items-stretch">
                    
                    <div class="card book-card-bs shadow-sm w-100 position-relative bg-white">
                        
                        <span class="price-badge-bs">${{ $book->price }}</span>

                        <div class="book-img-box border-bottom">
                            <img src="/book_covers/{{ $book->cover_image }}" alt="{{ $book->title }}">
                        </div>

                        <div class="card-body d-flex flex-column text-center p-4">
                            
                            <h5 class="card-title font-weight-bold mb-2">
                                <a href="{{ url('book_details', $book->id) }}" class="text-dark" style="text-decoration: none; font-size: 18px;">
                                    {{ Str::limit($book->title, 40) }}
                                </a>
                            </h5>
                            
                            <p class="card-text text-muted mb-4" style="font-size: 14px;">
                                <span style="font-size: 12px;" class="text-uppercase mr-1">By</span> <strong>{{ $book->author }}</strong>
                            </p>

                            <a href="{{ url('book_details', $book->id) }}" class="btn btn-view-bs btn-block mt-auto py-2">
                                <i class="fa fa-eye mr-2"></i> View Details
                            </a>
                        </div>
                    </div>
                </div>

            @empty
                <div class="col-md-12 text-center py-5">
                    <div style="background: #fff; padding: 50px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); max-width: 600px; margin: 0 auto;">
                        <img src="https://cdn-icons-png.flaticon.com/512/2748/2748558.png" alt="No Result" style="width: 100px; opacity: 0.4; margin-bottom: 25px;">
                        <h3 style="color: #111827; font-weight: 800;">No Books Found!</h3>
                        <p style="color: #6b7280; font-size: 16px;">We couldn't find any book matching "<strong>{{ request('search') }}</strong>". Try searching with a different keyword.</p>
                        <a href="{{ url('/books') }}" class="btn px-4 py-2 mt-3" style="background: #3a5a40; color: white; border-radius: 30px; font-weight: bold;">
                            <i class="fa fa-refresh mr-2"></i> View All Books
                        </a>
                    </div>
                </div>
            @endforelse

        </div>

        @if(count($books) > 0)
        <div class="row mt-5">
            <div class="col text-center">
                <div class="block-27">
                    <ul>
                        <li><a href="#" style="border-radius: 50%; width: 40px; height: 40px; line-height: 40px;">&lt;</a></li>
                        <li class="active"><span style="border-radius: 50%; width: 40px; height: 40px; line-height: 40px; background: #3a5a40; border-color: #3a5a40;">1</span></li>
                        <li><a href="#" style="border-radius: 50%; width: 40px; height: 40px; line-height: 40px;">2</a></li>
                        <li><a href="#" style="border-radius: 50%; width: 40px; height: 40px; line-height: 40px;">3</a></li>
                        <li><a href="#" style="border-radius: 50%; width: 40px; height: 40px; line-height: 40px;">&gt;</a></li>
                    </ul>
                </div>
            </div>
        </div>
        @endif

    </div>
</section>

@endsection