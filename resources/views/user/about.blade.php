@extends('mylayout.weblayout')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">

<style>
    /* Custom Professional Theme CSS */
    .about-subheading {
        color: #ff6600;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-size: 13px;
        display: block;
        margin-bottom: 10px;
        font-family: 'Inter', sans-serif;
    }
    
    .about-heading {
        font-family: 'Playfair Display', serif;
        color: #111827;
        font-weight: 700;
        font-size: 40px;
        line-height: 1.2;
    }

    .text-content p {
        color: #4b5563;
        line-height: 1.8;
        font-size: 16px;
        font-family: 'Inter', sans-serif;
    }

    .blockquote-custom {
        border-left: 4px solid #ff6600;
        background: #f8f9fa;
        padding: 30px 40px;
        border-radius: 0 15px 15px 0;
        position: relative;
        box-shadow: 0 5px 15px rgba(0,0,0,0.03);
    }

    .blockquote-custom h3 {
        font-family: 'Playfair Display', serif;
        font-size: 24px;
        color: #111827;
        margin: 0;
        font-style: italic;
    }

    .btn-custom {
        background: #111827;
        color: #ffffff !important;
        padding: 15px 35px;
        border-radius: 50px;
        transition: 0.3s;
        text-transform: uppercase;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 1px;
        border: none;
        display: inline-block;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        cursor: pointer;
    }

    .btn-custom:hover {
        background: #ff6600;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(255,102,0,0.2);
    }

    /* Soft & Premium Shadow */
    .img-shadow {
        box-shadow: 0 25px 50px rgba(17, 24, 39, 0.15); 
        border-radius: 16px;
        transition: transform 0.3s ease;
    }
    
    .img-shadow:hover {
        transform: translateY(-5px); 
    }

    /* Author Card Hover Effect */
    .author-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(255, 102, 0, 0.15) !important;
    }
</style>

