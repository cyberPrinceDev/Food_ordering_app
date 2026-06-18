<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Filament\Resources\Orders\Schemas\OrderForm;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Form;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                //
                TextColumn::make('id')
                    ->label('Order ID')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('payment_reference')
                    ->label('Ref Code')
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending_payment' => 'warning',
                        'paid' => 'success',
                        'ready_for_pickup' => 'info',
                        'out_for_delivery' => 'primary',
                        'delivered' => 'success',
                        'cancelled' => 'danger',
                        default => 'secondary',
                    })
                    ->sortable()
                    ->searchable(),

                TextColumn::make('total_amount')
                    ->label('Total Cost')
                    ->money('NGN', true)
                    ->sortable()
                    ->searchable(),

                TextColumn::make('rider.name')
                    ->label('Assigned Rider')
                    ->placeholder('Not Assigned')
                    ->badge()
                    ->searchable()
                    ->sortable()
                    ->color('gray'),

                TextColumn::make('delivery_address')
                    ->label('Rider Directions')
                    ->limit(50)
                    ->searchable(),
            ])
            ->filters([
                //
                SelectFilter::make('status')
                    ->label('Order Status')
                    ->options([
                        'paid' => 'Paid (new)',
                        'ready_for_pickup' => 'Ready for Pickup',
                        'out_for_delivery' => 'Out for Delivery',
                        'delivered' => 'Delivered',
                    ])
            ])
            ->recordActions([
                EditAction::make()
                    ->form(fn (Form $form) => OrderForm::configure($form))
                    ->modalHeading('Manage Order Status'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
