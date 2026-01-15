@extends('layouts.app')

@section('title', 'View Enquiry')
@section('page-title', 'Enquiry Details')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.enquiries.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back to List
    </a>
    <a href="{{ route('admin.enquiries.edit', $enquiry) }}" class="btn btn-primary">
        <i class="bi bi-pencil me-2"></i>Edit
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Enquiry Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">ID:</th>
                        <td>{{ $enquiry->id }}</td>
                    </tr>
                    <tr>
                        <th>Name:</th>
                        <td>{{ $enquiry->name }}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td><a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a></td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td><a href="tel:{{ $enquiry->phone }}">{{ $enquiry->phone }}</a></td>
                    </tr>
                    <tr>
                        <th>Website URL:</th>
                        <td><a href="{{ $enquiry->website_url }}" target="_blank">{{ $enquiry->website_url }}</a></td>
                    </tr>
                    <tr>
                        <th>Page:</th>
                        <td>{{ $enquiry->page ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>IP Address:</th>
                        <td>{{ $enquiry->ip_address ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Submitted:</th>
                        <td>{{ $enquiry->created_at->format('F d, Y \a\t H:i') }}</td>
                    </tr>
                </table>

                @if($enquiry->additional_fields && is_array($enquiry->additional_fields) && count($enquiry->additional_fields) > 0)
                    <hr>
                    <h6 class="text-muted mb-3">Additional Fields</h6>
                    <table class="table table-borderless">
                        @foreach($enquiry->additional_fields as $key => $value)
                            <tr>
                                <th width="200">{{ ucfirst(str_replace('_', ' ', $key)) }}:</th>
                                <td>{{ $value }}</td>
                            </tr>
                        @endforeach
                    </table>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"><i class="bi bi-chat-left-text me-2"></i>Comments</h5>
            </div>
            <div class="card-body">
                @forelse($enquiry->comments as $comment)
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <strong>{{ $comment->user->name }}</strong>
                            <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                        </div>
                        <p class="mb-0">{{ $comment->comment }}</p>
                    </div>
                @empty
                    <p class="text-muted text-center">No comments yet</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
