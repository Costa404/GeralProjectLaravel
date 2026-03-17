<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    // ==================================
    public function addUser()
    {
        $classDelegate = "neo";

        return view('users.add_user', compact('classDelegate'));
    }

    // ==================================
    public function all_users(Request $request)
    {
        // 1. Apanhamos o valor da pesquisa (se existir)
        $search = $request->query('search');

        // 2. Preparamos a query base
        $query = DB::table('users');

        // 3. Se houver pesquisa, aplicamos o filtro LIKE
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                    ->orWhere('email', 'LIKE', '%' . $search . '%');
            });
        }

        // 4. Vamos buscar os resultados finais à base de dados
        $usersFromDB = $query->get();

        // 5. Enviamos os utilizadores e a palavra pesquisada para a vista
        return view('users.all_users', compact('usersFromDB', 'search'));
    }

    // ==================================
    public function viewUser($id)
    {
        $user = User::where('id', $id)->first();

        return view('users.view', compact('user'));
    }

    // ==================================
    public function deleteUser($id)
    {
        DB::table('tasks')->where('user_id', $id)->delete();
        User::where('id', $id)->delete();

        return redirect()->back();
    }

    // ==================================
    public function updateUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nif' => 'nullable|digits:9'
        ]);

        $photo = null;
        if ($request->hasFile('photo')) {
            $photo = Storage::putFile('uploadedFiles', $request->photo);
        }
        ;

        User::where('id', $request->id)->update([
            'name' => $request->name,
            'nif' => $request->nif,
            'photo' => $photo,
        ]);

        return redirect()->route('users.all')->with('message', 'Utilizador atualizado com sucesso!');
    }

    // ==================================
    public function store(Request $request)
    {
        // Validação dos dados
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'nif' => 'nullable|digits:9'
        ]);

        // Criação via Eloquent ORM
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'nif' => $validated['nif'],
        ]);

        return redirect()->route('utils.home');
    }


}
