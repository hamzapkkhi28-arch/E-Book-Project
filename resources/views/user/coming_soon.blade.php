@extends('mylayout.weblayout')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">

<style>
    .coming-soon-bg {
        background-color: #f8f9fa;
        padding: 80px 0;
        font-family: 'Inter', sans-serif;
    }

    /* Premium Book Card */
    .premium-book-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.04);
        overflow: hidden;
        transition: all 0.3s ease;
        position: relative;
        border: 1px solid #f1f3f5;
    }

    .premium-book-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(255,102,0,0.1);
        border-color: rgba(255,102,0,0.2);
    }

    /* Book Image & Action Overlay */
    .book-img-box {
        position: relative;
        height: 320px;
        background-size: cover;
        background-position: center;
        overflow: hidden;
    }

    .release-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background: #ff6600;
        color: #fff;
        padding: 5px 12px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        border-radius: 30px;
        letter-spacing: 1px;
        box-shadow: 0 4px 10px rgba(255,102,0,0.3);
        z-index: 2;
    }

    .action-overlay {
        position: absolute;
        bottom: -80px; /* Hidden initially */
        left: 0;
        width: 100%;
        background: rgba(17, 24, 39, 0.85); /* Dark overlay */
        padding: 20px 0;
        display: flex;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .premium-book-card:hover .action-overlay {
        bottom: 0; /* Slide up on hover */
    }

    /* Single Quick View Button */
    .action-btn {
        width: 50px;
        height: 50px;
        background: #ffffff;
        color: #111827;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: 0.3s;
        font-size: 20px;
        border: none;
        outline: none;
        cursor: pointer;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .action-btn:hover {
        background: #ff6600;
        color: #ffffff;
        transform: scale(1.1);
    }

    /* Book Details Text */
    .book-details {
        padding: 25px 20px;
        text-align: center;
    }

    .book-price {
        color: #ff6600;
        font-weight: 700;
        font-size: 18px;
        margin-bottom: 5px;
        display: block;
    }

    .book-title {
        font-family: 'Playfair Display', serif;
        font-size: 20px;
        font-weight: 700;
        color: #111827;
        margin-bottom: 8px;
        line-height: 1.3;
        text-decoration: none;
        display: block;
        transition: 0.2s;
    }

    .book-title:hover {
        color: #ff6600;
    }

    .book-author {
        color: #6b7280;
        font-size: 13px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
</style>

<section class="hero-wrap hero-wrap-2" style="background-image: url(website/images/bg_5.jpg);" data-stellar-background-ratio="0.5">
    <div class="overlay" style="background: linear-gradient(135deg, rgba(17, 24, 39, 0.9) 0%, rgba(17, 24, 39, 0.4) 100%);"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
            <div class="col-md-9 ftco-animate mb-0 text-center">
                <p class="breadcrumbs mb-0"><span class="mr-2"><a href="/">Home <i class="fa fa-chevron-right"></i></a></span> <span>Coming Soon <i class="fa fa-chevron-right"></i></span></p>
                <h1 class="mb-0 bread" style="font-family: 'Playfair Display', serif; font-weight: 700; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">Coming Soon</h1>
            </div>
        </div>
    </div>
</section>

<section class="coming-soon-bg">
    <div class="container">
        
        <div class="row justify-content-center mb-5">
            <div class="col-md-7 text-center">
                <span style="color: #ff6600; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; font-size: 13px;">Anticipated Releases</span>
                <h2 style="font-family: 'Playfair Display', serif; font-size: 40px; font-weight: 700; color: #111827;">Books Arriving Soon</h2>
            </div>
        </div>

        <div class="row">
            @for ($i = 1; $i <= 15; $i++)
                @php 
                    $img_num = ($i % 6) == 0 ? 6 : ($i % 6); 
                @endphp
                
                <div class="col-lg-3 col-md-4 col-sm-6 mb-5 ftco-animate">
                    <div class="premium-book-card">
                        
                        <div class="book-img-box" style="background-image: url(website/images/book-{{ $img_num }}.jpg);">
                            <span class="release-badge">Exp. Oct 2024</span>
                            
                            <div class="action-overlay">
                                <button type="button" class="action-btn" data-toggle="modal" data-target="#quickViewModal" title="Quick View">
                                    <span class="flaticon-search"></span>
                                </button>
                            </div>
                        </div>

                        <div class="book-details">
                            <span class="book-price">$12.00</span>
                            <a href="#" class="book-title">
                                {{ ['The Silent Echoes', '101 Essays That Will Change', 'Your Soul Is A River', 'Master of Minds', 'The Hidden Canvas'][$i % 5] }}
                            </a>
                            <span class="book-author">By John Nathan Muller</span>
                        </div>

                    </div>
                </div>
            @endfor

        </div>
    </div>
</section>

<div class="modal fade" id="quickViewModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content" style="border-radius: 20px; border: none; overflow: hidden; box-shadow: 0 25px 50px rgba(0,0,0,0.3);">
            
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; right: 20px; top: 20px; z-index: 10; font-size: 30px; color: #111827; opacity: 1; outline: none;">
                <span aria-hidden="true">&times;</span>
            </button>

            <div class="modal-body p-0">
                <div class="row no-gutters">
                    <div class="col-md-5" style="background-image: url(website/images/book-1.jpg); background-size: cover; background-position: center; min-height: 400px;">
                    </div>
                    <div class="col-md-7 p-5">
                        <span style="background: #111827; color: white; padding: 4px 10px; font-size: 11px; font-weight: bold; border-radius: 5px; text-transform: uppercase;">Coming Soon</span>
                        <h2 style="font-family: 'Playfair Display', serif; font-weight: 700; color: #111827; margin-top: 15px; margin-bottom: 5px;">The Silent Echoes</h2>
                        <p style="color: #ff6600; font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">By John Nathan Muller</p>
                        <h3 style="color: #111827; font-weight: 700; font-size: 24px; margin: 20px 0;">$12.00</h3>
                        
                        <p style="color: #6b7280; font-size: 15px; line-height: 1.7;">A small river named Duden flows by their place and supplies it with the necessary regelialia. It is a paradisematic country, in which roasted parts of sentences fly into your mouth. Even the all-powerful Pointing has no control about the blind texts.</p>
                        
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

@endsection