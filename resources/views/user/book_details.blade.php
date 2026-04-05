@extends('mylayout.weblayout')

@section('content')
<div class="container mt-5 mb-5" style="padding-top: 100px;">
    <div class="row">
        <div class="col-md-5">
            <div class="book-image shadow p-3 mb-5 bg-white rounded">
                <img src="/book_covers/{{$book->cover_image}}" class="img-fluid" alt="{{$book->title}}" style="width: 100%; border-radius: 10px;">
            </div>
        </div>

        <div class="col-md-7">
            <h1 class="display-4">{{$book->title}}</h1>
            <p class="badge badge-info">{{$book->category}}</p>
            <hr>

            <h3>Brief Description:</h3>
            <p class="lead">{{ Str::limit($book->description, 150) }}</p>

            @auth
                <div class="full-details mt-4">
                    <h3>Full Description:</h3>
                    <p>{{$book->description}}</p>

                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>Author:</strong> {{$book->author}}</li>
                        <li class="list-group-item"><strong>Weight:</strong> {{$book->weight}} kg</li>
                        <li class="list-group-item text-success"><strong>Price:</strong> ${{$book->price}}</li>
                    </ul>

                    <div class="mt-4">
                        @if($order)
                            @if($order->payment_status == 'paid' || $order->payment_status == 'approved')
                                <a href="{{ asset('book_pdfs/' . $book->pdf_file) }}" class="btn btn-success btn-lg" download>
                                    <i class="fa fa-download"></i> Download PDF Now
                                </a>
                                <p class="text-success mt-2">✓ Access Granted</p>
                            @else
                                <button class="btn btn-warning btn-lg" disabled>
                                    <i class="fa fa-clock"></i> Waiting for Admin Confirmation...
                                </button>
                                <p class="text-muted mt-2">Aapka order mil gaya hai. Payment verify hotay hi download link mil jayega.</p>
                            @endif
                        @else
                            <a href="{{ url('place_order', $book->id) }}" class="btn btn-success btn-lg">
                                @if($book->price == 0 || $book->price == '0.00')
                                    Get PDF for Free
                                @else
                                    Purchase & Download PDF
                                @endif
                            </a>
                        @endif
                    </div>
                </div>
            @else
                <div class="alert alert-warning mt-5" role="alert">
                    <h5>Membership Benefit!</h5>
                    <p>To see full details, author information, and to download/purchase this book, please register with us.</p>
                    <a href="{{ route('register') }}" class="btn btn-dark">Register Now</a>
                    <a href="{{ route('login') }}" class="btn btn-outline-dark">Login</a>
                </div>
            @endauth
        </div>
    </div>
</div>
@endsection