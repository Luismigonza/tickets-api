<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDeviceRequest;
use App\Services\DeviceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function __construct(protected DeviceService $deviceService)
    {
    }

    public function index(): JsonResponse
    {
        try {
            $devices = $this->deviceService->getAll();

            return response()->json([
                'message' => 'Dispositivos obtenidos correctamente',
                'data'    => $devices,
                'status'  => 200
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener dispositivos',
                'error'   => $e->getMessage(),
                'status'  => 500
            ], 500);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $device = $this->deviceService->getById($id);

            return response()->json([
                'message' => 'Dispositivo obtenido correctamente',
                'data'    => $device,
                'status'  => 200
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Dispositivo no encontrado',
                'error'   => $e->getMessage(),
                'status'  => 404
            ], 404);
        }
    }

    public function store(StoreDeviceRequest $request): JsonResponse
    {
        try {
            $device = $this->deviceService->create($request->validated());

            return response()->json([
                'message' => 'Dispositivo creado correctamente',
                'data'    => $device,
                'status'  => 201
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al crear el dispositivo',
                'error'   => $e->getMessage(),
                'status'  => 500
            ], 500);
        }
    }

    public function assign(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'device_id' => 'required|integer|exists:devices,id',
                'user_id'   => 'required|integer|exists:users,id',
            ]);

            $assignment = $this->deviceService->assign(
                $request->device_id,
                $request->user_id
            );

            return response()->json([
                'message' => 'Dispositivo asignado correctamente',
                'data'    => $assignment,
                'status'  => 201
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al asignar el dispositivo',
                'error'   => $e->getMessage(),
                'status'  => 500
            ], 500);
        }
    }
}
