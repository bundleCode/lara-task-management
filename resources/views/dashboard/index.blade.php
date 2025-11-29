<x-layout>
    <x-slot name="title">Dashboard</x-slot>

    <div class="container my-4 px-0 px-md-4">
        <h1 class="h2 text-left text-dark fw-semibold mt-1 mb-4">Dashboard</h1>
        <h2 class="h4 fw-semibold mb-4">
            Tasks
            @if (request('status') || request('priority') || request('due_date'))
                - filtered results
            @else
                overview
            @endif
        </h2>

        {{-- Filters --}}
        <form method="GET" action="{{ route('dashboard.tasks.filter') }}" class="row g-2 align-items-end mb-3">
            {{-- Status --}}
            <div class="col-12 col-md-2">
                <x-inputs.select id="status" name="status" label="Status" useRequest="true" :options="[
                    '' => 'All',
                    'pending' => 'Pending',
                    'in_progress' => 'In Progress',
                    'completed' => 'Completed',
                ]" />
                {{-- <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="">All</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress
                    </option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed
                    </option>
                </select> --}}
            </div>

            {{-- Priority --}}
            <div class="col-12 col-md-2">
                <x-inputs.select id="priority" name="priority" label="Priority" useRequest="true" :options="[
                    '' => 'All',
                    'low' => 'Low',
                    'medium' => 'Medium',
                    'high' => 'High',
                ]" />
            </div>

            {{-- Due Date --}}
            <div class="col-12 col-md-2">
                <x-inputs.select id="due_date" name="due_date" label="Due Date" useRequest="true" :options="[
                    '' => 'All',
                    'today' => 'Today',
                    'this_week' => 'This Week',
                    'overdue' => 'Overdue',
                ]" />
            </div>

            {{-- Sort --}}
            <div class="col-12 col-md-2">
                <x-inputs.select id="sort" name="sort" label="Sort By" useRequest="true" :options="[
                    'newest' => 'Newest',
                    'oldest' => 'Oldest',
                ]" />
                {{-- <label for="sort" class="form-label">Sort By</label>
                <select name="sort" id="sort" class="form-select">
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                </select> --}}
            </div>

            {{-- Submit button --}}
            <div class="col-12 col-md-2 align-self-end mb-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>

            {{-- Reset button --}}
            <div class="col-12 col-md-2 align-self-end mb-2">
                <a href="{{ route('dashboard') }}" class="btn btn-secondary w-100">Reset</a>
            </div>
        </form>

        {{-- Task List --}}
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Due Date</th>
                        <th>Task Owner</th>
                        <th>Category</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                        <tr>
                            <td>{{ $task->title }}</td>
                            <td>{{ ucfirst($task->status) }}</td>
                            <td>{{ ucfirst($task->priority) }}</td>
                            <td>{{ optional($task->due_date)->format('d-m-Y') }}</td>
                            <td>{{ $task->user->name }}</td>
                            <td>{{ $task->category->name }}</td>
                            <td>
                                <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-sm btn-info"><i
                                        class="fa-regular fa-eye"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No tasks found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $tasks->appends(request()->query())->links() }}
        </div>

    </div>



</x-layout>
