@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <h2>Login</h2>
    <p>Please login to continue.</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div style="margin-bottom: 15px;">
            <label for="email">Email</label><br>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                   style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            @error('email')
                <div style="color: red; font-size: 0.9em;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label for="password">Password</label><br>
            <input type="password" name="password" id="password" required
                   style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            @error('password')
                <div style="color: red; font-size: 0.9em;">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <button type="submit" style="padding: 10px 20px; background-color: #007BFF; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Login
            </button>
        </div>
    </form>

    @if ($errors->any())
        <div style="margin-top: 20px; padding: 10px; background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 4px;">
            Invalid email or password.
        </div>
    @endif
@endsection