<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cookie;

class MessageController extends Controller
{
    // show message list
    public function index()
    {
        $allMessages = Message::latest()->get();
        return view('portfolio.message_list_display', compact('allMessages'));
    }

    // show user-input form
    public function create()
    {
        return view('portfolio.userinput');
    }

    // store user-input data (including image) submitted via POST request
    public function store(Request $request)
    {
        // validating incoming requested data
        $requestedData = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:messages,email',
            'phone'   => 'required|string|max:11|unique:messages,phone',
            'message' => 'required|string',
            'image'   => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // handle image upload. image uploaded to storage>app>public>uploaded directory
        if ($request->hasFile('image')) {
            $originalName = $request->file('image')->getClientOriginalName();
            $extension = $request->file('image')->getClientOriginalExtension();
            $newName = time() . '_' . uniqid() . '.' . $extension;
            $path = $request->file('image')->storeAs('public/uploaded', $newName);
            $requestedData['image_path'] = 'storage/uploaded/' . $newName;
        }

        // save requested data to DB
        $savedMessage = Message::create($requestedData);

        // log user input in the Laravel log file
        Log::info('New message submitted', $requestedData);

        // set success flash message and redirect to a confirmation page ()
        $response = redirect()->route('messages.show', $savedMessage->id)->with('success', 'Message submitted successfully!');

        // set cookie in the response header
        return $response->cookie('file_uploaded', 'true', 60);
    }

    // show a single message
    public function show($id)
    {
        $savedMessage = Message::findOrFail($id);
        return view('portfolio.message_display', compact('savedMessage'));
    }
}
