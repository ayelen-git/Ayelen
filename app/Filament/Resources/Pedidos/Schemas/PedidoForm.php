<?php

namespace App\Filament\Resources\Pedidos\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;

class PedidoForm
{
    public static function configure(Schema $schema): Schema
    {
        
        $precios = [
            'Blancanieves' => 160,
            'Enciclopedia' => 180,
            'Diccionario' => 220,
            'Pinocho' => 200,
            'Libro de matemáticas' => 230,
            

        ];

       return $schema
            ->components([
                Select::make('cliente_id')
                    ->relationship(name: 'cliente', titleAttribute: 'nombre')
                    ->required(),

                DatePicker::make('fecha')
                    ->label('Fecha')
                    ->required(),

                Select::make('productos')
                    ->label('Productos')
                    ->options(array_combine(array_keys($precios), array_keys($precios)))
                    ->multiple()
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) use ($precios) {
                        $total = 0;
                        $productosSeleccionados = $get('productos') ?? [];
                        foreach ($productosSeleccionados as $producto) {
                            $total += $precios[$producto] ?? 0;
                        }
                        $set('total', $total);
                    }),

                TextInput::make('total')
                    ->label('Total ($)')
                    ->numeric()
                    ->default(0),

                Select::make('estatus')
                    ->label('Estatus')
                    ->options([
        'Enviado' => 'Enviado',
        'Pendiente' => 'Pendiente',
        'En revision' => 'En revision',
        'En proceso' => 'En proceso',
        'Cancelado' => 'Cancelado',
  ])
                    ->required(),
            ]);
    }
}