<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactSubmissionResource\Pages;
use App\Models\ContactSubmission;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ContactSubmissionResource extends Resource
{
    protected static ?string $model = ContactSubmission::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-envelope';

    protected static ?int $navigationSort = 5;

    public static function getNavigationGroup(): ?string
    {
        return __('admin.nav.cms');
    }

    public static function getModelLabel(): string
    {
        return __('admin.contact_submissions.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.contact_submissions.plural');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('admin.contact_submissions.fields.name'))
                    ->disabled(),

                TextInput::make('email')
                    ->label(__('admin.contact_submissions.fields.email'))
                    ->disabled(),

                TextInput::make('phone')
                    ->label(__('admin.contact_submissions.fields.phone'))
                    ->disabled(),

                Textarea::make('message')
                    ->label(__('admin.contact_submissions.fields.message'))
                    ->disabled()
                    ->rows(6),

                TextInput::make('status')
                    ->label(__('admin.contact_submissions.fields.status'))
                    ->disabled(),

                TextInput::make('ip_address')
                    ->label(__('admin.contact_submissions.fields.ip_address'))
                    ->disabled(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('admin.contact_submissions.fields.name'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->label(__('admin.contact_submissions.fields.email'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('phone')
                    ->label(__('admin.contact_submissions.fields.phone'))
                    ->searchable(),

                TextColumn::make('message')
                    ->label(__('admin.contact_submissions.fields.message'))
                    ->limit(50),

                BadgeColumn::make('status')
                    ->label(__('admin.contact_submissions.fields.status'))
                    ->colors([
                        'danger' => 'new',
                        'warning' => 'read',
                        'success' => 'replied',
                    ]),

                TextColumn::make('ip_address')
                    ->label(__('admin.contact_submissions.fields.ip_address')),

                TextColumn::make('created_at')
                    ->label(__('admin.contact_submissions.fields.created_at'))
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label(__('admin.contact_submissions.fields.status'))
                    ->options([
                        'new' => __('admin.contact_submissions.statuses.new'),
                        'read' => __('admin.contact_submissions.statuses.read'),
                        'replied' => __('admin.contact_submissions.statuses.replied'),
                    ]),
            ])
            ->actions([
                ViewAction::make(),

                Action::make('markAsRead')
                    ->label(__('admin.contact_submissions.actions.mark_read'))
                    ->icon('heroicon-o-eye')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->visible(fn (ContactSubmission $record): bool => $record->status !== 'read')
                    ->action(fn (ContactSubmission $record) => $record->update(['status' => 'read'])),

                Action::make('markAsReplied')
                    ->label(__('admin.contact_submissions.actions.mark_replied'))
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (ContactSubmission $record): bool => $record->status !== 'replied')
                    ->action(fn (ContactSubmission $record) => $record->update(['status' => 'replied'])),
            ])
            ->headerActions([
                Action::make('export')
                    ->label(__('admin.contact_submissions.actions.export_csv'))
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(function () {
                        $submissions = ContactSubmission::latest()->get();

                        $csv = implode(',', [
                            __('admin.contact_submissions.csv.name'),
                            __('admin.contact_submissions.csv.email'),
                            __('admin.contact_submissions.csv.phone'),
                            __('admin.contact_submissions.csv.message'),
                            __('admin.contact_submissions.csv.status'),
                            __('admin.contact_submissions.csv.ip'),
                            __('admin.contact_submissions.csv.date'),
                        ]) . "\n";

                        foreach ($submissions as $sub) {
                            $message = str_replace(['"', "\n", "\r"], ['""', ' ', ''], $sub->message);
                            $csv .= sprintf(
                                '"%s","%s","%s","%s","%s","%s","%s"' . "\n",
                                $sub->name,
                                $sub->email,
                                $sub->phone ?? '',
                                $message,
                                $sub->status,
                                $sub->ip_address,
                                $sub->created_at->format('d/m/Y H:i'),
                            );
                        }

                        return response()->streamDownload(function () use ($csv) {
                            echo $csv;
                        }, 'contactos-' . now()->format('Y-m-d') . '.csv', [
                            'Content-Type' => 'text/csv',
                        ]);
                    }),
            ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContactSubmissions::route('/'),
            'view' => Pages\ViewContactSubmission::route('/{record}'),
        ];
    }
}
