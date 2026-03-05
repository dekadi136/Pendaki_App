<?php

namespace App\Http\Controllers;

use App\Models\Climbing;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketCounterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | AUTH SECTION
    |--------------------------------------------------------------------------
    */

    public function showLogin()
    {
        return view('ticketCounter.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::guard('ticket_counter')->attempt($credentials)) {

            $request->session()->regenerate();

            return redirect()->route('ticket.dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('ticket_counter')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('ticket.login');
    }

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD SECTION
    |--------------------------------------------------------------------------
    */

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
        return view('ticketCounter.dashboard', compact('climbings', 'guides', 'income'));
    }

    public function finish($id)
{
    $climbing = Climbing::findOrFail($id);

    $climbing->update([
        'status' => 'finished',
        'check_out_date' => now(),
    ]);

    return back();
}
}