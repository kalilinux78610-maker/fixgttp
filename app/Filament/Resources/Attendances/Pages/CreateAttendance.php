<?php

namespace App\Filament\Resources\Attendances\Pages;

use App\Filament\Resources\Attendances\AttendanceResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateAttendance extends CreateRecord
{
    protected static string $resource = AttendanceResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $attendanceList = $data['attendance_list'] ?? [];
        unset($data['attendance_list']);

        $mainRecord = null;
        $first = true;

        foreach ($attendanceList as $item) {
            if (!($item['is_selected'] ?? false)) {
                continue;
            }

            $recordData = $data;
            $recordData['user_id'] = $item['user_id'];
            $recordData['status'] = $item['status'];
            $recordData['check_in'] = $item['check_in'] ?? null;
            $recordData['check_out'] = $item['check_out'] ?? null;
            $recordData['remarks'] = $item['remarks'] ?? null;

            if ($first) {
                $mainRecord = static::getModel()::create($recordData);
                $first = false;
            } else {
                static::getModel()::create($recordData);
            }
        }

        if (!$mainRecord) {
             if (!empty($data['user_id'])) {
                 return static::getModel()::create($data);
             }
             
             throw new \Exception("Please select at least one faculty member to mark attendance.");
        }

        return $mainRecord;
    }
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
