<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomerResource\Pages;
use App\Filament\Resources\CustomerResource\RelationManagers;
use App\Models\Customer;
use Filament\Forms;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Infolists;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class CustomerResource extends Resource
{
    protected static ?string $model = Customer::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\TextEntry::make('full_name'),
                Infolists\Components\TextEntry::make('phone'),
                Infolists\Components\TextEntry::make('email'),
                Infolists\Components\TextEntry::make('province'),
                Infolists\Components\TextEntry::make('district'),
                Infolists\Components\TextEntry::make('ward'),
                Infolists\Components\TextEntry::make('address'),
            ]);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('full_name')
                    ->required(),
                Forms\Components\TextInput::make('phone')
                    ->tel()
                    ->required(),
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required(),
                Forms\Components\TextInput::make('province')
                    ->required(),
                Forms\Components\TextInput::make('district')
                    ->required(),
                Forms\Components\TextInput::make('ward')
                    ->required(),
                Forms\Components\TextInput::make('address')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('full_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('province')
                    ->searchable(),
                Tables\Columns\TextColumn::make('district')
                    ->searchable(),
                Tables\Columns\TextColumn::make('ward')
                    ->searchable(),
                Tables\Columns\TextColumn::make('address')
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
                self::sendMailAction(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    self::sendMailAction(),
                ]),
            ])
            ->recordUrl(
                fn (Model $record): string => Pages\ViewCustomer::getUrl([$record]),
            );
    }

    private static function sendMailAction()
    {
        return Tables\Actions\Action::make('sendEmail')
            ->icon('heroicon-o-envelope')
            ->form([
                Placeholder::make("Customer's property: ")
                    ->content(fn () => "Examples: {{province}} -> customer's province, {{phone}} -> customer's phone"),
                TextInput::make('subject')->required(),
                RichEditor::make('body')->required(),
            ])
            ->action(function (Model $record, array $data) {
                $subject = $data['subject'];
                $body = $data['body'];

                $replacedSubject = preg_replace_callback('/\{\{(.*?)}}/', function($matches) use ($record) {
                    $key = $matches[1]; // Get the text inside {{ }}
                    return $record->$key ?? $matches[0]; // Replace with the value from $record, or keep original if not found
                }, $subject);

                $replacedBody = preg_replace_callback('/\{\{(.*?)}}/', function($matches) use ($record) {
                    $key = $matches[1]; // Get the text inside {{ }}
                    return $record->$key ?? $matches[0]; // Replace with the value from $record, or keep original if not found
                }, $body);
            });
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
            'index' => Pages\ListCustomers::route('/'),
            'view' => Pages\ViewCustomer::route('/{record}'),
        ];
    }
}
