<x-layout>
    {{-- page title --}}
    <x-slot name="title">Category</x-slot>
    <div class="my-4 px-4">
        <div class="strong pb-4 category-back">
            <a href="{{ route('categories.index') }}" class="text-secondary text-decoration-none">
                <i class="fa fa-arrow-alt-circle-left"></i> Back to Category Lists
            </a>
        </div>
        <h1 class="h3 text-left text-dark fw-semibold pb-4">Edit Category:</h1>
        <div class="row justify-content-start">
            <div class="col-lg-8">
                <form action="{{ route('categories.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <x-inputs.text id="name" name="name" placeholder="Enter Category Name" label="Name"
                        :value="old('name', $category->name)" />
                    <x-inputs.text-area id="description" name="description" placeholder="Write Category Description"
                        label="Name" :value="old('description', $category->description)" />

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary">Update Category</button>
                </form>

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
