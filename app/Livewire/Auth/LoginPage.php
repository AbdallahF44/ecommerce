<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\Auth;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;

#[Title('Login')]
class LoginPage extends Component
{
    public $email;
    public $password;
    public function save()
    {
        $this->validate([
            'email' => 'required|max:255|email|exists:users,email',
            'password' => 'required|max:255',
        ]);
        if (!Auth::attempt([
            'email' => $this->email,
            'password' => $this->password,
        ])) {
            // LivewireAlert::title('Invaild credentials!')
            //     ->error()
            //     ->toast()
            //     ->position('top-end')
            //     ->show();
            session()->flash('error', 'Invaild credentials');
            return;
        }
        return redirect()->intended();
    }
    public function render()
    {
        return view('livewire.auth.login-page');
    }
}
