@extends('mylayout.weblayout')

@section('content')

<style>
    /* 1. Icons ko Black aur Stroke wala banane ke liye */
    .dbox .icon {
        background: #000000 !important; /* Circle Color Black */
        border: 3px solid #ff6600 !important; /* Orange Stroke/Border */
        color: #ffffff !important;
        width: 70px;
        height: 70px;
        border-radius: 50%;
        margin: 0 auto 20px auto;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.3s;
    }
    .dbox .icon span {
        font-size: 24px;
        color: #ffffff !important;
    }
    .dbox:hover .icon {
        transform: scale(1.1);
        background: #ff6600 !important; /* Hover par orange ho jayega */
        border-color: #000 !important;
    }

    /* 2. Map Fix */
    .map-container {
        width: 100%;
        height: 100%;
        min-height: 450px;
    }
    iframe {
        width: 100%;
        height: 100%;
        border: 0;
        border-radius: 0 10px 10px 0;
    }
    
    /* Form Styling */
    .contact-wrap {
        background: #fff;
        border-radius: 10px 0 0 10px;
    }
</style>

<section class="hero-wrap hero-wrap-2" style="background-image: url('website/images/bg_5.jpg');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
            <div class="col-md-9 ftco-animate text-center">
                <p class="breadcrumbs mb-0">
                    <span class="mr-2"><a href="/">Home <i class="fa fa-chevron-right"></i></a></span> 
                    <span>Contact Us <i class="fa fa-chevron-right"></i></span>
                </p>
                <h1 class="mb-0 bread">Contact Us</h1>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="wrapper px-md-4">
                    <div class="row mb-5">
                        <div class="col-md-3">
                            <div class="dbox w-100 text-center">
                                <div class="icon"><span class="fa fa-map-marker"></span></div>
                                <div class="text">
                                    <p><span class="font-weight-bold">Address:</span><br> Garden Aptech</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="dbox w-100 text-center">
                                <div class="icon"><span class="fa fa-phone"></span></div>
                                <div class="text">
                                    <p><span class="font-weight-bold">Phone:</span><br> <a href="tel://03232581179" class="text-dark">03232581179</a></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="dbox w-100 text-center">
                                <div class="icon"><span class="fa fa-paper-plane"></span></div>
                                <div class="text">
                                    <p><span class="font-weight-bold">Email:</span><br> <a href="mailto:Ebooks2020@gmail.com" class="text-dark">Ebooks2020@gmail.com</a></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="dbox w-100 text-center">
                                <div class="icon"><span class="fa fa-globe"></span></div>
                                <div class="text">
                                    <p><span class="font-weight-bold">Website:</span><br> <a href="#" class="text-dark">Ebook.com.pk</a></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row no-gutters shadow-lg rounded overflow-hidden">
                        <div class="col-md-7">
                            <div class="contact-wrap w-100 p-md-5 p-4">
                                <h3 class="mb-4 font-weight-bold">Get in Touch</h3>
                                <form method="POST" id="contactForm" name="contactForm" class="contactForm">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="label">Full Name</label>
                                                <input type="text" class="form-control" name="name" placeholder="Enter Name">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="label">Email Address</label>
                                                <input type="email" class="form-control" name="email" placeholder="Enter Email">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="label">Subject</label>
                                                <input type="text" class="form-control" name="subject" placeholder="Subject">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="label">Message</label>
                                                <textarea name="message" class="form-control" cols="30" rows="5" placeholder="Write your message..."></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <input type="submit" value="Send Message" class="btn btn-dark btn-lg px-5">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="col-md-5 d-flex align-items-stretch">
                            <div class="map-container">
                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3619.902486748043!2d67.02166607585214!3d24.867179844987728!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33e6b1566c46f%3A0x65318f4eb62c7aa8!2sAptech%20Learning%20Garden%20Center!5e0!3m2!1sen!2s!4v1775051914742!5m2!1sen!2s" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection