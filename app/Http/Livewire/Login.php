<?php

namespace App\Http\Livewire;

use App\Models\User;
use App\Models\userModel;
use Livewire\Component;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class Login extends Component
{

    public $form = [
        'password' => null,
        'user' => null
    ];

    public function render()
    {

   /*      $users=User::all();

        dd($users); */
        return view('livewire.login')
            ->layout('layouts.custom-app');
    }


    public function login()
    {
        $this->resetErrorBag();
        $this->validate();


        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            session()->regenerate();
            // redirigir a la ruta deseada
            return redirect()->intended(route('dashboard'));
        }


        $this->addError('email', 'Credenciales incorrectas.');

    }
}
