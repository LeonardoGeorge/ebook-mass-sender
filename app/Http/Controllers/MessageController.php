<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Message;

class MessageController extends Controller
{
    private $whatsappServerUrl;

    public function __construct()
    {
        $this->whatsappServerUrl = 'http://localhost:3000/send';
    }

    // Método index adicionado
    public function index()
    {
        $messages = Message::latest()->take(10)->get(); // Últimas 10 mensagens
        return view('index', compact('messages'));
    }

    public function send(Request $request)
    {
        $request->validate([
            'phones' => 'required|string',
            'message' => 'required|string|max:1000'
        ]);

        $response = Http::post($this->whatsappServerUrl, [
            'phones' => $request->phones,
            'message' => $request->message
        ]);

        $results = $response->json()['results'] ?? [];

        foreach ($results as $result) {
            Message::create([
                'phone' => $result['number'],
                'message' => $request->message,
                'success' => $result['status'] === 'success',
                'response' => json_encode($result)
            ]);
        }

        return back()->with('status', 'Mensagens processadas!');
    }
}
