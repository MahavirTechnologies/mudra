<?php

namespace Mahavirtech\Mudra\Filament\Resources\FeePayments;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Mahavirtech\Mudra\Filament\Resources\FeePayments\Pages\CreateFeePayment;
use Mahavirtech\Mudra\Filament\Resources\FeePayments\Pages\EditFeePayment;
use Mahavirtech\Mudra\Filament\Resources\FeePayments\Pages\ListFeePayments;
use Mahavirtech\Mudra\Filament\Resources\FeePayments\Pages\ViewFeePayment;
use Mahavirtech\Mudra\Filament\Resources\FeePayments\Schemas\FeePaymentForm;
use Mahavirtech\Mudra\Filament\Resources\FeePayments\Schemas\FeePaymentInfolist;
use Mahavirtech\Mudra\Filament\Resources\FeePayments\Tables\FeePaymentsTable;
use Mahavirtech\Mudra\Models\FeePayment;

class FeePaymentResource extends Resource
{
    protected static ?string $model = FeePayment::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-credit-card';

    protected static string|\UnitEnum|null $navigationGroup = 'Fees Collection';

    public static function form(Schema $schema): Schema
    {
        return FeePaymentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FeePaymentsTable::configure($table);
    }

    public static function infolist(Schema $schema): Schema
    {
        return FeePaymentInfolist::configure($schema);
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
            'index' => ListFeePayments::route('/'),
            'create' => CreateFeePayment::route('/create'),
            'view' => ViewFeePayment::route('/{record}'),
            'edit' => EditFeePayment::route('/{record}/edit'),
        ];
    }
}
