<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ]);

        $file = storage_path('app/messages.csv');

        $data = [
            $request->input('name'),
            $request->input('email'),
            $request->input('message'),
            now()->toDateTimeString(),
        ];

        if (!file_exists($file)) {
            $header = ['Name', 'Email', 'Message', 'Created At'];
            $fp = fopen($file, 'w');
            fputcsv($fp, $header);
            fclose($fp);
        }

        $fp = fopen($file, 'a');
        fputcsv($fp, $data);
        fclose($fp);

        return back()->with('success', 'Your message has been saved!');
    }
}
