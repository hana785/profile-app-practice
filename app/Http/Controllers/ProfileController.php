<?php

namespace App\Http\Controllers;

//プロフィールデータを固定値として登録、viewに渡す
class ProfileController extends Controller
{
    public function showForm()
    {
        $name = "山田太郎";
        $age = 25;
        $hobbies = ["プログラミング", "読書", "旅行"];
        return view('show.form', compact('name', 'age', 'hobbies'));
    }
}
