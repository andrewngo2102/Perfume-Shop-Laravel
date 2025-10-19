<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Trang liên hệ: hiển thị form liên hệ
     */
    public function index()
    {
        return view('frontend.contact.index', [
            'title' => 'Liên hệ'
        ]);
    }

    /**
     * Xử lý gửi form liên hệ
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ho_ten'       => 'required|string|max:255',
            'email'        => 'required|email|max:255',
            'so_dien_thoai'=> 'nullable|string|max:20',
            'noi_dung'     => 'required|string|max:2000',
        ], [
            'ho_ten.required'   => 'Vui lòng nhập họ tên.',
            'email.required'    => 'Vui lòng nhập email.',
            'email.email'       => 'Địa chỉ email không hợp lệ.',
            'noi_dung.required' => 'Vui lòng nhập nội dung.',
        ]);

        // Lưu DB
        $contact = Contact::create([
            'ho_ten'       => $validated['ho_ten'],
            'email'        => $validated['email'],
            'so_dien_thoai'=> $validated['so_dien_thoai'] ?? null,
            'noi_dung'     => $validated['noi_dung'],
            'ngay_gui'     => now(),
            'trang_thai'   => 'Chưa xử lý',
        ]);

        // Gửi mail cho admin (có thể config trong .env)
        try {
            Mail::raw("Bạn có một liên hệ mới:\n\n"
                . "Họ tên: {$contact->ho_ten}\n"
                . "Email: {$contact->email}\n"
                . "Số điện thoại: {$contact->so_dien_thoai}\n"
                . "Nội dung:\n{$contact->noi_dung}\n", function ($message) use ($contact) {
                $message->to('admin@example.com')
                        ->subject('Liên hệ mới từ ' . $contact->ho_ten);
            });
        } catch (\Exception $e) {
            // Nếu gửi mail lỗi thì vẫn không ảnh hưởng tới việc lưu DB
        }

        return redirect('/contact')->with('success', 'Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi sớm.');
    }
}
