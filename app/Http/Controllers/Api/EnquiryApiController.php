<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;

class EnquiryApiController extends Controller
{
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:255',
                'website_url' => 'required|url',
                'page' => 'nullable|url',
            ]);

            // Get IP address
            $ipAddress = $request->ip();

            // Prepare additional fields (any extra fields sent)
            $additionalFields = $request->except([
                'name', 'email', 'phone', 'website_url', 'page', 'ip_address'
            ]);

            $enquiry = Enquiry::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'website_url' => $validated['website_url'],
                'page' => $validated['page'] ?? $request->header('Referer'),
                'ip_address' => $ipAddress,
                'additional_fields' => !empty($additionalFields) ? $additionalFields : null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Enquiry submitted successfully!',
                'data' => [
                    'id' => $enquiry->id,
                    'created_at' => $enquiry->created_at,
                ]
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your request',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
