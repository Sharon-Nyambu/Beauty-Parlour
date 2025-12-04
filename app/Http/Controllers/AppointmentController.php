<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Staff;
use App\Models\Service;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->input('filter', 'upcoming'); // Default to upcoming

        $query = Appointment::with(['customer.user', 'staff.user', 'service', 'invoice']);

        if ($filter === 'upcoming') {
            $query->where('appointment_date', '>=', today());
            $query->orderBy('appointment_date', 'asc')->orderBy('start_time', 'asc');
        } else { // 'past'
            $query->where('appointment_date', '<', today());
            $query->orderBy('appointment_date', 'desc')->orderBy('start_time', 'desc');
        }

        $appointments = $query->paginate(15);

        return view('appointments.index', compact('appointments', 'filter'));
    }

    public function create()
    {
        $customers = Customer::with('user')->get();
        $staff = Staff::with('user')->get();
        $services = Service::with('staff')->get();

        return view('appointments.create', compact('customers', 'staff', 'services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'staff_id' => 'required|exists:staff,id',
            'service_id' => 'required|exists:services,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
        ]);

        $service = Service::findOrFail($request->service_id);
        $end_time = date('H:i:s', strtotime($request->start_time . ' + ' . $service->duration_minutes . ' minutes'));

        // Check for staff time conflict
        $conflict = Appointment::where('staff_id', $request->staff_id)
            ->where('appointment_date', $request->appointment_date)
            ->where(function ($query) use ($request, $end_time) {
                $query->whereBetween('start_time', [$request->start_time, $end_time])
                      ->orWhereBetween('end_time', [$request->start_time, $end_time])
                      ->orWhereRaw('? BETWEEN start_time AND end_time', [$request->start_time]);
            })->exists();

        if ($conflict) {
            return back()->withErrors(['start_time' => 'This staff is already booked at this time.']);
        }

        $appointment = Appointment::create([
            'customer_id' => $request->customer_id,
            'staff_id' => $request->staff_id,
            'service_id' => $request->service_id,
            'appointment_date' => $request->appointment_date,
            'start_time' => $request->start_time . ':00',
            'end_time' => $end_time,
            'status' => 'confirmed',
            'notes' => $request->notes
        ]);

        // Auto-create invoice for the appointment
        $service = Service::findOrFail($request->service_id);
        Invoice::create([
            'appointment_id' => $appointment->id,
            'total_amount' => $service->price,
            'status' => 'pending'
        ]);

        return redirect()->route('appointments.show', $appointment)->with('success', 'Appointment booked and invoice created successfully!');
    }

    public function json()
    {
        $appointments = Appointment::with(['customer.user', 'staff.user', 'service'])->get();

        return response()->json($appointments->map(function ($appt) {
            $color = match ($appt->status) {
                'completed' => '#10b981',
                'cancelled' => '#ef4444',
                'pending' => '#f59e0b',
                default => '#3b82f6'
            };

            return [
                'title' => optional($appt->customer->user)->name . ' - ' . $appt->service->name,
                'start' => $appt->appointment_date . 'T' . $appt->start_time,
                'end' => $appt->appointment_date . 'T' . $appt->end_time,
                'color' => $color,
                'url' => route('appointments.show', $appt)
            ];
        }));
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['customer.user', 'staff.user', 'service', 'invoice']);
        return view('appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        $customers = Customer::with('user')->get();
        $staff = Staff::with('user')->get();
        $services = Service::with('staff')->get();

        return view('appointments.edit', compact('appointment', 'customers', 'staff', 'services'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'staff_id' => 'required|exists:staff,id',
            'service_id' => 'required|exists:services,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
        ]);

        $service = Service::findOrFail($request->service_id);
        $end_time = date('H:i:s', strtotime($request->start_time . ' + ' . $service->duration_minutes . ' minutes'));

        // Check for staff time conflict - excluding current appointment
        $conflict = Appointment::where('staff_id', $request->staff_id)
            ->where('appointment_date', $request->appointment_date)
            ->where('id', '!=', $appointment->id) // Exclude current appointment
            ->where(function ($query) use ($request, $end_time) {
                $query->whereBetween('start_time', [$request->start_time, $end_time])
                      ->orWhereBetween('end_time', [$request->start_time, $end_time])
                      ->orWhereRaw('? BETWEEN start_time AND end_time', [$request->start_time]);
            })->exists();

        if ($conflict) {
            return back()->withErrors(['start_time' => 'This staff is already booked at this time.']);
        }

        $appointment->update([
            'customer_id' => $request->customer_id,
            'staff_id' => $request->staff_id,
            'service_id' => $request->service_id,
            'appointment_date' => $request->appointment_date,
            'start_time' => $request->start_time . ':00',
            'end_time' => $end_time,
            'status' => $request->status ?? $appointment->status, // Allow status update, default to current
            'notes' => $request->notes
        ]);

        return redirect()->route('appointments.index')->with('success', 'Appointment updated successfully!');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return redirect()->route('appointments.index')
            ->with('success', 'Appointment deleted successfully!');
    }

    public function printSchedule(Request $request)
    {
        $date = $request->input('date') ? Carbon::parse($request->input('date')) : Carbon::today();
        $appointments = Appointment::with(['customer.user', 'staff.user', 'service'])
            ->whereDate('appointment_date', $date)
            ->orderBy('start_time')
            ->get();

        return view('appointments.print', compact('appointments', 'date'));
    }
}