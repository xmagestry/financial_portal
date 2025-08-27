<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AttachmentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(['file' => 'required|file']);
        $path = $request->file('file')->store('attachments', 'public');
        return response()->json(['file_url' => '/storage/'.$path]);
    }
}
