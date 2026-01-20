<?php

namespace RedJasmine\FilamentAdmin\Resources\Admin\Pages;

use Filament\Resources\Pages\CreateRecord;
use RedJasmine\FilamentAdmin\Resources\Admin\AdminResource;
use RedJasmine\FilamentSupport\Helpers\ResourcePageHelper;

class CreateAdmin extends CreateRecord
{
    use ResourcePageHelper;
    protected static string $resource = AdminResource::class;
}
