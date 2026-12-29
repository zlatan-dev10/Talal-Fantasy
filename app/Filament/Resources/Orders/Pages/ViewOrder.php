<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Orders\Tables\OrdersTable;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    protected string $view = 'filament.resources.orders.view-order';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('changeStatus')
                ->label('Change Status')
                ->icon('heroicon-o-arrow-path')
                ->color('info')
                ->form([
                    Select::make('status')
                        ->required()
                        ->options([
                            'pending' => 'Pending',
                            'processing' => 'Processing',
                            'shipped' => 'Shipped',
                            'delivered' => 'Delivered',
                        ])
                        ->default(fn (): string => $this->record->status)
                        ->native(false),
                ])
                ->action(function (array $data): void {
                    $this->record->update(['status' => $data['status']]);
                    $this->record->refresh();
                    Notification::make()
                        ->title("Status updated to " . ucfirst($data['status']))
                        ->success()
                        ->send();
                }),
            Action::make('exportJson')
                ->label('Export Order JSON')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->action(fn () => OrdersTable::exportOrderJson($this->record)),
            EditAction::make(),
        ];
    }
}
