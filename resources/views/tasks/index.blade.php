@extends('layouts.app')

@section('title', 'Tasks')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-list-task"></i> Tasks</h4>
                <a href="{{ route('tasks.create') }}" class="btn btn-light btn-sm">
                    <i class="bi bi-plus-circle"></i> New Task
                </a>
            </div>
            <div class="card-body">
                @if($tasks->isEmpty())
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> No tasks found. <a href="{{ route('tasks.create') }}">Create your first task</a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>Due Date</th>
                                    @if(Auth::user()->isAdmin())
                                        <th>Created By</th>
                                    @endif
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tasks as $task)
                                    <tr>
                                        <td>
                                            <a href="{{ route('tasks.show', $task) }}" class="text-decoration-none">
                                                {{ $task->title }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="status-badge status-{{ $task->status }}">
                                                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($task->due_date)
                                                {{ $task->due_date->format('M d, Y') }}
                                            @else
                                                <span class="text-muted">No due date</span>
                                            @endif
                                        </td>
                                        @if(Auth::user()->isAdmin())
                                            <td>{{ $task->creator->name }}</td>
                                        @endif
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('tasks.show', $task) }}" class="btn btn-info" title="View">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                @if(Auth::user()->isAdmin())
                                                    <form action="{{ route('tasks.updateStatus', $task) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('POST')
                                                        <select name="status" class="form-select form-select-sm d-inline-block" style="width: auto;" onchange="this.form.submit()">
                                                            <option value="pending" {{ $task->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                            <option value="in_progress" {{ $task->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                                            <option value="completed" {{ $task->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                                        </select>
                                                    </form>
                                                @endif
                                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline" 
                                                      onsubmit="return confirm('Are you sure you want to delete this task?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger" title="Delete">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

