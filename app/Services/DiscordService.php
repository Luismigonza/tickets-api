<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DiscordService
{
    private string $webhookUrl;

    public function __construct()
    {
        $this->webhookUrl = config('services.discord.webhook_url');
    }

    public function sendErrorAlert(
        string $endpoint,
        string $method,
        string $errorMessage,
        string $ip
    ): void {
        $message = [
            'embeds' => [
                [
                    'title'       => '🚨 Error 500 detectado',
                    'color'       => 15158332, // Rojo
                    'fields'      => [
                        [
                            'name'   => 'Endpoint',
                            'value'  => $endpoint,
                            'inline' => true
                        ],
                        [
                            'name'   => 'Método',
                            'value'  => $method,
                            'inline' => true
                        ],
                        [
                            'name'   => 'Error',
                            'value'  => substr($errorMessage, 0, 1000),
                            'inline' => false
                        ],
                        [
                            'name'   => 'IP',
                            'value'  => $ip,
                            'inline' => true
                        ],
                        [
                            'name'   => 'Fecha',
                            'value'  => now()->format('Y-m-d H:i:s'),
                            'inline' => true
                        ],
                    ],
                    'footer' => [
                        'text' => 'Tickets API — Monitor de errores'
                    ]
                ]
            ]
        ];

        $this->send($message);
    }

    public function sendRateLimitAlert(
        string $endpoint,
        string $ip,
        string $timestamp
    ): void {
        $message = [
            'embeds' => [
                [
                    'title'  => '⚠️ Rate Limit excedido',
                    'color'  => 16776960, // Amarillo
                    'fields' => [
                        [
                            'name'   => 'Endpoint',
                            'value'  => $endpoint,
                            'inline' => true
                        ],
                        [
                            'name'   => 'IP',
                            'value'  => $ip,
                            'inline' => true
                        ],
                        [
                            'name'   => 'Timestamp',
                            'value'  => $timestamp,
                            'inline' => false
                        ],
                    ],
                    'footer' => [
                        'text' => 'Tickets API — Monitor de Rate Limit'
                    ]
                ]
            ]
        ];

        $this->send($message);
    }

    private function send(array $message): void
    {
        try {
            Http::post($this->webhookUrl, $message);
        } catch (\Exception $e) {
            // Si Discord falla, solo lo logueamos localmente
            // No queremos que un fallo de Discord rompa la API
            Log::error('Discord webhook failed: ' . $e->getMessage());
        }
    }
}
