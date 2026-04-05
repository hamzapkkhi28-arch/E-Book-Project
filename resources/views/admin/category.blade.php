@extends('mylayout.adminlayout')

@section('admin_dash')

<style>
 
       
    .content-wrapper {
        background-color: #0f172a !important; 
    }

    /* Glassmorphism Soft Cards */
    .glass-card {
        background-color: #1e293b; 
        border-radius: 16px;
        border: 1px solid rgba(255, 255, 255, 0.05);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
        transition: all 0.3s ease;
    }

    /* Vibrant Gradient Header */
    .page-header-modern {
        background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
        border-radius: 16px;
        padding: 25px 35px;
        box-shadow: 0 10px 20px rgba(139, 92, 246, 0.2);
        margin-bottom: 25px;
    }

    /* Modern Alert for Session Messages */
    .alert-modern {
        background: rgba(16, 185, 129, 0.15);
        border: 1px solid rgba(52, 211, 153, 0.3);
        color: #34d399;
        border-radius: 12px;
        padding: 15px 20px;
        font-weight: 600;
        margin-bottom: 20px;
    }
    .alert-modern .close {
        color: #34d399;
        text-shadow: none;
        opacity: 0.8;
    }
    .alert-modern .close:hover { opacity: 1; }

    /* Modern Input Form Styling */
    .input-modern {
        background-color: #0f172a !important;
        border: 1px solid #334155 !important;
        color: #ffffff !important;
        border-radius: 10px;
        padding: 14px 20px;
        transition: 0.3s;
    }
    .input-modern:focus {
        border-color: #8b5cf6 !important;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.2) !important;
        outline: none;
    }

    /* Gradient Primary Button */
    .btn-grad-primary {
        background: linear-gradient(135deg, #4f46e5, #3b82f6);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 14px 30px;
        font-weight: 700;
        letter-spacing: 0.5px;
        transition: 0.3s;
        text-transform: uppercase;
        width: 100%;
        display: block;
    }
    .btn-grad-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(79, 70, 229, 0.3);
        color: white;
    }

    /* Modern Clean Table */
    .table-modern {
        width: 100%;
        color: #cbd5e1;
        border-collapse: separate;
        border-spacing: 0 10px;
    }
    .table-modern th {
        color: #94a3b8;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 13px;
        letter-spacing: 1px;
        border: none;
        padding: 10px 15px;
    }
    .table-modern tbody tr {
        background-color: #0f172a;
        transition: 0.2s;
    }
    .table-modern tbody tr:hover {
        background-color: #334155;
        transform: scale(1.01);
    }
    .table-modern td {
        border: none;
        padding: 16px 15px;
        vertical-align: middle;
        font-size: 14px;
    }
    .table-modern tbody tr td:first-child { border-radius: 12px 0 0 12px; }
    .table-modern tbody tr td:last-child { border-radius: 0 12px 12px 0; }

    /* Modern Danger Action Button */
    .btn-modern-danger {
        background: rgba(239, 68, 68, 0.15);
        color: #f87171;
        border: 1px solid rgba(248, 113, 113, 0.3);
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.3s;
        display: inline-block;
    }
    .btn-modern-danger:hover {
        background: #ef4444;
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
    }
</style>

<div class="main-panel">
    <div class="content-wrapper"> 
        
        <div class="row mb-4">
            <div class="col-12">
                <div class="page-header-modern">
                    <h3 class="text-white font-weight-bold mb-1" style="letter-spacing: 0.5px;">Book Categories</h3>
                    <p class="text-light mb-0" style="opacity: 0.8; font-size: 14px;">Add new categories and manage existing ones.</p>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-8 mx-auto grid-margin stretch-card">
                <div class="card glass-card w-100 p-4">
                    <h4 class="text-white font-weight-bold mb-4">Add New Category</h4>

                    @if(session()->has('message'))
                        <div class="alert alert-modern alert-dismissible fade show" role="alert">
                            {{ session()->get('message') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <form action="{{ url('/add_category') }}" method="POST">
                        @csrf
                        <div class="form-group mb-4">
                            <label style="color: #94a3b8; font-weight: 600; margin-bottom: 10px; display: block;">Category Name</label>
                            <input type="text" name="category" class="form-control input-modern" placeholder="e.g. Fiction, Science, History..." required>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn-grad-primary">Submit Category</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 mx-auto grid-margin stretch-card">
                <div class="card glass-card w-100 p-4">
                    <h4 class="text-white font-weight-bold mb-4">Manage Categories</h4>
                    
                    <div class="table-responsive">
                        <table class="table-modern text-center">
                            <thead>
                                <tr>
                                    <th class="text-left">ID</th>
                                    <th>Category Name</th>
                                    <th class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data as $cat)
                                <tr>
                                    <td class="text-left" style="color: #94a3b8; font-weight: bold;">#{{ $cat->id }}</td>
                                    <td class="text-white font-weight-bold" style="font-size: 1.1rem;">{{ $cat->cat_title }}</td>
                                    <td class="text-right">
                                        <a href="{{ url('/delete_category', $cat->id) }}" class="btn-modern-danger" onclick="return confirm('Are you sure you want to delete this category?')">
                                            <i class="mdi mdi-delete mr-1"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-5" style="color: #94a3b8; font-size: 1rem; font-weight: 500;">
                                        No Categories Found. Use the form above to add some!
                                    </td>
                                </tr>
                                @endforelse
                                </tbody>
                        </table>
                    </div>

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