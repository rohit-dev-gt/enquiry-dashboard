@extends('layouts.app')

@section('title', 'Edit Enquiry')
@section('page-title', 'Edit Enquiry')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.enquiries.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back to List
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pencil me-2"></i>Edit Enquiry Information</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.enquiries.update', $enquiry) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $enquiry->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email', $enquiry->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                               id="phone" name="phone" value="{{ old('phone', $enquiry->phone) }}" required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Save Changes
                        </button>
                        <form action="{{ route('admin.enquiries.destroy', $enquiry) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Move to trash?')">
                                <i class="bi bi-trash me-2"></i>Move to Trash
                            </button>
                        </form>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-chat-left-text me-2"></i>Add Comment</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.enquiries.comment', $enquiry) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <textarea name="comment" class="form-control @error('comment') is-invalid @enderror" 
                                  rows="4" placeholder="Write a comment..." required>{{ old('comment') }}</textarea>
                        @error('comment')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-plus-circle me-2"></i>Add Comment
                    </button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Comments History</h5>
            </div>
            <div class="card-body">
                @forelse($enquiry->comments as $comment)
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <strong class="text-primary">{{ $comment->user->name }}</strong>
                            <small class="text-muted">{{ $comment->created_at->format('M d, H:i') }}</small>
                        </div>
                        <p class="mb-0">{{ $comment->comment }}</p>
                    </div>
                @empty
                    <p class="text-muted text-center mb-0">No comments yet</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
