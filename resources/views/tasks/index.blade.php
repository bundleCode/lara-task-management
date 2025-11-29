@php
    use Illuminate\Support\Str;
@endphp
<x-layout>
    <x-slot name="title">Tasks List</x-slot>
    <div class="mb-5 mt-3 px-0 px-md-4">
        <div class="d-flex justify-content-start py-4">
            <form method="GET" action="{{ route('tasks.search') }}" class="row g-2 mx-4 mx-md-auto">
                @csrf
                {{-- keywords --}}
                <div class="col-12 col-md-auto">
                    <input type="text" name="keywords" class="form-control form-control-lg" placeholder="Keywords..">
                </div>
                {{-- Search button --}}
                <div class="col-12 col-md-auto">
                    <button type="submit" class="btn btn-primary btn-lg w-100 w-md-auto">
                        <i class="fa fa-search me-1"></i> Search
                    </button>
                </div>
            </form>
        </div>
        <div class="table-responsive rounded-1 overflow-hidden">
            <table class="table table-bordered table-striped mb-0">
                <thead class="table-secondary">
                    <th>SL No</th>
                    <th>Category</th>
                    <th>Task Owner</th>
                    <th>Task Title</th>
                    <th class="d-none d-lg-table-cell">Task Description</th>
                    <th>Status</th>
                    <th>Due Date</th>
                    <th class="text-center">Actions</th>
                </thead>
                <tbody>
                    @forelse ($tasks as $task)
                        <tr>
                            <td>{{ $loop->iteration }} </td>
                            <td>{{ $task->category->name }}</td>
                            <td class="">{{ $task->user->name }}</td>
                            <td>{{ $task->title }}</td>
                            <td class="d-none d-lg-table-cell">{{ Str::limit($task->description, 40, ' (...)') }}</td>
                            <td>{{ $task->status }}</td>
                            <td>{{ $task->due_date ? $task->due_date->format('d-m-Y') : '—' }}</td>
                            <td class="text-center">
                                {{-- Show category --}}
                                <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-success btn-sm mb-2"><i
                                        class="fa-regular fa-eye"></i></a>
                                {{-- edit button --}}
                                <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-primary mb-2"><i
                                        class="fas fa-edit"></i></a>
                                {{-- delete component button --}}

                                <x-delete-button :action="route('tasks.destroy', $task->id)" class="btn btn-sm btn-danger mb-2 "
                                    title="Delete Tasks?" message="This tasks will be permanently removed."
                                    confirmText="Delete Now" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center text-muted" colspan="7">
                                No tasks found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{-- Pagination links --}}
        <div class="d-flex justify-content-center mt-5">
            {{ $tasks->links() }}
        </div>
        </>
</x-layout>
