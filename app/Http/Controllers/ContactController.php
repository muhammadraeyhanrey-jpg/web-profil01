<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $text = urlencode(
            "Halo, saya mengirim pesan dari website:\n\n" .
            "Nama: {$request->name}\n" .
            "Email: {$request->email}\n" .
            "No HP: {$request->phone}\n\n" .
            "Pesan:\n{$request->message}"
        );

        return redirect("https://wa.me/6289652529063?text=$text");
    }
}
