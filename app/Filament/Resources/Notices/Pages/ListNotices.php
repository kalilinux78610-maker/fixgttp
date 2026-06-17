<?php

namespace App\Filament\Resources\Notices\Pages;

use App\Filament\Resources\Notices\NoticeResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions\CreateAction;

class ListNotices extends ListRecords
{
    protected static string $resource = NoticeResource::class;
     protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->slideOver(),
        ];
    }
}
