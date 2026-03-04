@extends('layouts.app')
@section('content')
    <div class="jumbotron">
        <h1 class="display-4">Welcome to the Employee Management System</h1>
        <p class="lead">This is a simple application to manage employee records.</p>
        <hr class="my-4">
        <p>Use the navigation menu to view, add, edit, or delete employees.</p>
        <a class="btn btn-primary btn-lg" href="{{ route('employees.create') }}" role="button">Add New Employee</a>
        <a class="btn btn-secondary btn-lg" href="{{ route('employees.pdf') }}" role="button">Download PDF</a>
        @if(session('success'))
            <div class="alert alert-success mt-3">
                {{ session('success') }}
            </div>  
        @endif
    </div>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Position</th>
                <th>Salary</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($employees as $employee)
            <tr>
                <td>{{ $employee->name }}</td>
                <td>{{ $employee->email }}</td>
                <td>{{ $employee->phone }}</td>
                <td>{{ $employee->position }}</td>
                <td>${{ number_format($employee->salary, 2) }}</td>
                <td>
                    <a href="{{ route('employees.show', $employee->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this employee?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
@endsection