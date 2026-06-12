<!DOCTYPE html>
<html class="dark" lang="en">

<head>
    @include('partials.dashboard.head')
    @stack('styles')
</head>

<body
    class="text-on-background font-body-sm min-h-screen flex flex-col antialiased selection:bg-primary selection:text-background bg-background">
    <main class="flex-1 flex items-center justify-center min-h-screen p-container-padding">
        <div class="w-full flex justify-center">
            <div class="w-full max-w-md">
                @yield('content')
            </div>
        </div>
    </main>

    @stack('scripts')
</body>

</html>
