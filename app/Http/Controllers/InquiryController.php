<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'cv' => 'required|file|mimes:pdf,docx|max:5120', // 5MB max
            'message' => 'nullable|string',
        ], [
            'name.required' => 'من فضلك أدخل اسمك بريدياً.',
            'email.required' => 'من فضلك أدخل بريدك الإلكتروني.',
            'email.email' => 'البريد الإلكتروني غير صحيح.',
            'cv.required' => 'من فضلك قم برفع سيرتك الذاتية.',
            'cv.mimes' => 'يجب أن يكون الملف بصيغة PDF أو DOCX.',
            'cv.max' => 'حجم الملف لا يجب أن يتجاوز 5 ميجابايت.',
        ]);

        $cvPath = null;
        if ($request->hasFile('cv')) {
            $cvPath = $request->file('cv')->store('cvs', 'public');
        }

        Inquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'cv_path' => $cvPath,
            'message' => $validated['message'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('success', 'تم إرسال طلبك بنجاح! سنقوم بمراجعة سيرتك الذاتية والتواصل معك قريباً.');
    }
}
