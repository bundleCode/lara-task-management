<x-layout>
    {{-- page title --}}
    <x-slot name="title">User Profile</x-slot>
    <div class="my-4 px-4">
        <h1 class="h3 text-left text-dark fw-semibold pb-4">User Profile:</h1>
        <div class="row">
            <div class="col-lg-8">

                <form action="{{ route('profile.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-12 col-lg-6">
                            <x-inputs.text id="name" name="name" placeholder="Enter User Name" label="Name"
                                :value="old('name', $user->name)" />
                            <x-inputs.text id="email" name="email" placeholder="Enter Email" label="Email"
                                :value="old('email', $user->email)" />
                        </div>
                        <div class="col-12 col-lg-6">
                            <x-inputs.text id="phone" name="phone" placeholder="Enter Phone No." label="Phone No"
                                :value="old('phone', $user->phone)" />
                            <x-inputs.file id="avatar" name="avatar" label="Upload Avatar" />
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary">Update Profile</button>
                </form>

            </div>
        </div>
    </div>

</x-layout>
