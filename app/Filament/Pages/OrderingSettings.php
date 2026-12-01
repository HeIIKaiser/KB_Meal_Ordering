<?php

namespace App\Filament\Pages;

use App\Enums\NavGroup;
use App\Enums\Role;
use App\Support\NonWorkingDates;
use App\Support\Settings;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/** Global ordering settings (admin). Changes are written to the audit log. */
class OrderingSettings extends Page
{
    protected string $view = 'filament.pages.ordering-settings';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = NavGroup::Settings;

    protected static ?int $navigationSort = 30;

    protected static ?string $title = 'Nastavenia objednávania';

    protected static ?string $navigationLabel = 'Objednávanie';

    protected static ?string $slug = 'settings';

    public int|string $horizon = 14;

    /** Empty = unlimited. */
    public int|string|null $maxExtra = null;

    public ?string $company = '';

    /** 0 = no limit. */
    public int|string $kitchenDaysBack = 0;

    public bool $weekendFriday = true;

    /** One date or range per line (NonWorkingDates). */
    public ?string $nonWorking = '';

    public ?string $appName = '';

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->hasRole(Role::Admin);
    }

    public function mount(Settings $settings): void
    {
        $this->horizon = $settings->orderingHorizonDays();
        $this->maxExtra = $settings->maxExtraPerSlot() ?? '';
        $this->company = $settings->companyName() ?? '';
        $this->kitchenDaysBack = $settings->kitchenDaysBack();
        $this->weekendFriday = $settings->weekendCutoffFriday();
        $this->nonWorking = NonWorkingDates::format($settings->nonWorkingDates());
        $this->appName = $settings->appName();
    }

    public function save(Settings $settings): void
    {
        abort_unless(static::canAccess(), 403);

        $data = $this->validate([
            'horizon' => ['required', 'integer', 'min:0', 'max:90'],
            'maxExtra' => ['nullable', 'integer', 'min:0', 'max:50'],
            'company' => ['nullable', 'string', 'max:60'],
            'kitchenDaysBack' => ['required', 'integer', 'min:0', 'max:365'],
            'weekendFriday' => ['boolean'],
            'nonWorking' => ['nullable', 'string', 'max:2000'],
            'appName' => ['required', 'string', 'max:30'],
        ], [
            'horizon.*' => 'Zadajte počet dní 0 – 90.',
            'maxExtra.*' => 'Zadajte číslo 0 – 50 alebo nechajte prázdne (bez obmedzenia).',
            'company.*' => 'Názov firmy môže mať najviac 60 znakov.',
            'kitchenDaysBack.*' => 'Zadajte počet dní 0 – 365 (0 = bez obmedzenia).',
            'appName.*' => 'Zadajte názov aplikácie (najviac 30 znakov).',
        ]);

        $settings->set(Settings::ORDERING_HORIZON_DAYS, (int) $data['horizon']);
        $settings->set(Settings::MAX_EXTRA_PER_SLOT, ($data['maxExtra'] ?? '') === '' ? null : (int) $data['maxExtra']);
        $nonWorking = NonWorkingDates::parse($data['nonWorking'] ?? '');
        if ($nonWorking['errors']) {
            $this->addError('nonWorking', implode(' ', $nonWorking['errors']));

            return;
        }

        $settings->set(Settings::KITCHEN_DAYS_BACK, (int) $data['kitchenDaysBack']);
        $settings->set(Settings::WEEKEND_CUTOFF_FRIDAY, (bool) $data['weekendFriday']);
        $settings->set(Settings::NON_WORKING_DATES, $nonWorking['dates']);
        $this->nonWorking = NonWorkingDates::format($nonWorking['dates']);
        $settings->set(Settings::COMPANY_NAME, trim((string) ($data['company'] ?? ''))); // '' = deliberately no name
        $settings->set(Settings::APP_NAME, trim($data['appName']));

        Notification::make()->title('Nastavenia uložené')->success()->send();
    }
}
