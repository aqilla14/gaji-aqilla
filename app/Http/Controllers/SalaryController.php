<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Salary;

class SalaryController extends Controller
{
     /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $salaries = Salary::all();
        return view('salary.index', compact('salaries'));
    }
 /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('salary.create');
    }
 /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
{
    Salary::create([
        'employee_name' => $request->employee_name,
        'position' => $request->position,
        'basic_salary' => $request->basic_salary,
        'entry_date' => $request->entry_date,
    ]);

        Salary::create([
            'employee_name' => $request->employee_name,
            'position' => $request->position,
            'basic_salary' => $request->basic_salary,
            'entry_date' => $request->entry_date,
        ]);

        return redirect()->route('salary.index');
    }
 /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $dataeditsalary = Salary::findOrFail($id);
        return view('salary.edit', compact('dataeditsalary'));
    }
 /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:salaries,name,' . $id,
            'position' => 'required|string',
            'basic_salary' => 'required|numeric|min:100000',
            'entry_date' => 'required|date'
        ]);

        $updatedata = Salary::findOrFail($id);
        $updatedata->update($request->all());

        return redirect()->route('salary.index');
    }
 /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Salary::findOrFail($id)->delete();
        return redirect()->route('salary.index');
    }
}
