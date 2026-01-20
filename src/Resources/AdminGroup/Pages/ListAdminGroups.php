<?php

namespace RedJasmine\FilamentAdmin\Resources\AdminGroup\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use RedJasmine\FilamentAdmin\Resources\AdminGroup\AdminGroupResource;

class ListAdminGroups extends ListRecords
{
    protected static string $resource = AdminGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
