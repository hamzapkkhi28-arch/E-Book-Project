@extends('mylayout.weblayout')

@section('content')
<div class="container" style="padding-top: 150px; padding-bottom: 100px;">
    <div class="text-center mb-5">
        <h1 class="display-4 font-weight-bold" style="color: 
        
        #131118;"> Essay Competition Winners </h1>
        <p class="text-muted" >Celebrating the top literary talents of our community.</p>
    </div>

    <div class="row justify-content-center">
        @foreach($winners as $key => $winner)
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-lg text-center p-4"
                 style="border-radius: 20px; {{ $key == 0 ? 'border: 2px solid #ffd700;' : '' }}">

                <div class="rank-badge mb-3">
                    @if($key == 0)
                        <span style="font-size: 50px;">🥇</span> <br> <b class="text-warning">1st Place</b>
                    @elseif($key == 1)
                        <span style="font-size: 50px;">🥈</span> <br> <b class="text-secondary">2nd Place</b>
                    @else
                        <span style="font-size: 50px;">🥉</span> <br> <b style="color: #cd7f32;">3rd Place</b>
                    @endif
                </div>

                <h3 class="font-weight-bold">{{ $winner->user_name }}</h3>
                <p class="text-muted">Topic: {{ $winner->essay_topic }}</p>
                <div class="h4 font-weight-bold text-success">{{ $winner->marks }} / 100</div>

                <div class="mt-3 p-2 bg-light rounded italic" style="font-size: 14px;">
                    "{{ $winner->feedback }}"
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection