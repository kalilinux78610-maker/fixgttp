<?php

namespace App\Filament\Resources\CertificateBuilderResource\Pages;

use App\Filament\Resources\CertificateBuilderResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageCertificateBuilders extends ManageRecords
{
    protected static string $resource = CertificateBuilderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->mutateFormDataUsing(function (array $data): array {
                    if (empty($data['background'])) {
                        $data['background'] = 'uploads/website-images/certificate.png';
                    }
                    return $data;
                })
                ->successRedirectUrl(fn (\Illuminate\Database\Eloquent\Model $record): string => \App\Filament\Resources\CertificateBuilderResource\Pages\DesignCertificateBuilder::getUrl(['record' => $record->id])),
        ];
    }
}
