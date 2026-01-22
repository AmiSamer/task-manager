@extends('layouts.app')

@section('content')
<div class="row">
    <!-- Filter Section -->
    <div class="col-12 mb-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-3">
                    <i class="bi bi-funnel me-2"></i>Filter Tasks
                </h5>
                <form method="GET" class="d-flex align-items-center gap-2">
                    <label for="project_filter" class="form-label mb-0">Project:</label>
                    <select name="project_id" id="project_filter" class="form-select" style="max-width: 300px;" onchange="this.form.submit()">
                        <option value="">All Projects</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" @selected($projectId==$project->id)>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>
    </div>

    <!-- Create Project Section -->
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm border-primary">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-folder-plus me-2"></i>New Project
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('projects.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="project_name" class="form-label">Project Name</label>
                        <input type="text" class="form-control" id="project_name" name="name" placeholder="Enter project name" required>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Add Project
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Create Task Section -->
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm border-success">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-plus-square me-2"></i>New Task
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('tasks.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="task_name" class="form-label">Task Name</label>
                        <input type="text" class="form-control" id="task_name" name="name" placeholder="Enter task name" required>
                    </div>
                    <div class="mb-3">
                        <label for="task_project" class="form-label">Project (Optional)</label>
                        <select class="form-select" id="task_project" name="project_id">
                            <option value="">No Project</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-plus-circle me-2"></i>Add Task
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Tasks List Section -->
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-list-task me-2"></i>Tasks
                    <span class="badge bg-light text-dark ms-2">{{ count($tasks) }}</span>
                </h5>
            </div>
            <div class="card-body">
                @if($tasks->count() > 0)
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>Drag and drop tasks to reorder them
                    </div>
                    <ul id="tasks" class="list-group list-group-flush">
                        @foreach($tasks as $task)
                            <li class="list-group-item task-item border rounded mb-2 p-3" data-id="{{ $task->id }}">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                    <div class="d-flex align-items-center gap-2 flex-grow-1">
                                        <i class="bi bi-grip-vertical text-muted" style="font-size: 1.2rem;"></i>
                                        <form method="POST" action="{{ route('tasks.update',$task) }}" class="d-flex align-items-center gap-2 flex-grow-1">
                                            @csrf @method('PUT')
                                            <input type="text" class="form-control form-control-sm" name="name" value="{{ $task->name }}" style="max-width: 400px;">
                                            <button type="submit" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-check-lg"></i> Save
                                            </button>
                                        </form>
                                        @if($task->project)
                                            <span class="badge bg-primary project-badge">
                                                <i class="bi bi-folder me-1"></i>{{ $task->project->name }}
                                            </span>
                                        @endif
                                    </div>
                                    <form method="POST" action="{{ route('tasks.destroy',$task) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this task?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                        <p class="text-muted mt-3">No tasks found. Create your first task above!</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tasksList = document.getElementById('tasks');
    if (tasksList) {
        Sortable.create(tasksList, {
            animation: 150,
            handle: '.bi-grip-vertical',
            ghostClass: 'sortable-ghost',
            onEnd() {
                fetch('{{ route('tasks.reorder') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                    },
                    body: JSON.stringify({
                        order: [...document.querySelectorAll('#tasks li')].map(li => li.dataset.id)
                    })
                }).then(response => {
                    if (response.ok) {
                        // Show a subtle success indication
                        const alert = document.createElement('div');
                        alert.className = 'alert alert-success alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3';
                        alert.style.zIndex = '9999';
                        alert.innerHTML = '<i class="bi bi-check-circle me-2"></i>Tasks reordered successfully!<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
                        document.body.appendChild(alert);
                        setTimeout(() => alert.remove(), 3000);
                    }
                });
            }
        });
    }
});
</script>
@endsection
