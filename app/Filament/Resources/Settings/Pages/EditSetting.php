<?php

namespace App\Filament\Resources\Settings\Pages;

use App\Filament\Resources\Settings\SettingResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use App\Models\Setting;
class EditSetting extends EditRecord
{
    protected static string $resource = SettingResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['key'] = 'theme_color';
        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['key'] = 'theme_color'; 
        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

   
    public function getRecord(): \Illuminate\Database\Eloquent\Model
    {
        return Setting::firstOrCreate(
            ['key' => 'theme_color'],
            ['value' => 'blue'] 
        );
    }
}