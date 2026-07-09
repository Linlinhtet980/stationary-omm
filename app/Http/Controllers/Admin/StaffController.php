<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StaffController extends Controller
{
    public function index()
    {
        $staff = Staff::with('role')->latest()->paginate(10);

        return view('admin.staff.index', compact('staff'));
    }

    public function create()
    {
        $roles = Role::whereIn('name', ['admin', 'staff'])->get();

        return view('admin.staff.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'role_id' => ['required', 'exists:roles,id'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:staff,email'],
            'phone' => ['required', 'string', 'unique:staff,phone'],
            // No "confirmed" rule - per SRS, staff registration has no Confirm Password field.
            'password' => ['required', Password::min(8)],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        Staff::create($validated);

        return redirect()->route('admin.staff.index')->with('success', 'Staff account created.');
    }

    public function edit(Staff $staff)
    {
        $roles = Role::whereIn('name', ['admin', 'staff'])->get();

        return view('admin.staff.edit', compact('staff', 'roles'));
    }

    public function update(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'role_id' => ['required', 'exists:roles,id'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', Rule::unique('staff', 'email')->ignore($staff->id)],
            'phone' => ['required', 'string', Rule::unique('staff', 'phone')->ignore($staff->id)],
            'password' => ['nullable', Password::min(8)],
            'status' => ['required', 'in:active,inactive'],
        ]);

        if (! empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $staff->update($validated);

        return redirect()->route('admin.staff.index')->with('success', 'Staff account updated.');
    }

    public function destroy(Staff $staff)
    {
        abort_if($staff->id === Auth::guard('staff')->id(), 403, "You can't delete your own account.");

        $staff->delete();

        return back()->with('success', 'Staff account removed.');
    }
}
