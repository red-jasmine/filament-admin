<?php

namespace RedJasmine\FilamentAdmin\Resources\AdminGroup;

use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use RedJasmine\Admin\Application\Services\AdminGroupApplicationService;
use RedJasmine\Admin\Domain\Models\AdminGroup;
use RedJasmine\FilamentAdmin\Resources\AdminGroup\Pages\CreateAdminGroup;
use RedJasmine\FilamentAdmin\Resources\AdminGroup\Pages\EditAdminGroup;
use RedJasmine\FilamentAdmin\Resources\AdminGroup\Pages\ListAdminGroups;
use RedJasmine\FilamentSupport\Clusters\SystemSetting;
use RedJasmine\FilamentSupport\Helpers\ResourcePageHelper;
use RedJasmine\FilamentSupport\Resources\BaseCategoryResource;

class AdminGroupResource extends Resource
{


    use ResourcePageHelper;
    use BaseCategoryResource;
    public static string $service = AdminGroupApplicationService::class;

    protected static ?string $model = AdminGroup::class;


    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-squares-plus';

    protected static ?string $cluster = SystemSetting::class;

    protected static ?int $navigationSort  = 2;
    public static function getNavigationGroup() : ?string
    {
        return __('red-jasmine-admin::admin.labels.title');
    }
    public static function getModelLabel() : string
    {
        return __('red-jasmine-admin::admin-group.labels.title');
    }


    public static function getRelations() : array
    {
        return [
            //
        ];
    }

    public static function getPages() : array
    {
        return [
            'index'  => ListAdminGroups::route('/'),
            'create' => CreateAdminGroup::route('/create'),
            'edit'   => EditAdminGroup::route('/{record}/edit'),
        ];
    }
}
