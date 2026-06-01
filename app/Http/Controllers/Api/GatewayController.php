<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Log;
use OpenApi\Attributes as OA;

class GatewayController extends Controller
{
    public function profile(Request $request)
    {
        $authController = new AuthController();

        return $authController->profile($request);
    }

    #[OA\Get(
        path: "/api/v1/gateway/students",
        summary: "Menampilkan data student melalui API Gateway",
        tags: ["API Gateway"],
        security: [["bearerAuth" => []]]
    )]
    #[OA\Response(
        response: 200,
        description: "Data student berhasil ditampilkan melalui gateway",
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: "gateway", type: "string", example: "API Gateway"),
                new OA\Property(property: "message", type: "string", example: "Request forwarded to Student Service"),
                new OA\Property(property: "result", type: "object")
            ]
        )
    )]
    #[OA\Response(response: 401, description: "Token tidak valid atau tidak dikirim")]
    #[OA\Response(response: 403, description: "Role tidak memiliki akses")]
    public function getStudents()
    {
        Log::info('GET /api/gateway/students diakses');

        $studentController = new StudentController();

        return response()->json([
            'gateway' => 'API Gateway',
            'message' => 'Request forwarded to Student Service',
            'result' => $studentController->index()->getData()
        ]);
    }


    public function storeStudent(Request $request)
    {
        $studentController = new StudentController();

        return $studentController->store($request);
    }

    public function adminDashboard()
    {
        return response()->json([
            'message' => 'Welcome to Admin Dashboard via Gateway'
        ]);
    }

    public function userDashboard()
    {
        return response()->json([
            'message' => 'Welcome to User Dashboard via Gateway'
        ]);
    }

    public function getStudentByNim($nim)
    {
        Log::info("GET /api/gateway/students/{$nim} diakses");

        $studentController = new StudentController();

        return response()->json([
            'gateway' => 'API Gateway',
            'message' => 'Request forwarded to Student Service',
            'result' => $studentController->show($nim)->getData()
        ]);
    }

    public function updateStudent(Request $request, $nim)
    {
        Log::info("PUT /api/gateway/students/{$nim} diakses");

        $studentController = new StudentController();

        return response()->json([
            'gateway' => 'API Gateway',
            'message' => 'Request forwarded to Student Service',
            'result' => $studentController->update($request, $nim)->getData()
        ]);
    }

    public function deleteStudent($nim)
    {
        Log::info("DELETE /api/gateway/students/{$nim} diakses");

        $studentController = new StudentController();

        return response()->json([
            'gateway' => 'API Gateway',
            'message' => 'Request forwarded to Student Service',
            'result' => $studentController->destroy($nim)->getData()
        ]);
    }
}
