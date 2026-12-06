<?php

namespace App\Filament\Resources\WaterGarbages;

use App\Filament\Resources\WaterGarbages\Pages\ManageWaterGarbages;
use App\Models\WaterGarbage;
use BackedEnum;
use UnitEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Actions;
use Filament\Actions\Action as FormAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Tenant;

class WaterGarbageResource extends Resource
{
    protected static ?string $model = WaterGarbage::class;

    public static function canCreate(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-bolt';

    protected static string | UnitEnum | null $navigationGroup = 'Financial';

    protected static ?string $navigationLabel = 'Utilities';

    protected static ?string $modelLabel = 'Utility';
    protected static ?string $pluralModelLabel = 'Utilities';

    protected static ?string $slug = 'utilities';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('tenant_id')
                ->label('Tenant Name')
                ->options( function(){
                    $options = [];

                    foreach ( \App\Models\Tenant::all() as $tenant ){
                        $options[$tenant->id] = "{$tenant->first_name} {$tenant->last_name}";
                    }
                    return $options;
                })
                    // ->relationship('tenant', 'id')
                    //->getOptionLabelFromRecordUsing(fn ($record) => "{$record->first_name} {$record->last_name}")
                    ->searchable()
                    ->required(),
                Select::make('month')
                    ->options([
                        'January' => 'January', 'February' => 'February', 'March' => 'March',
                        'April' => 'April', 'May' => 'May', 'June' => 'June',
                        'July' => 'July', 'August' => 'August', 'September' => 'September',
                        'October' => 'October', 'November' => 'November', 'December' => 'December',
                    ])
                    ->required(),
                TextInput::make('year')
                    ->default(date('Y'))
                    ->required(),
                TextInput::make('total_amount')
                    ->label('Total Amount')
                    ->disabled()
                    ->dehydrated()
                    ->prefix('USh')
                    ->helperText('Click "Ok" below the water rate to calculate.')
                    ->extraAttributes(['class' => 'font-bold text-primary-600']),
                Section::make('Water Consumption')
                    ->schema([
                        TextInput::make('water_start_units')->numeric()->default(0)->live()->required(),
                        TextInput::make('water_end_units')->numeric()->default(0)->live()->required(),
                        TextInput::make('water_rate')->numeric()->prefix('USh')->live()->required()
                            ->columnSpanFull(),
                        Actions::make([
                            FormAction::make('calculate')
                                ->label('Ok')
                                ->icon('heroicon-m-calculator')
                                ->color('primary')
                                ->action(function ($get, $set) {
                                    $start = (float) $get('water_start_units');
                                    $end = (float) $get('water_end_units');
                                    $rate = (float) $get('water_rate');
                                    $garbage = (float) $get('garbage_fee');

                                    $usage = max(0, $end - $start);
                                    $total = ($usage * $rate) + $garbage;

                                    $set('total_amount', $total);
                                }),
                        ])->columnSpanFull(),
                    ])->columns(3),
                TextInput::make('garbage_fee')->numeric()->default(5000)->prefix('USh')->required()->live(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tenant.name')->label('Tenant Name')->searchable(['name', 'first_name', 'last_name']),
                TextColumn::make('month')->searchable(),
                TextColumn::make('year')->searchable(),
                TextColumn::make('total_amount')->formatStateUsing(fn ($state) => 'USh ' . number_format((float)$state, 2))->sortable()->label('Total Amount'),
            ])
            ->filters([
                SelectFilter::make('tenant_id')
                    ->label('Tenant Name')
                    ->relationship('tenant', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('month')
                    ->options([
                        'January' => 'January', 'February' => 'February', 'March' => 'March',
                        'April' => 'April', 'May' => 'May', 'June' => 'June',
                        'July' => 'July', 'August' => 'August', 'September' => 'September',
                        'October' => 'October', 'November' => 'November', 'December' => 'December',
                    ]),
                SelectFilter::make('year')
                    ->options(function () {
                        $years = \App\Models\WaterGarbage::query()
                            ->distinct()
                            ->pluck('year', 'year')
                            ->toArray();
                        ksort($years);
                        return $years;
                    }),
                SelectFilter::make('utility_type')
                    ->label('Utility')
                    ->options([
                        'water' => 'Water',
                        'garbage' => 'Garbage',
                    ])
                    ->query(function (Builder $query, array $data) {
                        if ($data['value'] === 'water') {
                            $query->where('water_end_units', '>', \DB::raw('water_start_units'));
                        } elseif ($data['value'] === 'garbage') {
                            $query->where('garbage_fee', '>', 0);
                        }
                    }),
            ])
            ->filtersLayout(\Filament\Tables\Enums\FiltersLayout::AboveContent)
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageWaterGarbages::route('/'),
        ];
    }
}
