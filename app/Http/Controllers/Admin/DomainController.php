<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AllowedDomain;
use Illuminate\Http\Request;

class DomainController extends Controller
{
    public function index()
    {
        $domains = AllowedDomain::orderBy('created_at', 'desc')->get();
        return view('admin.domains.index', compact('domains'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'domain' => 'required|string|unique:allowed_domains,domain',
            'description' => 'nullable|string',
        ]);

        AllowedDomain::create([
            'domain' => $request->domain,
            'description' => $request->description,
            'is_active' => true,
        ]);

        return redirect()->route('admin.domains.index')->with('success', 'Domain added successfully!');
    }

    public function update(Request $request, AllowedDomain $domain)
    {
        $request->validate([
            'domain' => 'required|string|unique:allowed_domains,domain,' . $domain->id,
            'description' => 'nullable|string',
        ]);

        $domain->update($request->only(['domain', 'description']));

        return redirect()->route('admin.domains.index')->with('success', 'Domain updated successfully!');
    }

    public function toggleStatus(AllowedDomain $domain)
    {
        $domain->update(['is_active' => !$domain->is_active]);
        return redirect()->route('admin.domains.index')->with('success', 'Domain status updated!');
    }

    public function destroy(AllowedDomain $domain)
    {
        $domain->delete();
        return redirect()->route('admin.domains.index')->with('success', 'Domain deleted successfully!');
    }
}
