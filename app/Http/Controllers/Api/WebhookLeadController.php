<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;

class WebhookLeadController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'event'   => 'nullable|string',
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'message' => 'required|string',
        ]);

        $lead = Lead::create([
            'event'   => $data['event'] ?? 'lead.created',
            'name'    => $data['name'],
            'email'   => $data['email'],
            'message' => $data['message'],
            'status'  => 'pending',
        ]);

        // Dispara o Job (processamento assíncrono)
        \App\Jobs\ProcessLeadWithIA::dispatch($lead);

        return response()->json([
            'message' => 'Lead recebido e enviado para processamento',
            'lead_id' => $lead->id
        ], 201);
    }


}
