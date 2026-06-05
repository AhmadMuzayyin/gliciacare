<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('GliciaCare — Pengguna')]
class Pengguna extends Component
{
    public bool $userModalOpen = false;

    public ?int $editingUserId = null;

    /**
     * @var array<string, mixed>
     */
    public array $userForm = [
        'name' => '',
        'email' => '',
        'password' => '',
        'role' => 'staff',
        'avatar' => '',
    ];

    public function openCreateUser(): void
    {
        $this->editingUserId = null;
        $this->userForm = [
            'name' => '',
            'email' => '',
            'password' => '',
            'role' => 'staff',
            'avatar' => '',
        ];
        $this->userModalOpen = true;
    }

    public function openEditUser(int $userId): void
    {
        $user = User::query()->findOrFail($userId);

        $this->editingUserId = $user->id;
        $this->userForm = [
            'name' => $user->name,
            'email' => $user->email,
            'password' => '',
            'role' => $user->role,
            'avatar' => $user->avatar ?? '',
        ];
        $this->userModalOpen = true;
    }

    public function closeUserModal(): void
    {
        $this->userModalOpen = false;
        $this->editingUserId = null;
        $this->userForm = [
            'name' => '',
            'email' => '',
            'password' => '',
            'role' => 'staff',
            'avatar' => '',
        ];
    }

    public function saveUser(): void
    {
        $validated = Validator::make($this->userForm, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->editingUserId)],
            'password' => [$this->editingUserId ? 'nullable' : 'required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'staff'])],
            'avatar' => ['nullable', 'string'],
        ])->validate();

        $user = $this->editingUserId ? User::query()->findOrFail($this->editingUserId) : new User;
        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'avatar' => $validated['avatar'] ?: null,
        ]);

        if ($validated['password'] !== '') {
            $user->password = $validated['password'];
        }

        $user->save();
        $this->closeUserModal();
    }

    public function deleteUser(int $userId): void
    {
        if (Auth::id() === $userId) {
            return;
        }

        User::query()->whereKey($userId)->delete();
    }

    public function render(): View
    {
        return view('livewire.pengguna', [
            'users' => User::query()->latest()->get(),
        ]);
    }
}
