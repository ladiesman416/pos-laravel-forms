@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
    <h1>Edit User</h1>

    <form method="POST" action="{{ route('users.update', $user) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}">
        @error('username')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="full_name">Full Name</label>
        <input type="text" id="full_name" name="full_name" value="{{ old('full_name', $user->full_name) }}">
        @error('full_name')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="avatar">Profile Picture (JPG, PNG or WEBP, max 2MB)</label>
        <img class="avatar"
             src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('images/placeholder.svg') }}"
             alt="Current avatar">
        <input type="file" id="avatar" name="avatar">
        @error('avatar')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn">Update User</button>
        <a href="{{ route('users') }}" class="btn">Cancel</a>
    </form>
@endsection