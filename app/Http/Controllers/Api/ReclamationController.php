<?php

namespace App\Http\Controllers\Api; // تأكد من وجوده داخل مجلد Api إذا كان المسار كذلك

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reclamation;
use Illuminate\Support\Facades\Storage;

class ReclamationController extends Controller
{
    public function store(Request $request) 
    {
        // 1. التحقق من البيانات (بناءً على أسماء الحقول في الـ JSX)
        $validated = $request->validate([
            'firstname'    => 'required|string|max:255',
            'lastname'     => 'required|string|max:255',
            'email'        => 'required|email',
            'contact'      => 'nullable|string',
            'adresse'      => 'nullable|string',
            'categorie'    => 'required|string',
            'problem_desc' => 'required|string', // تأكد من الاسم المرسل من React
            'image'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048' 
        ]);

        // 2. التعامل مع الصورة
        $imagePath = null;
        if ($request->hasFile('image')) {
            // تخزين في storage/app/public/reclamations
            $imagePath = $request->file('image')->store('reclamations', 'public');
        }

        // 3. تخزين البيانات
        $reclamation = Reclamation::create([
            'firstname'    => $validated['firstname'],
            'lastname'     => $validated['lastname'],
            'email'        => $validated['email'],
            'contact'      => $validated['contact'],
            'adresse'      => $validated['adresse'],
            'categorie'    => $validated['categorie'],
            'problem_desc' => $validated['problem_desc'],
            'image_path'   => $imagePath,
            'status'       => 'pending' 
        ]);

        // 4. رد JSON لـ React
        return response()->json([
            'status'  => 'success',
            'message' => 'تم إرسال الشكوى بنجاح!',
            'data'    => $reclamation
        ], 201);
    }
}