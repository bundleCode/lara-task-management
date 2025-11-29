<x-layout>
    {{-- page title --}}
    <x-slot name="title">User Profile</x-slot>
    <div class="my-4 px-4">
        <h1 class="h3 text-left text-dark fw-semibold pb-4">User Password Change:</h1>
        <div class="row">
            <div class="col-lg-6">

                <form action="{{ route('user.password.update') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <x-inputs.text id="current_password" name="current_password" label="Current Password"
                                :value="old('current_password')" type="password" />
                        </div>
                        <div class="col-12">
                            <x-inputs.text id="password" name="password" label="New Password" :value="old('password')"
                                type="password" />
                        </div>
                        <div class="col-12">
                            <x-inputs.text id="password_confirmation" name="password_confirmation"
                                label="Confirm New Password" :value="old('password_confirmation')" type="password" />
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary">Update Profile</button>

                </form>

            </div>
        </div>
    </div>

</x-layout>
