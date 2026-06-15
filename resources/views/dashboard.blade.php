<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Student Dashboard - Complaint System</title>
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
            padding: 40px 20px;
            color: #333;
        }

        .dashboard-container {
            max-width: 1200px;
            margin: auto;
            background: #fffaf3;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(54, 42, 7, 0.3);
            overflow: hidden;
        }

        /* Header Section */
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

        .user-info {
            position: absolute;
            top: 30px;
            right: 40px;
            text-align: right;
        }

        .user-name {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .logout-link {
            background: #8d1003;
            color: white;
            padding: 8px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .logout-link:hover {
            background: #aa1204;
            transform: translateY(-2px);
        }

        /* Main Content */
        .main-content {
            padding: 40px;
        }

        /* Form Section */
        .form-section {
            background: #fef9f0;
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 40px;
            border: 1px solid #e8dcc8;
        }

        .form-section h2 {
            color: #362a07;
            font-size: 24px;
            margin-bottom: 20px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-section h2::before {
            content: "📝";
            font-size: 28px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #362a07;
            font-size: 14px;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e0d5c4;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: white;
            resize: vertical;
        }

        input[type="text"]:focus,
        textarea:focus {
            border-color: #b08b59;
            outline: none;
            box-shadow: 0 0 0 3px rgba(176, 139, 89, 0.1);
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .btn-submit {
            background: #362a07;
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }

        .btn-submit:hover {
            background: #5a3e11;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(54, 42, 7, 0.3);
        }

        /* Complaints Section */
        .complaints-section {
            margin-top: 40px;
        }

        .complaints-section h2 {
            color: #362a07;
            font-size: 24px;
            margin-bottom: 20px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .complaints-section h2::before {
            content: "📋";
            font-size: 28px;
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

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn-edit {
            background: #4CAF50;
            color: white;
            padding: 6px 15px;
            border: none;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .btn-edit:hover {
            background: #45a049;
            transform: translateY(-1px);
        }

        .btn-delete {
            background: #f44336;
            color: white;
            padding: 6px 15px;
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
            .main-content {
                padding: 20px;
            }

            .header {
                padding: 20px;
            }

            .user-info {
                position: static;
                text-align: left;
                margin-top: 15px;
            }

            table th,
            table td {
                padding: 10px;
                font-size: 12px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn-edit,
            .btn-delete {
                width: 100%;
                text-align: center;
            }
        }

        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Header Section -->
        <div class="header">
            <h1>Student Complaint Dashboard</h1>
            <p>Manage and track your complaints efficiently</p>
            <div class="user-info">
                <div class="user-name">👋 Welcome, {{ htmlspecialchars($name) }}!</div>
                <form action="{{ url('/student/logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-link" style="background: none; border: none; cursor: pointer;">🚪 Logout</button>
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

            @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $error)
                        • {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <!-- Submit Complaint Form -->
            <div class="form-section">
                <h2>Submit New Complaint</h2>
                <form action="{{ url('/student/complaint/store') }}" method="POST" id="complaintForm">
                    @csrf
                    <div class="form-group">
                        <label for="title">Complaint Title</label>
                        <input type="text" id="title" name="title" placeholder="Enter complaint title..." required>
                    </div>
                    <div class="form-group">
                        <label for="description">Complaint Description</label>
                        <textarea id="description" name="description" placeholder="Describe your complaint in detail..." required></textarea>
                    </div>
                    <button type="submit" class="btn-submit" id="submitBtn">
                        Submit Complaint
                    </button>
                </form>
            </div>

            <!-- Your Complaints Section -->
            <div class="complaints-section">
                <h2>Your Complaints</h2>
                <div class="table-wrapper">
                    @if(count($complaints) > 0)
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Submitted On</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($complaints as $complaint)
                                <tr>
                                    <td>#{{ $complaint->id }}</td>
                                    <td>
                                        <strong>{{ htmlspecialchars($complaint->title) }}</strong>
                                    </td>
                                    <td>{{ htmlspecialchars(substr($complaint->description, 0, 100)) }}{{ strlen($complaint->description) > 100 ? '...' : '' }}</td>
                                    <td>
                                        @php
                                            $statusClass = '';
                                            if($complaint->status == 'Pending') $statusClass = 'status-pending';
                                            elseif($complaint->status == 'In Progress') $statusClass = 'status-in-progress';
                                            else $statusClass = 'status-resolved';
                                        @endphp
                                        <span class="status-badge {{ $statusClass }}">
                                            {{ $complaint->status }}
                                        </span>
                                    </td>
                                    <td>{{ $complaint->created_at->format('d M Y, h:i A') }}</td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ url('/student/complaint/edit/' . $complaint->id) }}" class="btn-edit">
                                                ✏️ Edit
                                            </a>
                                            <form action="{{ url('/student/complaint/delete/' . $complaint->id) }}" method="POST" style="display:inline;" onsubmit="return confirmDelete()">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-delete">
                                                    🗑️ Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="empty-state">
                            No complaints submitted yet.<br>
                            Use the form above to submit your first complaint.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        // Form submission loading state
        document.getElementById('complaintForm')?.addEventListener('submit', function() {
            const btn = document.getElementById('submitBtn');
            btn.innerHTML = '<span class="loading"></span> Submitting...';
            btn.disabled = true;
        });

        // Delete confirmation
        function confirmDelete() {
            return confirm('Are you sure you want to delete this complaint? This action cannot be undone!');
        }

        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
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