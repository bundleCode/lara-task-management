<x-layout>
    {{-- page title --}}
    <x-slot name="title">Category</x-slot>
    <div class="my-4 px-4">
        <div class="strong pb-4 category-back">
            <a href="{{ route('categories.index') }}" class="text-secondary text-decoration-none">
                <i class="fa fa-arrow-alt-circle-left"></i> Back to Category Lists
            </a>
        </div>
        <h1 class="h3 text-left text-dark fw-semibold pb-4">Display a single Category:</h1>
        <div class="row justify-content-start">
            <div class="col-lg-8">
                <div class="card category-card">
                    <div class="card-header bg-light text-dark">
                        <h4>Category: {{ $category->name }}</h4>
                    </div>
                    <div class="card-body">
                        <!-- Category Description -->
                        <p class="lead">{{ $category->description }}</p>
                        <!-- List of Posts (if any) -->
                        @if ($category->tasks->count() > 0)
                            <h5 class="mb-4">Tasks in this Category:</h5>
                            <ul class="list-group">
                                @foreach ($category->tasks as $task)
                                    <li class="list-group-item">
                                        <a href="{{ route('tasks.show', $task->id) }}"
                                            class="text-dark text-decoration-none">
                                            {{ $task->title }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p>No posts available in this category yet.</p>
                        @endif
                    </div>
                    <!-- Category Footer -->
                    <div class="card-footer text-muted">
                        Last updated: {{ $category->updated_at->format('F j, Y') }}
                    </div>
                </div>

            </div>
        </div>
    </div>
    @push('styles')
        <style>
            .category-card a:hover {
                color: blue !important;
                text-decoration: underline !important;
            }

            .category-back a:hover {
                color: blue !important;
            }
        </style>
    @endpush
</x-layout>
