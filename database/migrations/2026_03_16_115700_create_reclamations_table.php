<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * هنا نقوم بإنشاء الجدول وتحديد الأعمدة
     */
    public function up(): void
    {
        Schema::create('reclamations', function (Blueprint $table) {
            $table->id();
            // الحقول المطلوبة بناءً على الـ JSX الخاص بك
            $table->string('firstname');
            $table->string('lastname');
            $table->string('email');
            $table->string('contact')->nullable();
            $table->string('adresse')->nullable();
            $table->string('categorie');
            $table->text('problem_desc'); // وصف المشكلة
            $table->string('image_path')->nullable(); // لحفظ مسار الصورة المرفوعة
            
            // حالة الشكوى (إضافة ذكية منك)
            $table->string('status')->default('pending'); 
            
            $table->timestamps(); // ينشئ created_at و updated_at
        });
    }

    /**
     * Reverse the migrations.
     * هنا نقوم بحذف الجدول في حال أردنا التراجع
     */
    public function down(): void
    {
        Schema::dropIfExists('reclamations');
    }
};