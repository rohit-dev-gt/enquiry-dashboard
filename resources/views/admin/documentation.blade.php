@extends('layouts.app')

@section('title', 'API Documentation')
@section('page-title', 'API Documentation')

@section('content')
<div class="card">
    <div class="card-body">
        <h4 class="mb-4"><i class="bi bi-code-square me-2"></i>Enquiry Submission API</h4>
        
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Important:</strong> Before using the API, make sure to add your domain to the "Allowed Domains" list. 
            Only requests from whitelisted domains will be accepted.
        </div>

        <hr class="my-4">

        <h5 class="mb-3">API Endpoint</h5>
        <div class="bg-dark text-white p-3 rounded mb-4">
            <code>POST {{ url('/api/enquiry') }}</code>
        </div>

        <h5 class="mb-3">Required Fields</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Field</th>
                    <th>Type</th>
                    <th>Required</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>name</code></td>
                    <td>string</td>
                    <td><span class="badge bg-danger">Yes</span></td>
                    <td>Customer's full name</td>
                </tr>
                <tr>
                    <td><code>email</code></td>
                    <td>email</td>
                    <td><span class="badge bg-danger">Yes</span></td>
                    <td>Customer's email address</td>
                </tr>
                <tr>
                    <td><code>phone</code></td>
                    <td>string</td>
                    <td><span class="badge bg-danger">Yes</span></td>
                    <td>Customer's phone number</td>
                </tr>
                <tr>
                    <td><code>website_url</code></td>
                    <td>url</td>
                    <td><span class="badge bg-danger">Yes</span></td>
                    <td>Your website URL (must be in allowed domains)</td>
                </tr>
                <tr>
                    <td><code>page</code></td>
                    <td>url</td>
                    <td><span class="badge bg-secondary">No</span></td>
                    <td>Page URL where form was submitted</td>
                </tr>
                <tr>
                    <td colspan="4" class="bg-light">
                        <strong>Additional Fields:</strong> You can send any additional custom fields (like service, center, message, etc.) 
                        and they will be stored in the <code>additional_fields</code> column.
                    </td>
                </tr>
            </tbody>
        </table>

        <hr class="my-4">

        <h5 class="mb-3">Success Response</h5>
        <pre class="bg-dark text-white p-3 rounded"><code>{
    "success": true,
    "message": "Enquiry submitted successfully!",
    "data": {
        "id": 123,
        "created_at": "2026-01-15T14:30:00.000000Z"
    }
}</code></pre>

        <h5 class="mb-3">Error Responses</h5>
        <pre class="bg-dark text-white p-3 rounded"><code>// Validation Error (422)
{
    "success": false,
    "message": "Validation failed",
    "errors": {
        "email": ["The email field is required."]
    }
}

// Domain Not Allowed (403)
{
    "success": false,
    "message": "Domain not authorized to use this API"
}

// Server Error (500)
{
    "success": false,
    "message": "An error occurred while processing your request"
}</code></pre>

        <hr class="my-4">

        <h5 class="mb-3">Implementation Examples</h5>

        <ul class="nav nav-tabs mb-3" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#html-js">HTML + JavaScript</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#jquery">jQuery</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#php">PHP cURL</a>
            </li>
        </ul>

        <div class="tab-content">
            <div id="html-js" class="tab-pane fade show active">
                <pre class="bg-dark text-white p-3 rounded"><code>&lt;form id="enquiryForm"&gt;
    &lt;input type="text" name="name" placeholder="Name" required&gt;
    &lt;input type="email" name="email" placeholder="Email" required&gt;
    &lt;input type="tel" name="phone" placeholder="Phone" required&gt;
    &lt;input type="text" name="service" placeholder="Service (optional)"&gt;
    &lt;textarea name="message" placeholder="Message (optional)"&gt;&lt;/textarea&gt;
    &lt;button type="submit"&gt;Submit&lt;/button&gt;
&lt;/form&gt;

&lt;script&gt;
document.getElementById('enquiryForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    formData.append('website_url', window.location.origin);
    formData.append('page', window.location.href);
    
    try {
        const response = await fetch('{{ url('/api/enquiry') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(Object.fromEntries(formData))
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert('Thank you! Your enquiry has been submitted.');
            this.reset();
        } else {
            alert('Error: ' + data.message);
        }
    } catch (error) {
        alert('An error occurred. Please try again.');
    }
});
&lt;/script&gt;</code></pre>
            </div>

            <div id="jquery" class="tab-pane fade">
                <pre class="bg-dark text-white p-3 rounded"><code>$('#enquiryForm').on('submit', function(e) {
    e.preventDefault();
    
    var formData = $(this).serializeArray();
    var data = {};
    
    $.each(formData, function(i, field) {
        data[field.name] = field.value;
    });
    
    data.website_url = window.location.origin;
    data.page = window.location.href;
    
    $.ajax({
        url: '{{ url('/api/enquiry') }}',
        type: 'POST',
        contentType: 'application/json',
        data: JSON.stringify(data),
        success: function(response) {
            if (response.success) {
                alert('Thank you! Your enquiry has been submitted.');
                $('#enquiryForm')[0].reset();
            }
        },
        error: function(xhr) {
            var response = xhr.responseJSON;
            alert('Error: ' + response.message);
        }
    });
});</code></pre>
            </div>

            <div id="php" class="tab-pane fade">
                <pre class="bg-dark text-white p-3 rounded"><code>&lt;?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => $_POST['name'],
        'email' => $_POST['email'],
        'phone' => $_POST['phone'],
        'website_url' => 'https://yourwebsite.com',
        'page' => 'https://yourwebsite.com/contact',
        'service' => $_POST['service'] ?? null,
        'message' => $_POST['message'] ?? null
    ];
    
    $ch = curl_init('{{ url('/api/enquiry') }}');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json'
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    $result = json_decode($response, true);
    
    if ($httpCode === 201 && $result['success']) {
        echo "Enquiry submitted successfully!";
    } else {
        echo "Error: " . $result['message'];
    }
}
?&gt;</code></pre>
            </div>
        </div>

        <hr class="my-4">

        <div class="alert alert-warning">
            <h5><i class="bi bi-shield-check me-2"></i>Security Notes</h5>
            <ul class="mb-0">
                <li>The API validates the request origin against the allowed domains list</li>
                <li>IP address is automatically captured for security purposes</li>
                <li>All requests must include proper headers (Content-Type and Accept)</li>
                <li>Rate limiting is applied to prevent abuse</li>
            </ul>
        </div>

        <div class="alert alert-success">
            <h5><i class="bi bi-lightbulb me-2"></i>Quick Setup Guide</h5>
            <ol class="mb-0">
                <li>Add your domain to the "Allowed Domains" section</li>
                <li>Copy one of the implementation examples above</li>
                <li>Replace the form fields with your own</li>
                <li>Update the website_url to match your domain</li>
                <li>Test the integration and check this dashboard for new enquiries</li>
            </ol>
        </div>
    </div>
</div>
@endsection
