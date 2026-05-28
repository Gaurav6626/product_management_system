<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;
use Throwable;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function add(): View
    {
        return $this->create();
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        DB::beginTransaction();

        try {
            $request->authenticate();
            $request->session()->regenerate();

            $user = $request->user();

            Session::put('user_id', $user->id);

            DB::commit();

            if ($user->hasAnyRole(['Admin', 'Manager'])) {
                return redirect()
                    ->intended(route('admin.dashboard'))
                    ->with('successMessage', 'Logged in successfully.')
                    ->with('success', 'Logged in successfully.');
            }

            return redirect()
                ->intended(route('home'))
                ->with('successMessage', 'Logged in successfully.')
                ->with('success', 'Logged in successfully.');
        } catch (QueryException $e) {
            DB::rollBack();

            return redirect(route('login'))
                ->withInput()
                ->with('alertMessage', 'Database Error: '.$e->getMessage())
                ->with('error', 'Database Error: '.$e->getMessage());
        } catch (Throwable $e) {
            DB::rollBack();

            return redirect(route('login'))
                ->withInput()
                ->with('alertMessage', 'Oops! Something went wrong: '.$e->getMessage())
                ->with('error', 'Oops! Something went wrong: '.$e->getMessage());
        }
    }

   

    public function destroy(Request $request): RedirectResponse
    {
        DB::beginTransaction();

        try {
            Auth::guard('web')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            DB::commit();

            return redirect()
                ->route('home')
                ->with('successMessage', 'Logged out successfully.')
                ->with('success', 'Logged out successfully.');
        } catch (Throwable $e) {
            DB::rollBack();

            return redirect()
                ->route('home')
                ->with('alertMessage', 'Oops! Something went wrong: '.$e->getMessage())
                ->with('error', 'Oops! Something went wrong: '.$e->getMessage());
        }
    }
}