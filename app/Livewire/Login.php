<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('GliciaCare')]
class Login extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $loading = false;

    public function login(): void
    {
        $this->loading = true;

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            session()->regenerate();

            $this->redirectRoute('app.dashboard', navigate: true);
        } else {
            $this->addError('email', 'Email atau password salah.');
            $this->loading = false;
        }
    }

    public function render()
    {
        return view('livewire.login');
    }
}
