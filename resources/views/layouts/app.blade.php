<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Alamat - Discover Local Folklore')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>

<body class="bg-gradient-to-br from-slate-900 via-blue-950 to-indigo-950 text-gray-100 min-h-screen flex flex-col overflow-x-hidden">

    <!-- NAVBAR -->
    <nav class="bg-slate-900/95 backdrop-blur-xl border-b border-blue-900/50 sticky top-0 z-50 shadow-xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">

                <!-- Left -->
                <div class="flex items-center">
                    <a href="{{ route('home') }}"
                       class="text-2xl font-bold bg-gradient-to-r from-blue-400 via-purple-400 to-indigo-400 bg-clip-text text-transparent hover:from-blue-300 hover:via-purple-300 hover:to-indigo-300 transition-all duration-300">
                        Alamat
                    </a>

                    <div class="hidden md:ml-10 md:flex md:space-x-1">
                        <a href="{{ route('legends.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-300 hover:text-white hover:bg-blue-900/50 transition-all">Legends</a>

                        @auth
                            <a href="{{ route('legends.create') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-300 hover:text-white hover:bg-blue-900/50 transition-all">
                                Submit Legend
                            </a>

                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-yellow-400 hover:text-yellow-300 hover:bg-yellow-400/10 transition-all">
                                    Admin
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>

                <!-- Right -->
                <div class="flex items-center space-x-4">
                    @auth
                        <span class="text-sm text-gray-400 hidden sm:inline">{{ auth()->user()->name }}</span>

                        <form method="POST" action="{{ route('logout') }}" id="logout-form">
                            @csrf
                            <button type="button" id="logout-button"
                                class="px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 rounded-lg text-sm font-medium transition-all shadow-lg hover:shadow-red-500/50">
                                Logout
                            </button>
                        </form>

                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-white transition-all">Login</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg text-sm font-medium transition-all shadow-lg hover:shadow-purple-500/50">
                            Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Alerts -->
    @if(session('success'))
        <div class="bg-gradient-to-r from-green-600 to-green-700 text-white px-4 py-3 rounded-lg max-w-7xl mx-auto mt-4 shadow-lg" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-gradient-to-r from-red-600 to-red-700 text-white px-4 py-3 rounded-lg max-w-7xl mx-auto mt-4 shadow-lg" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <!-- MAIN CONTENT -->
    <main class="py-8 flex-1">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-slate-900 border-t border-blue-900/50 mt-auto">
        <div class="max-w-7xl mx-auto py-6 px-4 text-center">
            <p class="text-sm text-gray-400">&copy; {{ date('Y') }} Alamat. Preserving local folklore and legends.</p>
        </div>
    </footer>

    <!-- ====================== LOGOUT MODAL (robust: forces full viewport + appends to body) ====================== -->
    <!-- This modal is intentionally placed here but will be moved to document.body at runtime to avoid ancestor clipping -->
    <div id="logout-modal"
         style="position:fixed; inset:0; width:100vw; height:100vh; display:none; z-index:9999; background:rgba(2,6,23,0.55); -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px);"
         aria-hidden="true">
      <div style="box-sizing:border-box; width:100%; height:100%; display:flex; align-items:center; justify-content:center; padding:1rem;">
        <div class="bg-slate-900 border border-slate-700 rounded-2xl shadow-2xl max-w-md w-full mx-4 p-6"
             role="dialog" aria-modal="true" aria-labelledby="logout-title">
          <div class="flex items-start gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-red-500/10 border border-red-500/40 text-red-400">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="h-5 w-5">
                <circle cx="12" cy="12" r="9" stroke-width="1.8" />
                <line x1="8" y1="8" x2="16" y2="16" stroke-width="1.8" />
              </svg>
            </div>

            <div class="flex-1">
              <h2 id="logout-title" class="text-lg font-semibold text-white">Log out of Alamat?</h2>
              <p class="mt-1 text-sm text-gray-400">You will be signed out of your account. You can always log in again anytime.</p>
            </div>
          </div>

          <div class="mt-6 flex justify-end gap-3">
            <button type="button" id="logout-cancel"
                    class="px-4 py-2 rounded-xl border border-slate-600 bg-slate-800 text-sm font-medium text-gray-200 hover:bg-slate-700 transition">
              Cancel
            </button>

            <button type="button" id="logout-confirm"
                    class="px-4 py-2 rounded-xl bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-sm font-semibold text-white shadow-lg hover:shadow-red-500/50 transition">
              Log out
            </button>
          </div>
        </div>
      </div>
    </div>
    <!-- ========================================================================================================= -->

    <!-- JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const logoutForm = document.getElementById('logout-form');
            const logoutButton = document.getElementById('logout-button');
            const modal = document.getElementById('logout-modal');
            const cancelBtn = document.getElementById('logout-cancel');
            const confirmBtn = document.getElementById('logout-confirm');

            if (!modal || !logoutButton) return;

            // Move modal to document.body to avoid being clipped by transformed/filtered ancestors.
            // This is idempotent (safe if already in body).
            if (modal.parentElement !== document.body) {
                document.body.appendChild(modal);
            }

            const openModal = () => {
                modal.style.display = 'block';
                modal.setAttribute('aria-hidden', 'false');
                // prevent body scroll while modal open
                document.documentElement.style.overflow = 'hidden';
                document.body.style.overflow = 'hidden';
            };

            const closeModal = () => {
                modal.style.display = 'none';
                modal.setAttribute('aria-hidden', 'true');
                document.documentElement.style.overflow = '';
                document.body.style.overflow = '';
            };

            logoutButton.addEventListener('click', function (e) {
                e.preventDefault();
                openModal();
            });

            if (cancelBtn) {
                cancelBtn.addEventListener('click', function () {
                    closeModal();
                });
            }

            if (confirmBtn) {
                confirmBtn.addEventListener('click', function () {
                    closeModal();
                    if (logoutForm) logoutForm.submit();
                });
            }

            // Close when clicking the overlay (modal background)
            modal.addEventListener('click', function (e) {
                if (e.target === modal) {
                    closeModal();
                }
            });

            // Close on Escape key
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && modal.style.display === 'block') {
                    closeModal();
                }
            });
        });
    </script>

</body>
</html>
