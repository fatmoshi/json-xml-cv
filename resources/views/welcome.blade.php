@extends('layouts.app')

@section('content')
    <div style="text-align: center; padding: 60px 20px;">
        <h1>Welcome to CV Management System</h1>
        <p>Manage and view CVs securely.</p>

        @auth
            @if(auth()->user()->email === 'admin@gmail.com')
                <a href="{{ route('cv.index') }}" style="display: inline-block; margin-top: 20px; padding: 12px 24px; background-color: #007BFF; color: white; text-decoration: none; border-radius: 4px;">
                    Go to Admin Dashboard
                </a>
            @else
                <div style="margin-top: 20px; padding: 15px; background-color: #fff3cd; color: #856404; border: 1px solid #ffeaa7; border-radius: 4px;">
                    You are logged in but not authorized to view CVs.
                </div>
            @endif
        @else
            <a href="{{ route('login') }}" style="display: inline-block; margin-top: 20px; padding: 12px 24px; background-color: #28a745; color: white; text-decoration: none; border-radius: 4px;">
                Login to Continue
            </a>
        @endauth
    </div>
@endsection