<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // =====================
    // LOGIN FORM
    // =====================
    public function showLoginForm()
    {
        return view('admin.login');
    }

    // =====================
    // LOGIN PROCESS
    // =====================
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::guard('admin')->attempt($credentials)) {

            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ]);
    }

    // =====================
    // DASHBOARD
    // =====================
    public function dashboard()
    {
        $climbings = \App\Models\Climbing::with(['ticket', 'group', 'ticketCounter'])->get();
        $guides = \App\Models\Guide::all();
        $income = Ticket::withCount('climbings')->get()->map(function ($ticket) {
            return [
                'name' => $ticket->name,
                'income' => $ticket->price * $ticket->climbings_count,
            ];
        });
        return view('admin.dashboardAdmin', compact('climbings', 'guides', 'income'));
        // return $income;
    }

    // =====================
    // LOGOUT
    // =====================
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function index()
    {
        // 
    }
}