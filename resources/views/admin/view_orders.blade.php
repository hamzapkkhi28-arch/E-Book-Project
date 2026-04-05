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

    /* Custom Text Colors */
    .text-light-gray { color: #cbd5e1 !important; }

    /* Modern Status Badges */
    .status-badge {
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        display: inline-block;
    }
    .badge-pending {
        background: rgba(245, 158, 11, 0.15); 
        color: #fbbf24;
        border: 1px solid rgba(252, 211, 77, 0.3);
    }
    .badge-paid {
        background: rgba(16, 185, 129, 0.15); 
        color: #34d399;
        border: 1px solid rgba(52, 211, 153, 0.3);
    }

    /* Modern Action Button */
    .btn-modern-action {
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
    }
    .btn-modern-action:hover {
        background: #3b82f6;
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3);
    }
    
    /* Confirmed Text Styling */
    .text-confirmed {
        color: #34d399;
        font-weight: 700;
        font-size: 14px;
        letter-spacing: 0.5px;
    }
</style>

<div class="main-panel">
    <div class="content-wrapper">
        
        <div class="row mb-4">
            <div class="col-12">
                <div class="page-header-modern">
                    <h3 class="text-white font-weight-bold mb-1" style="letter-spacing: 0.5px;">Customer Orders</h3>
                    <p class="text-light mb-0" style="opacity: 0.8; font-size: 14px;">Track and manage all book purchases and payment statuses.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 grid-margin stretch-card">
                <div class="card glass-card w-100">
                    <div class="card-body p-4">
                        
                        <h4 class="text-white font-weight-bold mb-4">Recent Orders</h4>
                        
                        <div class="table-responsive">
                            <table class="table-modern text-left">
                                <thead>
                                    <tr>
                                        <th>User ID</th>
                                        <th>Book Title</th>
                                        <th>Price</th>
                                        <th>Payment Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                    @foreach($orders as $order)
                                    <tr>
                                        <td class="text-white font-weight-bold">#{{$order->user_id}}</td>
                                        <td class="text-light-gray" style="font-size: 1.05rem;">{{$order->book_title}}</td>
                                        
                                        <td class="font-weight-bold" style="color: #34d399;">${{$order->price}}</td>
                                        
                                        <td>
                                            @if($order->payment_status == 'pending')
                                                <span class="status-badge badge-pending">Pending</span>
                                            @else
                                                <span class="status-badge badge-paid">Paid</span>
                                            @endif
                                        </td>
                                        
                                        <td>
                                            @if($order->payment_status == 'pending')
                                                <a href="{{url('confirm_payment', $order->id)}}" class="btn-modern-action">
                                                    Confirm Payment
                                                </a>
                                            @else
                                                <span class="text-confirmed">
                                                    <i class="mdi mdi-check-circle-outline mr-1"></i> Confirmed
                                                </span>
                                            @endif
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