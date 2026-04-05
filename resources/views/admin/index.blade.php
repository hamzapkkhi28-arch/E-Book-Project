@extends('mylayout.adminlayout')

@section('admin_dash')

<style>
  
    .content-wrapper {
        background-color: #0f172a !important; /* Tailwind Slate 900 */
    }

    /* Glassmorphism Soft Cards */
    .glass-card {
        background-color: #1e293b; /* Tailwind Slate 800 */
        border-radius: 16px;
        border: 1px solid rgba(255, 255, 255, 0.05);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }

    .glass-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 35px -5px rgba(0, 0, 0, 0.5);
        border-color: rgba(99, 102, 241, 0.3); /* Indigo soft glow on hover */
    }

    /* Vibrant Gradient Welcome Banner */
    .welcome-banner-modern {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); /* Indigo to Violet */
        border-radius: 16px;
        padding: 35px 40px;
        box-shadow: 0 15px 30px rgba(124, 58, 237, 0.3);
        position: relative;
        overflow: hidden;
    }
    
    /* Banner Decorative Shapes */
    .welcome-banner-modern::after {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }

    /* Modern Gradient Icon Boxes */
    .icon-box-modern {
        width: 55px;
        height: 55px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        color: #ffffff;
        box-shadow: 0 8px 15px rgba(0,0,0,0.2);
    }
    
    .bg-grad-blue { background: linear-gradient(135deg, #3b82f6, #2563eb); box-shadow: 0 8px 15px rgba(59, 130, 246, 0.3); }
    .bg-grad-green { background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 8px 15px rgba(16, 185, 129, 0.3); }
    .bg-grad-orange { background: linear-gradient(135deg, #f59e0b, #d97706); box-shadow: 0 8px 15px rgba(245, 158, 11, 0.3); }
    .bg-grad-purple { background: linear-gradient(135deg, #8b5cf6, #6d28d9); box-shadow: 0 8px 15px rgba(139, 92, 246, 0.3); }

    /* Modern Clean Table */
    .table-modern {
        width: 100%;
        color: #cbd5e1;
        border-collapse: separate;
        border-spacing: 0 12px;
    }
    .table-modern th {
        color: #94a3b8;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 1px;
        border: none;
        padding: 0 15px 10px 15px;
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

    /* Pill Badges */
    .status-pill {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.5px;
    }
    .pill-paid { background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(52, 211, 153, 0.3); }
    .pill-pending { background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(251, 191, 36, 0.3); }
    .pill-rejected { background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(248, 113, 113, 0.3); }

    /* Custom Text Colors for this theme */
    .text-light-gray { color: #cbd5e1 !important; }
    .text-muted-gray { color: #94a3b8 !important; }
    
    /* Button Modern */
    .btn-modern-light {
        background: rgba(255,255,255,0.2);
        color: white;
        border: 1px solid rgba(255,255,255,0.4);
        border-radius: 30px;
        padding: 10px 25px;
        font-weight: 600;
        backdrop-filter: blur(5px);
        transition: 0.3s;
    }
    .btn-modern-light:hover {
        background: rgba(255,255,255,0.3);
        color: white;
        transform: translateY(-2px);
    }
</style>

<div class="main-panel">
    <div class="content-wrapper">
        
        <div class="row mb-4">
            <div class="col-12">
                <div class="welcome-banner-modern d-flex flex-column flex-md-row align-items-center justify-content-between">
                    <div class="mb-3 mb-md-0 position-relative" style="z-index: 2;">
                        <h2 class="text-white font-weight-bold mb-2" style="font-size: 1.8rem; letter-spacing: 0.5px;">Welcome back, Admin! 👋</h2>
                        <p class="text-light mb-0" style="font-size: 15px; opacity: 0.9;">Your store overview and metrics are looking great today.</p>
                    </div>
                    <a href="{{ url('add_book') }}" class="btn btn-modern-light position-relative" style="z-index: 2; text-decoration: none;">
                        <i class="mdi mdi-plus-circle-outline mr-2"></i> Add New Book
                    </a>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-3 grid-margin stretch-card">
                <div class="card glass-card w-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted-gray mb-2" style="font-size: 13px; text-transform: uppercase; font-weight: 600;">Total Books</h6>
                            <div class="d-flex align-items-end">
                                <h2 class="text-white mb-0 font-weight-bold" style="font-size: 2.2rem;">150</h2>
                                <span class="ml-2 mb-1" style="color: #34d399; font-size: 13px; font-weight: bold;">+5 New</span>
                            </div>
                        </div>
                        <div class="icon-box-modern bg-grad-blue">
                            <i class="mdi mdi-book-open-page-variant"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 grid-margin stretch-card">
                <div class="card glass-card w-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted-gray mb-2" style="font-size: 13px; text-transform: uppercase; font-weight: 600;">Registered Users</h6>
                            <div class="d-flex align-items-end">
                                <h2 class="text-white mb-0 font-weight-bold" style="font-size: 2.2rem;">324</h2>
                                <span class="ml-2 mb-1" style="color: #34d399; font-size: 13px; font-weight: bold;">+12 Today</span>
                            </div>
                        </div>
                        <div class="icon-box-modern bg-grad-green">
                            <i class="mdi mdi-account-multiple"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 grid-margin stretch-card">
                <div class="card glass-card w-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted-gray mb-2" style="font-size: 13px; text-transform: uppercase; font-weight: 600;">Total Orders</h6>
                            <div class="d-flex align-items-end">
                                <h2 class="text-white mb-0 font-weight-bold" style="font-size: 2.2rem;">89</h2>
                                <span class="ml-2 mb-1" style="color: #f87171; font-size: 13px; font-weight: bold;">-2%</span>
                            </div>
                        </div>
                        <div class="icon-box-modern bg-grad-orange">
                            <i class="mdi mdi-cart"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 grid-margin stretch-card">
                <div class="card glass-card w-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted-gray mb-2" style="font-size: 13px; text-transform: uppercase; font-weight: 600;">Revenue</h6>
                            <div class="d-flex align-items-end">
                                <h2 class="text-white mb-0 font-weight-bold" style="font-size: 2.2rem;">$1,234</h2>
                                <span class="ml-2 mb-1" style="color: #34d399; font-size: 13px; font-weight: bold;">+15%</span>
                            </div>
                        </div>
                        <div class="icon-box-modern bg-grad-purple">
                            <i class="mdi mdi-currency-usd"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-12 grid-margin stretch-card">
                <div class="card glass-card w-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="text-white font-weight-bold m-0">Recent Orders Overview</h4>
                            <button class="btn btn-sm btn-outline-secondary" style="border-radius: 8px;">View All</button>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table-modern text-center">
                                <thead>
                                    <tr>
                                        <th class="text-left">Client Name</th>
                                        <th>Book Title</th>
                                        <th>Price</th>
                                        <th>Order Date</th>
                                        <th>Payment Mode</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-white text-left font-weight-bold">Henry Klein</td>
                                        <td class="text-light-gray">Harry Potter & The Goblet</td>
                                        <td class="text-white font-weight-bold">$15.00</td>
                                        <td class="text-muted-gray">12 Oct 2024</td>
                                        <td class="text-muted-gray">Credit card</td>
                                        <td><span class="status-pill pill-paid">Paid</span></td>
                                    </tr>
                                    <tr>
                                        <td class="text-white text-left font-weight-bold">Estella Bryan</td>
                                        <td class="text-light-gray">Rich Dad Poor Dad</td>
                                        <td class="text-white font-weight-bold">$12.50</td>
                                        <td class="text-muted-gray">11 Oct 2024</td>
                                        <td class="text-muted-gray">Cash on Delivery</td>
                                        <td><span class="status-pill pill-pending">Pending</span></td>
                                    </tr>
                                    <tr>
                                        <td class="text-white text-left font-weight-bold">Lucy Abbott</td>
                                        <td class="text-light-gray">The Silent Echoes</td>
                                        <td class="text-white font-weight-bold">$20.00</td>
                                        <td class="text-muted-gray">10 Oct 2024</td>
                                        <td class="text-muted-gray">Online Payment</td>
                                        <td><span class="status-pill pill-rejected">Rejected</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 grid-margin stretch-card">
                <div class="card glass-card w-100">
                    <div class="card-body">
                        <h4 class="text-white font-weight-bold mb-4">Task Manager</h4>
                        <div class="add-items d-flex mb-4">
                            <input type="text" class="form-control text-white" placeholder="Add a new task..." style="background: #0f172a; border: 1px solid #334155; border-radius: 8px;">
                            <button class="btn text-white font-weight-bold ml-2" style="background: linear-gradient(135deg, #4f46e5, #3b82f6); border: none; border-radius: 8px;">Add</button>
                        </div>
                        <div class="list-wrapper">
                            <ul class="d-flex flex-column-reverse text-white list-unstyled mb-0" style="line-height: 2.5;">
                                <li class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2" style="border-color: #334155 !important;">
                                    <div class="form-check m-0">
                                        <label class="form-check-label text-light-gray">
                                            <input class="checkbox" type="checkbox"> Check essay competition results
                                        </label>
                                    </div>
                                </li>
                                <li class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2" style="border-color: #334155 !important;">
                                    <div class="form-check m-0">
                                        <label class="form-check-label text-muted-gray">
                                            <input class="checkbox" type="checkbox" checked> <s>Upload 5 new Islamic books</s>
                                        </label>
                                    </div>
                                </li>
                                <li class="d-flex justify-content-between align-items-center">
                                    <div class="form-check m-0">
                                        <label class="form-check-label text-light-gray">
                                            <input class="checkbox" type="checkbox"> Verify new user payments
                                        </label>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 grid-margin stretch-card">
                <div class="card glass-card w-100">
                    <div class="card-body">
                        <h4 class="text-white font-weight-bold mb-4">Traffic Sources</h4>
                        <div class="table-responsive">
                            <table class="table table-borderless text-white w-100">
                                <tbody>
                                    <tr class="border-bottom" style="border-color: #334155 !important;">
                                        <td class="py-3 px-0"><i class="flag-icon flag-icon-pk" title="pk" style="font-size: 20px; border-radius: 4px;"></i></td>
                                        <td class="py-3 text-light-gray font-weight-bold">Pakistan</td>
                                        <td class="py-3 text-right">2,500</td>
                                        <td class="py-3 text-right font-weight-bold text-success">70.35%</td>
                                    </tr>
                                    <tr class="border-bottom" style="border-color: #334155 !important;">
                                        <td class="py-3 px-0"><i class="flag-icon flag-icon-us" title="us" style="font-size: 20px; border-radius: 4px;"></i></td>
                                        <td class="py-3 text-light-gray font-weight-bold">USA</td>
                                        <td class="py-3 text-right">500</td>
                                        <td class="py-3 text-right font-weight-bold text-primary">15.00%</td>
                                    </tr>
                                    <tr>
                                        <td class="py-3 px-0"><i class="flag-icon flag-icon-gb" title="gb" style="font-size: 20px; border-radius: 4px;"></i></td>
                                        <td class="py-3 text-light-gray font-weight-bold">United Kingdom</td>
                                        <td class="py-3 text-right">300</td>
                                        <td class="py-3 text-right font-weight-bold text-warning">10.00%</td>
                                    </tr>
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
            <span class="text-muted-gray d-block text-center text-sm-left d-sm-inline-block">Copyright © Hamza Admin 2024</span>
        </div>
    </footer>
</div>

@endsection