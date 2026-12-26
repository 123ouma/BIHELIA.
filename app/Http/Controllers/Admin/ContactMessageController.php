<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function index(Request $request)
    {
        $q = ContactMessage::query()->latest();

        if ($search = trim((string)$request->q)) {
            $q->where(function($qq) use ($search) {
                $qq->where('name','like',"%{$search}%")
                   ->orWhere('email','like',"%{$search}%")
                   ->orWhere('subject','like',"%{$search}%")
                   ->orWhere('message','like',"%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $q->where('status', $request->status);
        }

        $messages = $q->paginate(20)->appends($request->query());

        return view('admin.messages.index', compact('messages'));
    }

    public function show(ContactMessage $message)
    {
        $message->markAsRead();
        return view('admin.messages.show', compact('message'));
    }

    public function update(Request $request, ContactMessage $message)
    {
        $data = $request->validate([
            'status' => 'required|in:new,read,in_progress,closed',
        ]);

        $message->update($data);
        return back()->with('success', 'Message mis à jour.');
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();
        return redirect()->route('admin.messages.index')
            ->with('success', 'Message supprimé.');
    }
}
