<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function index()
    {
        $staff = Staff::with('user')->latest()->paginate(10);
        return view('staff.index', compact('staff'));
    }

    public function create()
    {
        return view('staff.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'position' => 'required|string|max:255',
            'phone' => 'nullable|string|max:15',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt('staff123'),
            'role' => 'staff'
        ]);

        Staff::create([
            'user_id' => $user->id,
            'name' => $request->name,
            'email' => $request->email,
            'position' => $request->position,
            'phone' => $request->phone,
        ]);

        return redirect()->route('staff.index')
            ->with('success', 'Staff member added successfully!');
    }

    public function show(Staff $staff)
    {
        $staff->load('user');
        return view('staff.show', compact('staff'));
    }

    public function edit(Staff $staff)
    {
        return view('staff.edit', compact('staff'));
    }

    public function update(Request $request, Staff $staff)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($staff->user ? $staff->user->id : null)
            ],
            'position' => 'required|string|max:255',
            'phone' => 'nullable|string|max:15',
        ]);

        if ($staff->user) {
            $staff->user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);
        } else {
            // Create a new user if one doesn't exist for this staff member
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt('staff123'), // Default password
                'role' => 'staff'
            ]);
            $staff->user_id = $user->id;
            $staff->save();
        }

        $staff->update([
            'position' => $request->position,
            'phone' => $request->phone,
        ]);

        return redirect()->route('staff.index')
            ->with('success', 'Staff updated successfully!');
    }

    public function destroy(Staff $staff)
    {
        if ($staff->user) {
            $staff->user->delete(); // This will set staff.user_id to null
        }
        $staff->delete(); // Explicitly delete the staff record
        return back()->with('success', 'Staff deleted successfully!');
    }

    public function appointments()
    {
        // Get the currently authenticated user
        $user = Auth::user();

        // Find the staff member associated with this user and load their appointments
        $staff = Staff::where('user_id', $user->id)->with('appointments')->firstOrFail();

        // Pass the staff member and their appointments to the view
        return view('staff.appointments', compact('staff'));
    }
}