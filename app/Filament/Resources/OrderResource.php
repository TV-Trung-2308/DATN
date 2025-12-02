<?php

namespace App\Filament\Resources;

use App\Enums\OrderStatusEnum;
use App\Enums\PaymentMethodEnum;
use App\Enums\ShippingMethodEnum;
use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use Filament\Forms\Components\Select;
use Filament\Infolists\Components\Actions\Action;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Support\Colors\Color;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use PhpParser\Node\Expr\Cast\Object_;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Order detail')
                    ->schema([
                        TextEntry::make('note')->columnSpanFull(),
                        TextEntry::make('order_code')->columnSpan(1),
                        TextEntry::make('value'),
                        TextEntry::make('shipping_fee'),
                        TextEntry::make('payment_method')
                            ->badge()
                            ->color(Color::Orange)
                            ->formatStateUsing(fn (int $state) => collect(PaymentMethodEnum::cases())
                                ->mapWithKeys(fn($case) => [$case->value => $case->name])
                                ->offsetGet($state)),
                        TextEntry::make('created_at'),
                        TextEntry::make('updated_at'),
                        TextEntry::make('status')
                            ->badge()
                            ->color(fn (int $state) => match ($state) {
                                OrderStatusEnum::WAITING->value => Color::Gray,
                                OrderStatusEnum::CONFIRMING->value => Color::Cyan,
                                OrderStatusEnum::SENDING->value => Color::Blue,
                                OrderStatusEnum::SHIPPING->value => Color::Amber,
                                OrderStatusEnum::RETURNING->value => Color::Rose,
                                OrderStatusEnum::SUCCESS->value => Color::Green,
                                OrderStatusEnum::RENEW->value => Color::Lime,
                                OrderStatusEnum::FAILED->value => Color::Red,
                            })
                            ->formatStateUsing(fn (int $state) => collect(OrderStatusEnum::cases())
                                ->mapWithKeys(fn($case) => [$case->value => $case->name])
                                ->offsetGet($state))
                            ->prefixAction(
                                Action::make('changeStatus')
                                    ->icon('heroicon-o-pencil-square')
                                    ->hidden(fn (Model $record) => empty($record->status))
                                    ->form([
                                        Select::make('status')
                                            ->options(collect(OrderStatusEnum::cases())
                                                ->mapWithKeys(fn($case) => [$case->value => $case->name]))
                                            ->disableOptionWhen(fn (Model $record, ?int $value) => $record->status > $value)
                                            ->required(),
                                    ])
                                    ->action(fn (array $data, Model $record) => $record->update(['status' => $data['status']])),
                            ),
                        TextEntry::make('shipping_method')
                            ->badge()
                            ->color(fn (int $state) => match ($state) {
                                ShippingMethodEnum::WAITING->value => 'gray',
                                ShippingMethodEnum::GRAB->value => 'green',
                                ShippingMethodEnum::INTERNAL->value => 'primary',
                            })
                            ->formatStateUsing(fn (int $state) => collect(ShippingMethodEnum::cases())
                                ->mapWithKeys(fn($case) => [$case->value => $case->name])
                                ->offsetGet($state))
                            ->prefixAction(
                                Action::make('changeStatus')
                                    ->icon('heroicon-o-pencil-square')
                                    ->hidden(fn (Model $record) => empty($record->status))
                                    ->form([
                                        Select::make('shipping_method')
                                            ->options(collect(ShippingMethodEnum::cases())
                                                ->mapWithKeys(fn($case) => [$case->value => $case->name]))
                                            ->required(),
                                    ])
                                    ->action(fn (array $data, Model $record) => $record->update(['shipping_method' => $data['shipping_method']]))
                            )
                    ])->columns(),
                Section::make('Customer detail')
                    ->schema([
                        TextEntry::make('customer.full_name')->label('Full name'),
                        TextEntry::make('customer.phone')->label('Phone'),
                        TextEntry::make('customer.email')->label('Email'),
                        TextEntry::make('customer')->label('Address')
                            ->formatStateUsing(fn ($state) => Str::of($state->address)->append(' - ', $state->ward, ' - ', $state->district, ' - ', $state->province)),
                    ])->columns(),
                RepeatableEntry::make('products')
                    ->schema([
                        TextEntry::make('name')->columnSpan(8)->url(fn (Model $record) => route('product.show', $record->slug)),
                        TextEntry::make('sku')->columnSpan(2),
                        TextEntry::make('pivot.quantity')->label('Quantity')->columnSpan(2),
                    ])
                    ->columns(12)
                    ->columnSpanFull()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('customer.full_name')
                    ->url(fn (Model $record): string => CustomerResource\Pages\ViewCustomer::getUrl([$record->customer_id]))
                    ->sortable(),
                Tables\Columns\TextColumn::make('order_code')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('products_count')
                    ->counts('products')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (int $state) => match ($state) {
                        OrderStatusEnum::WAITING->value => Color::Gray,
                        OrderStatusEnum::CONFIRMING->value => Color::Cyan,
                        OrderStatusEnum::SENDING->value => Color::Blue,
                        OrderStatusEnum::SHIPPING->value => Color::Amber,
                        OrderStatusEnum::RETURNING->value => Color::Rose,
                        OrderStatusEnum::SUCCESS->value => Color::Green,
                        OrderStatusEnum::RENEW->value => Color::Lime,
                        OrderStatusEnum::FAILED->value => Color::Red,
                    })
                    ->formatStateUsing(fn (int $state) => collect(OrderStatusEnum::cases())
                        ->mapWithKeys(fn($case) => [$case->value => $case->name])
                        ->offsetGet($state))
                    ->sortable(),
                Tables\Columns\TextColumn::make('value')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->color('primary'),
                Tables\Actions\Action::make('confirm')
                    ->disabled(fn (Model $record) => $record->status !== OrderStatusEnum::WAITING->value)
                    ->icon('heroicon-o-check-circle')
                    ->action(function (Order $record) {
                        $record->update([
                            'status' => OrderStatusEnum::CONFIRMING->value,
                            'order_code' => uniqid($record->id)
                        ]);
                    }),
                Tables\Actions\Action::make('cancel')
                    ->disabled(fn (Model $record) => $record->status !== OrderStatusEnum::WAITING->value)
                    ->icon('heroicon-o-x-circle')
                    ->action(function (Order $record) {
                        $record->update([
                            'status' => OrderStatusEnum::FAILED->value,
                        ]);
                    }),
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
            'index' => Pages\ListOrders::route('/'),
            'view' => Pages\ViewOrder::route('/{record}'),
//            'create' => Pages\CreateOrder::route('/create'),
//            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
