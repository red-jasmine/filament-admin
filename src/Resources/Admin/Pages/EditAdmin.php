<?php

namespace RedJasmine\FilamentAdmin\Resources\Admin\Pages;

use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use RedJasmine\FilamentAdmin\Resources\Admin\AdminResource;
use RedJasmine\FilamentSupport\Helpers\ResourcePageHelper;

class EditAdmin extends EditRecord
{
    use ResourcePageHelper;
    protected static string $resource = AdminResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
