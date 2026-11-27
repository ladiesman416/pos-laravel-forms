@extends('layouts.app')

@section('title', 'Edit Customer')

@section('content')
    <h1>Edit Customer</h1>

    <form method="POST" action="{{ route('customers.update', $customer) }}">
        @csrf
        @method('PUT')

        <label for="full_name">Full Name</label>
        <input type="text" id="full_name" name="full_name" value="{{ old('full_name', $customer->full_name) }}">
        @error('full_name')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $customer->email) }}">
        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="phone">Phone</label>
        <input type="text" id="phone" name="phone" value="{{ old('phone', $customer->phone) }}">
        @error('phone')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn">Update Customer</button>
        <a href="{{ route('customers') }}" class="btn">Cancel</a>
    </form>
@endsection