<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $submittedAttempts = QuizAttempt::with('quiz', 'user')
            ->where('status', QuizAttempt::STATUS_SUBMITTED);

        $attemptCount = (clone $submittedAttempts)->count();
        $attempts = (clone $submittedAttempts)->latest('submitted_at')->take(8)->get();

        $stats = [
            'total_quizzes' => Quiz::count(),
            'total_students' => User::where('role', User::ROLE_STUDENT)->count(),
            'attempts_today' => (clone $submittedAttempts)->whereDate('submitted_at', today())->count(),
            'average_score' => $attemptCount
                ? round((clone $submittedAttempts)->get()->avg('percentage'), 2)
                : 0,
            'pass_rate' => $attemptCount
                ? round((clone $submittedAttempts)->get()->filter->passed->count() / $attemptCount * 100, 2)
                : 0,
        ];

        $recentQuizzes = Quiz::withCount('questions', 'attempts')->latest()->take(5)->get();

        return view('admin_dashboard', compact('stats', 'attempts', 'recentQuizzes'));
    }

    public function users()
    {
        $users = User::query()
            ->latest()
            ->get();

        return view('admin_users', compact('users'));
    }

    public function admin_login(Request $request)
    {
        $request->validate([
            'admin_userid' => 'required|string',
            'admin_password' => 'required|string',
        ]);

        $credentials = [
            'email' => Str::lower($request->admin_userid),
            'password' => $request->admin_password,
        ];

        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors(['admin_userid' => 'The provided credentials do not match our records.'])
                ->onlyInput('admin_userid');
        }

        $user = Auth::user();

        if (! $user instanceof User || ! $user->isAdmin()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['admin_userid' => 'Use the user login for this account.'])
                ->onlyInput('admin_userid');
        }

        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')->with('success', 'Welcome back, admin.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/admin/login')->with('success', 'You have been logged out.');
    }
}
