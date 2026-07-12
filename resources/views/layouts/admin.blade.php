<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - Campus News</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    @include('partials.dark-mode-init')
</head>

<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 antialiased h-full">

    <div class="flex min-h-screen">
        @include('partials.sidebar-flux')

        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

            <nav
                class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700 h-16 flex items-center justify-between px-4 sm:px-6 lg:px-8">
                <div class="flex items-center">
                    <span
                        class="text-sm font-medium text-gray-500 dark:text-gray-400 md:hidden font-bold text-indigo-600">Campus
                        News</span>
                </div>

                <div class="flex items-center space-x-4">
                    @include('partials.dark-mode-toggle')

                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ auth()->user()->name }}</span>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                            class="text-sm font-medium text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300">
                            Logout
                        </button>
                    </form>
                </div>
            </nav>

            <main class="flex-1 relative overflow-y-auto focus:outline-none py-6">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    @if (session('message'))
                        <div class="mb-4 bg-green-100 dark:bg-green-900 border border-green-400 dark:border-green-700 text-green-700 dark:text-green-300 px-4 py-3 rounded relative"
                            role="alert">
                            {{ session('message') }}
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    @livewireScripts
    @include('partials.live-time')
    @fluxScripts @stack('scripts')
</body>

</html>
