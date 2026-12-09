<?php

namespace App\Http\Controllers;


use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
    
    $users = User::where('age', '>=', 18)
             ->orderBy('name', 'asc')
             ->get();

        return view('users.index', compact('users'));

    }

    public function filter()
    {
        $users = User::where('age', '>=', 18)
                    ->where('zipCode', '=', 28080)
                    ->get();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        // Creamos un usuario utilizando el modelo User
        $usuario = new User();

        $usuario->name = 'María García';
        $usuario->email = 'mgarcia@example.com';
        $usuario->password = Hash::make('123456');
        $usuario->age = 30;
        $usuario->address = 'Calle Mayor 1';
        $usuario->zipCode = 28080;

        // Guardamos el usuario en MySQL
        $usuario->save();
        // Creamos otro usuario directamente
        User::create([
            'name' => 'Juan Pérez',
            'email' => 'jperez@example.com',
            'password' => Hash::make('123456'),
            'age' => 17,
            'address' => 'Calle Sol 5',
            'zipCode' => '46001',
        ]);
        // Creamos un tercer usuario
        User::create([
            'name' => 'Pedro López',
            'email' => 'plopez@example.com',
            'password' => Hash::make('123456'),
            'age' => 70,
            'address' => 'Calle Luna 10',
            'zipCode' => '46002',
        ]);

        return redirect('/usuarios');
    }

    public function usersWithResources()
    {
        $usuarios = User::with('recursos')
                        ->has('recursos')
                        ->get();

        return view('users.withResources', compact('usuarios'));
    }


}

