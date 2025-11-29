<?php
namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class DashboardController extends Controller
{
    //@desc dashboard
    //@route Get /dashboard
    public function dashboard(): View
    {

        $tasks = Task::with(['user', 'category'])->paginate(5);
        return view('dashboard.index', compact('tasks'));
    }

    //@desc Logout user
    //@route POST /logout
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        // destroy current user session
        $request->session()->invalidate();
        //regenerates csrf token
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    //@desc tasks filter and viewing
    //@route GET /tasks/filter
    public function tasksfilter(Request $request): View
    {

        // Get filters from query parameters

        $status   = $request->input('status');
        $priority = $request->input('priority');
        $dueDate  = $request->input('due_date');       // today / this_week / overdue
        $sort     = $request->input('sort', 'newest'); // default newest

        // Base query with eager loading
        $query = Task::with(['user', 'category']);

        // Apply filters
        if ($status) {
            $query->where('status', $status);
        }

        if ($priority) {
            $query->where('priority', $priority);
        }

        if ($dueDate) {
            $today = now()->startOfDay();

            if ($dueDate === 'today') {
                $query->whereDate('due_date', $today);
            } elseif ($dueDate === 'this_week') {
                $query->whereBetween('due_date', [$today, $today->copy()->endOfWeek()]);
            } elseif ($dueDate === 'overdue') {
                $query->whereDate('due_date', '<', $today);
            }
        }

        // Apply sorting
        if ($sort === 'oldest') {
            $query->orderBy('created_at', 'asc');
        } else {
            $query->orderBy('created_at', 'desc'); // newest
        }

        // Pagination (preserve query string)
        $tasks = $query->paginate(6)->withQueryString();

        // Return view
        return view('dashboard.index', compact('tasks'));
    }
}
