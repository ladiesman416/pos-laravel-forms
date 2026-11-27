@extends('layouts.app')

@section('title', 'Customer Accounts')

@section('content')
    <h1>Customer Accounts</h1>
    <a href="{{ route('customers.create') }}" class="btn">Add Customer</a>
    <br><br>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($customers as $customer)
                <tr>
                    <td>{{ $customer->id }}</td>
                    <td>{{ $customer->full_name }}</td>
                    <td>{{ $customer->email }}</td>
                    <td>{{ $customer->phone }}</td>
                    <td><a href="{{ route('customers.edit', $customer) }}" class="btn btn-small">Edit</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection