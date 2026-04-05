{{-- @extends('mylayout.weblayout')

@section('content')
<div class="container" style="padding-top: 150px; padding-bottom: 100px;">
    <h2 class="mb-4">Welcome, {{ Auth::user()->name }}! 👋</h2>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm p-3 mb-5 bg-white rounded">
                <div class="card-body text-center">
                    <h5 class="card-title text-muted">Total Essays</h5>
                    <h2 class="display-4">{{ count($my_essays) }}</h2>
                    <a href="{{url('essay_page')}}" class="btn btn-outline-primary btn-sm">Write New</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3 mb-5 bg-white rounded">
                <div class="card-body text-center">
                    <h5 class="card-title text-muted">Results Declared</h5>
                    <h2 class="display-4 text-success">{{ count($my_results) }}</h2>
                    <a href="{{url('my_results')}}" class="btn btn-outline-success btn-sm">View Scores</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3 mb-5 bg-white rounded">
                <div class="card-body text-center">
                    <h5 class="card-title text-muted">Books Purchased</h5>
                    <h2 class="display-4 text-warning">0</h2>
                    <a href="{{url('books')}}" class="btn btn-outline-warning btn-sm">Browse Store</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection --}}
