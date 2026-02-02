<?php

namespace RedJasmine\FilamentAdmin\Resources\Admin;

use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use RedJasmine\Admin\Application\Services\AdminApplicationService;
use RedJasmine\Admin\Domain\Models\Admin;
use RedJasmine\Admin\Domain\Models\Enums\AdminGenderEnum;
use RedJasmine\Admin\Domain\Models\Enums\AdminStatusEnum;
use RedJasmine\Admin\Domain\Models\Enums\AdminTypeEnum;
use RedJasmine\FilamentAdmin\Clusters\Admin\Resources\AdminResource\RelationManagers;
use RedJasmine\FilamentAdmin\Resources\Admin\Pages\CreateAdmin;
use RedJasmine\FilamentAdmin\Resources\Admin\Pages\EditAdmin;
use RedJasmine\FilamentAdmin\Resources\Admin\Pages\ListAdmins;
use RedJasmine\FilamentSupport\Clusters\SystemSetting;
use RedJasmine\FilamentSupport\Helpers\ResourcePageHelper;
use RedJasmine\FilamentUserCore\Resources\BaseUserResource;
use RedJasmine\UserCore\Application\Services\Commands\SetBaseInfo\UserSetBaseInfoCommand;
use RedJasmine\UserCore\Domain\Data\UserData;

class AdminResource extends BaseUserResource
{

    public static string $service = AdminApplicationService::class;

    public static string $createCommand = UserData::class;

    public static string $updateCommand = UserSetBaseInfoCommand::class;

    public static $translationNamespace = 'red-jasmine-admin::admin';

    use ResourcePageHelper;

    protected static ?string $model = Admin::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-circle';

    protected static ?string $cluster        = SystemSetting::class;
    protected static ?int    $navigationSort = 1;

    public static function getNavigationGroup() : ?string
    {
        return __('red-jasmine-admin::admin.labels.title');
    }


    public static function getModelLabel() : string
    {
        return __('red-jasmine-admin::admin.labels.title');
    }

    public static function form(Schema $schema) : Schema
    {
        $schema = parent::form($schema);
        $schema->components([
            ...$schema->getComponents(),
            Select::make('roles')
                  ->label(__('red-jasmine-admin::admin.fields.roles'))
                  ->relationship('roles', 'name')
                  ->saveRelationshipsUsing(function (Model $record, $state) {
                      $record->roles()->syncWithPivotValues($state,
                          [config('permission.column_names.team_foreign_key') => getPermissionsTeamId() ?? 0]);
                  })
                  ->multiple()
                  ->preload()
                  ->searchable()
            ,

        ]);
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
            'index'  => ListAdmins::route('/'),
            'create' => CreateAdmin::route('/create'),
            'edit'   => EditAdmin::route('/{record}/edit'),
        ];
    }
}
