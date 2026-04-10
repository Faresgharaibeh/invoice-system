<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice System</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .navbar-brand {
            font-weight: 700;
        }

        .card {
            border: none;
            border-radius: 14px;
        }

        .table th,
        .table td {
            vertical-align: middle;
        }

        .notification-badge {
            font-size: 11px;
            padding: 4px 7px;
            border-radius: 999px;
        }

        .topbar-links a {
            margin-right: 12px;
        }

        @media (max-width: 768px) {
            .topbar-wrapper {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 12px;
            }

            .topbar-links,
            .topbar-user {
                width: 100%;
            }

            .topbar-links a {
                display: inline-block;
                margin-right: 10px;
                margin-bottom: 8px;
            }

            .topbar-user form {
                margin-top: 8px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-dark py-3">
        <div class="container">
            <div class="w-100 d-flex justify-content-between align-items-center topbar-wrapper">
                <div class="topbar-links">
                    <a class="navbar-brand me-3" href="{{ route('dashboard') }}">Invoice System</a>
                    <a class="text-white text-decoration-none" href="{{ route('dashboard') }}">Dashboard</a>
                    <a class="text-white text-decoration-none" href="{{ route('clients.index') }}">Clients</a>
                    <a class="text-white text-decoration-none" href="{{ route('invoices.index') }}">Invoices</a>
                    <a class="text-white text-decoration-none" href="{{ route('reports.index') }}">
                        Reports
                        @if(!empty($overdueInvoicesCount) && $overdueInvoicesCount > 0)
                            <span class="badge bg-danger notification-badge ms-1">
                                {{ $overdueInvoicesCount }}
                            </span>
                        @endif
                    </a>
                </div>

                <div class="topbar-user d-flex align-items-center gap-2">
                    <span class="text-white">
                        {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
                    </span>

                    <form action="{{ route('logout') }}" method="POST" class="mb-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if(!empty($overdueInvoicesCount) && $overdueInvoicesCount > 0)
            <div class="alert alert-danger d-flex justify-content-between align-items-center">
                <div>
                    <strong>Attention:</strong>
                    You have {{ $overdueInvoicesCount }} overdue invoice{{ $overdueInvoicesCount > 1 ? 's' : '' }}.
                </div>
                <a href="{{ route('reports.index') }}" class="btn btn-sm btn-outline-danger">
                    View Reports
                </a>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>There were some errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>