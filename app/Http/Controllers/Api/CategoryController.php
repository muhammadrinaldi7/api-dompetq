<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        // Ambil kategori milik user tersebut. 
        // (Pastikan nanti Anda membuat Seeder untuk mengisi data kategori default saat user register)
        $categories = Category::where('user_id', $request->user()->id)->get();

        return $this->successResponse($categories, 'Data kategori berhasil diambil');
    }
}
