<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\ContactMessage;

class PageController extends Controller
{
    public function home()
    {
        $projects = Project::latest()->take(3)->get();
        return view('home', compact('projects'));
    }

    public function contact(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email',
            'message' => 'required|string|max:2000',
        ]);

        // Kirim email (atau simpan ke database)
        ContactMessage::create($data['message'], function ($m) use ($data) {
            $m->to('emailkamu@example.com')
              ->replyTo($data['email'], $data['name'])
              ->subject('Pesan dari portfolio: ' . $data['name']);
        });

        return back()->with('success', 'Pesan terkirim, terima kasih!');
    }
}