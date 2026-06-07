<?php

namespace Mahavirtech\Mudra\Filament\Pages;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Mahavirtech\Mudra\Services\SchoolSettingsService;

/**
 * @property-read Schema $form
 */
class SchoolSettings extends Page
{
    protected static ?string $title = 'School Settings';

    protected static ?string $navigationLabel = 'School Settings';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-building-office-2';

    protected static string|\UnitEnum|null $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'settings/school';

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(app(SchoolSettingsService::class)->all());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(1)
                    ->schema([
                        Section::make('Branding')
                            ->description('Manage the school identity used across the admin panel.')
                            ->schema([
                                TextInput::make('school_name')
                                    ->label('School Name')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('tagline')
                                    ->maxLength(255),
                                FileUpload::make('logo')
                                    ->label('School Logo')
                                    ->image()
                                    ->disk('public')
                                    ->directory('school-settings')
                                    ->visibility('public')
                                    ->imageEditor()
                                    ->helperText('The uploaded file path is stored in JSON.'),
                                ColorPicker::make('panel_color')
                                    ->label('Panel Color')
                                    ->hex()
                                    ->required(),
                            ])
                            ->columns(2),
                        Section::make('Contact Information')
                            ->schema([
                                TextInput::make('phone')
                                    ->tel()
                                    ->maxLength(30),
                                TextInput::make('email')
                                    ->email()
                                    ->maxLength(255),
                                TextInput::make('website')
                                    ->url()
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                                Textarea::make('address')
                                    ->rows(4)
                                    ->columnSpanFull(),
                                TextInput::make('city')
                                    ->maxLength(150),
                                TextInput::make('state')
                                    ->maxLength(150),
                                TextInput::make('postal_code')
                                    ->label('Postal Code')
                                    ->maxLength(20),
                            ])
                            ->columns(3),
                        Section::make('Additional Information')
                            ->schema([
                                TextInput::make('principal_name')
                                    ->label('Principal Name')
                                    ->maxLength(255),
                                TextInput::make('school_code')
                                    ->label('School Code')
                                    ->maxLength(100),
                                Textarea::make('footer_note')
                                    ->label('Footer Note')
                                    ->rows(3)
                                    ->columnSpanFull(),
                            ])
                            ->columns(2),
                    ]),
            ])
            ->statePath('data');
    }

    /**
     * @return array<Action | ActionGroup>
     */
    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Settings')
                ->submit('save')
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
            ->livewireSubmitHandler('save')
            ->footer([
                Actions::make($this->getFormActions())
                    ->sticky($this->areFormActionsSticky())
                    ->key('form-actions'),
            ]);
    }

    public function save(): void
    {
        $settings = app(SchoolSettingsService::class)->save($this->form->getState());

        $this->form->fill($settings);

        Notification::make()
            ->success()
            ->title('School settings saved')
            ->body('Your school configuration has been written to the JSON settings file.')
            ->send();
    }
}
