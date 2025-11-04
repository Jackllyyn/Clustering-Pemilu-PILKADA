<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\PartisipasiPemilu;
use Illuminate\Http\Request;

class PartisipasiPemiluUserController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $pemilu = PartisipasiPemilu::orderBy('created_at', 'desc')->paginate($perPage)->withQueryString();
        return view('pages.user.pemilu', compact('pemilu', 'perPage'));
    }

}