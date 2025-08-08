<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WhatsappController extends Controller
{
    public function sendMessage(Request $request)
    {
        $request->validate([
            'phones' => 'required',
            'message' => 'required'
        ]);

        try {
            // Envia para a API Node
            $response = Http::post('http://localhost:3000/send', [
                'phones' => $request->phones,
                'message' => $request->message
            ]);

            return response()->json([
                'status' => 'success',
                'data' => $response->json()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
