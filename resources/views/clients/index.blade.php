@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Clients</h2>
        <a href="{{ route('clients.create') }}" class="btn btn-primary">+ Add Client</a>
    </div>

    <div class="card shadow-sm p-4 mb-4">
        <form action="{{ route('clients.index') }}" method="GET">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Name</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ request('name') }}"
                        placeholder="Search by name"
                    >
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Email</label>
                    <input
                        type="text"
                        name="email"
                        class="form-control"
                        value="{{ request('email') }}"
                        placeholder="Search by email"
                    >
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Company Name</label>
                    <input
                        type="text"
                        name="company_name"
                        class="form-control"
                        value="{{ request('company_name') }}"
                        placeholder="Search by company"
                    >
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-dark">Search</button>
                <a href="{{ route('clients.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>

    <div class="card shadow-sm p-4">
        @if($clients->count())
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Company</th>
                            <th width="220">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($clients as $client)
                            <tr>
                                <td>{{ $client->id }}</td>
                                <td>{{ $client->name }}</td>
                                <td>{{ $client->email ?? '-' }}</td>
                                <td>{{ $client->phone ?? '-' }}</td>
                                <td>{{ $client->company_name ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('clients.show', $client) }}" class="btn btn-sm btn-info">View</a>
                                    <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-warning">Edit</a>

                                    @auth
                                        @if(auth()->user()->isAdmin())
                                            <form action="{{ route('clients.destroy', $client) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Are you sure you want to delete this client?')"
                                                >
                                                    Delete
                                                </button>
                                            </form>
                                        @endif
                                    @endauth
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $clients->links() }}
            </div>
        @else
            <p class="mb-0">No clients found.</p>
        @endif
    </div>
@endsection