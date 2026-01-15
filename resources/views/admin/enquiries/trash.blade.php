@extends('layouts.app')

@section('title', 'Trash Bin')
@section('page-title', 'Trash Bin')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Search by name, email, or phone..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="website" class="form-select">
                    <option value="">All Websites</option>
                    @foreach($websites as $website)
                        <option value="{{ $website }}" {{ request('website') == $website ? 'selected' : '' }}>
                            {{ $website }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-2"></i>Search</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Website</th>
                        <th>Deleted At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($enquiries as $enquiry)
                        <tr>
                            <td>{{ $enquiry->id }}</td>
                            <td>{{ $enquiry->name }}</td>
                            <td>{{ $enquiry->email }}</td>
                            <td>{{ $enquiry->phone }}</td>
                            <td><span class="badge bg-info">{{ parse_url($enquiry->website_url, PHP_URL_HOST) }}</span></td>
                            <td>{{ $enquiry->deleted_at->format('M d, Y H:i') }}</td>
                            <td>
                                <form action="{{ route('admin.enquiries.restore', $enquiry->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success" title="Restore">
                                        <i class="bi bi-arrow-counterclockwise"></i> Restore
                                    </button>
                                </form>
                                <form action="{{ route('admin.enquiries.forceDelete', $enquiry->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Permanently delete this enquiry? This cannot be undone!')" 
                                            title="Delete Permanently">
                                        <i class="bi bi-trash-fill"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-trash" style="font-size: 3rem;"></i>
                                <p class="mt-2">Trash is empty</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $enquiries->links() }}
        </div>
    </div>
</div>
@endsection
