@extends('mylayout.adminlayout')

@section('admin_dash')

<style>
    /* =========================================
       VIP ULTRA-MODERN MIDNIGHT THEME 
       ========================================= */
       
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
        padding: 12px 15px;
        vertical-align: middle;
        font-size: 14px;
    }
    .table-modern tbody tr td:first-child { border-radius: 12px 0 0 12px; }
    .table-modern tbody tr td:last-child { border-radius: 0 12px 12px 0; }

    /* Custom Text Colors */
    .text-light-gray { color: #cbd5e1 !important; }

    /* Modern Action Buttons */
    .btn-modern-update {
        background: rgba(59, 130, 246, 0.15);
        color: #60a5fa;
        border: 1px solid rgba(96, 165, 250, 0.3);
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.3s;
        display: inline-block;
        margin-right: 8px;
    }
    .btn-modern-update:hover {
        background: #3b82f6;
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3);
    }

    .btn-modern-danger {
        background: rgba(239, 68, 68, 0.15);
        color: #f87171;
        border: 1px solid rgba(248, 113, 113, 0.3);
        padding: 8px 16px;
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
        box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3);
    }

    /* Book Image Styling */
    .book-cover-modern {
        width: 60px !important;
        height: 80px !important;
        object-fit: cover;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    /* Category Badge */
    .category-badge {
        background: rgba(139, 92, 246, 0.15);
        color: #a78bfa;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid rgba(167, 139, 250, 0.3);
    }
</style>

<div class="main-panel">
    <div class="content-wrapper">
        
        <div class="row mb-4">
            <div class="col-12">
                <div class="page-header-modern">
                    <h3 class="text-white font-weight-bold mb-1" style="letter-spacing: 0.5px;">All Uploaded Books</h3>
                    <p class="text-light mb-0" style="opacity: 0.8; font-size: 14px;">Manage your inventory, update details, or remove books.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card glass-card w-100 p-3">
                    <div class="card-body">
                        
                        <div class="table-responsive">
                            <table class="table-modern text-left">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Author</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                    @foreach ($books as $book)
                                        <tr>
                                            <td>
                                                <img src="book_covers/{{ $book->cover_image }}" class="book-cover-modern" alt="Cover">
                                            </td>
                                            
                                            <td class="text-white font-weight-bold" style="font-size: 1.05rem;">{{ $book->title }}</td>
                                            <td class="text-light-gray">{{ $book->author }}</td>
                                            
                                            <td>
                                                <span class="category-badge">{{ $book->category }}</span>
                                            </td>
                                            
                                            <td class="font-weight-bold" style="color: #34d399;">${{ $book->price }}</td>
                                            
                                            <td>
                                                <a href="{{url('update_book', $book->id)}}" class="btn-modern-update">
                                                    <i class="mdi mdi-pencil mr-1"></i> Update
                                                </a>
                                                <a href="{{ url('delete_book', $book->id) }}" class="btn-modern-danger" onclick="return confirm('Are you sure you want to delete this book? This action cannot be undone.')">
                                                    <i class="mdi mdi-delete mr-1"></i> Delete
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                            </table>
                        </div>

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