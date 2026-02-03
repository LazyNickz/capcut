<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Account Manager</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>

<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a href="{{ route('dashboard') }}" class="sidebar-logo">
                    📦 Account Manager
                </a>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-section">
                    <div class="nav-section-title">Main</div>
                    <a href="{{ route('dashboard') }}"
                        class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <span class="icon">📊</span>
                        Dashboard
                    </a>
                    <a href="{{ route('tasks') }}" class="nav-link {{ request()->routeIs('tasks') ? 'active' : '' }}">
                        <span class="icon">📋</span>
                        Daily Tasks
                        @php $unresolved = \App\Models\Alert::where('is_resolved', false)->count(); @endphp
                        @if($unresolved > 0)
                            <span class="nav-badge">{{ $unresolved }}</span>
                        @endif
                    </a>
                </div>

                <div class="nav-section">
                    <div class="nav-section-title">Accounts</div>
                    <a href="{{ route('accounts.index') }}"
                        class="nav-link {{ request()->routeIs('accounts.*') ? 'active' : '' }}">
                        <span class="icon">👤</span>
                        All Accounts
                    </a>
                    <a href="{{ route('accounts.import') }}" class="nav-link">
                        <span class="icon">📥</span>
                        Import Raw
                    </a>
                </div>

                <div class="nav-section">
                    <div class="nav-section-title">Management</div>
                    <a href="{{ route('mothers.index') }}"
                        class="nav-link {{ request()->routeIs('mothers.*') ? 'active' : '' }}">
                        <span class="icon">🏠</span>
                        Mother Accounts
                    </a>
                    <a href="{{ route('buyers.index') }}"
                        class="nav-link {{ request()->routeIs('buyers.*') ? 'active' : '' }}">
                        <span class="icon">🛒</span>
                        Buyers
                    </a>
                    <a href="{{ route('bulk.index') }}"
                        class="nav-link {{ request()->routeIs('bulk.*') ? 'active' : '' }}">
                        <span class="icon">⚡</span>
                        Bulk Operations
                    </a>
                </div>

                <div class="nav-section">
                    <div class="nav-section-title">System</div>
                    <a href="{{ route('alerts.index') }}"
                        class="nav-link {{ request()->routeIs('alerts.*') ? 'active' : '' }}">
                        <span class="icon">🔔</span>
                        Alerts
                    </a>
                    @if(auth()->guard('admin')->user()->canManageAdmins())
                        <a href="{{ route('admins.index') }}"
                            class="nav-link {{ request()->routeIs('admins.*') ? 'active' : '' }}">
                            <span class="icon">👥</span>
                            Admins
                        </a>
                        <a href="{{ route('backups.index') }}"
                            class="nav-link {{ request()->routeIs('backups.*') ? 'active' : '' }}">
                            <span class="icon">💾</span>
                            Backups
                        </a>
                    @endif
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="header">
                <div class="header-left">
                    <button class="btn btn-secondary mobile-menu-btn" onclick="toggleSidebar()"
                        style="display:none;">☰</button>
                    <h1 class="header-title">@yield('title', 'Dashboard')</h1>
                </div>

                <div class="header-right">
                    <button class="theme-toggle" onclick="toggleTheme()" title="Toggle theme">
                        <span id="theme-icon">🌙</span>
                    </button>

                    <div class="user-dropdown">
                        <button class="user-btn" onclick="toggleUserDropdown()">
                            <div class="user-avatar">
                                {{ strtoupper(substr(auth()->guard('admin')->user()->name, 0, 1)) }}
                            </div>
                            <span class="user-name">{{ auth()->guard('admin')->user()->name }}</span>
                        </button>
                        <div class="dropdown-menu" id="user-dropdown">
                            <span
                                class="dropdown-item text-muted">{{ auth()->guard('admin')->user()->role->label() }}</span>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item w-full"
                                    style="background:none;border:none;text-align:left;cursor:pointer;">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <div class="content">
                @if(session('success'))
                    <div class="alert alert-success">
                        ✅ {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        ❌ {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul style="margin:0;padding-left:1.25rem;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <!-- Global Confirmation Modal -->
    <div class="modal-backdrop" id="confirm-modal">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title" id="confirm-modal-title">Confirm Action</h3>
                <button class="modal-close" onclick="closeConfirmModal()">&times;</button>
            </div>
            <div class="modal-body">
                <p id="confirm-modal-message">Are you sure you want to perform this action?</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeConfirmModal()">Cancel</button>
                <button class="btn btn-danger" id="confirm-modal-button">Confirm</button>
            </div>
        </div>
    </div>

    <script>
        // Theme Toggle
        function toggleTheme() {
            const html = document.documentElement;
            const current = html.getAttribute('data-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', next);
            localStorage.setItem('theme', next);
            document.getElementById('theme-icon').textContent = next === 'dark' ? '☀️' : '🌙';
        }

        // Load saved theme
        document.addEventListener('DOMContentLoaded', function () {
            const saved = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', saved);
            document.getElementById('theme-icon').textContent = saved === 'dark' ? '☀️' : '🌙';
        });

        // Sidebar Toggle (Mobile)
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
        }

        // User Dropdown
        function toggleUserDropdown() {
            document.getElementById('user-dropdown').classList.toggle('show');
        }

        // Close dropdown on outside click
        document.addEventListener('click', function (e) {
            if (!e.target.closest('.user-dropdown')) {
                document.getElementById('user-dropdown').classList.remove('show');
            }
        });

        // Copy to clipboard
        function copyToClipboard(text, btn) {
            navigator.clipboard.writeText(text).then(function () {
                btn.classList.add('copied');
                btn.textContent = '✓ Copied';
                setTimeout(function () {
                    btn.classList.remove('copied');
                    btn.textContent = '📋 Copy';
                }, 2000);
            });
        }

        /* Premium Confirmation Modal Logic */
        let pendingForm = null;
        let pendingUrl = null;

        function showConfirmModal(options) {
            const modal = document.getElementById('confirm-modal');
            const title = document.getElementById('confirm-modal-title');
            const message = document.getElementById('confirm-modal-message');
            const confirmBtn = document.getElementById('confirm-modal-button');

            title.innerText = options.title || 'Confirm Action';
            message.innerText = options.message || 'Are you sure?';
            confirmBtn.innerText = options.confirmButtonText || 'Confirm';

            // Set button color based on type
            confirmBtn.className = 'btn ' + (options.confirmButtonClass || 'btn-danger');

            pendingForm = options.form;
            pendingUrl = options.url;

            modal.classList.add('show');

            // Focus confirm button for accessibility
            setTimeout(() => confirmBtn.focus(), 100);

            // Set up confirm action
            confirmBtn.onclick = function () {
                if (pendingForm) {
                    pendingForm.submit();
                } else if (pendingUrl) {
                    window.location.href = pendingUrl;
                }
                closeConfirmModal();
            };
        }

        function closeConfirmModal() {
            document.getElementById('confirm-modal').classList.remove('show');
            pendingForm = null;
            pendingUrl = null;
        }

        // Close modal on escape key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeConfirmModal();
            }
        });

        // Delegate confirmation clicks
        document.addEventListener('click', function (e) {
            const btn = e.target.closest('[data-confirm]');
            if (btn) {
                e.preventDefault();
                const form = btn.closest('form');
                const url = btn.tagName === 'A' ? btn.getAttribute('href') : null;
                const message = btn.getAttribute('data-confirm');
                const title = btn.getAttribute('data-confirm-title') || 'Security Confirmation';
                const confirmText = btn.getAttribute('data-confirm-btn') || 'Proceed';
                const btnType = btn.getAttribute('data-confirm-type') || 'danger';

                showConfirmModal({
                    title: title,
                    message: message,
                    confirmButtonText: confirmText,
                    confirmButtonClass: 'btn-' + btnType,
                    form: form,
                    url: url
                });
            }
        });
    </script>
    @stack('scripts')
</body>

</html>