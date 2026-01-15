<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\EnquiryComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnquiryController extends Controller
{
    public function index(Request $request)
    {
        $query = Enquiry::query();

        // Search functionality
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by website
        if ($request->filled('website')) {
            $query->filterByWebsite($request->website);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $enquiries = $query->paginate(20);
        $websites = Enquiry::select('website_url')->distinct()->pluck('website_url');

        return view('admin.enquiries.index', compact('enquiries', 'websites'));
    }

    public function show(Enquiry $enquiry)
    {
        $enquiry->load('comments.user');
        return view('admin.enquiries.show', compact('enquiry'));
    }

    public function edit(Enquiry $enquiry)
    {
        $enquiry->load('comments.user');
        return view('admin.enquiries.edit', compact('enquiry'));
    }

    public function update(Request $request, Enquiry $enquiry)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:255',
        ]);

        $enquiry->update($request->only(['name', 'email', 'phone']));

        return redirect()->route('admin.enquiries.edit', $enquiry)->with('success', 'Enquiry updated successfully!');
    }

    public function addComment(Request $request, Enquiry $enquiry)
    {
        $request->validate([
            'comment' => 'required|string',
        ]);

        EnquiryComment::create([
            'enquiry_id' => $enquiry->id,
            'user_id' => Auth::id(),
            'comment' => $request->comment,
        ]);

        return redirect()->route('admin.enquiries.edit', $enquiry)->with('success', 'Comment added successfully!');
    }

    public function destroy(Enquiry $enquiry)
    {
        $enquiry->delete();
        return redirect()->route('admin.enquiries.index')->with('success', 'Enquiry moved to trash!');
    }

    public function trash(Request $request)
    {
        $query = Enquiry::onlyTrashed();

        // Search functionality
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by website
        if ($request->filled('website')) {
            $query->filterByWebsite($request->website);
        }

        $enquiries = $query->orderBy('deleted_at', 'desc')->paginate(20);
        $websites = Enquiry::onlyTrashed()->select('website_url')->distinct()->pluck('website_url');

        return view('admin.enquiries.trash', compact('enquiries', 'websites'));
    }

    public function restore($id)
    {
        $enquiry = Enquiry::onlyTrashed()->findOrFail($id);
        $enquiry->restore();
        return redirect()->route('admin.enquiries.trash')->with('success', 'Enquiry restored successfully!');
    }

    public function forceDelete($id)
    {
        $enquiry = Enquiry::onlyTrashed()->findOrFail($id);
        $enquiry->forceDelete();
        return redirect()->route('admin.enquiries.trash')->with('success', 'Enquiry permanently deleted!');
    }
}
