<?php

namespace App\Filament\Resources\Domains\Schemas;

use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use App\Models\Customer;
use Filament\Forms\Components\Toggle;

class DomainForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make("customer_id")
                    ->label("Name")
                    ->options(
                        Customer::all()->pluck("name", "id")
                    )
                    ->required(),
                Select::make("domain_name")
                    ->label("Domain Name")
                    ->options([
                       'ID' => 'ID',
                       'Net' => 'Net',
                       'Com' => 'Com',
                    ])
                    ->required(),
                Toggle::make("Is_Available")
                    ->label("Is Available")
                    ->required(),
                
            ]);
    }
}
