<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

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
            ]);
    }
}
