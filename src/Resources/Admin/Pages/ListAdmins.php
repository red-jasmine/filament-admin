<?php

namespace RedJasmine\FilamentAdmin\Resources\Admin\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use RedJasmine\FilamentAdmin\Resources\Admin\AdminResource;
use RedJasmine\FilamentSupport\Helpers\ResourcePageHelper;

class ListAdmins extends ListRecords
{
    use ResourcePageHelper;
    protected static string $resource = AdminResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
