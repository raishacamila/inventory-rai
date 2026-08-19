<?php

namespace App\Http\Controllers;
use App\Models\User;


use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = User::all();
        return view('home.user.index', compact('user'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //melakukan pengecekan inputan tidak boleh kosong
        $request->validate(
            [
                'name' => 'required|max:45',
                'email' => 'required',
                'password' => 'required'
            ]
        );

        //tambah data barang baru
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password'=>bcrypt($request->password),
        ]);

        //jika sudah menambahkan data baru, maka halaman akan dikembalikan ke user.index
        return redirect()->route('user.index')->with('success', 'Data Berhasil ditambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::find($id);
        return view('home.user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //melakukan pengecekan inputan tidak boleh kosong
        $request->validate([
            'name' => 'required|max:45',
            'email' => 'required',
        ]);

        //update data barang
        $user = User::find($id);
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'password'=> bcrypt($request->password),
        ]);
    //jika sudah menambahkan data baru. maka halaman akan kembali le user.index
    return redirect()->route('user.index')->with('success', 'Data berhasil di edit');
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //cari data user yang akan dihapus
        $user = User::find($id);
        $user->delete();
        return redirect()->route('user.index')->with('success', 'Data berhasil di hapus');
    }
}
