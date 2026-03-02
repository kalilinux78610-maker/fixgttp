<?php

namespace App\Filament\Resources\Syllabus\Pages;

use App\Filament\Resources\Syllabus\SyllabusResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSyllabus extends CreateRecord
{
    protected static string $resource = SyllabusResource::class;

     protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
