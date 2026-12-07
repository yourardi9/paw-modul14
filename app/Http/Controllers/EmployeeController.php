<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $pageTitle = 'Employee List';

    // ELOQUENT
    $employees = Employee::all();

    return view('employee.index', [
        'pageTitle' => $pageTitle,
        'employees' => $employees
    ]);
}




    /**
     * Show the form for creating a new resource.
     */
   public function create()
{
    $pageTitle = 'Create Employee';

    // ELOQUENT
    $positions = Position::all();

    return view('employee.create', compact('pageTitle', 'positions'));
}




    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $messages = [
        'required' => ':Attribute harus diisi.',
        'email' => 'Isi :attribute dengan format yang benar',
        'numeric' => 'Isi :attribute dengan angka',
        'mimes' => 'File :attribute harus berformat PDF',
        'max' => 'Ukuran file :attribute maksimal 2 MB',
    ];

    $validator = Validator::make($request->all(), [
        'firstName' => 'required',
        'lastName' => 'required',
        'email' => 'required|email',
        'age' => 'required|numeric',
        'cv' => 'nullable|file|mimes:pdf|max:2048',
    ], $messages);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    // Get File
    $file = $request->file('cv');

    if ($file != null) {
        $originalFilename = $file->getClientOriginalName();
        $encryptedFilename = $file->hashName();

        // Store File di disk local: storage/app/private/files
        $file->store('files');
    }

    // ELOQUENT
    $employee = New Employee;
    $employee->firstname = $request->firstName;
    $employee->lastname = $request->lastName;
    $employee->email = $request->email;
    $employee->age = $request->age;
    $employee->position_id = $request->position;

    if ($file != null) {
        $employee->original_filename = $originalFilename;
        $employee->encrypted_filename = $encryptedFilename;
    }

    $employee->save();

    return redirect()->route('employees.index');
}



    /**
     * Display the specified resource.
     */
    public function show(string $id)
{
    $pageTitle = 'Employee Detail';

    // ELOQUENT
    $employee = Employee::find($id);

    return view('employee.show', compact('pageTitle', 'employee'));
}



    /**
     * Show the form for editing the specified resource.
     */
public function edit(string $id)
{
    $pageTitle = 'Edit Employee';

    // ELOQUENT
    $positions = Position::all();
    $employee = Employee::find($id);

    return view('employee.edit', compact('pageTitle', 'positions', 'employee'));
}


    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, $id)
{
    $messages = [
        'required' => ':Attribute harus diisi.',
        'email' => 'Isi :attribute dengan format yang benar',
        'numeric' => 'Isi :attribute dengan angka',
        'mimes' => 'File :attribute harus berformat PDF',
        'max' => 'Ukuran file :attribute maksimal 2 MB',
    ];

    $validator = Validator::make($request->all(), [
        'firstName' => 'required',
        'lastName' => 'required',
        'email' => 'required|email',
        'age' => 'required|numeric',
        'cv' => 'nullable|file|mimes:pdf|max:2048',
    ], $messages);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

    $employee = Employee::findOrFail($id);

    $employee->firstname = $request->firstName;
    $employee->lastname = $request->lastName;
    $employee->email = $request->email;
    $employee->age = $request->age;
    $employee->position_id = $request->position;

    // Cek apakah terdapat CV baru
    if ($request->hasFile('cv')) {

        // Ambil file CV baru
        $file = $request->file('cv');

        // Simpan CV baru
        $path = $file->store('files', 'local');

        if (!$path) {
            return redirect()->back()
                ->withErrors(['cv' => 'CV gagal disimpan.'])
                ->withInput();
        }

        // Hapus CV lama
        if ($employee->encrypted_filename) {
            Storage::disk('local')->delete(
                'files/'.$employee->encrypted_filename
            );
        }

        // Simpan nama file baru ke database
        $employee->original_filename = $file->getClientOriginalName();
        $employee->encrypted_filename = $file->hashName();
    }

    $employee->save();

    return redirect()->route('employees.index');
}

    /**
     * Remove the specified resource from storage.
     */
public function destroy($id)
{
    // Cari data karyawan
    $employee = Employee::findOrFail($id);

    // Hapus file CV jika tersedia
    if ($employee->encrypted_filename) {
        Storage::disk('local')->delete(
            'files/'.$employee->encrypted_filename
        );
    }

    // Hapus data karyawan
    $employee->delete();

    return redirect()->route('employees.index');
}

public function downloadFile($employeeId)
{
    $employee = Employee::findOrFail($employeeId);

    if ($employee->encrypted_filename == null) {
        abort(404);
    }
    $encryptedFilename = 'files/'.$employee->encrypted_filename;
    $downloadFilename = Str::lower($employee->firstname.'_'.$employee->lastname.'_cv.pdf');

    if (Storage::exists($encryptedFilename)) {
        return Storage::download($encryptedFilename, $downloadFilename);
    }

    abort(404);
}
}
