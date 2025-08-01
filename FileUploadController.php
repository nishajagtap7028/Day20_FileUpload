<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileUploadController extends Controller
{
    public function showForm()
    {
        $files = collect(Storage::files('public'))->map(function ($file) {
            return str_replace('public/', '', $file);
        });

        return view('upload', ['files' => $files]);
    }

    public function uploadFile(Request $request)
    {
        $request->validate([
            'myfile' => 'required|file|mimes:jpg,jpeg,png,pdf,docx|max:2048'
        ]);

        $path = $request->file('myfile')->store('public');

        return redirect()->route('file.form')->with('success', 'File uploaded successfully!');
    }
}
