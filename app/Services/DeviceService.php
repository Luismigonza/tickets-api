<?php

namespace App\Services;

use App\Models\Device;
use App\Models\Log;
use Illuminate\Support\Facades\Auth;

class DeviceService
{
    public function getAll()
    {
        return Device::with('assignments')->get();
    }

    public function getById(int $id)
    {
        return Device::with('assignments')->findOrFail($id);
    }

    public function create(array $data)
    {
        $device = Device::create($data);

        $this->logAction('device_created', $device->id);

        return $device;
    }

    public function assign(int $deviceId, int $userId)
    {
        $device = Device::findOrFail($deviceId);

        $device->update(['status' => 'assigned']);

        $assignment = $device->assignments()->create([
            'user_id'     => $userId,
            'device_id'   => $deviceId,
            'assigned_at' => now(),
        ]);

        $this->logAction('device_assigned', $device->id);

        return $assignment;
    }

    private function logAction(string $action, int $entityId)
    {
        Log::create([
            'user_id'     => Auth::id(),
            'action'      => $action,
            'entity_type' => 'device',
            'entity_id'   => $entityId,
            'ip_address'  => request()->ip(),
        ]);
    }
}
