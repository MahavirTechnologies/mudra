<?php

namespace Mahavirtech\Mudra\Filament\Resources\ClassFeeStructures\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Mahavirtech\Mudra\Models\AcademicSession;
use Mahavirtech\Mudra\Models\FeeSlab;
use Mahavirtech\Mudra\Models\FeeType;
use Mahavirtech\Mudra\Services\ClassFeeStructureService;

class ClassFeeStructureForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('academic_session_id')
                    ->relationship('academicSession', 'name')
                    ->prefixIcon('heroicon-o-calendar-days')
                    ->placeholder('Select academic session')
                    ->searchable()
                    ->preload()
                    ->reactive()
                    ->default(AcademicSession::where('status', 'active')->first()->id)
                    ->required(),
                Select::make('standard_id')
                    ->relationship('standard', 'name')
                    ->prefixIcon('heroicon-o-academic-cap')
                    ->placeholder('Select standard')
                    ->searchable()
                    ->preload()
                    ->reactive()
                    ->required(),
                Hidden::make('user_id')
                    ->default(auth()->id())
                    ->required(),
                Section::make('Fees Details')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('fee_breakdown')
                            ->afterStateUpdated(fn (?array $state, Set $set) => $set('amount', ClassFeeStructureService::calculateFromFeeBreakdown($state)))
                            ->schema([
                                Select::make('fees_slab_id')
                                    ->options(function () {
                                        return FeeSlab::pluck('name', 'id');
                                    })
                                    ->prefixIcon('heroicon-o-list-bullet')
                                    ->label('Fee Slab')
                                    ->placeholder('Select fee slab')
                                    ->required(),
                                Select::make('fees_type_id')
                                    ->options(function () {
                                        return FeeType::pluck('name', 'id');
                                    })
                                    ->prefixIcon('heroicon-o-tag')
                                    ->label('Fee Type')
                                    ->placeholder('Select fee type')
                                    ->required(),
                                Select::make('frequency')
                                    ->options([
                                        'monthly' => 'Monthly',
                                        'quaterly' => 'Quarterly',
                                        'half_yearly' => 'Half yearly',
                                        'yearly' => 'Yearly',
                                    ])
                                    ->prefixIcon('heroicon-o-arrow-path')
                                    ->label('Frequency')
                                    ->placeholder('Select frequency')
                                    ->live(onBlur: true)
                                    ->required(),
                                TextInput::make('amount')
                                    ->placeholder('Enter fee amount')
                                    ->label('Amount')
                                    ->numeric()
                                    ->prefixIcon('heroicon-o-currency-rupee')
                                    ->live(onBlur: true)
                                    ->minValue(0),
                            ])
                            ->columns(4)
                            ->addActionLabel('Add New'),
                    ]),
                TextInput::make('amount')
                    ->required()
                    ->numeric()
                    ->readOnly()
                    ->prefixIcon('heroicon-o-currency-rupee')
                    ->placeholder('Calculated automatically')
                    ->afterStateHydrated(
                        fn (Get $get, Set $set) => $set(
                            'amount',
                            ClassFeeStructureService::calculateFromFeeBreakdown($get('fee_breakdown'))
                        )
                    ),

            ])
            ->columns(2);
    }
}
