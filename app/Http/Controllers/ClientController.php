<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $client = Client::all();
        return view('home.client.index', compact('client'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.client.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'nama_client' => 'required|max:45',
                'alamat' => 'required',
                'email' => 'nullable|email|unique:clients,email',
                'password' => 'nullable|min:5',
            ]
        );

        $data = [
            'nama_client' => $request->nama_client,
            'alamat' => $request->alamat,
        ];
        if ($request->filled('email')) {
            $data['email'] = $request->email;
        }
        if ($request->filled('email') && $request->filled('password')) {
            $data['password'] = $request->password;
        }

        Client::create($data);

        return redirect()->route('client.index')->with('success', 'Data berhasil ditambah');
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
        $client = Client::find($id);
        return view('home.client.edit', compact('client'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(
            [
                'nama_client' => 'required|max:45',
                'alamat' => 'required',
                'email' => 'nullable|email|unique:clients,email,'.$id,
                'password' => 'nullable|min:5',
            ]
        );

        $client = Client::findOrFail($id);
        $data = [
            'nama_client' => $request->nama_client,
            'alamat' => $request->alamat,
            'email' => $request->filled('email') ? $request->email : null,
        ];
        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        $client->update($data);

        return redirect()->route('client.index')->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $client = Client::find($id);
        $client->delete();
        return redirect()->route('client.index')->with('success', 'Data berhasil dihapus');
    }
}
