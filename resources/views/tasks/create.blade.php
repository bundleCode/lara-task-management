<x-layout>
    {{-- page title --}}
    <x-slot name="title">Create Task</x-slot>
    <div class="my-4 px-4">
        <h1 class="h3 text-left text-dark fw-semibold pb-4">Create Task:</h1>
        <div class="row justify-content-start">
            <div class="col-lg-8 mb-5">
                <form action="{{ route('tasks.store') }}" method="POST">
                    @csrf
                    <x-inputs.text id="title" name="title" placeholder="Enter Title" label="Task Title"
                        :value="old('title')" />
                    <x-inputs.text-area id="description" name="description" placeholder="Write Title Description"
                        label="Description" :value="old('description')" />
                    <div class="row">
                        <div class="col-lg-6">
                            <x-inputs.select id="category_id" name="category_id" label="Select Task Category"
                                :options="$categories" value="{{ old('category_id') }}" />
                        </div>
                        <div class="col-lg-6">
                            <x-date id="due_date" name="due_date" label="Due Date" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <x-inputs.select id="status" name="status" label="Status" value="{{ old('status') }}"
                                :options="[
                                    'pending' => 'Pending',
                                    'in_Progress' => 'In Progress',
                                    'completed' => 'Completed',
                                ]" />
                        </div>
                        <div class="col-lg-6">
                            <x-inputs.select id="priority" name="priority" label="Priority"
                                value="{{ old('priority') }}" :options="[
                                    'low' => 'Low',
                                    'medium' => 'Medium',
                                    'hign' => 'High',
                                ]" />
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary mt-3">Save Task</button>
                </form>

            </div>
        </div>
    </div>

</x-layout>
