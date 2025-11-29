@php
    use Illuminate\Support\Str;
@endphp
<x-layout>
    <x-slot name="title">Category List</x-slot>
    <div class="my-4 px-4">
        <h1 class="h3 text-left text-dark fw-semibold pb-4">Task Categories:</h1>
        <div class="table-responsive rounded-1 overflow-hidden">
            <table class="table table-bordered table-striped mb-0">
                <thead class="table-secondary">
                    <th>SL No</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th class="text-center">Actions</th>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $loop->iteration }} </td>
                            <td>{{ $category->name }}</td>
                            <td>{{ Str::limit($category->description, 80, ' (...)') }}</td>
                            <td class="text-center">
                                {{-- Show category --}}
                                <a href="{{ route('categories.show', $category->id) }}"
                                    class="btn btn-success btn-sm mb-2 me-1"><i class="fa-regular fa-eye"></i></a>
                                {{-- edit button --}}
                                <a href="{{ route('categories.edit', $category->id) }}"
                                    class="btn btn-sm btn-primary mb-2 me-1"><i class="fas fa-edit"></i></a>
                                {{-- delete component button --}}

                                <x-delete-button :action="route('categories.destroy', $category->id)" class="btn btn-sm btn-danger mb-2 me-1"
                                    title="Delete Category?" message="This category will be permanently removed."
                                    confirmText="Delete Now" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center text-muted" colspan="3">
                                No Categories found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{-- Pagination links --}}
        <div class="d-flex justify-content-center mt-5">
            {{ $categories->links() }}
        </div>
        </>
</x-layout>
