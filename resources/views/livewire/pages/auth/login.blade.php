<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

  <form wire:submit="login" class="space-y-5">

    <!-- Email -->
    <div>
        <x-input-label
            for="email"
            :value="__('Email Address')"
            class="text-gray-700 font-medium"
        />

        <div class="relative mt-2">
            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                ✉️
            </span>

            <x-text-input
                wire:model="form.email"
                id="email"
                type="email"
                name="email"
                required
                autofocus
                autocomplete="username"
                placeholder="Enter your email"
                class="w-full pl-12 py-3 rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            />
        </div>

        <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
    </div>

    <!-- Password -->
    <div>
        <x-input-label
            for="password"
            :value="__('Password')"
            class="text-gray-700 font-medium"
        />

        <div class="relative mt-2">
            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                🔒
            </span>

            <x-text-input
                wire:model="form.password"
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Enter your password"
                class="w-full pl-12 py-3 rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            />
        </div>

        <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
    </div>

    <!-- Remember + Forgot -->
    <div class="flex items-center justify-between">

        <label for="remember" class="flex items-center gap-2">
            <input
                wire:model="form.remember"
                id="remember"
                type="checkbox"
                name="remember"
                class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
            >

            <span class="text-sm text-gray-600">
                Remember me
            </span>
        </label>

        @if (Route::has('password.request'))
            <a
                href="{{ route('password.request') }}"
                wire:navigate
                class="text-sm font-medium text-indigo-600 hover:text-indigo-800"
            >
                Forgot Password?
            </a>
        @endif

    </div>

    <!-- Login Button -->
    <button
        type="submit"
        class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-[1.02] transition duration-300"
    >
        Login →
    </button>

</form>
</div>
