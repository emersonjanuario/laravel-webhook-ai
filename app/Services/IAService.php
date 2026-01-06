<?php

namespace App\Services;

class IAService
{
    public function analyzeLead(string $message): array
    {
        $messageLower = strtolower($message);

        // Classificação simples (mock)
        if (
            str_contains($messageLower, 'orçamento') ||
            str_contains($messageLower, 'contrato') ||
            str_contains($messageLower, 'sistema')
        ) {
            $classification = 'Lead Quente';
        } elseif (
            str_contains($messageLower, 'informação') ||
            str_contains($messageLower, 'dúvida')
        ) {
            $classification = 'Lead Morno';
        } else {
            $classification = 'Lead Frio';
        }

        return [
            'classification' => $classification,
            'summary' => 'Lead interessado em serviços da empresa.',
            'suggested_response' => 'Olá! Recebemos sua mensagem e em breve entraremos em contato.'
        ];
    }
}
