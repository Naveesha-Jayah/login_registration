@extends('layouts.auth')

@section('title', 'Verify OTP')

@section('content')
    <h2>Verify Your Email</h2>
    <p>Enter the 6-digit code sent to<br><strong>{{ $email }}</strong></p>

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

    <form action="{{ route('otp.verify.submit') }}" method="POST">
        @csrf

        <input type="hidden" name="identifier" value="{{ $email }}">
        <input type="hidden" name="type" value="{{ session('reset_email') ? 'password_reset' : 'registration' }}">

        <div class="form-group">
            <label for="otp">OTP Code</label>
            <input type="text" id="otp" name="otp" class="otp-input" maxlength="6" pattern="[0-9]{6}" placeholder="123456" required autofocus>
            <small style="color: #999; font-size: 13px; display: block; text-align: center; margin-top: 5px;">
                Code expires in 10 minutes
            </small>
        </div>

        <button type="submit">Verify OTP</button>
    </form>

    <div class="resend-link">
        <form action="{{ route('otp.resend') }}" method="POST" style="display: inline;">
            @csrf
            <span style="color: #666;">Didn't receive the code?</span>
            <button type="submit">Resend OTP</button>
        </form>
    </div>

    <div class="links" style="margin-top: 20px;">
        <a href="{{ route('login') }}">Back to Login</a>
    </div>
@endsection
