@php
    use Illuminate\Support\Str;
@endphp
<x-layout>
    <x-slot name="title">Users</x-slot>
    <div class="my-4 px-4">
        <h1 class="h3 text-left text-dark fw-semibold pb-4">Users List:</h1>
        <div class="table-responsive rounded-1 overflow-hidden">
            <table class="table table-bordered table-striped mb-0">
                <thead class="table-secondary">
                    <th>SL No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th class="text-center">Actions</th>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }} </td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if ($user->phone)
                                    {{ $user->phone }}
                                @else
                                    {{ 'N/A' }}
                                @endif
                            </td>
                            <td>{{ $user->role }}</td>
                            <td class="text-center">
                                {{-- Show category --}}
                                {{-- <a href="{{ route('users.show', $user->id) }}" class="btn btn-success btn-sm mb-2 me-1"><i
                                        class="fa-regular fa-eye"></i></a> --}}

                                <x-delete-button :action="route('users.destroy', $user->id)" class="btn btn-sm btn-danger mb-2 me-1"
                                    title="Delete User?" message="This User will be permanently removed."
                                    confirmText="Delete Now" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center text-muted" colspan="3">
                                No Users found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{-- Pagination links --}}
        <div class="d-flex justify-content-center mt-5">
            {{ $users->links() }}
        </div>
        </>
</x-layout>
