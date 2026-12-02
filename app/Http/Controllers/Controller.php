<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Автоматизована бібліотечна система',
    description: 'REST API. Лабораторна робота №8. Варіант 13.'
)]
#[OA\Server(
    url: '/api/v1',
    description: 'Сервер розробки'
)]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer'
)]
abstract class Controller
{
    use AuthorizesRequests;
}
