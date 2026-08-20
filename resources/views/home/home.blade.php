@extends('system.app')

@section('extraStyle')
    <style>
        .tm-hero-title {
            color: #ffffff;
            font-weight: 700;
            font-size: 2rem;
            letter-spacing: -0.02em;
            margin-bottom: 0.35rem;
            text-shadow: 0 1px 12px rgba(0,0,0,0.12);
        }

        .tm-hero-subtitle {
            color: rgba(255,255,255,0.85);
            font-size: 0.9rem;
        }

        .tm-hero-subtitle a {
            color: #ffffff;
            font-weight: 700;
            text-decoration: underline;
            text-underline-offset: 2px;
        }

        .tm-hero-subtitle a:hover {
            color: #d7f5e8;
        }

        .bg-gradient-dark,
        .btn.bg-gradient-primary {
            background: linear-gradient(87deg, #2f8863 0, #3AA278 100%) !important;
            border: none;
        }

        .bg-gradient-dark:hover,
        .bg-gradient-dark:focus,
        .btn.bg-gradient-primary:hover,
        .btn.bg-gradient-primary:focus {
            background: linear-gradient(87deg, #297658 0, #33916b 100%) !important;
        }

        .tm-card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 8px 24px rgba(0,0,0,0.04);
        }

        .tm-card-header {
            padding: 1.5rem 1.75rem 1rem 1.75rem;
        }

        .tm-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 0.15rem;
        }

        .tm-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 1.75rem;
            height: 1.75rem;
            padding: 0 0.5rem;
            border-radius: 50rem;
            background: #f0f2f5;
            color: #495057;
            font-weight: 700;
            font-size: 0.9rem;
            margin-left: 0.5rem;
        }

        .tm-subtitle {
            color: #8898aa;
            font-size: 0.875rem;
        }

        .tm-toolbar {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .tm-search-wrap {
            position: relative;
            flex: 1;
            min-width: 200px;
        }

        .tm-search-wrap i {
            position: absolute;
            top: 50%;
            left: 0.9rem;
            transform: translateY(-50%);
            color: #adb5bd;
            font-size: 0.85rem;
        }

        .tm-search-input {
            border-radius: 50rem !important;
            padding-left: 2.25rem !important;
            background: #f7f8fa;
            border: 1px solid #eef0f3 !important;
        }

        .tm-select {
            border-radius: 50rem !important;
            background: #f7f8fa;
            border: 1px solid #eef0f3 !important;
        }

        .tm-btn-pill {
            border-radius: 50rem !important;
            white-space: nowrap;
        }

        .tm-icon-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.1rem;
            height: 2.1rem;
            padding: 0 !important;
            color: #ffffff !important;
            font-size: 0.85rem;
        }

        .tm-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .tm-table thead th {
            text-transform: none;
            font-size: 0.8rem;
            font-weight: 700;
            color: #495057;
            border-bottom: 1px solid #eef0f3;
            padding: 0.9rem 0.75rem;
            white-space: nowrap;
        }

        .tm-table tbody td {
            padding: 1rem 0.75rem;
            border-bottom: 1px solid #f4f5f7;
            vertical-align: middle;
        }

        .tm-table tbody tr.task-row.is-completed {
            opacity: 0.55;
        }

        .tm-table tbody tr.task-row.is-completed .tm-task-name {
            text-decoration: line-through;
        }

        .tm-drag-handle {
            cursor: grab;
            color: #9aa0ab;
            font-size: 1.05rem;
            padding-right: 0.5rem;
        }

        .tm-drag-handle:hover {
            color: #495057;
        }

        .tm-drag-handle:active {
            cursor: grabbing;
        }

        .tm-project-dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 0.5rem;
            flex-shrink: 0;
        }

        .tm-task-name {
            font-weight: 600;
            font-size: 0.9rem;
            color: #212529;
        }

        .tm-pill {
            display: inline-block;
            padding: 0.3rem 0.75rem;
            border-radius: 50rem;
            font-size: 0.75rem;
            font-weight: 700;
            line-height: 1;
        }

        .tm-pill-completed { background: #d3f4e5; color: #1c8a58; }
        .tm-pill-incomplete { background: #fdecd2; color: #b7791f; }

        .tm-pill-rank-1 { background: #fbdada; color: #d5473a; }
        .tm-pill-rank-2 { background: #fde4cf; color: #d97a2b; }
        .tm-pill-rank-3 { background: #fdecd2; color: #b7791f; }
        .tm-pill-rank-other { background: #dbf4e2; color: #2f9e58; }

        .tm-checkbox {
            width: 1.1rem;
            height: 1.1rem;
            cursor: pointer;
        }

        .tm-row-actions .btn,
        .tm-project-item .btn {
            font-size: 0.9rem;
            padding: 0.35rem 0.55rem;
            border-radius: 50%;
        }

        .tm-row-actions .btn.text-dark,
        .tm-project-item .btn.text-dark {
            color: #495057 !important;
        }

        .tm-row-actions .btn.text-dark:hover,
        .tm-project-item .btn.text-dark:hover {
            color: #ffffff !important;
            background-color: #3AA278;
        }

        .tm-row-actions .btn.text-danger,
        .tm-project-item .btn.text-danger {
            color: #e0524b !important;
        }

        .tm-row-actions .btn.text-danger:hover,
        .tm-project-item .btn.text-danger:hover {
            color: #ffffff !important;
            background-color: #e0524b;
        }

        .tm-sortable-ghost {
            opacity: 0.4;
            background: #f7f8fa;
        }

        .tm-project-item {
            border: 1px solid #f0f2f5;
            border-radius: 0.85rem !important;
            transition: box-shadow .15s ease;
        }

        .tm-project-item:hover {
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .tm-empty {
            padding: 3rem 1rem;
            text-align: center;
            color: #adb5bd;
        }
    </style>
@endsection

@section('content')

    @if($errors->any())
        <div class="row mt-4 justify-content-center">
            <div class="col-lg-8">
                @foreach($errors->all() as $error)
                    <div class="alert alert-danger text-white" role="alert">
                        <strong>Error!</strong> {{ $error }}
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="row mt-3">
        <div class="col-12 text-center">
            <h1 class="tm-hero-title">Laravel Task Management</h1>
            <p class="tm-hero-subtitle mb-0">
                Built by
                <a href="https://github.com/bethRefugio" target="_blank" rel="noopener">Elizabeth Refugio</a>
            </p>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-lg-8">
            <div class="card tm-card h-100">

                <div class="tm-card-header">
                    <div class="d-flex align-items-start justify-content-between flex-wrap gap-2">
                        <div>
                            <div class="d-flex align-items-center">
                                <span class="tm-title">Tasks</span>
                                <span class="tm-count">{{ count($tasks) }}</span>
                            </div>
                            <p class="tm-subtitle mb-0">Drag to reorder &mdash; the top task is your #1 priority</p>
                        </div>
                        <button type="button" class="btn btn-sm bg-gradient-dark tm-btn-pill mb-0" data-bs-toggle="modal" data-bs-target="#add-new-task">
                            <i class="fas fa-plus" aria-hidden="true"></i>&nbsp;&nbsp;Add New Task
                        </button>
                    </div>

                    <form action="{{ route('home.index') }}" method="get" class="mt-3">
                        <div class="tm-toolbar">
                            <div class="tm-search-wrap">
                                <i class="fas fa-search"></i>
                                <select name="projectFilter" class="form-control tm-search-input" onchange="this.form.submit()">
                                    <option value="all" {{ ($projectFilter == 'all') ? 'selected' : '' }}>All Projects</option>
                                    @foreach($projects as $project)
                                        <option {{ ($projectFilter == $project->id) ? 'selected' : '' }} value="{{ $project->id }}">{{ $project->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <select name="statusFilter" class="form-control tm-select" style="max-width: 180px;" onchange="this.form.submit()">
                                <option {{ ($statusFilter == 'all') ? 'selected' : '' }} value="all">All Statuses</option>
                                <option {{ ($statusFilter == 'completed') ? 'selected' : '' }} value="completed">Completed</option>
                                <option {{ ($statusFilter == 'incomplete') ? 'selected' : '' }} value="incomplete">Incomplete</option>
                            </select>
                            <a href="{{ route('home.index') }}" class="btn btn-outline-secondary tm-btn-pill mb-0">
                                <i class="fas fa-times" aria-hidden="true"></i>&nbsp;&nbsp;Reset
                            </a>
                        </div>
                    </form>
                </div>

                <div class="card-body p-3 pt-2">
                    @if(count($tasks) > 0)
                        <div class="table-responsive">
                            <table class="tm-table">
                                <thead>
                                    <tr>
                                        <th style="width: 2rem;"></th>
                                        <th>Task Name</th>
                                        <th>Project</th>
                                        <th>Status</th>
                                        <th>Priority</th>
                                        <th class="text-center">Done</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="tm-sortable-list">
                                    @foreach($tasks as $index => $task)
                                        <tr class="task-row {{ $task->is_completed ? 'is-completed' : '' }}" data-task-id="{{ $task->id }}">
                                            <td><i class="fas fa-grip-vertical tm-drag-handle" aria-hidden="true"></i></td>
                                            <td>
                                                <span class="tm-project-dot" style="background-color: {{ $task->project_color }};"></span>
                                                <span class="tm-task-name">{{ $task->name }}</span>
                                            </td>
                                            <td class="text-sm text-secondary">{{ $task->project_name }}</td>
                                            <td>
                                                @if($task->is_completed)
                                                    <span class="tm-pill tm-pill-completed">Completed</span>
                                                @else
                                                    <span class="tm-pill tm-pill-incomplete">Incomplete</span>
                                                @endif
                                            </td>
                                            <td>
                                                @php
                                                    $rankClass = $index === 0 ? 'tm-pill-rank-1' : ($index === 1 ? 'tm-pill-rank-2' : ($index === 2 ? 'tm-pill-rank-3' : 'tm-pill-rank-other'));
                                                @endphp
                                                <span class="tm-pill {{ $rankClass }}">#{{ $index + 1 }}</span>
                                            </td>
                                            <td class="text-center">
                                                <input type="checkbox" class="tm-checkbox toggle-completion" data-task-id="{{ $task->id }}" {{ $task->is_completed ? 'checked' : '' }}>
                                            </td>
                                            <td class="text-end tm-row-actions">
                                                <button class="btn btn-link text-dark px-2 mb-0" data-bs-toggle="modal" data-bs-target="#edit-task-id-{{ $task->id }}">
                                                    <i class="fas fa-pencil-alt" aria-hidden="true"></i>
                                                </button>
                                                <button class="btn btn-link text-danger px-2 mb-0" data-bs-toggle="modal" data-bs-target="#delete-task-id-{{ $task->id }}">
                                                    <i class="far fa-trash-alt" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                        </tr>

                                        <div class="modal fade" id="edit-task-id-{{ $task->id }}" tabindex="-1" role="dialog" aria-labelledby="edit-task-id-{{ $task->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h6 class="modal-title" id="modal-title-default">Edit Task</h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <form action="{{ route('tasks.update', ['id' => $task->id]) }}" method="post" enctype="multipart/form-data">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="edit-task-form-task-name" class="form-control-label">Task Name</label>
                                                                        <input class="form-control" id="edit-task-form-task-name" name="name" type="text" value="{{ $task->name }}" required>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label for="edit-task-form-task-project" class="form-control-label">Project</label>
                                                                        <select name="project" class="form-control" id="edit-task-form-task-project">
                                                                            @foreach($projects as $project)
                                                                                <option {{ ($project->id == $task->project) ? 'selected' : '' }} value="{{ $project->id }}">{{ $project->name }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="submit" class="btn bg-gradient-primary">Save changes</button>
                                                            <button type="button" class="btn btn-link ml-auto" data-bs-dismiss="modal">Close</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal fade" id="delete-task-id-{{ $task->id }}" tabindex="-1" role="dialog" aria-labelledby="delete-task-id-{{ $task->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-danger modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h6 class="modal-title" id="modal-title-notification">Your attention is required</h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="py-3 text-center">
                                                            <i style="font-size: 35px!important;" class="far fa-trash-alt text-gradient text-danger"></i>
                                                            <h4 class="text-gradient text-danger mt-4">Are you sure you want to delete!</h4>
                                                            <p>Are you sure you want to delete this task?</p>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <a href="{{ route('tasks.delete', ['id' => $task->id]) }}" class="btn btn-danger">Yes, Delete</a>
                                                        <button type="button" class="btn btn-link text-muted ml-auto" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="tm-empty">
                            <i style="font-size: 40px" class="fa fa-warning" aria-hidden="true"></i>
                            <h3 class="text-muted mt-2" style="font-size: 1.1rem;">No tasks yet. Try adding a new one.</h3>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card tm-card h-100">
                <div class="tm-card-header d-flex align-items-start justify-content-between">
                    <div>
                        <div class="d-flex align-items-center">
                            <span class="tm-title" style="font-size: 1.2rem;">Projects</span>
                            <span class="tm-count">{{ count($projects) }}</span>
                        </div>
                        <p class="tm-subtitle mb-0">Manage your workspace projects</p>
                    </div>
                    <button type="button" class="btn btn-sm bg-gradient-dark tm-btn-pill tm-icon-btn mb-0" data-bs-toggle="modal" data-bs-target="#add-new-project" aria-label="Add New Project">
                        <i class="fas fa-plus" aria-hidden="true"></i>
                    </button>
                </div>
                <div class="card-body p-3 pt-2">
                    @if(count($projects) > 0)
                        <ul class="list-group list-group-flush">
                            @foreach($projects as $project)
                                <li class="list-group-item tm-project-item p-3 mb-2">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <span class="tm-project-dot" style="width: 12px; height: 12px; background-color: {{ $project->color }};"></span>
                                            <span class="text-sm font-weight-bold">{{ $project->name }}</span>
                                        </div>
                                        <div>
                                            <button class="btn btn-link text-dark px-2 mb-0" data-bs-toggle="modal" data-bs-target="#edit-project-id-{{ $project->id }}">
                                                <i class="fas fa-pencil-alt" aria-hidden="true"></i>
                                            </button>
                                            <button class="btn btn-link text-danger px-2 mb-0" data-bs-toggle="modal" data-bs-target="#delete-project-id-{{ $project->id }}">
                                                <i class="far fa-trash-alt" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </div>
                                </li>

                                <div class="modal fade" id="edit-project-id-{{ $project->id }}" tabindex="-1" role="dialog" aria-labelledby="edit-project-id-{{ $project->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h6 class="modal-title" id="modal-title-default">Edit Project</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <form action="{{ route('projects.update', ['id' => $project->id]) }}" method="post" enctype="multipart/form-data">
                                                @csrf
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label for="edit-project-form-project-name" class="form-control-label">Project Name</label>
                                                                <input class="form-control" id="edit-project-form-project-name" name="name" type="text" value="{{ $project->name }}" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label for="edit-project-form-project-color" class="form-control-label">Project Color</label>
                                                                <input class="form-control" type="color" id="edit-project-form-project-color" name="color" value="{{ $project->color }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn bg-gradient-primary">Save changes</button>
                                                    <button type="button" class="btn btn-link ml-auto" data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="delete-project-id-{{ $project->id }}" tabindex="-1" role="dialog" aria-labelledby="delete-project-id-{{ $project->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-danger modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h6 class="modal-title" id="modal-title-notification">Your attention is required</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="py-3 text-center">
                                                    <i style="font-size: 35px!important;" class="far fa-trash-alt text-gradient text-danger"></i>
                                                    <h4 class="text-gradient text-danger mt-4">Are you sure you want to delete!</h4>
                                                    <p>Are you sure you want to delete this project? Tasks that depend on it will also be deleted.</p>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <a href="{{ route('projects.delete', ['id' => $project->id]) }}" class="btn btn-danger">Yes, Delete</a>
                                                <button type="button" class="btn btn-link text-muted ml-auto" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </ul>
                    @else
                        <div class="tm-empty">
                            <i style="font-size: 40px" class="fa fa-warning" aria-hidden="true"></i>
                            <h3 class="text-muted mt-2" style="font-size: 1.1rem;">No projects yet. Try adding a new one.</h3>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- MODALS --}}

    {{-- ADD NEW PROJECT --}}
    <div class="modal fade" id="add-new-project" tabindex="-1" role="dialog" aria-labelledby="add-new-project" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="modal-title-default">Add New Project</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('projects.insert') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="add-project-form-project-name" class="form-control-label">Project Name</label>
                                    <input class="form-control" id="add-project-form-project-name" name="name" type="text" required>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="add-project-form-project-color" class="form-control-label">Project Color</label>
                                    <input class="form-control" type="color" id="add-project-form-project-color" name="color" value="#636e72">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn bg-gradient-primary">Save changes</button>
                        <button type="button" class="btn btn-link ml-auto" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ADD NEW TASK --}}
    <div class="modal fade" id="add-new-task" tabindex="-1" role="dialog" aria-labelledby="add-new-task" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="modal-title-default">Add New Task</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('tasks.insert') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="add-task-form-task-name" class="form-control-label">Task Name</label>
                                    <input class="form-control" id="add-task-form-task-name" name="name" type="text" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="add-task-form-task-project" class="form-control-label">Project</label>
                                    <select name="project" class="form-control" id="add-task-form-task-project">
                                        @foreach($projects as $project)
                                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn bg-gradient-primary">Save changes</button>
                        <button type="button" class="btn btn-link ml-auto" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection


@section('extraScript')
    <script>
        $(document).ready(function() {

            $('.toggle-completion').change(function() {
                var taskId = $(this).data('task-id');
                var row = $(this).closest('tr');

                $.ajax({
                    url:  '<?php echo route('tasks.toggleCompletion'); ?>' + "/" + taskId,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            if (response.is_completed) {
                                row.addClass('is-completed');
                                row.find('.tm-pill-completed, .tm-pill-incomplete')
                                    .removeClass('tm-pill-incomplete').addClass('tm-pill-completed').text('Completed');
                                iziToast.success({
                                    title: 'Successful',
                                    message: 'Task marked as completed.',
                                    position: 'topRight'
                                });
                            } else {
                                row.removeClass('is-completed');
                                row.find('.tm-pill-completed, .tm-pill-incomplete')
                                    .removeClass('tm-pill-completed').addClass('tm-pill-incomplete').text('Incomplete');
                                iziToast.success({
                                    title: 'Successful',
                                    message: 'Task marked as incomplete.',
                                    position: 'topRight'
                                });
                            }
                        } else {
                            iziToast.error({
                                title: 'Error',
                                message: 'An error occurred while updating task status.',
                                position: 'topRight'
                            });
                        }
                    },
                    error: function(xhr) {
                        iziToast.error({
                            title: 'Error',
                            message: 'An error occurred while updating task status.',
                            position: 'topRight'
                        });
                    }
                });
            });

            // Drag and drop reordering — updates priority based on new row order
            var el = document.querySelector('.tm-sortable-list');
            if (!el) {
                return;
            }

            Sortable.create(el, {
                animation: 150,
                handle: '.tm-drag-handle',
                ghostClass: 'tm-sortable-ghost',
                onEnd: function(evt) {
                    var taskOrder = [];
                    $('.task-row').each(function(index, element) {
                        taskOrder.push($(element).data('task-id'));
                    });

                    $.ajax({
                        url: '<?php echo route('tasks.updatePriority'); ?>',
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            taskOrder: taskOrder
                        },
                        success: function(response) {
                            if (response.success) {
                                // Refresh rank pills without a full page reload
                                $('.task-row').each(function(index, element) {
                                    var pill = $(element).find('td:nth-child(5) .tm-pill');
                                    pill.text('#' + (index + 1));
                                    pill.removeClass('tm-pill-rank-1 tm-pill-rank-2 tm-pill-rank-3 tm-pill-rank-other');
                                    if (index === 0) pill.addClass('tm-pill-rank-1');
                                    else if (index === 1) pill.addClass('tm-pill-rank-2');
                                    else if (index === 2) pill.addClass('tm-pill-rank-3');
                                    else pill.addClass('tm-pill-rank-other');
                                });
                                iziToast.success({
                                    title: 'Successful',
                                    message: 'Task order updated.',
                                    position: 'topRight'
                                });
                            } else {
                                iziToast.error({
                                    title: 'Error',
                                    message: 'An error occurred while updating the task sequence.',
                                    position: 'topRight'
                                });
                            }
                        },
                        error: function(xhr) {
                            iziToast.error({
                                title: 'Error',
                                message: 'An error occurred while updating the task sequence.',
                                position: 'topRight'
                            });
                        }
                    });
                }
            });

        });
    </script>
@endsection