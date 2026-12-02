
<?php

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

new class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function register()
    {
        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);

        Session::regenerate();

        return $this->redirect('/dashboard');
    }
};
?>

<div class="min-h-screen flex items-center justify-center bg-gray-100 px-4">
    <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-md">

        <h1 class="text-2xl font-bold text-center mb-2">
            Create Account
        </h1>

        <p class="text-gray-500 text-center mb-6">
            Register for your account
        </p>

        <form wire:submit="register" class="space-y-4">

            <div>
                <label class="block mb-1 font-medium">Full Name</label>
                <input
                    type="text"
                    wire:model="name"
                    class="w-full border rounded-lg px-3 py-2"
                    placeholder="Enter your name"
                >
                @error('name')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-1 font-medium">Email</label>
                <input
                    type="email"
                    wire:model="email"
                    class="w-full border rounded-lg px-3 py-2"
                    placeholder="Enter your email"
                >
                @error('email')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-1 font-medium">Password</label>
                <input
                    type="password"
                    wire:model="password"
                    class="w-full border rounded-lg px-3 py-2"
                    placeholder="Enter password"
                >
                @error('password')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-1 font-medium">Confirm Password</label>
                <input
                    type="password"
                    wire:model="password_confirmation"
                    class="w-full border rounded-lg px-3 py-2"
                    placeholder="Confirm password"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700"
            >
                Register
            </button>

        </form>

        <p class="text-center text-sm mt-6">
            Already have an account?
            <a href="/login" class="text-blue-600 hover:underline">
                Login
            </a>
        </p>

    </div>
</div>
