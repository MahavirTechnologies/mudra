<?php

namespace Mahavirtech\Mudra\Filament\Pages;

use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Mahavirtech\Mudra\Models\AcademicSession;
use Mahavirtech\Mudra\Models\Division;
use Mahavirtech\Mudra\Models\Standard;
use Mahavirtech\Mudra\Models\Student;
use Mahavirtech\Mudra\Services\StudentPromotionService;

/**
 * @property-read Schema $form
 */
class PromoteStudents extends Page
{
    protected static ?string $title = 'Promote students';

    protected static ?string $navigationLabel = 'Promote students';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-arrow-trending-up';

    protected static string|\UnitEnum|null $navigationGroup = 'Students';

    protected static ?int $navigationSort = 5;

    protected static ?string $slug = 'students/promote';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    /**
     * @var array<int|string, string>
     */
    public array $studentPromotionOptions = [];

    public function mount(): void
    {
        $active = AcademicSession::query()->where('status', 'active')->first();

        $this->form->fill([
            'from_academic_session_id' => $active?->id,
            'from_standard_id' => null,
            'target_academic_session_id' => $active?->id,
            'to_standard_id' => null,
            'target_division_id' => null,
            'promote_student_ids' => [],
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(1)
                    ->schema([
                        Section::make('Promotion criteria')
                            ->description('Choose the current class and session to list students, then the target standard, division, and academic session for the new fee assignment.')
                            ->schema([
                                Select::make('from_academic_session_id')
                                    ->label('Current academic session')
                                    ->options(fn (): array => AcademicSession::query()
                                        ->orderByDesc('start_date')
                                        ->pluck('name', 'id')
                                        ->all())
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->live(),
                                Select::make('from_standard_id')
                                    ->label('From standard')
                                    ->options(fn (): array => Standard::query()
                                        ->orderBy('name')
                                        ->pluck('name', 'id')
                                        ->all())
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->live(),
                                Select::make('target_academic_session_id')
                                    ->label('Target academic session')
                                    ->options(fn () => AcademicSession::query()->orderByDesc('start_date')->pluck('name', 'id'))
                                    ->searchable()
                                    ->preload()
                                    ->required(),
                                Select::make('to_standard_id')
                                    ->label('To standard')
                                    ->options(fn () => Standard::query()->orderBy('name')->pluck('name', 'id'))
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(fn (Set $set) => $set('target_division_id', null)),
                                Select::make('target_division_id')
                                    ->label('Target division')
                                    ->options(function (Get $get): array {
                                        $standardId = $get('to_standard_id');
                                        if (! filled($standardId)) {
                                            return [];
                                        }

                                        return Division::query()
                                            ->where('standard_id', $standardId)
                                            ->orderBy('name')
                                            ->pluck('name', 'id')
                                            ->all();
                                    })
                                    ->searchable()
                                    ->preload()
                                    ->visible(fn (Get $get): bool => filled($get('to_standard_id'))),
                            ])
                            ->columns(2),
                        Section::make('Students')
                            ->description('Load students from the current standard and session. Uncheck anyone who should stay in the current standard for now.')
                            ->schema([
                                CheckboxList::make('promote_student_ids')
                                    ->label('Students to promote')
                                    ->options(fn (): array => $this->studentPromotionOptions)
                                    ->searchable()
                                    ->bulkToggleable()
                                    ->columns(2)
                                    ->visible(fn (): bool => $this->studentPromotionOptions !== []),
                            ]),
                    ]),
            ])
            ->statePath('data');
    }

