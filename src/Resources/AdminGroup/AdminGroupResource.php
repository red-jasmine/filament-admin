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

    public static function getNavigationGroup() : ?string
    {
        return __('red-jasmine-admin::admin.labels.title');
    }

    public static function categoryForm(Schema $schema) : Schema
    {
        $role   = Select::make('roles')
                        ->label(__('red-jasmine-admin::admin.fields.roles'))
                        ->relationship('roles', 'name')
                        ->saveRelationshipsUsing(function (Model $record, $state) {
                            $record->roles()->syncWithPivotValues($state,
                                [config('permission.column_names.team_foreign_key') => getPermissionsTeamId() ?? 0]);
                        })
                        ->multiple()
                        ->preload()
                        ->searchable();
        $schema = parent::categoryForm($schema);
        /**
         * @var Flex $flex
         */
        $flex = $schema->getComponents()[0];
        $flex->schema([...$flex->getChildComponents(), $role]);

        return $schema;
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
