@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
    <h2>Reset Password</h2>
    <p>Enter your new password</p>

    {{-- Display success messages --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Display validation errors --}}
    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('password.reset.submit') }}" method="POST">
        @csrf

        <input type="hidden" name="email" value="{{ $email }}">

        <div class="form-group">
            <label for="password">New Password</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required autofocus>
            <small style="color: #999; font-size: 13px;">Minimum 8 characters</small>
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm New Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required>
        </div>

        <button type="submit">Reset Password</button>
    </form>

    <div class="links">
        <a href="{{ route('login') }}">Back to Login</a>
    </div>
@endsection
