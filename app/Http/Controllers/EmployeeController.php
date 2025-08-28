<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::all();

        return Inertia::render('Employees/Index', [
            'employees' => $employees,
        ]);
    }

    public function create()
    {
        return Inertia::render('Employees/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'dni' => 'required|string|unique:employees,dni|max:20',
            'email' => 'required|email|unique:employees,email',
            'position' => 'required|string|max:100',
            'biometric_code' => 'required|string|unique:employees,biometric_code',
            'cellphone' => ['required', 'regex:/^[0-9]{9}$/', 'unique:employees,cellphone'],
            'birthday' => 'nullable|date|before_or_equal:today',
            'start_date' => 'nullable|date|before_or_equal:today',
        ]);

        Employee::create($validated);

        return redirect()->route('employees.index')->with('success', 'Empleado creado correctamente.');
    }

    public function edit(Employee $employee)
    {
        return Inertia::render('Employees/Edit', [
            'employee' => $employee,
        ]);
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'dni' => [
                'required', 'string', 'max:20',
                Rule::unique('employees')->ignore($employee->id),
            ],
            'email' => [
                'required', 'email',
                Rule::unique('employees')->ignore($employee->id),
            ],
            'position' => 'required|string|max:100',
            'biometric_code' => [
                'required', 'string',
                Rule::unique('employees')->ignore($employee->id),
            ],
            'cellphone' => [
                'required', 'regex:/^[0-9]{9}$/',
                Rule::unique('employees')->ignore($employee->id),
            ],
            'birthday' => 'nullable|date|before_or_equal:today',
            'start_date' => 'nullable|date|before_or_equal:today',
        ]);

        $employee->update($validated);

        return redirect()->route('employees.index')->with('success', 'Empleado actualizado.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Empleado eliminado.');
    }
}
