<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class PageController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function dashboard()
    {
        return view('dashboard.index');
    }

    public function archives()
    {
        return view('archives.index');
    }

    public function archiveCreate()
    {
        return view('archives.create');
    }

    public function categories()
    {
        return view('categories.index');
    }

    public function users()
    {
        return view('users.index');
    }

    public function dispositions()
    {
        return view('dispositions.index');
    }

    public function letters()
    {
        return view('letters.index');
    }

    public function letterCreate()
    {
        return view('letters.create');
    }

    public function letterShow($id)
    {
        return view('letters.show', ['id' => $id]);
    }

    public function letterPrint($id)
    {
        $letter = \App\Models\Letter::with(['approvals', 'user'])->findOrFail($id);
        return view('letters.print', ['letter' => $letter]);
    }
}