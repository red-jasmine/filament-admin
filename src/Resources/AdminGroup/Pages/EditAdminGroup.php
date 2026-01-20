<?php

namespace RedJasmine\FilamentAdmin\Resources\AdminGroup\Pages;

use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use RedJasmine\FilamentAdmin\Resources\AdminGroup\AdminGroupResource;

class EditAdminGroup extends EditRecord
{
    protected static string $resource = AdminGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
