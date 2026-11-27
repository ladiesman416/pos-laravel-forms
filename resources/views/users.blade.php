@extends('layouts.app')

@section('title', 'User Accounts')

@section('content')
    <h1>User Accounts</h1>
    <a href="{{ route('users.create') }}" class="btn">Add User</a>
    <br><br>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Avatar</th>
                <th>Username</th>
                <th>Full Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>
                        <img class="avatar"
                             src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('images/placeholder.svg') }}"
                             alt="{{ $user->full_name }}">
                    </td>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->full_name }}</td>
                    <td><a href="{{ route('users.edit', $user) }}" class="btn btn-small">Edit</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection