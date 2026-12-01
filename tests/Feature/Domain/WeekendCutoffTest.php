<?php

use App\Domain\Ordering\Actor;
use App\Domain\Ordering\AvailabilityService;
use App\Domain\Ordering\OrderingException;
use App\Domain\Ordering\OrderService;
use App\Domain\Ordering\SlotState;
use App\Enums\OrderStatus;
use App\Enums\Role;
use App\Filament\Pages\KitchenDay;
use App\Filament\Pages\OrderingSettings;
use App\Livewire\OrderScreen;
use App\Models\User;
use App\Support\LocalTime;
use App\Support\Settings;
use Livewire\Livewire;

/*
 * Weekend orders close on Friday (Roman 2026-12-01): a meal on Saturday/Sunday — or on an extra
 * non-working date — closes on the last working day before it at the slot's normal time.
 * 2026-12-04 is a Friday.
 */

beforeEach(function () {
    lunch()->update(['cutoff_time' => '07:30:00']);
    dinner()->update(['cutoff_time' => '07:30:00']);
});

function cutoffOf(string $date, $slot = null): string
{
    return app(AvailabilityService::class)->cutoffAt($date, $slot ?? lunch())->format('Y-m-d H:i');
}

describe('cutoff', function () {
    it('closes Saturday and Sunday on Friday at the slot time; weekdays unchanged', function () {
        expect(cutoffOf('2026-12-05'))->toBe('2026-12-04 07:30')            // Sat lunch
            ->and(cutoffOf('2026-12-06', dinner()))->toBe('2026-12-04 07:30') // Sun dinner
            ->and(cutoffOf('2026-12-04'))->toBe('2026-12-04 07:30')            // Friday itself
            ->and(cutoffOf('2026-12-07'))->toBe('2026-12-07 07:30')            // Monday
            ->and(cutoffOf('2026-12-03', dinner()))->toBe('2026-12-03 07:30');
    });

    it('keeps the slot time across DST changes (local wall time)', function () {
        $service = app(AvailabilityService::class);
        // spring: Sun 29. 3. 2026 → Fri 27. 3. 07:30 CET = 06:30 UTC
        expect($service->cutoffAt('2026-03-29', lunch())->utc()->format('Y-m-d H:i'))->toBe('2026-03-27 06:30')
            // autumn: Sun 25. 10. 2026 → Fri 23. 10. 07:30 CEST = 05:30 UTC
            ->and($service->cutoffAt('2026-10-25', lunch())->utc()->format('Y-m-d H:i'))->toBe('2026-10-23 05:30')
            // the Monday after the spring change: its own day, summer time
            ->and($service->cutoffAt('2026-03-30', lunch())->utc()->format('Y-m-d H:i'))->toBe('2026-03-30 05:30');
    });

    it('goes back to the old behaviour when the setting is off', function () {
        app(Settings::class)->set(Settings::WEEKEND_CUTOFF_FRIDAY, false);

        expect(cutoffOf('2026-12-05'))->toBe('2026-12-05 07:30')
            ->and(cutoffOf('2026-12-06', dinner()))->toBe('2026-12-06 07:30');
    });

    it('closes extra non-working dates on the last working day before, chaining over weekends', function () {
        app(Settings::class)->set(Settings::NON_WORKING_DATES, ['2026-12-24', '2026-12-25', '2026-12-26', '2027-04-02', '2027-04-05']);

        expect(cutoffOf('2026-12-24'))->toBe('2026-12-23 07:30')       // Thursday holiday → Wednesday
            ->and(cutoffOf('2026-12-26'))->toBe('2026-12-23 07:30')    // Saturday after holidays → Wednesday
            ->and(cutoffOf('2026-12-27'))->toBe('2026-12-23 07:30')    // Sunday too
            ->and(cutoffOf('2026-12-28'))->toBe('2026-12-28 07:30')    // Monday: normal
            ->and(cutoffOf('2027-04-05'))->toBe('2027-04-01 07:30')    // Easter Monday → over the weekend and Good Friday → Thursday
            ->and(cutoffOf('2027-04-03'))->toBe('2027-04-01 07:30');
    });

    it('a Monday holiday closes on the previous Friday', function () {
        app(Settings::class)->set(Settings::NON_WORKING_DATES, ['2026-12-07']);

        expect(cutoffOf('2026-12-07'))->toBe('2026-12-04 07:30');
    });

    it('keeps an earlier normal cutoff (days before)', function () {
        lunch()->update(['cutoff_days_before' => 2]);
        expect(cutoffOf('2026-12-05'))->toBe('2026-12-03 07:30'); // Thursday stays Thursday

        lunch()->update(['cutoff_days_before' => 1]);
        expect(cutoffOf('2026-12-06'))->toBe('2026-12-04 07:30') // Sunday: normal Saturday → Friday
            ->and(cutoffOf('2026-12-08'))->toBe('2026-12-07 07:30'); // weekday: unchanged
    });
});

