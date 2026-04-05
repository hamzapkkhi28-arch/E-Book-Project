@extends('mylayout.weblayout')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

<style>
    /* Background ko saaf aur white rakha hai */
    .writing-wrapper {
        background-color: #f8f9fa; /* Very Light Gray taake white box ubhar kar aaye */
        min-height: 100vh;
        padding-top: 120px;
        padding-bottom: 80px;
        font-family: 'Inter', sans-serif;
    }

    /* Premium Box (Card) Design */
    .pro-card {
        background: #ffffff;
        border: none;
        border-radius: 24px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05); /* Soft, elegant shadow */
        overflow: hidden;
    }

    .pro-header {
        padding: 35px 40px;
        border-bottom: 2px solid #f1f3f5;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #ffffff;
    }

    .topic-badge {
        color: #ff6600; /* Subtle orange touch */
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 8px;
        display: block;
    }

    .topic-title {
        font-family: 'Playfair Display', serif;
        font-size: 30px;
        color: #111827; /* Dark Gray/Black for text */
        margin: 0;
        font-weight: 700;
        line-height: 1.2;
    }

    /* Timer ko elegant Pill shape di hai */
    .timer-badge {
        background: #fff0e6;
        color: #ff6600;
        border: 1px solid #ffe0cc;
        padding: 10px 24px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 20px;
        font-family: 'Courier New', Courier, monospace;
        box-shadow: 0 4px 10px rgba(255, 102, 0, 0.05);
    }

    /* Textarea Styling */
    .pro-textarea {
        background-color: #fafbfc !important;
        border: 2px solid #e9ecef !important;
        border-radius: 16px;
        padding: 25px;
        font-size: 18px;
        line-height: 1.8;
        color: #333333 !important;
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.02) !important;
        transition: all 0.3s ease;
        resize: vertical;
        margin-bottom: 25px;
    }

    /* Jab text likhna shuru karein to border orange ho jayega */
    .pro-textarea:focus {
        background-color: #ffffff !important;
        border-color: #ff6600 !important;
        box-shadow: 0 0 0 4px rgba(255, 102, 0, 0.1) !important;
        outline: none;
    }

    /* Premium Submit Button */
    .pro-submit {
        background: #111827; /* Black */
        color: #ffffff;
        border: none;
        padding: 18px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 16px;
        letter-spacing: 1px;
        text-transform: uppercase;
        transition: all 0.3s ease;
        width: 100%;
    }

    .pro-submit:hover {
        background: #ff6600; /* Hover par orange */
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(255, 102, 0, 0.2);
    }
</style>

<div class="writing-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="pro-card">
                    
                    <div class="pro-header flex-column flex-md-row">
                        <div>
                            <span class="topic-badge">Current Topic</span>
                            <h2 class="topic-title">{{ $topic }}</h2>
                        </div>
                        <div class="mt-3 mt-md-0">
                            <div class="timer-badge" id="timer">
                                10:00
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        <form id="essayForm" action="{{ url('submit_essay') }}" method="POST">
                            @csrf
                            <input type="hidden" name="topic" value="{{ $topic }}">
                            
                            <textarea 
                                name="content" 
                                id="essayText" 
                                class="form-control pro-textarea" 
                                rows="14" 
                                placeholder="Start typing your essay here... Every word counts."
                            ></textarea>

                            <button type="submit" class="pro-submit">
                                Submit Essay
                            </button>
                        </form>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Aapka purana Timer logic bilkul waisa hi hai
    let timeLimit = 600;
    const timerDisplay = document.getElementById('timer');
    const form = document.getElementById('essayForm');

    const countdown = setInterval(() => {
        let minutes = Math.floor(timeLimit / 60);
        let seconds = timeLimit % 60;

        seconds = seconds < 10 ? '0' + seconds : seconds;
        timerDisplay.innerHTML = `${minutes}:${seconds}`;

        if (timeLimit <= 0) {
            clearInterval(countdown);
            alert("Time is up! Your essay will be submitted automatically.");
            form.submit(); 
        }
        timeLimit--;
    }, 1000);
</script>
@endsection