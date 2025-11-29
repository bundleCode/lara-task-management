<x-layout>
    {{-- page title --}}
    <x-slot name="title">Create User</x-slot>
    <div class="my-4 px-4">
        <h1 class="h3 text-left text-dark fw-semibold pb-4">Create User:</h1>
        <div class="row">
            <div class="col-12 col-lg-8">
                <form action="{{ route('users.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-12 col-lg-6">
                            <x-inputs.text id="name" name="name" placeholder="Enter User Name" label="Name"
                                :value="old('name')" />
                        </div>
                        <div class="col-12 col-lg-6">
                            <x-inputs.text id="email" name="email" placeholder="Enter Email" label="Email"
                                :value="old('email')" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 col-lg-6">
                            <x-inputs.text id="password" name="password" placeholder="Enter password" label="Password"
                                type="password" :value="old('password')" />
                        </div>
                        <div class="col-12 col-lg-6">
                            <x-inputs.text id="password_confirmation" name="password_confirmation" type="password"
                                label="Confirm Password" placeholder="Confirm Password" />
                        </div>
                    </div>
                    {{-- Role selection --}}
                    <div class="row mb-3">
                        <div class="col-12 col-lg-6">
                            <x-inputs.select id="role" name="role" label="Role" value="{{ old('Role') }}"
                                :options="[
                                    'user' => 'User',
                                    'admin' => 'Admin',
                                ]" />
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary">Create User</button>
                </form>

            </div>
        </div>

    </div>

</x-layout>
