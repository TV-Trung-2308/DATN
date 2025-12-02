<?php

namespace App\Filament\Resources;

use App\Enums\PaymentMethodEnum;
use App\Filament\Resources\SettingResource\Pages;
use App\Filament\Resources\SettingResource\RelationManagers;
use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;

    protected static ?string $navigationIcon = 'heroicon-o-wrench-screwdriver';

    public static function canCreate(): bool
    {
        return Setting::query()->count() === 0;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Header & Footer Settings')
                    ->description('Include logo and links for header and footer')
                    ->schema([
                        Fieldset::make('App settings')
                            ->schema([
                                Forms\Components\FileUpload::make('logo')
                                    ->image()
                                    ->required(),
                                Forms\Components\Textarea::make('description')
                                    ->rows(3),
                            ]),
                        Fieldset::make('Header settings')
                            ->schema([
                                Repeater::make('header_links')
                                    ->schema([
                                        Forms\Components\TextInput::make('link')
                                            ->url()
                                            ->required(),
                                        Forms\Components\TextInput::make('label')
                                            ->required(),
                                    ])
                                    ->columns(2),
                            ])->columns(1),
                        Fieldset::make('Footer settings')
                             ->schema([
                                 Forms\Components\TextInput::make('first_footer_label'),
                                 Forms\Components\TextInput::make('second_footer_label'),
                                 Repeater::make('first_footer_links')
                                     ->schema([
                                         Forms\Components\TextInput::make('link')
                                             ->url()
                                             ->required(),
                                         Forms\Components\TextInput::make('label')
                                             ->required(),
                                     ]),
                                 Repeater::make('second_footer_links')
                                     ->schema([
                                         Forms\Components\TextInput::make('link')
                                             ->url()
                                             ->required(),
                                         Forms\Components\TextInput::make('label')
                                             ->required(),
                                     ]),
                                 Forms\Components\TextInput::make('footer_copyright')
                                     ->columnSpanFull()
                                     ->required(),
                                 Repeater::make('footer_payment_services')
                                     ->schema([
                                         Forms\Components\TextInput::make('link_image')
                                             ->url()
                                             ->required(),
                                     ]),
                                 Repeater::make('footer_links')
                                     ->schema([
                                         Forms\Components\TextInput::make('link')
                                             ->url()
                                             ->required(),
                                         Forms\Components\TextInput::make('label')
                                             ->required(),
                                     ]),
                             ])
                    ]),
                Section::make('Order & payment settings')
                    ->description('Set image QRCode payment and price for shipping')
                    ->schema([
                        Forms\Components\TextInput::make('cod')
                            ->numeric()
                            ->required(),
                        Forms\Components\TextInput::make('freeship_price')
                            ->numeric()
                            ->required(),
                        Forms\Components\Select::make('default_payment_type')
                            ->options(collect(PaymentMethodEnum::cases())->mapWithKeys(function (PaymentMethodEnum $paymentMethod) {
                                return [$paymentMethod->value => $paymentMethod->name];
                            })->toArray()),
                        Forms\Components\FileUpload::make('payment_image')
                            ->hint('Upload a QRCode image for payment')
                            ->image(),
                        Forms\Components\KeyValue::make('payment_detail')->hint('More detail about payment'),
                    ]),
                Section::make('Social network & contact settings')
                    ->description('Config for link social network and contact with icon')
                    ->schema([
                        Forms\Components\TextInput::make('contact_label'),
                        Repeater::make('contact_links')
                            ->schema([
                                Forms\Components\TextInput::make('value')
                                    ->required(),
                                Forms\Components\TextInput::make('link'),
                                Forms\Components\TextInput::make('icon')
                                    ->hint('Font awesome icon'),
                                Forms\Components\TextInput::make('description'),
                            ])
                            ->columns(2),
                        Repeater::make('social_networks')
                            ->schema([
                                Forms\Components\TextInput::make('icon')
                                    ->hint('Font awesome icon')
                                    ->required(),
                                Forms\Components\TextInput::make('link')
                                    ->url()
                                    ->required(),
                            ])
                            ->columns(2),
                    ]),
                Section::make('Comments & services settings')
                    ->description('Config for link social network and contact with icon')
                    ->schema([
                        Repeater::make('comments')
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->required(),
                                Forms\Components\TextInput::make('job_title')
                                    ->required(),
                                Forms\Components\TextInput::make('stars')
                                    ->integer()
                                    ->minValue(1)
                                    ->maxValue(5)
                                    ->required(),
                                Forms\Components\TextInput::make('comment')
                                    ->required(),
                            ])
                            ->columns(2),
                        Repeater::make('services')
                            ->schema([
                                Forms\Components\TextInput::make('icon')
                                    ->hint('Font awesome icon')
                                    ->required(),
                                Forms\Components\TextInput::make('title')
                                    ->required(),
                                Forms\Components\TextInput::make('description')
                                    ->required(),
                            ])
                            ->columns(3),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo'),
                Tables\Columns\TextColumn::make('description')
                    ->searchable(),
                Tables\Columns\TextColumn::make('footer_copyright')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSettings::route('/'),
            'create' => Pages\CreateSetting::route('/create'),
            'edit' => Pages\EditSetting::route('/{record}/edit'),
        ];
    }
}
