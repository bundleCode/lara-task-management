<x-layout>
    {{-- page title --}}
    <x-slot name="title">Edit Task</x-slot>
    <div class="my-4 px-4">
        <h1 class="h3 text-left text-dark fw-semibold pb-4">Edit Task:</h1>
        <div class="row justify-content-start">
            <div class="col-lg-8 mb-5">
                <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    {{-- Title --}}
                    <x-inputs.text id="title" name="title" placeholder="Enter Task Title" label="Task Title"
                        :value="old('title', $task->title)" />
                    {{-- Description --}}
                    <x-inputs.text-area id="description" name="description" placeholder="Write Task Description"
                        label="Description" :value="old('description', $task->description)" />
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            {{-- Category --}}
                            <x-inputs.select id="category_id" name="category_id" label="Select Task Category"
                                :options="$categories" value="old('category_id', $task->category_id)" />
                        </div>
                        <div class="col-lg-6 mb-3">
                            {{-- Due Date --}}
                            <x-date id="due_date" name="due_date" label="Due Date" :value="old('due_date', $task->due_date?->format('d-m-Y'))" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <x-inputs.select id="status" name="status" label="Status"
                                value="old('status', $task->status)" :options="[
                                    'pending' => 'Pending',
                                    'in_Progress' => 'In Progress',
                                    'completed' => 'Completed',
                                ]" />
                        </div>
                        <div class="col-lg-6 mb-3">
                            <x-inputs.select id="priority" name="priority" label="Priority"
                                value="old('priority', $task->priority)" :options="[
                                    'low' => 'Low',
                                    'medium' => 'Medium',
                                    'hign' => 'High',
                                ]" />
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary mt-3">Update Task</button>
                </form>

            </div>
        </div>
    </div>

</x-layout>
