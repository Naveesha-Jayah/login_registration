@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
    <h2>Forgot Password</h2>
    <p>Enter your email to receive a password reset code</p>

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

    <form action="{{ route('password.forgot.submit') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="john@example.com" required autofocus>
        </div>

        <button type="submit">Send Reset Code</button>
    </form>

    <div class="links">
        <a href="{{ route('login') }}">Back to Login</a>
    </div>

    <div class="links" style="margin-top: 10px;">
        Don't have an account? <a href="{{ route('register') }}">Register here</a>
    </div>
@endsection
