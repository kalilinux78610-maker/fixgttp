<?php

namespace App\Filament\Resources\StudentAttendances\Pages;

use App\Filament\Resources\StudentAttendances\StudentAttendanceResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateStudentAttendance extends CreateRecord
{
    protected static string $resource = StudentAttendanceResource::class;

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
            $recordData['student_id'] = $item['student_id'];
            $recordData['status'] = $item['status'];
            $recordData['remarks'] = $item['remarks'] ?? null;

            if ($first) {
                $mainRecord = static::getModel()::create($recordData);
                $first = false;
            } else {
                static::getModel()::create($recordData);
            }
        }

        if (!$mainRecord) {
             if (!empty($data['student_id'])) {
                 return static::getModel()::create($data);
             }
             
             throw new \Exception("Please select at least one student to mark attendance.");
        }

        return $mainRecord;
    }
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
