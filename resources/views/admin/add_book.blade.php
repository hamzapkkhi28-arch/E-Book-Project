@extends('mylayout.adminlayout')

@section('admin_dash')

<style>
 
       
    .content-wrapper {
        background-color: #0f172a !important; 
    }

    
    .glass-card {
        background-color: #1e293b; 
        border-radius: 16px;
        border: 1px solid rgba(255, 255, 255, 0.05);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
        padding: 35px 40px;
    }

    
    .page-header-modern {
        background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
        border-radius: 16px;
        padding: 25px 35px;
        box-shadow: 0 10px 20px rgba(139, 92, 246, 0.2);
        margin-bottom: 25px;
    }

    
    .alert-modern {
        background: rgba(16, 185, 129, 0.15);
        border: 1px solid rgba(52, 211, 153, 0.3);
        color: #34d399;
        border-radius: 12px;
        padding: 15px 20px;
        font-weight: 600;
        margin-bottom: 25px;
    }
    .alert-modern .close {
        color: #34d399;
        text-shadow: none;
        opacity: 0.8;
    }
    .alert-modern .close:hover { opacity: 1; }

    
    .input-modern {
        background-color: #0f172a !important;
        border: 1px solid #334155 !important;
        color: #ffffff !important;
        border-radius: 10px;
        padding: 14px 20px;
        transition: all 0.3s ease;
        width: 100%;
    }
    .input-modern:focus {
        border-color: #8b5cf6 !important;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.2) !important;
        outline: none;
    }
    
    
    input[type=file].input-modern {
        padding: 10px 15px;
        color: #94a3b8 !important;
    }
    input[type=file].input-modern::file-selector-button {
        background: #334155;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        margin-right: 15px;
        cursor: pointer;
        transition: 0.3s;
    }
    input[type=file].input-modern::file-selector-button:hover {
        background: #4f46e5;
    }

    
    select.input-modern option {
        background-color: #0f172a;
        color: #ffffff;
    }

    /* Custom Labels */
    .form-label-custom {
        color: #94a3b8;
        font-weight: 600;
        margin-bottom: 10px;
        display: block;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Gradient Primary Button */
    .btn-grad-primary {
        background: linear-gradient(135deg, #4f46e5, #3b82f6);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 15px 30px;
        font-weight: 700;
        letter-spacing: 1px;
        transition: 0.3s;
        text-transform: uppercase;
        width: 100%;
        display: block;
        margin-top: 15px;
    }
    .btn-grad-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(79, 70, 229, 0.3);
        color: white;
    }
</style>

<div class="main-panel">
    <div class="content-wrapper"> 
        
        <div class="row mb-4">
            <div class="col-12">
                <div class="page-header-modern">
                    <h3 class="text-white font-weight-bold mb-1" style="letter-spacing: 0.5px;">Add New Publication</h3>
                    <p class="text-light mb-0" style="opacity: 0.8; font-size: 14px;">Upload a new book, set pricing, and add digital files.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-10 mx-auto grid-margin stretch-card">
                <div class="glass-card w-100">
                    
                    @if(session()->has('message'))
                        <div class="alert alert-modern alert-dismissible fade show" role="alert">
                            {{ session()->get('message') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <form action="{{ url('/upload_book') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label class="form-label-custom">Book Title</label>
                                    <input type="text" name="title" class="form-control input-modern" placeholder="Enter Book Title" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label class="form-label-custom">Author Name</label>
                                    <input type="text" name="author" class="form-control input-modern" placeholder="Enter Author Name" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label class="form-label-custom">Book Category</label>
                                    <select name="category" class="form-control input-modern" required>
                                        <option value="" selected disabled>Select a Category</option>
                                        @foreach ($category as $cat)
                                            <option value="{{ $cat->cat_title }}">{{ $cat->cat_title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label class="form-label-custom">Price (0 for Free)</label>
                                    <input type="number" name="price" class="form-control input-modern" placeholder="e.g. 15.99" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label-custom">Description</label>
                            <textarea name="description" class="form-control input-modern" rows="4" placeholder="Briefly describe the book..."></textarea>
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label-custom">Weight (for Shipping)</label>
                            <input type="text" name="weight" class="form-control input-modern" placeholder="e.g. 500g">
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label class="form-label-custom">Cover Image</label>
                                    <input type="file" name="image" class="form-control input-modern">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label class="form-label-custom">PDF File (Optional)</label>
                                    <input type="file" name="pdf" class="form-control input-modern">
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-2">
                            <button type="submit" class="btn-grad-primary">
                                <i class="mdi mdi-cloud-upload mr-2"></i> Upload Publication Now
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

    </div>
    
    <footer class="footer" style="background: #0f172a; border-top: 1px solid #1e293b;">
        <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted d-block text-center text-sm-left d-sm-inline-block" style="color: #94a3b8 !important;">Copyright © Hamza Admin 2024</span>
        </div>
    </footer>
</div>

@endsection