<section class="hero-wrap hero-wrap-2" style="background-image: url(website/images/bg_5.jpg);" data-stellar-background-ratio="0.5">
    <div class="overlay" style="background: linear-gradient(135deg, rgba(17, 24, 39, 0.9) 0%, rgba(17, 24, 39, 0.3) 100%);"></div> 
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
            <div class="col-md-9 ftco-animate mb-0 text-center">
                <p class="breadcrumbs mb-0"><span class="mr-2"><a href="/">Home <i class="fa fa-chevron-right"></i></a></span> <span>About us <i class="fa fa-chevron-right"></i></span></p>
                <h1 class="mb-0 bread" style="font-family: 'Playfair Display', serif; font-weight: 700; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">Our Story</h1>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 text-content">
                <div class="heading-section text-center ftco-animate pb-5">
                    <span class="about-subheading">Welcome to the future of reading</span>
                    <h2 class="about-heading">Empowering Voices, <br> Inspiring Minds.</h2>
                </div>
                <p class="text-center mb-5">We are a premier digital publishing platform dedicated to bringing extraordinary stories to life. Born from a passion for literature and innovation, our mission is to bridge the gap between talented authors and avid readers. We believe that every great idea deserves a platform, and every reader deserves a masterpiece.</p>
                
                <blockquote class="blockquote-custom my-5 ftco-animate mx-auto" style="max-width: 800px;">
                    <span class="fa fa-quote-left" style="color: #ff6600; font-size: 24px; margin-bottom: 10px; display: block;"></span>
                    <h3>"Good friends, good books, and a sleepy conscience: this is the ideal life. We strive to provide the books that make your life ideal."</h3>
                </blockquote>
                
                <p class="text-center">Whether you are an aspiring writer looking to publish your first masterpiece, or a lifelong reader searching for your next great adventure, our platform offers a seamless, premium experience tailored just for you.</p>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section ftco-no-pt">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 img img-3 d-flex justify-content-center align-items-center img-shadow ftco-animate" style="background-image: url(website/images/about-1.jpg); min-height: 500px;">
            </div>
            <div class="col-md-6 wrap-about pl-md-5 ftco-animate py-5 text-content">
                <div class="heading-section mb-4">
                    <span class="about-subheading">Our Heritage</span>
                    <h2 class="about-heading mb-4">Created By Authors, <br> For Authors.</h2>
                </div>
                <p>Understanding the struggles of traditional publishing, our founders set out to create a sanctuary for creators. We provide cutting-edge tools, transparent royalties, and a global audience to ensure your words reach the right people.</p>
                <p>Join a community where creativity thrives, and storytelling is celebrated in its purest form.</p>
                
                <button type="button" class="btn-custom mt-3" data-toggle="modal" data-target="#authorsModal">
                    View Our Authors
                </button>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section testimony-section ftco-no-pb mb-5">
    <div class="img img-bg border" style="background-image: url(website/images/bg_4.jpg);"></div>
    <div class="overlay" style="background: linear-gradient(to bottom, rgba(17,24,39,0.9), rgba(17,24,39,0.7));"></div>
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-md-7 text-center heading-section heading-section-white ftco-animate">
                <span class="about-subheading text-white">Testimonials</span>
                <h2 class="mb-3" style="font-family: 'Playfair Display', serif; font-weight: 700;">Kind Words From Our Community</h2>
            </div>
        </div>
        <div class="row ftco-animate">
            <div class="col-md-12">
                <div class="carousel-testimony owl-carousel ftco-owl">
                    <div class="item">
                        <div class="testimony-wrap py-4">
                            <div class="icon d-flex align-items-center justify-content-center"><span class="fa fa-quote-left"></span></div>
                            <div class="text">
                                <p class="mb-4">"Publishing my first e-book here was an absolute dream. The platform is intuitive, and the support team is genuinely invested in my success as an author."</p>
                                <div class="d-flex align-items-center">
                                    <div class="user-img" style="background-image: url(website/images/person_1.jpg)"></div>
                                    <div class="pl-3">
                                        <p class="name text-white">Sarah Jenkins</p>
                                        <span class="position" style="color: #ff6600;">Bestselling Author</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="testimony-wrap py-4">
                            <div class="icon d-flex align-items-center justify-content-center"><span class="fa fa-quote-left"></span></div>
                            <div class="text">
                                <p class="mb-4">"As a reader, the quality of content I find here is unmatched. The interface is clean, making my reading experience completely distraction-free."</p>
                                <div class="d-flex align-items-center">
                                    <div class="user-img" style="background-image: url(website/images/person_2.jpg)"></div>
                                    <div class="pl-3">
                                        <p class="name text-white">David Miller</p>
                                        <span class="position" style="color: #ff6600;">Avid Reader</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="testimony-wrap py-4">
                            <div class="icon d-flex align-items-center justify-content-center"><span class="fa fa-quote-left"></span></div>
                            <div class="text">
                                <p class="mb-4">"They gave my manuscript the life it deserved. The global reach of this platform helped my stories cross borders I never imagined possible."</p>
                                <div class="d-flex align-items-center">
                                    <div class="user-img" style="background-image: url(website/images/person_3.jpg)"></div>
                                    <div class="pl-3">
                                        <p class="name text-white">Elena Rostova</p>
                                        <span class="position" style="color: #ff6600;">Fiction Writer</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ftco-counter ftco-section img bg-light" id="section-counter">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate">
                <div class="block-18 py-4 mb-4 text-center">
                    <div class="text align-items-center">
                        <strong class="number" style="color: #ff6600; font-family: 'Playfair Display', serif;" data-number="75678">0</strong>
                        <span style="color: #111827; font-weight: 600; text-transform: uppercase; font-size: 13px;">Active Readers</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate">
                <div class="block-18 py-4 mb-4 text-center">
                    <div class="text align-items-center">
                        <strong class="number" style="color: #ff6600; font-family: 'Playfair Display', serif;" data-number="3040">0</strong>
                        <span style="color: #111827; font-weight: 600; text-transform: uppercase; font-size: 13px;">Published Books</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate">
                <div class="block-18 py-4 mb-4 text-center">
                    <div class="text align-items-center">
                        <strong class="number" style="color: #ff6600; font-family: 'Playfair Display', serif;" data-number="283">0</strong>
                        <span style="color: #111827; font-weight: 600; text-transform: uppercase; font-size: 13px;">Global Authors</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate">
                <div class="block-18 py-4 mb-4 text-center">
                    <div class="text align-items-center">
                        <strong class="number" style="color: #ff6600; font-family: 'Playfair Display', serif;" data-number="14500">0</strong>
                        <span style="color: #111827; font-weight: 600; text-transform: uppercase; font-size: 13px;">Community Members</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="authorsModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content" style="border-radius: 20px; border: none; overflow: hidden; box-shadow: 0 25px 50px rgba(0,0,0,0.3);">
            
            <div class="modal-header d-flex justify-content-between align-items-center" style="background: #111827; padding: 25px 40px; border-bottom: 4px solid #ff6600;">
                <div>
                    <span style="color: #ff6600; font-size: 12px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase;">Meet The Creators</span>
                    <h5 class="modal-title" style="color: white; font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; margin-top: 5px;">Our Top Authors</h5>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white; font-size: 30px; opacity: 1; outline: none; background: transparent; border: none;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body" style="background: #f8f9fa; padding: 40px;">
                <div class="row">
                    
                    <div class="col-md-4 text-center mb-4 mb-md-0">
                        <div style="background: white; padding: 30px 20px; border-radius: 15px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); transition: 0.3s;" class="author-card">
                            <img src="website/images/person_1.jpg" alt="Author" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid #ff6600; padding: 3px; margin-bottom: 15px;">
                            <h5 style="font-weight: 700; color: #111827; font-size: 18px; margin-bottom: 5px;">Sarah Jenkins</h5>
                            <p style="color: #ff6600; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px;">Bestselling Novelist</p>
                            <a href="#" style="color: #4b5563; font-size: 13px; font-weight: 600; text-decoration: none; border-bottom: 1px solid #d1d5db; padding-bottom: 2px;">View Profile</a>
                        </div>
                    </div>

                    <div class="col-md-4 text-center mb-4 mb-md-0">
                        <div style="background: white; padding: 30px 20px; border-radius: 15px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); transition: 0.3s;" class="author-card">
                            <img src="website/images/person_2.jpg" alt="Author" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid #ff6600; padding: 3px; margin-bottom: 15px;">
                            <h5 style="font-weight: 700; color: #111827; font-size: 18px; margin-bottom: 5px;">David Miller</h5>
                            <p style="color: #ff6600; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px;">Fiction Writer</p>
                            <a href="#" style="color: #4b5563; font-size: 13px; font-weight: 600; text-decoration: none; border-bottom: 1px solid #d1d5db; padding-bottom: 2px;">View Profile</a>
                        </div>
                    </div>

                    <div class="col-md-4 text-center">
                        <div style="background: white; padding: 30px 20px; border-radius: 15px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); transition: 0.3s;" class="author-card">
                            <img src="website/images/person_3.jpg" alt="Author" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid #ff6600; padding: 3px; margin-bottom: 15px;">
                            <h5 style="font-weight: 700; color: #111827; font-size: 18px; margin-bottom: 5px;">Elena Rostova</h5>
                            <p style="color: #ff6600; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px;">Poet & Essayist</p>
                            <a href="#" style="color: #4b5563; font-size: 13px; font-weight: 600; text-decoration: none; border-bottom: 1px solid #d1d5db; padding-bottom: 2px;">View Profile</a>
                        </div>
                    </div>

                </div>
            </div>
            
            <div class="modal-footer" style="background: #f8f9fa; border-top: none; padding: 20px 40px 30px;">
                <button type="button" class="btn-custom w-100 text-center" style="font-size: 15px; border-radius: 10px; width: 100%;">Close</button>
            </div>

        </div>
    </div>
</div>

@endsection