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

    /* Role Badges */
    .role-badge {
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        display: inline-block;
    }
    .badge-user {
        background: rgba(139, 92, 246, 0.15); 
        color: #c4b5fd;
        border: 1px solid rgba(139, 92, 246, 0.3);
    }
    .badge-admin {
        background: rgba(16, 185, 129, 0.15); 
        color: #34d399;
        border: 1px solid rgba(52, 211, 153, 0.3);
    }

    /* Modern Action Buttons */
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
                    <h3 class="text-white font-weight-bold mb-1" style="letter-spacing: 0.5px;">All Registered Users</h3>
                    <p class="text-light mb-0" style="opacity: 0.8; font-size: 14px;">Manage and view all users from the system.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 grid-margin stretch-card">
                <div class="card glass-card w-100">
                    <div class="card-body p-4">
                        
                        @if (session()->has('message'))
                            <div class="alert alert-modern alert-dismissible fade show" role="alert">
                                {{ session()->get('message') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        <h4 class="text-white font-weight-bold mb-4">List of all users from <span style="color: #f87171;">users</span> table</h4>
                        
                        <div class="table-responsive">
                            <table class="table-modern text-left">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Address</th>
                                        <th>Role</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                    @foreach ($data as $user)
                                        <tr>
                                            <td class="text-white font-weight-bold">{{ $user->id }}</td>
                                            <td class="text-light-gray">{{ $user->name }}</td>
                                            <td class="text-light-gray">{{ $user->email }}</td>
                                            <td class="text-light-gray">{{ $user->address }}</td>
                                            
                                            <td>
                                                @if ($user->user_role == '1')
                                                    <span class="role-badge badge-admin">Admin</span>
                                                @else
                                                    <span class="role-badge badge-user">User</span>
                                                @endif
                                            </td>

                                            <td>
                                                <a href="{{ url('delete_user', $user->id) }}"
                                                   onclick="return confirm('Are you sure you want to delete this user?')"
                                                   class="btn-modern-danger">
                                                   Delete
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