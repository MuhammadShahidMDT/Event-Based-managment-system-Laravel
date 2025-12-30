@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-speedometer2"></i> Dashboard</h4>
            </div>
            <div class="card-body">
                <h5>Welcome, {{ $user->name }}!</h5>
                <p class="text-muted">
                    @if($user->isAdmin())
                        You are logged in as an <strong>Admin</strong>. You can view and manage all tasks.
                    @else
                        You are logged in as a <strong>User</strong>. You can create and manage your own tasks.
                    @endif
                </p>
                <a href="{{ route('tasks.index') }}" class="btn btn-primary">
                    <i class="bi bi-list-task"></i> View Tasks
                </a>
                <a href="{{ route('tasks.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Create New Task
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

