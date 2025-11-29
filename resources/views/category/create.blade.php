<x-layout>
    {{-- page title --}}
    <x-slot name="title">Category</x-slot>
    <div class="my-4 px-4">
        <h1 class="h3 text-left text-dark fw-semibold pb-4">Create a Task Category:</h1>
        <div class="row justify-content-start">
            <div class="col-lg-8">
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    <x-inputs.text id="name" name="name" placeholder="Enter Category Name" label="Name"
                        :value="old('name')" />
                    <x-inputs.text-area id="description" name="description" placeholder="Write Category Description"
                        label="Description" :value="old('description')" />
                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary">Save Category</button>
                </form>

            </div>
        </div>
    </div>

</x-layout>
