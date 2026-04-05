@extends('mylayout.adminlayout')

@section('admin_dash')

<style>
  
       
    .content-wrapper {
        background-color: #0f172a !important; 
    }

    /* Glassmorphism Soft Cards */
    .glass-card {
        background-color: #1e293b !important; 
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

    /* Modern Info Button (For Modal Trigger) */
    .btn-modern-info {
        background: rgba(59, 130, 246, 0.15);
        color: #60a5fa;
        border: 1px solid rgba(96, 165, 250, 0.3);
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-modern-info:hover {
        background: #3b82f6;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3);
    }

    /* Modern Input Form Styling */
    .input-modern {
        background-color: #0f172a !important;
        border: 1px solid #334155 !important;
        color: #ffffff !important;
        border-radius: 10px;
        padding: 14px 20px;
        transition: 0.3s;
        width: 100%;
    }
    .input-modern:focus {
        border-color: #8b5cf6 !important;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.2) !important;
        outline: none;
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

    /* Gradient Success Button */
    .btn-grad-success {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 12px 25px;
        font-weight: 700;
        letter-spacing: 0.5px;
        transition: 0.3s;
    }
    .btn-grad-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(16, 185, 129, 0.3);
        color: white;
    }

    /* Modal Styling */
    .modal-content.glass-card {
        border: 1px solid rgba(255,255,255,0.1);
    }
    .modal-header {
        border-bottom: 1px solid #334155;
    }
    .modal-footer {
        border-top: 1px solid #334155;
    }
    .close-btn {
        color: #94a3b8;
        background: none;
        border: none;
        font-size: 1.5rem;
        transition: 0.3s;
    }
    .close-btn:hover {
        color: #f87171;
    }
    .essay-content-box {
        background: #0f172a;
        padding: 20px;
        border-radius: 12px;
        border: 1px solid #334155;
        color: #cbd5e1;
        font-size: 15px;
    }
</style>

<div class="main-panel">
    <div class="content-wrapper">
        
        <div class="row mb-4">
            <div class="col-12">
                <div class="page-header-modern">
                    <h3 class="text-white font-weight-bold mb-1" style="letter-spacing: 0.5px;">Submitted Essays</h3>
                    <p class="text-light mb-0" style="opacity: 0.8; font-size: 14px;">Review student essays, assign marks, and provide feedback.</p>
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
                                        <th>User Name</th>
                                        <th>Topic</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($essays as $essay)
                                        <tr>
                                            <td class="text-white font-weight-bold" style="font-size: 1.05rem;">{{ $essay->user_name }}</td>
                                            <td style="color: #cbd5e1;">{{ $essay->topic }}</td>
                                            <td style="color: #94a3b8;">{{ $essay->created_at->format('d M, Y') }}</td>
                                            <td>
                                                <button type="button" class="btn-modern-info" data-toggle="modal" data-target="#readEssay{{ $essay->id }}">
                                                    <i class="mdi mdi-eye mr-1"></i> Read Essay
                                                </button>
                                            </td>
                                        </tr>

                                        <div class="modal fade" id="readEssay{{ $essay->id }}" tabindex="-1" role="dialog">
                                            <div class="modal-dialog modal-lg" role="document">
                                                <div class="modal-content glass-card">
                                                    
                                                    <div class="modal-header">
                                                        <h5 class="modal-title text-white font-weight-bold">Essay by <span style="color: #60a5fa;">{{ $essay->user_name }}</span></h5>
                                                        <button type="button" class="close-btn" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    
                                                    <div class="modal-body">
                                                        <div class="mb-4">
                                                            <h6 class="text-white mb-3" style="font-size: 16px;"><strong>Topic:</strong> <span style="color: #94a3b8;">{{ $essay->topic }}</span></h6>
                                                            <div class="essay-content-box">
                                                                <p style="white-space: pre-wrap; line-height: 1.8; margin-bottom: 0;">{{ $essay->content }}</p>
                                                            </div>
                                                        </div>

                                                        <div class="mt-4 pt-3" style="border-top: 1px dashed #334155;">
                                                            <h6 class="text-white mb-3">Evaluate & Grade</h6>
                                                            
                                                            <form action="{{ url('add_marks', $essay->id) }}" method="POST">
                                                                @csrf
                                                                <div class="form-group mb-4">
                                                                    <label class="form-label-custom">Assign Marks (0-100)</label>
                                                                    <input type="number" name="marks" class="form-control input-modern" placeholder="E.g. 85" required>
                                                                </div>
                                                                
                                                                <div class="form-group mb-4">
                                                                    <label class="form-label-custom">Feedback</label>
                                                                    <textarea name="feedback" class="form-control input-modern" rows="3" placeholder="Write constructive feedback here..."></textarea>
                                                                </div>
                                                                
                                                                <div class="text-right">
                                                                    <button type="submit" class="btn-grad-success">
                                                                        <i class="mdi mdi-check-circle mr-1"></i> Submit Result
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" style="border-radius: 8px; background: #334155; border: none;" data-dismiss="modal">Close</button>
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                        </div>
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