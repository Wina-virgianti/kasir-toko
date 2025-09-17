<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $users = User::orderBy('id')
        ->when($search, function ($q, $search){
            return $q->where('nama', 'like', "%{$search}%")
            ->orWhere('username', 'like', "%{$search}%");
        })
        ->paginate();

        if($search) $users->appends(['search'=>$search]);
        return view('user.index', [
            'users' => $users
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
           $options = [
            ''        => 'Pilih...',
            'petugas' => 'Petugas',
            'admin'   => 'Administrator',
            'kasir1'  => 'Kasir',
    ];
        return view('user.create', compact('options'));    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' =>['required','max:100'],
            'username' =>['required','max:100', 'unique:users'],
            'role' =>['required','in:admin,petugas,kasir'],
            'password' =>['required','max:100','confirmed']

        ]);
        
        $request->merge([
            'password'=>bcrypt($request->password)
        ]);

        User::create($request->all());
        return redirect()->route('user.index')->with('store','success');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $options = [
        ''        => 'Pilih...',
        'petugas' => 'Petugas',
        'admin'   => 'Administrator',
        'kasir1'  => 'Kasir',

    ];

    return view('user.edit', compact('user', 'options'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
{
    // Validation manual
    if (empty($request->nama) || strlen($request->nama) > 100) {
        return back()->withErrors(['nama' => 'Nama wajib diisi dan maksimal 100 karakter']);
    }
    
    if (empty($request->username) || strlen($request->username) > 100) {
        return back()->withErrors(['username' => 'Username wajib diisi dan maksimal 100 karakter']);
    }
    
    // Cek username unique
    $existingUser = User::where('username', $request->username)
                       ->where('id', '!=', $user->id)
                       ->first();
    if ($existingUser) {
        return back()->withErrors(['username' => 'Username sudah digunakan']);
    }
    
    // Update user
    $user->update([
        'nama' => $request->nama,
        'username' => $request->username,
        'role' => $request->role,
        'password' => $request->filled('password_baru') ? bcrypt($request->password_baru) : $user->password
    ]);

    

    return redirect()->route('user.index')->with('update', 'success');
}
public function destroy($id)
{
    $user = User::findOrFail($id);
    $user->delete();

    return redirect()->route('user.index')
                     ->with('success', 'User berhasil dihapus.');
}

}