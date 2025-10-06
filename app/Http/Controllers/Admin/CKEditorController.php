<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CKEditorController extends Controller
{
    public function upload(Request $request)
    {
        // تحقق من وجود ملف
        if ($request->hasFile('upload')) {
            $file = $request->file('upload');
            
            // اسم الملف عشوائي
            $filename = time().'_'.$file->getClientOriginalName();
            
            // حفظ الملف في storage/app/public/ckeditor
            $path = $file->storeAs('public/ckeditor', $filename);
            
            $url = Storage::url($path);

            // CKEditor يحتاج response بصيغة محددة
            return response()->json([
                'uploaded' => 1,
                'fileName' => $filename,
                'url' => $url
            ]);
        }

        return response()->json([
            'uploaded' => 0,
            'error' => ['message' => 'لم يتم رفع الصورة']
        ]);
    }
}
