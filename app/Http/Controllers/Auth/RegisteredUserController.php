<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }


    public function store(RegisterRequest $request): RedirectResponse
    {
        DB::beginTransaction();

        try {
            $user = User::create($request->validated());

            $user->assignRole('Customer');

            Auth::login($user);

            DB::commit();

            return redirect()
                ->route('home')
                ->with('successMessage', 'Registration completed successfully.')
                ->with('success', 'Registration completed successfully.');
        } catch (QueryException $e) {
            DB::rollBack();

            if ((string) $e->getCode() === '23000') {
                return redirect(route('register'))
                    ->withInput()
                    ->with('alertMessage', 'Duplicate entry detected! Please reload and try again.')
                    ->with('error', 'Duplicate entry detected! Please reload and try again.');
            }

            return redirect(route('register'))
                ->withInput()
                ->with('alertMessage', 'Database Error: '.$e->getMessage())
                ->with('error', 'Database Error: '.$e->getMessage());
        } catch (Throwable $e) {
            DB::rollBack();

            return redirect(route('register'))
                ->withInput()
                ->with('alertMessage', 'Oops! Something went wrong: '.$e->getMessage())
                ->with('error', 'Oops! Something went wrong: '.$e->getMessage());
        }
    }
}