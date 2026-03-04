<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use mikehaertl\pdftk\Pdf;

class EmployeeController extends Controller
{
    //
    public function index()
    {
        $employees = Employee::all();
        return view('employees.index', compact('employees'));
    }

    public function show($id)
    {
        $employee = Employee::findOrFail($id);
        return view('employees.show', compact('employee'));
    }

    public function create()
    {
        return view('employees.create');
    }   

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:employees',
            'phone' => 'nullable',
            'position' => 'nullable',
            'salary' => 'required|numeric',
        ]);

        Employee::create($request->all());

        return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }

    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:employees,email,' . $id,
            'phone' => 'nullable',
            'position' => 'nullable',
            'salary' => 'required|numeric',
        ]);

        $employee = Employee::findOrFail($id);
        $employee->update($request->all());

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    } 
    
    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }   

    public function generateEmployeesPDF()
    {
        $employees = Employee::all();
        
        $templatePath = 'D:\employee_template.pdf'; // Make sure this file exists
        
        if (!file_exists($templatePath)) {
            return back()->with('error', 'Template file not found at: ' . $templatePath);
        }
        
        try {
            $pdf = new Pdf($templatePath, [
                'command' => 'C:\Program Files (x86)\PDFtk Server\bin\pdftk.exe',
            ]);
            
            $pdf->fillForm([
                'employee_name' => $employees->pluck('name')->implode(', '),
                'employee_email' => $employees->pluck('email')->implode(', '),
                'employee_phone' => $employees->pluck('phone')->implode(', '),
                'employee_position' => $employees->pluck('position')->implode(', '),
                'employee_salary' => $employees->pluck('salary')->implode(', '),
            ])->needAppearances()->saveAs(public_path('employees.pdf'));

            return response()->download(public_path('employees.pdf'))->deleteFileAfterSend(true);
        } catch (\Exception $e) {
            return back()->with('error', 'PDF generation failed: ' . $e->getMessage());
        }
    }
}
