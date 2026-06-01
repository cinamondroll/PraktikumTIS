<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    title: "Student API Documentation",
    version: "1.0.0",
    description: "Dokumentasi REST API untuk studi kasus Student API berbasis database, JWT Authentication, RBAC, API Gateway, dan API Versioning."
)]
#[OA\Server(
    url: "http://127.0.0.1:8000/api",
    description: "Local API Server"
)]
#[OA\SecurityScheme(
    securityScheme: "bearerAuth",
    type: "http",
    scheme: "bearer",
    bearerFormat: "JWT"
)]
#[OA\Get(
    path: "/v1/ping",
    summary: "Endpoint Ping-Pong Versi 1",
    description: "Digunakan untuk mengecek apakah server aktif dan memastikan prefix routing v1 berjalan dengan baik.",
    tags: ["Utility V1"]
)]
#[OA\Response(
    response: 200,
    description: "Server aktif dan merespons",
    content: new OA\JsonContent(
        properties: [
            new OA\Property(property: "version", type: "string", example: "v1"),
            new OA\Property(property: "message", type: "string", example: "pong")
        ]
    )
)]
abstract class Controller
{
    //
}
