<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Models\Order;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('order_number')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->copyable(),
                TextColumn::make('customer_name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('phone')
                    ->searchable(),
                TextColumn::make('city')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('payment_method')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => strtoupper($state)),
                TextColumn::make('total')
                    ->money('MAD')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'processing' => 'info',
                        'shipped' => 'primary',
                        'delivered' => 'success',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'processing' => 'Processing',
                        'shipped' => 'Shipped',
                        'delivered' => 'Delivered',
                    ]),
                SelectFilter::make('payment_method')
                    ->options([
                        'cod' => 'Cash on Delivery',
                        'card' => 'Card',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('changeStatus')
                    ->label('Status')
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
                            ->default(fn (Order $record): string => $record->status)
                            ->native(false),
                    ])
                    ->action(function (Order $record, array $data): void {
                        $record->update(['status' => $data['status']]);
                        Notification::make()
                            ->title("Order {$record->order_number} updated to " . ucfirst($data['status']))
                            ->success()
                            ->send();
                    }),
                Action::make('exportJson')
                    ->label('Export JSON')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(fn (Order $record): StreamedResponse => static::exportOrderJson($record)),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function exportOrderJson(Order $record): StreamedResponse
    {
        $record->loadMissing(['items.baseProduct', 'items.design']);

        $payload = [
            'order_number' => $record->order_number,
            'status' => $record->status,
            'payment_method' => $record->payment_method,
            'total_mad' => (float) $record->total,
            'created_at' => $record->created_at?->toIso8601String(),
            'customer' => [
                'name' => $record->customer_name,
                'phone' => $record->phone,
                'city' => $record->city,
                'address' => $record->address,
                'notes' => $record->notes,
            ],
            'items' => $record->items->map(function ($item) {
                return [
                    'product_name' => $item->product_name,
                    'base_product_id' => $item->base_product_id,
                    'product_slug' => $item->baseProduct?->slug,
                    'category' => $item->baseProduct?->category,
                    'size' => $item->size,
                    'color' => $item->color_name,
                    'quantity' => $item->quantity,
                    'unit_price_mad' => (float) $item->unit_price,
                    'line_total_mad' => (float) $item->line_total,
                    'print_area' => $item->baseProduct?->normalized_print_area,
                    'design_id' => $item->design_id,
                    'design_title' => $item->design?->title,
                    'design_url' => $item->design_image_url,
                ];
            })->values()->all(),
        ];

        $filename = "order-{$record->order_number}.json";

        return response()->streamDownload(function () use ($payload): void {
            echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        }, $filename, [
            'Content-Type' => 'application/json',
        ]);
    }
}
