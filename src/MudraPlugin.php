<?php

namespace Mahavirtech\Mudra;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\View\PanelsRenderHook;
use Mahavirtech\Mudra\Filament\Pages\PromoteStudents;
use Mahavirtech\Mudra\Filament\Pages\SchoolSettings;
use Mahavirtech\Mudra\Filament\Resources\AcademicSessions\AcademicSessionResource;
use Mahavirtech\Mudra\Filament\Resources\ClassFeeStructures\ClassFeeStructureResource;
use Mahavirtech\Mudra\Filament\Resources\Divisions\DivisionResource;
use Mahavirtech\Mudra\Filament\Resources\FeePayments\FeePaymentResource;
use Mahavirtech\Mudra\Filament\Resources\FeeSlabs\FeeSlabResource;
use Mahavirtech\Mudra\Filament\Resources\FeeTypes\FeeTypeResource;
use Mahavirtech\Mudra\Filament\Resources\Standards\StandardResource;
use Mahavirtech\Mudra\Filament\Resources\Students\StudentResource;
use Mahavirtech\Mudra\Filament\Widgets\DashboardStatsWidget;
use Mahavirtech\Mudra\Filament\Widgets\MonthlyCollectionChartWidget;
use Mahavirtech\Mudra\Filament\Widgets\RecentFeeCollectionsWidget;
use Mahavirtech\Mudra\Models\AcademicSession;
use Mahavirtech\Mudra\Services\SchoolSettingsService;

class MudraPlugin implements Plugin
{
    public function getId(): string
    {
        return 'mudra';
    }

    public function register(Panel $panel): void
    {
        $panel
            ->resources([
                AcademicSessionResource::class,
                StandardResource::class,
                DivisionResource::class,
                FeeSlabResource::class,
                FeeTypeResource::class,
                ClassFeeStructureResource::class,
                StudentResource::class,
                FeePaymentResource::class,
            ])
            ->pages([
                SchoolSettings::class,
                PromoteStudents::class,
            ])
            ->widgets([
                DashboardStatsWidget::class,
                RecentFeeCollectionsWidget::class,
                MonthlyCollectionChartWidget::class,
            ])
            ->navigationGroups([
                'Settings',
                'Class',
                'Fees Structure',
                'Students',
                'Fees Collection',
            ]);
    }

    public function boot(Panel $panel): void
    {
        $panel
            ->maxContentWidth(Width::Full)
            ->simplePageMaxContentWidth(Width::Large)
            ->unsavedChangesAlerts()
            ->databaseTransactions()
            ->collapsedSidebarWidth('9rem')
            ->sidebarWidth('15rem')
            ->sidebarCollapsibleOnDesktop()
            ->databaseNotifications()
            ->brandName(fn (): string => app(SchoolSettingsService::class)->getSchoolName())
            ->brandLogo(fn (): ?string => app(SchoolSettingsService::class)->getLogoUrl())
            ->darkModeBrandLogo(fn (): ?string => app(SchoolSettingsService::class)->getLogoUrl())
            ->brandLogoHeight('2.5rem')
            ->colors(fn (): array => [
                'primary' => Color::hex(app(SchoolSettingsService::class)->getPanelColor()),
            ])
            ->renderHook(
                PanelsRenderHook::GLOBAL_SEARCH_BEFORE,
                fn () => view('mudra::filament.components.topbar-center-info', [
                    'activeAcademicSession' => AcademicSession::query()
                        ->where('status', 'active')
                        ->value('name'),
                ]),
            );
    }

    public static function make(): static
    {
        return app(static::class);
    }
}