    /**
     * @return array<int, Action>
     */
    protected function getFormActions(): array
    {
        return [
            Action::make('loadStudents')
                ->label('Load students')
                ->color('gray')
                ->action('loadStudents'),
            Action::make('promote')
                ->label('Promote selected')
                ->color('primary')
                ->submit('promote')
                ->keyBindings(['mod+s']),
        ];
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getFormContentComponent(),
            ]);
    }

    public function getFormContentComponent(): Component
    {
        return Form::make([EmbeddedSchema::make('form')])
            ->id('form')
            ->livewireSubmitHandler('promote')
            ->footer([
                Actions::make($this->getFormActions())
                    ->sticky($this->areFormActionsSticky())
                    ->key('form-actions'),
            ]);
    }

    public function loadStudents(): void
    {
        $state = $this->form->getState();
        $fromSessionId = (int) ($state['from_academic_session_id'] ?? 0);
        $fromStandardId = (int) ($state['from_standard_id'] ?? 0);

        if ($fromSessionId <= 0 || $fromStandardId <= 0) {
            Notification::make()
                ->warning()
                ->title('Select current session and standard')
                ->body('Choose the current academic session and from standard before loading students.')
                ->send();

            return;
        }

        $students = Student::query()
            ->where('academic_session_id', $fromSessionId)
            ->where('standard_id', $fromStandardId)
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'admission_number']);

        if ($students->isEmpty()) {
            $this->studentPromotionOptions = [];
            $this->form->fill(array_merge($state, ['promote_student_ids' => []]));

            Notification::make()
                ->warning()
                ->title('No students found')
                ->body('There are no active students in that standard for the selected academic session.')
                ->send();

            return;
        }

        $options = $students->mapWithKeys(fn (Student $student): array => [
            $student->id => $student->name.' · '.$student->admission_number,
        ])->all();

        $this->studentPromotionOptions = $options;

        $this->form->fill(array_merge($state, [
            'promote_student_ids' => array_map('intval', array_keys($options)),
        ]));

        $count = $students->count();

        Notification::make()
            ->success()
            ->title('Students loaded')
            ->body($count.' student'.($count === 1 ? '' : 's').' selected by default. Uncheck any who should not be promoted.')
            ->send();
    }

    public function promote(): void
    {
        $state = $this->form->getState();

        $ids = $state['promote_student_ids'] ?? [];
        if (! is_array($ids) || $ids === []) {
            Notification::make()
                ->warning()
                ->title('No students selected')
                ->body('Load students and keep at least one checked, or adjust your selection.')
                ->send();

            return;
        }

        $toStandardId = (int) ($state['to_standard_id'] ?? 0);
        $targetDivisionId = (int) ($state['target_division_id'] ?? 0);
        $targetSessionId = (int) ($state['target_academic_session_id'] ?? 0);

        if ($toStandardId <= 0 || $targetDivisionId <= 0 || $targetSessionId <= 0) {
            Notification::make()
                ->warning()
                ->title('Incomplete target')
                ->body('Select target academic session, to standard, and target division.')
                ->send();

            return;
        }

        /** @var StudentPromotionService $service */
        $service = app(StudentPromotionService::class);

        try {
            $result = $service->promote(
                $ids,
                $toStandardId,
                $targetDivisionId,
                $targetSessionId,
            );
        } catch (ModelNotFoundException) {
            Notification::make()
                ->danger()
                ->title('Invalid target division')
                ->body('Choose a division that belongs to the target standard.')
                ->send();

            return;
        }

        if ($result['missing_fee_structure']) {
            Notification::make()
                ->danger()
                ->title('Missing class fee structure')
                ->body('Create a class fee structure for the target standard and academic session before promoting.')
                ->send();

            return;
        }

        $promoted = $result['promoted'];
        $skipped = $result['skipped_duplicates'];

        if ($promoted === 0 && $skipped === []) {
            Notification::make()
                ->warning()
                ->title('Nothing to do')
                ->send();

            return;
        }

        $body = $promoted > 0
            ? 'Promoted '.$promoted.' student'.($promoted === 1 ? '' : 's').' with new fee assignments.'
            : 'No new assignments were created.';

        if ($skipped !== []) {
            $body .= ' Skipped (already had this fee structure): '.implode(', ', array_slice($skipped, 0, 10));
            if (count($skipped) > 10) {
                $body .= ' …';
            }
        }

        Notification::make()
            ->success()
            ->title('Promotion complete')
            ->body($body)
            ->send();

        $this->studentPromotionOptions = [];
        $this->form->fill(array_merge($state, [
            'promote_student_ids' => [],
        ]));
    }
}
