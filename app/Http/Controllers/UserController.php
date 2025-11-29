<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class UserController extends Controller
{
    use AuthorizesRequests;

    //@desc display all user
    //@route GET /users
    public function index(): View
    {

        $this->authorize('viewAny', User::class); // only admin can see all users
        $users = User::latest()->paginate(4);
        return view('users.index', compact('users'));
    }

    //@desc Show User create form
    //@route GET /users/create
    public function create(): View
    {
        $this->authorize('create', User::class); // only admin can create user
        return view('users.create');
    }

    //@desc Save new user to database
    //@route POST users/
    public function store(Request $request): RedirectResponse
    {

        $this->authorize('create', User::class); // only admin can create user
        $validatedData = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|string|email|unique:users,email',
            'password' => 'required|string|min:4|max:20|confirmed',
            'role'     => 'required|in:user,admin', // Allowed roles values only: user or admin
        ]);

        //making hash password
        $validatedData['password'] = Hash::make($validatedData['password']);
        //create a user with role.
        User::create($validatedData);
        return redirect()->route('users.index')->with('success', 'User added successfully!');
    }

    //@desc Destroy a user
    //@route Delete /users/{user}
    public function delete(User $user): RedirectResponse
    {
        $this->authorize('delete', User::class); // only admin can delete user
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }

    //@desc show user profile form
    //@route GET /users/{id}/profile
    public function profileEdit(User $user): View
    {
        $this->authorize('update', $user); // user can edit their own profile
        return view('users.profile', compact('user'));
    }

    //@desc update user profile
    //@route POST /users/{id}/profile
    public function updateProfile(Request $request, User $user): RedirectResponse
    {

        $this->authorize('update', $user); // user can edit their own profile
        $validatedData = $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|string|email|unique:users,email,' . $user->id,
            'phone'  => 'nullable|string|',
            'avatar' => 'nullable|image|mimes:png,jpg,jpeg,gif|max:2048',
        ]);

        $user->name  = $request->input('name');
        $user->email = $request->input('email');

        //check the avatar
        if ($request->hasFile('avatar')) {
            //Delete old avatar
            if (Storage::disk('public')->exists('avatar/' . basename($user->avatar))) {
                Storage::disk('public')->delete('avatar/' . basename($user->avatar));
            }
                                                                         //Get the avatar path
            $path = $request->file('avatar')->store('avatar', 'public'); //store in storage/app/public/avatar

            //store the avatar path
            $user->avatar = $path;
        }

        // update the user profile data to database
        $user->save();
        return redirect()->route('profile.user', $user->id)->with('success', 'User profile updated!');
    }

    //@desc update show password change form
    //@route POST /users/change-password
    public function changePasswordForm(Request $request): View
    {
        $user = Auth::user();
        return view('users.passwordform', compact('user'));
    }

    //@desc update show password change form
    //@route POST /users/change-password
    public function passwordUpdate(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => 'required|string',
            'password'         => 'required|string|min:4|max:12|confirmed',
        ]);

        $user = Auth::user();

        //checking the current password.
        if (! Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->with('error', 'current password is incorrect');
        }
        //update password
        $user->password = Hash::make($request->password);

        $user->save();

        return redirect()->route('user.password.form')->with('success', 'Password updated successfully');
    }
}
