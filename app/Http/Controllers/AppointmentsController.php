<?php

namespace App\Http\Controllers;

use App\Models\Appointments;
use App\Models\Pet;
use App\Models\Services;
use Illuminate\Http\Request;

class AppointmentsController extends Controller
{
    private const STATUSES = ['dijadwalkan', 'selesai', 'dibatalkan'];

    public function index()
    {
        $appointments = Appointments::with(['pet', 'service'])
            ->orderBy('appointment_date', 'desc')
            ->paginate(10);

        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $pets = Pet::orderBy('name')->get();
        $services = Services::orderBy('name')->get();
        $statuses = self::STATUSES;

        return view('appointments.create', compact('pets', 'services', 'statuses'));
    }

    public function store(Request $request)
    {
        Appointments::create($this->validated($request));

        return redirect()->route('appointments.index')->with('success', 'Janji temu berhasil ditambahkan');
    }

    public function edit(Appointments $appointment)
    {
        $pets = Pet::orderBy('name')->get();
        $services = Services::orderBy('name')->get();
        $statuses = self::STATUSES;

        return view('appointments.edit', compact('appointment', 'pets', 'services', 'statuses'));
    }

    public function update(Request $request, Appointments $appointment)
    {
        $appointment->update($this->validated($request));

        return redirect()->route('appointments.index')->with('success', 'Janji temu berhasil diperbarui');
    }

    public function destroy(Appointments $appointment)
    {
        $appointment->delete();

        return redirect()->route('appointments.index')->with('success', 'Janji temu berhasil dihapus');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'service_id' => 'required|exists:services,id',
            'appointment_date' => 'required|date',
            'status' => 'required|in:' . implode(',', self::STATUSES),
            'notes' => 'nullable|string|max:500',
        ]);
    }
}