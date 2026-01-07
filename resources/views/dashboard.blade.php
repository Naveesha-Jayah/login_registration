<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }
        
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 15px 30px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar h1 {
            font-size: 24px;
        }
        
        .navbar .user-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .navbar .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid white;
        }
        
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .card h2 {
            margin-bottom: 20px;
            color: #333;
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .btn {
            padding: 10px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-weight: 500;
        }
        
        .btn:hover {
            opacity: 0.9;
        }
        
        .btn-secondary {
            background: #6c757d;
        }
        
        .btn-danger {
            background: #dc3545;
        }
        
        .user-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .user-info-item {
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .user-info-item label {
            font-weight: 600;
            color: #666;
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
        }
        
        .user-info-item value {
            color: #333;
            font-size: 16px;
        }
        
        .oauth-section {
            margin-top: 30px;
        }
        
        .oauth-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-success {
            background: #d4edda;
            color: #155724;
        }
        
        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>Dashboard</h1>
        <div class="user-menu">
            @if($user->avatar)
                <img src="{{ $user->avatar }}" alt="Avatar" class="avatar">
            @else
                <div class="avatar" style="background: white; color: #667eea; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                    {{ substr($user->name, 0, 1) }}
                </div>
            @endif
            <span>{{ $user->name }}</span>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-secondary">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">
        {{-- Success messages --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Warning messages --}}
        @if(session('warning'))
            <div class="alert alert-warning">
                {{ session('warning') }}
            </div>
        @endif

        <div class="card">
            <h2>Welcome, {{ $user->name }}! 👋</h2>
            <p style="color: #666; margin-bottom: 30px;">You are successfully logged in to your account.</p>

            <div class="user-info">
                <div class="user-info-item">
                    <label>Full Name</label>
                    <value>{{ $user->name }}</value>
                </div>
                <div class="user-info-item">
                    <label>Email</label>
                    <value>{{ $user->email }}</value>
                </div>
                @if($user->phone)
                <div class="user-info-item">
                    <label>Phone</label>
                    <value>{{ $user->phone }}</value>
                </div>
                @endif
                <div class="user-info-item">
                    <label>Account Status</label>
                    <value>
                        @if($user->is_verified)
                            <span class="badge badge-success">✓ Verified</span>
                        @else
                            <span class="badge badge-danger">✗ Not Verified</span>
                        @endif
                    </value>
                </div>
            </div>

            <div class="oauth-section">
                <h3>Connected Accounts</h3>
                <p style="color: #666; margin-bottom: 15px; font-size: 14px;">
                    Link your social accounts for quick login
                </p>

                <div class="oauth-buttons">
                    @if($user->google_id)
                        <form action="{{ route('oauth.unlink', 'google') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-danger">
                                <span class="badge badge-success" style="margin-right: 5px;">✓</span> Unlink Google
                            </button>
                        </form>
                    @else
                        <a href="{{ route('oauth.redirect', 'google') }}" class="btn">
                            Link Google Account
                        </a>
                    @endif

                    @if($user->facebook_id)
                        <form action="{{ route('oauth.unlink', 'facebook') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-danger">
                                <span class="badge badge-success" style="margin-right: 5px;">✓</span> Unlink Facebook
                            </button>
                        </form>
                    @else
                        <a href="{{ route('oauth.redirect', 'facebook') }}" class="btn">
                            Link Facebook Account
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="card">
            <h2>Student Management</h2>
            <p style="color: #666; margin-bottom: 20px;">Manage your student records</p>
            <a href="{{ route('students.index') }}" class="btn">Go to Students CRUD</a>
        </div>
    </div>
</body>
</html>
