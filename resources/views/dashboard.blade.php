<!DOCTYPE html>
<html>
<head>
    <title>Mini CRM Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1>Mini CRM Dashboard</h1>
                <span class="badge {{ auth()->user()->role === 'admin' ? 'bg-primary' : 'bg-secondary' }}">
                    Logged in as: {{ ucfirst(auth()->user()->role) }}
                </span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger" onclick="this.disabled=true;this.form.submit();">
                    Logout
                </button>
            </form>
        </div>

        @if(auth()->user()->role === 'admin')
        <div class="card mb-4 border-primary shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 text-primary">Admin Assignment Control</h5>
                <form action="/api/leads/bulk-assign" method="POST">
                    @csrf
                    <input type="hidden" name="team_id" value="1">
                    <button type="submit" class="btn btn-primary">Run Round-Robin Distribution</button>
                </form>
            </div>
        </div>
        @endif

        <div class="card shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3>Your Leads</h3>
                    <span class="text-muted">Total visible: {{ count($leads) }}</span>
                </div>
                
                <table class="table table-hover border">
                    <thead class="table-dark">
                        <tr>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Description</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leads as $lead)
                        <tr>
                            <td class="fw-bold">{{ $lead->name }}</td>
                            <td>{{ $lead->contact_info }}</td>
                            <td>{{ $lead->description }}</td>
                            <td>{{ $lead->created_at->format('M d, Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">No leads assigned yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>