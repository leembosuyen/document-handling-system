
<?php

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

new class extends Component
{
    public string $email = '';
    public string $password = '';

    public function login()
    {
        $validated = $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (! Auth::attempt($validated)) {
            $this->addError(
                'email',
                'The provided credentials do not match our records.'
            );

            return;
        }

        Session::regenerate();

        return $this->redirect('/dashboard');
    }
};
?>

<div class="min-h-screen flex items-center justify-center bg-gray-100 px-4">
    <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-md">

        <h1 class="text-2xl font-bold text-center mb-2">
            Login
        </h1>

        <p class="text-gray-500 text-center mb-6">
            Sign in to your account
        </p>

        <form wire:submit="login" class="space-y-4">

            <div>
                <label class="block mb-1 font-medium">Email</label>

                <input
                    type="email"
                    wire:model="email"
                    class="w-full border rounded-lg px-3 py-2"
                    placeholder="Enter your email"
                >

                @error('email')
                    <p class="text-red-500 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div>
                <label class="block mb-1 font-medium">Password</label>

                <input
                    type="password"
                    wire:model="password"
                    class="w-full border rounded-lg px-3 py-2"
                    placeholder="Enter your password"
                >

                @error('password')
                    <p class="text-red-500 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <button
                type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700"
            >
                Login
            </button>

        </form>

        <p class="text-center text-sm mt-6">
            Don't have an account?

            <a href="/register" class="text-blue-600 hover:underline">
                Register
            </a>
        </p>

    </div>
</div>
