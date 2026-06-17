<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Service;
use App\Models\Staff;
use App\Services\AppointmentService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function __construct(private AppointmentService $service) {}

    public function index(Request $request)
    {
        $branches = Branch::where('is_active', true)->get();
        if ($branches->isEmpty()) {
            return "Please run the seeder first to create branches, staff, and services.";
        }
        
        $branchId = $request->get('branch_id', auth()->user()->branch_id ?? $branches->first()->id);
        $branch = Branch::findOrFail($branchId);

        $staff = Staff::where('branch_id', $branchId)->with('user')->get();
        $services = $branch->services;

        return view('admin.appointments.index', compact('branch','branches','staff','services'));
    }

    public function calendarEvents(Request $request)
    {
        $branch = Branch::findOrFail($request->branch_id);
        $events = $this->service->getCalendarEvents(
            $branch,
            Carbon::parse($request->start),
            Carbon::parse($request->end)
        );
        return response()->json($events);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'customer_id' => 'required|exists:customers,id',
            'staff_id' => 'required|exists:staff,id',
            'service_id' => 'required|exists:services,id',
            'starts_at' => 'required|date',
            'customer_notes' => 'nullable|string',
        ]);

        try {
            $appointment = $this->service->book($data);
            return response()->json(['success' => true, 'appointment' => $appointment->load(['customer','service','staff','branch'])]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function reschedule(Request $request, Appointment $appointment)
    {
        $request->validate(['starts_at' => 'required|date']);

        try {
            $apt = $this->service->reschedule($appointment, Carbon::parse($request->starts_at));
            return response()->json(['success' => true, 'appointment' => $apt]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function cancel(Request $request, Appointment $appointment)
    {
        $request->validate([
            'reason' => 'required|string',
        ]);

        try {
            $this->service->cancel($appointment, $request->reason, auth()->id() ?? 1);
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }
}
