<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reclamation extends Model
{
    // أضف هذا الجزء للسماح بحفظ البيانات المرسلة من React
    protected $fillable = [
        'firstname',
        'lastname',
        'email',
        'contact',
        'adresse',
        'categorie',
        'problem_desc', // تأكد من مطابقة الاسم مع الـ Migration والـ Controller
        'image_path',
        'status'
    ];
}