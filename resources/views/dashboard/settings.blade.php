@extends('layouts.dashboard-layout')

@section('title', 'TASKMASTER_ User Settings')

@section('body-class', 'overflow-hidden h-screen')
@section('main-class', 'h-screen overflow-hidden')
@section('content-wrapper-class', 'overflow-y-auto custom-scrollbar grid-bg')
@section('content-outer-class', 'p-gutter md:p-container-padding')
@section('content-max-width', 'max-w-5xl')

@section('page-header')
    <x-dashboard.page-header>
        <x-slot:leading>
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">settings</span>
                <div>
                    <h1 class="font-display-lg text-display-lg text-primary tracking-tighter">SYSTEM_SETTINGS</h1>
                    <p class="font-body-sm text-body-sm text-text-secondary">SYSTEM CONFIGURATION AND IDENTITY PROTOCOLS</p>
                </div>
            </div>
        </x-slot:leading>
        <x-slot:actions>
            <div class="flex items-center gap-2 text-text-secondary">
                <span class="font-label-mono text-label-mono">SECURE_CHANNEL</span>
                <span class="w-2 h-2 rounded-full bg-status-green"></span>
            </div>
        </x-slot:actions>
    </x-dashboard.page-header>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 pb-24">
        <!-- Forms Column -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Profile Information -->
            <section class="border border-border-subtle bg-surface-container-lowest p-6 flex flex-col gap-6 relative overflow-hidden">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(50,215,75,0.04),transparent_30%)] pointer-events-none"></div>
                
                <div class="relative flex flex-col gap-2 border-b border-border-subtle pb-4">
                    <div class="flex items-center gap-3 text-text-secondary">
                        <span class="material-symbols-outlined text-status-green text-lg">badge</span>
                        <span class="font-label-mono text-label-mono uppercase tracking-[0.2em]">IDENTITY_PROFILE</span>
                    </div>
                    <p class="font-body-sm text-body-sm text-text-secondary">Update your system designation and contact address.</p>
                </div>

                @if (session('status') === 'profile-information-updated')
                    <div class="p-3 bg-[#1a5a2a]/20 border border-status-green flex items-center gap-3">
                        <span class="material-symbols-outlined text-status-green">check_circle</span>
                        <span class="font-label-mono text-label-mono text-status-green text-xs">PROFILE_INFORMATION_UPDATED_SUCCESSFULLY</span>
                    </div>
                @endif

                @if ($errors->updateProfileInformation->any())
                    <div class="p-3 bg-[#5a1a1a]/20 border border-status-red">
                        <div class="flex items-center gap-3 text-status-red mb-2">
                            <span class="material-symbols-outlined">error</span>
                            <span class="font-label-mono text-label-mono uppercase text-xs">PROFILE_UPDATE_FAILED</span>
                        </div>
                        <ul class="ml-6 list-disc space-y-0.5">
                            @foreach ($errors->updateProfileInformation->all() as $error)
                                <li class="font-label-mono text-label-mono text-status-red text-xs">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('user-profile-information.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="flex flex-col gap-2">
                        <label class="font-label-mono text-label-mono text-text-secondary uppercase" for="name">System Name</label>
                        <input autocomplete="off" name="name" required
                            class="w-full bg-[#0A0A0A] border border-border-subtle px-4 py-3 font-label-mono text-label-mono text-primary placeholder:text-text-secondary transition-colors focus:border-primary focus:outline-none selection:bg-primary selection:text-background"
                            id="name" placeholder="Enter designation..." type="text" value="{{ old('name', $user->name) }}">
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="font-label-mono text-label-mono text-text-secondary uppercase" for="email">Email Address</label>
                        <input autocomplete="off" name="email" required
                            class="w-full bg-[#0A0A0A] border border-border-subtle px-4 py-3 font-label-mono text-label-mono text-primary placeholder:text-text-secondary transition-colors focus:border-primary focus:outline-none selection:bg-primary selection:text-background"
                            id="email" placeholder="user@system.core" type="email" value="{{ old('email', $user->email) }}">
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit"
                            class="bg-primary text-background font-label-caps text-label-caps py-2.5 px-6 hover:bg-surface-tint transition-colors flex items-center justify-center gap-2 font-bold">
                            COMMIT_PROFILE _
                        </button>
                    </div>
                </form>
            </section>

            <!-- Password Configuration -->
            <section class="border border-border-subtle bg-surface-container-lowest p-6 flex flex-col gap-6 relative overflow-hidden">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,69,58,0.04),transparent_30%)] pointer-events-none"></div>

                <div class="relative flex flex-col gap-2 border-b border-border-subtle pb-4">
                    <div class="flex items-center gap-3 text-text-secondary">
                        <span class="material-symbols-outlined text-status-red text-lg">shield</span>
                        <span class="font-label-mono text-label-mono uppercase tracking-[0.2em]">SECURITY_PROTOCOL_KEY</span>
                    </div>
                    <p class="font-body-sm text-body-sm text-text-secondary">Modify the security signature key required to gain system access.</p>
                </div>

                @if (session('status') === 'password-updated')
                    <div class="p-3 bg-[#1a5a2a]/20 border border-status-green flex items-center gap-3">
                        <span class="material-symbols-outlined text-status-green">check_circle</span>
                        <span class="font-label-mono text-label-mono text-status-green text-xs">PASSWORD_UPDATED_SUCCESSFULLY</span>
                    </div>
                @endif

                @if ($errors->updatePassword->any())
                    <div class="p-3 bg-[#5a1a1a]/20 border border-status-red">
                        <div class="flex items-center gap-3 text-status-red mb-2">
                            <span class="material-symbols-outlined">error</span>
                            <span class="font-label-mono text-label-mono uppercase text-xs">SECURITY_UPDATE_FAILED</span>
                        </div>
                        <ul class="ml-6 list-disc space-y-0.5">
                            @foreach ($errors->updatePassword->all() as $error)
                                <li class="font-label-mono text-label-mono text-status-red text-xs">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('user-password.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="flex flex-col gap-2">
                        <label class="font-label-mono text-label-mono text-text-secondary uppercase" for="current_password">Current Password</label>
                        <input name="current_password" required
                            class="w-full bg-[#0A0A0A] border border-border-subtle px-4 py-3 font-label-mono text-label-mono text-primary placeholder:text-text-secondary transition-colors focus:border-primary focus:outline-none selection:bg-primary selection:text-background"
                            id="current_password" placeholder="••••••••" type="password">
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="font-label-mono text-label-mono text-text-secondary uppercase" for="password">New Password</label>
                        <input name="password" required
                            class="w-full bg-[#0A0A0A] border border-border-subtle px-4 py-3 font-label-mono text-label-mono text-primary placeholder:text-text-secondary transition-colors focus:border-primary focus:outline-none selection:bg-primary selection:text-background"
                            id="password" placeholder="••••••••" type="password">
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="font-label-mono text-label-mono text-text-secondary uppercase" for="password_confirmation">Confirm New Password</label>
                        <input name="password_confirmation" required
                            class="w-full bg-[#0A0A0A] border border-border-subtle px-4 py-3 font-label-mono text-label-mono text-primary placeholder:text-text-secondary transition-colors focus:border-primary focus:outline-none selection:bg-primary selection:text-background"
                            id="password_confirmation" placeholder="••••••••" type="password">
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit"
                            class="bg-primary text-background font-label-caps text-label-caps py-2.5 px-6 hover:bg-surface-tint transition-colors flex items-center justify-center gap-2 font-bold">
                            UPDATE_ACCESS_KEY _
                        </button>
                    </div>
                </form>
            </section>
        </div>

        <!-- Metadata Sidebar Column -->
        <div class="space-y-6">
            <!-- Workspace Statistics -->
            <section class="border border-border-subtle bg-surface-container-lowest p-6 flex flex-col gap-5 relative overflow-hidden">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_right,rgba(191,90,242,0.04),transparent_30%)] pointer-events-none"></div>

                <div class="relative flex flex-col gap-2 border-b border-border-subtle pb-4">
                    <div class="flex items-center gap-3 text-text-secondary">
                        <span class="material-symbols-outlined text-status-purple text-lg">analytics</span>
                        <span class="font-label-mono text-label-mono uppercase tracking-[0.2em]">DB_STATISTICS</span>
                    </div>
                    <p class="font-body-sm text-body-sm text-text-secondary">Diagnostic counts of database entities.</p>
                </div>

                <div class="grid grid-cols-2 gap-3 font-label-mono text-label-mono">
                    <div class="border border-border-subtle p-3 bg-surface">
                        <span class="text-text-secondary text-[10px] uppercase block tracking-wider">TOTAL_TASKS</span>
                        <span class="text-primary text-lg font-bold block mt-1">{{ $user->tasks()->count() }}</span>
                    </div>
                    <div class="border border-border-subtle p-3 bg-surface">
                        <span class="text-text-secondary text-[10px] uppercase block tracking-wider">DONE_TASKS</span>
                        <span class="text-status-green text-lg font-bold block mt-1">{{ $user->tasks()->where('status', 'completed')->count() }}</span>
                    </div>
                    <div class="border border-border-subtle p-3 bg-surface">
                        <span class="text-text-secondary text-[10px] uppercase block tracking-wider">PENDING_TASKS</span>
                        <span class="text-status-orange text-lg font-bold block mt-1">{{ $user->tasks()->where('status', '!=', 'completed')->count() }}</span>
                    </div>
                    <div class="border border-border-subtle p-3 bg-surface">
                        <span class="text-text-secondary text-[10px] uppercase block tracking-wider">PROJECTS</span>
                        <span class="text-status-blue text-lg font-bold block mt-1">{{ $user->projects()->count() }}</span>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