describe('ordering', function () {
    beforeEach(function () {
        $this->sat = menuItems('2026-12-05', lunch(), 2);
        $this->emp = employee();
    });

    it('lets employees order the weekend until Friday at the cutoff, then refuses', function () {
        travelToLocal('2026-12-04 07:29:00');
        expect(app(AvailabilityService::class)->for('2026-12-05', lunch())->state)->toBe(SlotState::Open);
        app(OrderService::class)->place($this->emp, $this->sat[0], Actor::employee($this->emp));

        travelToLocal('2026-12-04 07:30:00');
        expect(app(AvailabilityService::class)->for('2026-12-05', lunch())->state)->toBe(SlotState::PastCutoff)
            ->and(fn () => app(OrderService::class)->place($this->emp, $this->sat[1], Actor::employee($this->emp), acceptExtra: true))
            ->toThrow(OrderingException::class);
    });

    it('lets kitchen/admin add and cancel after the weekend cutoff with a reason only', function () {
        travelToLocal('2026-12-04 10:00:00');
        $kitchen = User::factory()->kitchen()->create();

        expect(fn () => app(OrderService::class)->place($this->emp, $this->sat[0], Actor::staff($kitchen)))->toThrow(OrderingException::class, 'povinný dôvod');
        $order = app(OrderService::class)->place($this->emp, $this->sat[0], Actor::staff($kitchen, 'Volala v piatok o 10:00'));
        expect(app(OrderService::class)->cancel($order, Actor::staff(adminUser(), 'Omyl'))->status)->toBe(OrderStatus::Cancelled);
    });
});

describe('employee screen', function () {
    it('says until when the weekend can be ordered, also in the week strip', function () {
        menuItems('2026-12-05', lunch());
        menuItems('2026-12-06', dinner());
        travelToLocal('2026-12-02 12:00:00'); // Wednesday

        $a = app(AvailabilityService::class)->for('2026-12-05', lunch());
        expect(OrderScreen::statusLabel($a, LocalTime::date('2026-12-05')))->toBe('objednávky do piatku 4. 12. 7:30')
            ->and(OrderScreen::statusLabel(app(AvailabilityService::class)->for('2026-12-02', lunch()), LocalTime::date('2026-12-02')))->toBe('uzamknuté'); // weekday after its own cutoff: unchanged

        $this->actingAs(employee(), 'employee');
        Livewire::test(OrderScreen::class)
            ->assertSee('objednávky do piatku 4. 12. 7:30')
            ->assertSee('do Pi')                                            // strip hint on Sat/Sun
            ->assertSee('Objednávky na tento deň do piatku 4. 12. 7:30.');
    });
});

describe('kitchen', function () {
    it('offers "Tlačiť piatok až nedeľa" on Friday only', function () {
        $this->actingAs(User::factory()->kitchen()->create());
        travelToLocal('2026-12-04 07:00:00');

        Livewire::test(KitchenDay::class, ['date' => '2026-12-04', 'slot' => 'obed'])->assertSee('Tlačiť piatok až nedeľa');
        Livewire::test(KitchenDay::class, ['date' => '2026-12-03', 'slot' => 'obed'])->assertDontSee('Tlačiť piatok až nedeľa');
        expect(KitchenDay::rangePrint(LocalTime::date('2026-12-04'))['url'])->toContain('od=2026-12-04')->toContain('do=2026-12-06');

        app(Settings::class)->set(Settings::NON_WORKING_DATES, ['2026-12-24', '2026-12-25']);
        expect(KitchenDay::rangePrint(LocalTime::date('2026-12-23'))['label'])->toBe('Tlačiť 23. 12. – 27. 12.');
    });

    it('prints Friday to Sunday, lunch and dinner, each list on its own page', function () {
        $this->actingAs(User::factory()->kitchen()->create());
        travelToLocal('2026-12-04 07:00:00');
        $emp = employee(['last_name' => 'Víkendová', 'first_name' => 'Vanda']);
        foreach (['2026-12-04', '2026-12-05', '2026-12-06'] as $d) {
            app(OrderService::class)->place($emp, menuItems($d, lunch())[0], Actor::employee($emp));
            app(OrderService::class)->place($emp, menuItems($d, dinner())[0], Actor::employee($emp));
        }

        $html = $this->get(route('kitchen.print-range', ['od' => '2026-12-04', 'do' => '2026-12-06']))->assertOk()->getContent();
        expect(substr_count($html, 'class="paper list-page"'))->toBe(6)
            ->and(substr_count($html, 'Víkendová'))->toBe(6)
            ->and($html)->toContain('Tlačiť (6 zoznamov)');
        $titles = ['Obed – piatok 4. 12. 2026', 'Večera – piatok 4. 12. 2026', 'Obed – sobota 5. 12. 2026',
            'Večera – sobota 5. 12. 2026', 'Obed – nedeľa 6. 12. 2026', 'Večera – nedeľa 6. 12. 2026'];
        $positions = array_map(fn ($t) => strpos($html, $t), $titles);
        expect($positions)->not->toContain(false)
            ->and($positions)->toBe(collect($positions)->sort()->values()->all()); // all six, in order

        // payroll may print too; guests may not; at most 7 days
        $this->actingAs(User::factory()->withRoles(Role::Payroll)->create())->get(route('kitchen.print-range', ['od' => '2026-12-01', 'do' => '2026-12-31']))
            ->assertOk()->assertSee('Tlačiť (14 zoznamov)');
    });
});

describe('settings', function () {
    it('saves the weekend switch and the extra non-working dates; rejects nonsense', function () {
        $this->actingAs(adminUser());

        Livewire::test(OrderingSettings::class)
            ->assertSet('weekendFriday', true)
            ->set('weekendFriday', false)
            ->set('nonWorking', "24.12.2026–26.12.2026\n6. 1. 2027")
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('nonWorking', "24.12.2026–26.12.2026\n6.1.2027");

        expect(app(Settings::class)->weekendCutoffFriday())->toBeFalse()
            ->and(app(Settings::class)->nonWorkingDates())->toBe(['2026-12-24', '2026-12-25', '2026-12-26', '2027-01-06']);

        Livewire::test(OrderingSettings::class)->set('nonWorking', "30.2.2027\nzajtra")->call('save')->assertHasErrors('nonWorking');
        expect(app(Settings::class)->nonWorkingDates())->toHaveCount(4); // unchanged
    });
});
