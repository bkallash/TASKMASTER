<!DOCTYPE html>
<html class="dark" lang="en">

<head>
    @include('partials.dashboard.head')
    @stack('styles')
</head>

<body
    class="text-on-background font-body-sm min-h-screen flex antialiased selection:bg-primary selection:text-background @yield('body-class')">
    <header
        class="md:hidden fixed top-0 w-full z-50 bg-background border-b border-border-subtle flex justify-between items-center px-gutter h-14">
        <div class="font-headline-md text-headline-md font-bold text-primary tracking-tighter">TASKMASTER_</div>
        <button class="text-primary p-2" id="mobile-menu-btn" type="button" aria-label="Toggle navigation">
            <span class="material-symbols-outlined">menu</span>
        </button>
    </header>

    <x-sidebar id="sidebar"
        class="fixed left-0 top-0 h-screen flex flex-col transform -translate-x-full md:translate-x-0 transition-transform duration-300" />

    <main class="flex-1 md:ml-sidebar-width min-h-screen flex flex-col bg-background @yield('main-class')">
        @hasSection('page-header')
            @yield('page-header')
        @else
            <header
                class="hidden md:flex justify-between items-center px-container-padding h-14 border-b border-border-subtle w-full bg-background sticky top-0 z-30">
                <div class="font-headline-sm text-headline-sm font-bold text-primary tracking-tighter">TASKMASTER_</div>
                <div class="flex items-center gap-6 font-label-mono text-label-mono text-text-secondary">
                    <a class="hover:text-primary transition-colors duration-150" href="#">DOCS</a>
                    <a class="hover:text-primary transition-colors duration-150" href="#">API</a>
                    <a class="hover:text-primary transition-colors duration-150" href="#">SYSTEM</a>
                    <button
                        class="flex items-center gap-2 hover:text-primary transition-colors duration-150 border border-border-subtle px-3 py-1"
                        type="button">
                        SYNC
                    </button>
                </div>
            </header>
        @endif

        <div class="flex-1 flex flex-col pt-14 md:pt-0 @yield('content-wrapper-class')">
            <div class="w-full flex justify-center @yield('content-outer-class', 'p-container-padding')">
                <div class="@yield('content-max-width', 'max-w-6xl') w-full">
                    @yield('content')
                </div>
            </div>
        </div>
    </main>

    <x-task-details-drawer />
    <x-scripts.mobile-sidebar />
    @stack('scripts')
</body>

</html>
