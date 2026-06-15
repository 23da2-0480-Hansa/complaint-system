<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit Complaint - Complaint System</title>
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
        }

        .edit-container {
            max-width: 700px;
            margin: auto;
            background: #fffaf3;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(54, 42, 7, 0.3);
            overflow: hidden;
        }

        .edit-header {
            background: #362a07;
            color: white;
            padding: 30px;
        }

        .edit-header h1 {
            font-size: 28px;
            margin-bottom: 5px;
        }

        .edit-header p {
            opacity: 0.9;
        }

        .edit-content {
            padding: 40px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 10px;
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
        }

        input[type="text"]:focus,
        textarea:focus {
            border-color: #b08b59;
            outline: none;
            box-shadow: 0 0 0 3px rgba(176, 139, 89, 0.1);
        }

        textarea {
            min-height: 150px;
            resize: vertical;
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn-update {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            flex: 1;
        }

        .btn-update:hover {
            background: #45a049;
            transform: translateY(-2px);
        }

        .btn-cancel {
            background: #999;
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
            flex: 1;
        }

        .btn-cancel:hover {
            background: #777;
            transform: translateY(-2px);
        }

        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-weight: 500;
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

        @media (max-width: 768px) {
            .edit-content {
                padding: 20px;
            }
            
            .button-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="edit-container">
        <div class="edit-header">
            <h1>✏️ Edit Complaint</h1>
            <p>Update your complaint details</p>
        </div>
        
        <div class="edit-content">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $error)
                        • {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <form action="{{ url('/student/complaint/update/' . $complaint->id) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="title">Complaint Title</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $complaint->title) }}" required>
                </div>

                <div class="form-group">
                    <label for="description">Complaint Description</label>
                    <textarea id="description" name="description" required>{{ old('description', $complaint->description) }}</textarea>
                </div>

                <div class="button-group">
                    <button type="submit" class="btn-update">💾 Update Complaint</button>
                    <a href="{{ url('/student/dashboard') }}" class="btn-cancel">❌ Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>