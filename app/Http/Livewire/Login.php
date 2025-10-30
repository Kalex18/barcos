<?php

namespace App\Http\Livewire;

use App\Models\User;
use App\Models\userModel;
use Hash;
use Livewire\Component;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class Login extends Component
{



    public $form = [
        'password' => null,
        'user' => null
    ];


      public function increment()
    {
        $this->count++;
    }



    public $count=0;
    public function render()
    {

        if (!User::where('rol_id', '1')->exists()) {

            User::create([
                'full_name' => 'Administrador',
                'password' => Hash::make('1234'),
                'rol_id' => 1,
            ]);
        }
        $users = User::all();
        
        return view('livewire.login')
            ->layout('layouts.custom-app');
    }


    public function login()
    {
        $this->resetErrorBag();
        $this->validate();

        dd(1);
        if (Auth::attempt(['user' => $this->form['user'], 'password' => $this->form['password']], $this->remember)) {
            session()->regenerate();
            // redirigir a la ruta deseada
            return redirect()->intended(route('dashboard'));
        }
        


        $this->addError('user', 'Credenciales incorrectas.');

    }
}
