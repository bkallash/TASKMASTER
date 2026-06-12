@extends('layouts.auth')

@section('title', 'TASKMASTER_ Register')

@section('content')
    <x-auth-card title="Register Account" subtitle="System Access Provisioning">
        @if ($errors->any())
            <div class="mb-6 p-3 bg-[#5a1a1a] border border-status-red rounded">
                <p class="font-label-mono text-label-mono text-status-red">
                    <span class="material-symbols-outlined text-[14px] mr-2">error</span> REGISTRATION_FAILED
                </p>
                <ul class="mt-2 ml-6 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li class="font-label-mono text-label-mono text-status-red text-xs">• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-6">
            @csrf

            <x-auth-input name="name" label="Username" type="text" icon="person" placeholder="ENTER_NAME_"
                required />

            <x-auth-input name="email" label="Email Address" type="email" icon="mail" placeholder="ENTER_EMAIL_"
                required />

            <x-auth-input name="password" label="Password" type="password" icon="lock" placeholder="ENTER_PASSWORD_"
                required />

            <x-auth-input name="password_confirmation" label="Confirm Password" type="password" icon="lock_person"
                placeholder="CONFIRM_PASSWORD_" required />

            <div class="flex justify-start">
                <input type="checkbox" id="terms" name="terms" {{ old('terms') ? 'checked' : '' }} required
                    class="w-4 h-4 bg-[#0A0A0A] border border-border-subtle rounded accent-primary cursor-pointer mt-1" />
                <label for="terms" class="ml-2 font-label-mono text-label-mono text-text-secondary cursor-pointer">
                    I agree to the <a href="#" class="text-primary hover:text-surface-tint transition-colors">Terms
                        and Conditions</a>
                </label>
            </div>

            <button type="submit"
                class="w-full bg-primary text-background font-label-caps text-label-caps py-3 px-4 hover:bg-surface-tint transition-colors mt-8 flex justify-between items-center">
                <span>Register</span>
                <span class="font-label-mono">&gt;</span>
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-border-subtle text-center">
            <a href="{{ route('login') }}"
                class="font-label-mono text-label-mono text-text-secondary hover:text-primary transition-colors flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[14px]">arrow_back</span>
                RETURN_TO_LOGIN
            </a>
        </div>
    </x-auth-card>
@endsection
