<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;
use App\Models\Employee;


class AttendanceController extends Controller
{
    /**
     * Muestra la lista de asistencias
     */
    public function index(): Response
    {
        $attendances = Attendance::with('employee') // Cargar relación con empleado
            ->latest('checked_in_at')
            ->get()
            ->map(function ($a) {
                return [
                    'id' => $a->id,
                    'employee_name' => $a->employee->name,
                    'date' => $a->checked_in_at->format('Y-m-d'),
                    'time' => $a->checked_in_at->format('H:i:s'),
                ];
            });

        return Inertia::render('Attendance/Index', [
            'attendances' => $attendances,
        ]);
    }
    public function checkIn(Request $request)
{
    $request->validate([
        'biometric_code' => 'required|string|exists:employees,biometric_code',
    ]);

    $employee = Employee::where('biometric_code', $request->biometric_code)->first();

    // Registrar asistencia, solo si no hay check-in hoy
    $today = now()->startOfDay();

    $attendance = Attendance::where('employee_id', $employee->id)
                    ->where('checked_in_at', '>=', $today)
                    ->first();

    if ($attendance) {
        return response()->json(['message' => 'Ya registraste tu entrada hoy.'], 400);
    }

    Attendance::create([
        'employee_id' => $employee->id,
        'checked_in_at' => now(),
    ]);

    return response()->json(['message' => 'Entrada registrada correctamente.']);
}

     public function registrarDesdePython(Request $request)
{
    $request->validate([
        'nombre' => 'required|string',
        'hora' => 'required|date_format:Y-m-d H:i:s',
    ]);

    // Buscar empleado por nombre
    $employee = Employee::where('name', $request->nombre)->first();

    if (!$employee) {
        return response()->json(['error' => 'Empleado no encontrado'], 404);
    }

    // Verificar si ya tiene check-in hoy
    $yaRegistrado = Attendance::where('employee_id', $employee->id)
        ->whereDate('checked_in_at', now()->toDateString())
        ->exists();

    if ($yaRegistrado) {
        return response()->json(['message' => 'Ya registrado hoy'], 200);
    }

    // Crear asistencia
    Attendance::create([
        'employee_id' => $employee->id,
        'checked_in_at' => $request->hora,
    ]);

    return response()->json(['message' => 'Asistencia registrada correctamente']);
}


}
