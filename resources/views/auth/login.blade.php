@extends('layouts.auth')

@section('title', 'TASKMASTER_ Login')

@section('content')
    <x-auth-card title="Login" subtitle="SYSTEM_ACCESS_REQUIRED">
        @if ($errors->any())
            <div class="mb-6 p-3 bg-[#5a1a1a] border border-status-red rounded">
                <p class="font-label-mono text-label-mono text-status-red">
                    <span class="material-symbols-outlined text-[14px] mr-2">error</span> LOGIN_FAILED
                </p>
                <ul class="mt-2 ml-6 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li class="font-label-mono text-label-mono text-status-red text-xs">• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <x-auth-input name="email" label="SYS_ID // EMAIL" type="email" icon="mail"
                placeholder="user@system.core" required />

            <x-auth-input name="password" label="ACCESS_KEY // PASSWORD" type="password" icon="lock"
                placeholder="********" required />

            <div class="flex items-center">
                <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}
                    class="w-4 h-4 bg-[#0A0A0A] border border-border-subtle rounded accent-primary cursor-pointer">
                <label for="remember"
                    class="ml-2 font-label-mono text-label-mono text-text-secondary cursor-pointer hover:text-primary transition-colors">
                    REMEMBER_SESSION
                </label>
            </div>

            <button type="submit"
                class="w-full bg-primary text-background font-label-caps text-label-caps py-3 px-4 hover:bg-surface-tint transition-colors mt-8 flex justify-between items-center group">
                <span>ENTER_SYSTEM</span>
                <span class="font-label-mono group-hover:translate-x-1 transition-transform duration-200">_&gt;</span>
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-border-subtle space-y-3">
            <a href="{{ route('password.request') }}"
                class="block text-center font-label-mono text-label-mono text-text-secondary hover:text-primary transition-colors">
                RECOVER_ACCESS_KEY
            </a>
            <a href="{{ route('register') }}"
                class="block w-full bg-transparent border border-border-subtle text-text-secondary font-label-caps text-label-caps py-3 px-4 hover:border-primary hover:text-primary transition-colors text-center">
                CREATE_ACCOUNT
            </a>
        </div>

        <div class="mt-6 flex items-center justify-center gap-2 text-status-orange font-label-mono text-label-mono">
            <span class="w-2 h-2 bg-status-orange inline-block"></span>
            <span>SYSTEM_RESTRICTED_ACCESS</span>
        </div>
    </x-auth-card>
@endsection
