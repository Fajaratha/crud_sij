<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    
    public function index()
    {
        $admin = User::where('role', 'admin')->get();
        return view('home.admin.index', compact('admin'));
    }

    
    public function create()
    {
        return view('home.admin.create');
    }

    public function store(Request $request)
    {
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'pangkat' => $request->pangkat,
            'role' => 'admin', // 🔥 penting
        ]);

        return redirect()->route('admin.index')
            ->with('success', 'Admin berhasil ditambahkan');
    }

   
    public function edit($id)
    {
        $admin = User::findOrFail($id);
        return view('home.admin.edit', compact('admin'));
    }

    
    public function update(Request $request, $id)
    {
        $admin = User::findOrFail($id);

        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->pangkat = $request->pangkat;

        if ($request->password) {
            $admin->password = bcrypt($request->password);
        }

        $admin->save();

        return redirect()->route('admin.index')
            ->with('success', 'Admin berhasil diupdate');
    }

    public function destroy($id)
    {
        $admin = User::findOrFail($id);
        $admin->delete();

        return redirect()->route('admin.index')
            ->with('success', 'Admin berhasil dihapus');
    }
}