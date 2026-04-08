<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
 public function read($id)
{
    $notification = Auth::user()
        ->notifications()
        ->findOrFail($id);

    $notification->markAsRead();

    // 👇 redirect to applications page
    return redirect()->route('applications.index');
}
}
