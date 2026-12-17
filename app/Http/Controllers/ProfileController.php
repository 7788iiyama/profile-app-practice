<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index() {
        $data = [
            'name' => '山田太郎',
            'age' => 32,
            'hobbies' => ['音楽鑑賞', 'ドライブ', '読書'],
        ];
        return view('profile', $data);
    }
}
