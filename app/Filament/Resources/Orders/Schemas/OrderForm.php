<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use App\Models\User;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
                Select::make('status')
                ->options([
                    'pending_payment' => 'Pending Payment',
                    'paid' => 'Paid (New Order)',
                    'ready_for_pickup' => 'Ready for Pickup',
                    'out_for_delivery' => 'Out for Delivery',
                    'delivered' => 'Delivered',
                    'cancelled' => 'Cancelled',
                ])
                ->required()
                ->native(false),

                Select::make('rider_id')
                    ->label('Assign Rider')
                    ->placeholder('Select a rider')
                    ->options(
                        User::where('role', 'rider')->pluck('name', 'id')
                    )
                    ->searchable()
                    ->native(false)
            ]);
    }
}
