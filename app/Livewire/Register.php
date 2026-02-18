<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Register extends Component
{
    #[Validate('required|string|max:255')]
    public $name;

    #[Validate('required|email|max:255|unique:users')]
    public $email;

    #[Validate('required|string|min:8')]
    public $password;

    #[Validate('required|string|min:8')]
    public $password_confirmation;

    public function createUser()
    {
        $this->validate();

        if($this->password != $this->password_confirmation) {
             session()->flash('error_confirmation', 'Password do not match.');
             return redirect()->route('register');
        }

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);
        session()->flash('success','User created successfully.');
        return redirect()->route('login');
    }

    public function render()
    {
        return view('livewire.register');
    }
}
