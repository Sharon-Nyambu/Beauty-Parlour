<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::with('user')
            ->latest()
            ->paginate(10);

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:15',
            'address' => 'nullable|string|max:500',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt('customer123'), // default password
            'role' => 'customer'
        ]);

        Customer::create([
            'user_id' => $user->id,
            'phone' => $request->phone,
            'address' => $request->address,
            'loyalty_points' => 0,
            'preferences' => null
        ]);

        return redirect()->route('customers.index')
            ->with('success', 'Customer created successfully!');
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($customer->user ? $customer->user->id : null)
            ],
            'phone' => 'nullable|string|max:15',
            'address' => 'nullable|string|max:500',
        ]);

        if ($customer->user) {
            $customer->user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);
        } else {
            // Create a new user if one doesn't exist for this customer
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt('customer123'), // Default password
                'role' => 'customer'
            ]);
            $customer->user_id = $user->id;
            $customer->save();
        }

        $customer->update([
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        return redirect()->route('customers.index')
            ->with('success', 'Customer updated successfully!');
    }

    public function destroy(Customer $customer)
    {
        // First, delete the associated user if they exist.
        if ($customer->user) {
            $customer->user->delete();
        }

        // Then, delete the customer record itself.
        $customer->delete();

        return back()->with('success', 'Customer deleted successfully!');
    }

    public function show(Customer $customer)
    {
        $customer->load(['user', 'appointments']);
        return view('customers.show', compact('customer'));
    }
}