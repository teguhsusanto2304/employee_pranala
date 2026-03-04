<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use Mpdf\Mpdf;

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
        
        $mpdf = new Mpdf();
        
        // Create HTML content for the PDF
        $html = '
        <style>
            body { font-family: Arial, sans-serif; }
            h1 { color: #333; text-align: center; }
            table { width: 100%; border-collapse: collapse; margin: 20px 0; }
            th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
            th { background-color: #4CAF50; color: white; }
            tr:nth-child(even) { background-color: #f2f2f2; }
        </style>
        
        <h1>Employee Report</h1>
        <p>Generated on: ' . now()->format('Y-m-d H:i:s') . '</p>
        
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Position</th>
                    <th>Salary</th>
                </tr>
            </thead>
            <tbody>';
        
        foreach ($employees as $employee) {
            $html .= '<tr>
                <td>' . $employee->name . '</td>
                <td>' . $employee->email . '</td>
                <td>' . ($employee->phone ?? 'N/A') . '</td>
                <td>' . ($employee->position ?? 'N/A') . '</td>
                <td>' . number_format($employee->salary, 2) . '</td>
            </tr>';
        }
        
        $html .= '
            </tbody>
        </table>';
        
        $mpdf->WriteHTML($html);
        $mpdf->Output(public_path('employees.pdf'), 'F');
        
        return response()->download(public_path('employees.pdf'))->deleteFileAfterSend(true);
    }
}
