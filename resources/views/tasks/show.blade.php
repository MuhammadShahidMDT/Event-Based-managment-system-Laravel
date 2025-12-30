@extends('layouts.app')

@section('title', 'Task Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-eye"></i> Task Details</h4>
                <div>
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline" 
                          onsubmit="return confirm('Are you sure you want to delete this task?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h5>{{ $task->title }}</h5>
                </div>

                <div class="mb-3">
                    <strong>Status:</strong>
                    <span class="status-badge status-{{ $task->status }} ms-2">
                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                    </span>
                </div>

                @if($task->description)
                    <div class="mb-3">
                        <strong>Description:</strong>
                        <p class="mt-2">{{ $task->description }}</p>
                    </div>
                @endif

                <div class="mb-3">
                    <strong>Due Date:</strong>
                    <span class="ms-2">
                        @if($task->due_date)
                            {{ $task->due_date->format('F d, Y') }}
                        @else
                            <span class="text-muted">No due date set</span>
                        @endif
                    </span>
                </div>

                @if(Auth::user()->isAdmin())
                    <div class="mb-3">
                        <strong>Created By:</strong>
                        <span class="ms-2">{{ $task->creator->name }} ({{ $task->creator->email }})</span>
                    </div>
                @endif

                <div class="mb-3">
                    <strong>Created At:</strong>
                    <span class="ms-2">{{ $task->created_at->format('F d, Y h:i A') }}</span>
                </div>

                <div class="mb-3">
                    <strong>Last Updated:</strong>
                    <span class="ms-2">{{ $task->updated_at->format('F d, Y h:i A') }}</span>
                </div>

                @if(Auth::user()->isAdmin() && $task->logs->count() > 0)
                    <hr>
                    <h6>Task Logs</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Event Type</th>
                                    <th>Description</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($task->logs as $log)
                                    <tr>
                                        <td>{{ $log->event_type }}</td>
                                        <td>{{ $log->description }}</td>
                                        <td>{{ $log->created_at->format('M d, Y h:i A') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <div class="mt-4">
                    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Tasks
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

