<x-layout>
    {{-- page title --}}
    <x-slot name="title">Task Deatils</x-slot>
    <div class="my-4 px-4">
        {{-- Back Button --}}
        <div class="strong pb-4 category-back">
            <a href="{{ route('tasks.index') }}" class="text-secondary text-decoration-none">
                <i class="fa fa-arrow-alt-circle-left"></i> Back to Tasks List
            </a>
        </div>
        <h1 class="h3 text-dark fw-semibold mb-4">Task Details:</h1>
        <div class="row justify-content-start">
            {{-- Task Card --}}
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-light text-dark">
                        <h4 class="mb-0">Task: {{ $task->title }}</h4>
                    </div>
                    <div class="card-body">
                        {{-- Task Details --}}
                        <dl class="row mb-0">
                            <dt class="col-sm-4">Description:</dt>
                            <dd class="col-sm-8">{{ $task->description ?? 'N/A' }}</dd>

                            <dt class="col-sm-4">Task Owner:</dt>
                            <dd class="col-sm-8">{{ $task->user->name ?? 'N/A' }}</dd>

                            <dt class="col-sm-4">Category:</dt>
                            <dd class="col-sm-8">{{ $task->category->name ?? 'N/A' }}</dd>

                            <dt class="col-sm-4">Status:</dt>
                            <dd class="col-sm-8">
                                <span
                                    class="badge
                                    @if ($task->status == 'Completed') bg-success
                                    @elseif($task->status == 'In Progress') bg-warning text-dark
                                    @else bg-primary @endif">
                                    {{ $task->status }}
                                </span>
                            </dd>

                            <dt class="col-sm-4">Priority:</dt>
                            <dd class="col-sm-8">{{ $task->priority }}</dd>

                            <dt class="col-sm-4">Due Date:</dt>
                            <dd class="col-sm-8">{{ $task->due_date ? $task->due_date->format('F j, Y') : 'N/A' }}</dd>
                        </dl>
                    </div>
                    <!-- Tasks Footer -->
                    <div class="card-footer text-muted">
                        Last updated: {{ $task->updated_at->format('F j, Y, g:i A') }}
                    </div>
                </div>

            </div>
        </div>
    </div>
    @push('styles')
        <style>
            .category-back a:hover {
                color: blue !important;
            }
        </style>
    @endpush
</x-layout>
