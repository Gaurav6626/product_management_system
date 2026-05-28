<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRoleRequest;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;
use Throwable;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::with('roles')
            ->latest()
            ->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function edit(User $user): View
    {
        $roles = Role::orderBy('name')->get();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(UserRoleRequest $request, User $user): RedirectResponse
    {
        DB::beginTransaction();

        try {
            $user->fill($request->safe()->only(['name', 'email']));
            $user->save();

            $user->syncRoles([$request->validated('role')]);

            DB::commit();

            return redirect(route('admin.users.index'))
                ->with('successMessage', 'User Updated Successfully')
                ->with('success', 'User updated successfully.');
        } catch (QueryException $e) {
            DB::rollBack();

            if ((string) $e->getCode() === '23000') {
                return redirect(route('admin.users.index'))
                    ->with('alertMessage', 'Duplicate entry detected! Please reload and try again.')
                    ->with('error', 'Duplicate entry detected! Please reload and try again.');
            }

            return redirect(route('admin.users.index'))
                ->with('alertMessage', 'Database Error: '.$e->getMessage())
                ->with('error', 'Database Error: '.$e->getMessage());
        } catch (Throwable $e) {
            DB::rollBack();

            return redirect(route('admin.users.index'))
                ->with('alertMessage', 'Oops! Something went wrong: '.$e->getMessage())
                ->with('error', 'Oops! Something went wrong: '.$e->getMessage());
        }
    }

    public function user_list_ajax(): JsonResponse
    {
        try {
            $users = User::with('roles')
                ->latest()
                ->get()
                ->map(function (User $user): array {
                    return [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $user->roles->pluck('name')->join(', '),
                        'edit_url' => route('admin.users.edit', $user->id),
                    ];
                });

            return response()->json([
                'status' => true,
                'data' => $users,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Oops! Something went wrong: '.$e->getMessage(),
                'data' => [],
            ], 500);
        }
    }

    public function destroy(User $user): RedirectResponse
    {
        DB::beginTransaction();

        try {
            if ($user->id === auth()->id()) {
                DB::rollBack();

                return back()
                    ->with('alertMessage', 'You cannot delete your own account.')
                    ->with('error', 'You cannot delete your own account.');
            }

            $user->delete();

            DB::commit();

            return redirect(route('admin.users.index'))
                ->with('successMessage', 'User Deleted Successfully')
                ->with('success', 'User deleted successfully.');
        } catch (QueryException $e) {
            DB::rollBack();

            return redirect(route('admin.users.index'))
                ->with('alertMessage', 'Database Error: '.$e->getMessage())
                ->with('error', 'Database Error: '.$e->getMessage());
        } catch (Throwable $e) {
            DB::rollBack();

            return redirect(route('admin.users.index'))
                ->with('alertMessage', 'Oops! Something went wrong: '.$e->getMessage())
                ->with('error', 'Oops! Something went wrong: '.$e->getMessage());
        }
    }
}