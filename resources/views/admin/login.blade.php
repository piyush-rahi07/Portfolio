@extends('layouts.app')

@section('content')
<div class="section" style="max-width: 520px; margin: 0 auto;">
    <div class="surface" style="padding: 36px;">
        <span class="eyebrow">Admin Login</span>
        <h2 style="margin-top: 14px;">Portfolio Admin Panel</h2>
        @if($errors->any())
            <div class="message" style="background: rgba(255, 77, 51, 0.12); border-color: rgba(255, 77, 51, 0.28); color: #ffb3ab; margin-top: 20px;">
                {{ $errors->first() }}
            </div>
        @endif
        <form method="POST" action="{{ route('admin.login.submit') }}" class="input-group" style="margin-top: 28px;">
            @csrf
            <input type="password" name="password" placeholder="Enter admin password" class="form-control" required />
            <button type="submit" class="button">Login</button>
        </form>
    </div>
</div>
@endsection
