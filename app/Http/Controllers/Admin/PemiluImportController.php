<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\PartisipasiPemiluImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class PemiluImportController extends Controller
{
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new PartisipasiPemiluImport, $request->file('file'));

        return redirect()->route('admin.dashboard')->with('success', 'Data berhasil diimport!');
    }
}