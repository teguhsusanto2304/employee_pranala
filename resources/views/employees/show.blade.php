@extends('layouts.app')
@section('content')
    <div class="jumbotron">
        <h1 class="display-4">Show Employee Detail</h1>
        <p class="lead">This is a simple application to manage employee records.</p>
        <hr class="my-4">
        <p>Use the navigation menu to view, add, edit, or delete employees.</p>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Back</a> 
        <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-warning">Edit</a>
        <form action="{{ route('employees.destroy', $employee->id) }}" method="POST " style="display:inline-block;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this employee?')">Delete</button> 
        </form>
        <hr>
        <h3>Employee Details</h3>
        <p><strong>Name:</strong> {{ $employee->name }}</p>
        <p><strong>Email:</strong> {{ $employee->email }}</p>
        <p><strong>Phone:</strong> {{ $employee->phone }}</p>
        <p><strong>Position:</strong> {{ $employee->position }}</p>
        <p><strong>Salary:</strong> ${{ number_format($employee->salary, 2) }}</p>
        
    </div>