<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    // Lấy danh sách liên hệ
    public function index()
    {
        return response()->json(Contact::all());
    }

    // Lưu liên hệ mới và gửi mail
    public function store(Request $request)
    {
        // Validate dữ liệu trước khi lưu
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'message' => 'required|string',
        ]);

        // Lưu vào DB
        $contact = Contact::create($validated);

        // Gửi mail thông báo
        Mail::raw(
            "Liên hệ từ {$validated['name']} ({$validated['email']}):\n\n{$validated['message']}",
            function ($m) {
                $m->to(env('MAIL_TO_ADDRESS', 'you@example.com'))
                  ->subject('New contact submission');
            }
        );

        // Trả về JSON response
        return response()->json([
            'success' => true,
            'data'    => $contact
        ]);
    }
}
