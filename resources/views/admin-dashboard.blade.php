<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard - Complaint Management System</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f0ec, #dfc5a3);
            min-height: 100vh;
            padding: 30px 20px;
            color: #333;
        }

        .admin-container {
            max-width: 1400px;
            margin: auto;
            background: #fffaf3;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(54, 42, 7, 0.3);
            overflow: hidden;
        }

        /* Header Styles */
        .header {
            background: #362a07;
            color: white;
            padding: 30px 40px;
            position: relative;
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 8px;
            font-weight: 700;
        }

        .header p {
            font-size: 16px;
            opacity: 0.9;
        }

        .admin-info {
            position: absolute;
            top: 30px;
            right: 40px;
            text-align: right;
        }

        .admin-name {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .logout-btn {
            background: #8d1003;
            color: white;
            padding: 8px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
            border: none;
            cursor: pointer;
        }

        .logout-btn:hover {
            background: #aa1204;
            transform: translateY(-2px);
        }

        /* Stats Cards */
        .stats-section {
            padding: 40px 40px 0 40px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            border: 1px solid #e8dcc8;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .stat-number {
            font-size: 32px;
            font-weight: 700;
            color: #362a07;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #666;
            font-size: 14px;
            font-weight: 600;
        }

        /* Main Content */
        .main-content {
            padding: 0 40px 40px 40px;
        }

        /* Search and Filter Section */
        .filter-section {
            background: #fef9f0;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 30px;
            border: 1px solid #e8dcc8;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
        }

        .search-box {
            flex: 1;
            min-width: 250px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 12px 15px 12px 40px;
            border: 2px solid #e0d5c4;
            border-radius: 12px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .search-box input:focus {
            border-color: #b08b59;
            outline: none;
        }

        .search-box::before {
            content: "🔍";
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
        }

        .filter-select {
            padding: 12px 20px;
            border: 2px solid #e0d5c4;
            border-radius: 12px;
            font-size: 14px;
            background: white;
            cursor: pointer;
        }

        /* Table Styles */
        .table-wrapper {
            overflow-x: auto;
            border-radius: 16px;
            border: 1px solid #e8dcc8;
            background: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        table thead {
            background: #b08b59;
            color: white;
        }

        table th {
            padding: 16px;
            text-align: left;
            font-weight: 700;
            font-size: 14px;
        }

        table td {
            padding: 16px;
            border-bottom: 1px solid #f0e8dd;
            vertical-align: middle;
        }

        table tbody tr:hover {
            background: #fef9f0;
        }

        /* Status Badges */
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background: #fff3e0;
            color: #ff9800;
            border: 1px solid #ff9800;
        }

        .status-in-progress {
            background: #e3f2fd;
            color: #2196F3;
            border: 1px solid #2196F3;
        }

        .status-resolved {
            background: #e8f5e9;
            color: #4CAF50;
            border: 1px solid #4CAF50;
        }

        /* Status Select Dropdown */
        .status-select {
            padding: 8px 12px;
            border-radius: 8px;
            border: 2px solid #e0d5c4;
            font-size: 13px;
            background: white;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .status-select:focus {
            border-color: #b08b59;
            outline: none;
        }

        /* Buttons */
        .btn {
            background: #362a07;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-left: 8px;
        }

        .btn:hover {
            background: #5a3e11;
            transform: translateY(-1px);
        }

        .btn-delete {
            background: #f44336;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-delete:hover {
            background: #da190b;
            transform: translateY(-1px);
        }

        .btn-view {
            background: #2196F3;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            font-size: 11px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .action-cell {
            min-width: 200px;
        }

        .action-forms {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal-content {
            background-color: #fffaf3;
            margin: 10% auto;
            padding: 0;
            border-radius: 16px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-header {
            background: #362a07;
            color: white;
            padding: 20px;
            border-radius: 16px 16px 0 0;
        }

        .modal-body {
            padding: 20px;
        }

        .modal-footer {
            padding: 20px;
            border-top: 1px solid #e8dcc8;
            text-align: right;
        }

        .close-modal {
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            color: white;
        }

        .close-modal:hover {
            color: #ccc;
        }

        /* Alert Messages */
        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-weight: 500;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-state::before {
            content: "📭";
            font-size: 50px;
            display: block;
            margin-bottom: 15px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header {
                padding: 20px;
            }

            .admin-info {
                position: static;
                text-align: left;
                margin-top: 15px;
            }

            .stats-section {
                padding: 20px;
            }

            .main-content {
                padding: 20px;
            }

            .filter-section {
                flex-direction: column;
            }

            .search-box {
                width: 100%;
            }

            .filter-select {
                width: 100%;
            }

            table th,
            table td {
                padding: 10px;
                font-size: 12px;
            }

            .action-forms {
                flex-direction: column;
            }

            .btn, .btn-delete {
                width: 100%;
                margin: 2px 0;
            }
        }

        /* Print Styles */
        @media print {
            .header .admin-info,
            .filter-section,
            .btn,
            .btn-delete,
            .action-forms form:last-child {
                display: none;
            }
            
            body {
                background: white;
                padding: 0;
            }
            
            .admin-container {
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Header Section -->
        <div class="header">
            <h1>📋 Admin Dashboard</h1>
            <p>Manage and track all student complaints</p>
            <div class="admin-info">
                <div class="admin-name">👨‍💼 Welcome, Admin!</div>
                <form action="{{ url('/admin/logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn">🚪 Logout</button>
                </form>
            </div>
        </div>

        <div class="main-content">
            <!-- Alert Messages -->
            @if(session('success'))
                <div class="alert alert-success">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    ✗ {{ session('error') }}
                </div>
            @endif

            <!-- Stats Section -->
            @php
                $total = $complaints->count();
                $pending = $complaints->where('status', 'Pending')->count();
                $inProgress = $complaints->where('status', 'In Progress')->count();
                $resolved = $complaints->where('status', 'Resolved')->count();
            @endphp

            <div class="stats-section">
                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <div class="stat-number">{{ $total }}</div>
                    <div class="stat-label">Total Complaints</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">⏳</div>
                    <div class="stat-number">{{ $pending }}</div>
                    <div class="stat-label">Pending</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">🔄</div>
                    <div class="stat-number">{{ $inProgress }}</div>
                    <div class="stat-label">In Progress</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">✅</div>
                    <div class="stat-number">{{ $resolved }}</div>
                    <div class="stat-label">Resolved</div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="Search by student name, title or description...">
                </div>
                <select id="statusFilter" class="filter-select">
                    <option value="all">All Status</option>
                    <option value="Pending">Pending</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Resolved">Resolved</option>
                </select>
            </div>

            <!-- Complaints Table -->
            <div class="table-wrapper">
                @if(count($complaints) > 0)
                    <table id="complaintsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Student Name</th>
                                <th>Email</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($complaints as $complaint)
                            <tr class="complaint-row" data-status="{{ $complaint->status }}">
                                <td>#{{ $complaint->id }}</td>
                                <td>
                                    <strong>{{ htmlspecialchars($complaint->student->name ?? 'N/A') }}</strong>
                                </td>
                                <td>{{ htmlspecialchars($complaint->student->username ?? 'N/A') }}</td>
                                <td>{{ htmlspecialchars($complaint->title) }}</td>
                                <td>
                                    {{ htmlspecialchars(substr($complaint->description, 0, 80)) }}
                                    @if(strlen($complaint->description) > 80)
                                        <button class="btn-view" onclick="viewComplaint({{ $complaint->id }}, '{{ addslashes($complaint->title) }}', '{{ addslashes($complaint->description) }}')">View More</button>
                                    @endif
                                </td>
                                <td>
                                    <span class="status-badge 
                                        @if($complaint->status == 'Pending') status-pending
                                        @elseif($complaint->status == 'In Progress') status-in-progress
                                        @else status-resolved @endif">
                                        {{ $complaint->status }}
                                    </span>
                                </td>
                                <td>{{ $complaint->created_at->format('d M Y, h:i A') }}</td>
                                <td class="action-cell">
                                    <div class="action-forms">
                                        <!-- Status Update Form -->
                                        <form method="POST" action="{{ url('/admin/update-status') }}" style="display:inline;">
                                            @csrf
                                            <input type="hidden" name="complaint_id" value="{{ $complaint->id }}">
                                            <select name="status" class="status-select">
                                                <option value="Pending" {{ $complaint->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="In Progress" {{ $complaint->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                                <option value="Resolved" {{ $complaint->status == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                                            </select>
                                            <button type="submit" class="btn">Update</button>
                                        </form>
                                        
                                        <!-- Delete Button for Admin -->
                                        <form action="{{ url('/admin/delete-complaint/' . $complaint->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this complaint? This action cannot be undone!')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-state">
                        No complaints found in the system.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- View Complaint Modal -->
    <div id="complaintModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <span class="close-modal">&times;</span>
                <h3>📄 Complaint Details</h3>
            </div>
            <div class="modal-body">
                <h4 id="modalTitle"></h4>
                <p id="modalDescription"></p>
            </div>
            <div class="modal-footer">
                <button onclick="closeModal()" class="btn">Close</button>
            </div>
        </div>
    </div>

    <script>
        // Search functionality
        document.getElementById('searchInput')?.addEventListener('keyup', function() {
            let searchValue = this.value.toLowerCase();
            let rows = document.querySelectorAll('#complaintsTable tbody tr');
            
            rows.forEach(row => {
                let text = row.textContent.toLowerCase();
                if(text.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Status filter functionality
        document.getElementById('statusFilter')?.addEventListener('change', function() {
            let status = this.value;
            let rows = document.querySelectorAll('#complaintsTable tbody tr');
            
            rows.forEach(row => {
                if(status === 'all') {
                    row.style.display = '';
                } else {
                    let rowStatus = row.getAttribute('data-status');
                    if(rowStatus === status) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                }
            });
        });

        // Modal functionality
        let modal = document.getElementById('complaintModal');
        let span = document.getElementsByClassName('close-modal')[0];

        function viewComplaint(id, title, description) {
            document.getElementById('modalTitle').innerHTML = title;
            document.getElementById('modalDescription').innerHTML = description;
            modal.style.display = 'block';
        }

        function closeModal() {
            modal.style.display = 'none';
        }

        span?.addEventListener('click', closeModal);

        window.addEventListener('click', function(event) {
            if (event.target == modal) {
                closeModal();
            }
        });

        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            let alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.style.display = 'none';
                }, 300);
            });
        }, 5000);
    </script>
</body>
</html>