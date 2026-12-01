<?php

use App\Domain\Employees\EmployeeImport;
use App\Domain\Menus\MenuImport;
use App\Domain\Tickets\FinalTicketImport;
use App\Filament\Pages\ImportMenus;
use App\Support\Spreadsheet\SheetReader;
use Illuminate\Http\UploadedFile;
use Livewire\Livewire;
use OpenSpout\Common\Entity\Cell;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Writer;

/*
 * Production log 2026-11-25: an XLSX whose first row held dates (a weekly menu with the date
 * above each day) crashed SheetReader ("DateTimeImmutable could not be converted to string").
 * Header and data cells are now converted safely; unexpected files get the normal message.
 */

beforeEach(function () {
    travelToLocal('2026-12-01 10:00:00');
    $this->actingAs(adminUser());
});

/** @param list<list<mixed>> $rows */
function headerXlsx(array $rows): string
{
    $path = tempnam(sys_get_temp_dir(), 'hdr').'.xlsx';
    $w = new Writer;
    $w->openToFile($path);
    $date = (new Style)->setFormat('dd.mm.yyyy'); // as in Excel: a formatted date cell is read back as a date
    foreach ($rows as $r) {
        $w->addRow(new Row(array_map(fn ($v) => $v instanceof DateTimeInterface ? Cell::fromValue($v, $date) : Cell::fromValue($v), $r)));
    }
    $w->close();

    return $path;
}

function kitchenWeeklyLayout(): string
{
    return headerXlsx([
        ['', new DateTimeImmutable('2026-11-23'), new DateTimeImmutable('2026-11-24'), new DateTimeImmutable('2026-11-25')],
        ['Polievka', 'Fazuľová', 'Paradajková', 'Hrachová'],
        ['Obed 1', 'Guláš', 'Rezeň', 'Rizoto'],
    ]);
}

it('converts any cell to text without throwing', function () {
    expect(SheetReader::cellText(new DateTimeImmutable('2026-11-23')))->toBe('2026-11-23')
        ->and(SheetReader::cellText(new DateTimeImmutable('2026-11-23 07:30')))->toBe('2026-11-23 07:30')
        ->and(SheetReader::cellText(12.0))->toBe('12')
        ->and(SheetReader::cellText(1.5))->toBe('1.5')
        ->and(SheetReader::cellText(7))->toBe('7')
        ->and(SheetReader::cellText(null))->toBe('')
        ->and(SheetReader::cellText(true))->toBe('1')
        ->and(SheetReader::cellText(INF))->toBe('INF');
});

it('gives the normal "Nerozpoznané stĺpce" message for a weekly layout with dates as headers', function () {
    expect(fn () => app(MenuImport::class)->preview(kitchenWeeklyLayout(), 'jedalny.xlsx'))
        ->toThrow(RuntimeException::class, 'Nerozpoznané stĺpce (v súbore: 2026-11-23, 2026-11-24, 2026-11-25)');
});

it('shows that message on the import page instead of a crash or a generic error', function () {
    $file = UploadedFile::fake()->createWithContent('jedalny.xlsx', file_get_contents(kitchenWeeklyLayout()));

    Livewire::test(ImportMenus::class)
        ->set('file', $file)
        ->call('analyze')
        ->assertHasErrors('file')
        ->assertSee('Nerozpoznané stĺpce')
        ->assertDontSee('Súbor sa nepodarilo prečítať');
});

it('reads numeric header cells', function () {
    $reader = app(SheetReader::class);
    $rows = $reader->read(headerXlsx([[2026, 1.5, 'datum'], ['a', 'b', '2026-11-23']]), 'x.xlsx');

    expect($reader->headers())->toBe(['2026', '1.5', 'datum'])
        ->and(array_map('strval', array_keys($rows[0]['values'])))->toBe(['2026', '1_5', 'datum']);
});

it('never crashes the employee or final-ticket import on date cells', function () {
    $path = headerXlsx([
        [new DateTimeImmutable('2026-11-23'), 'osobne_cislo', 'priezvisko', 'meno', 'listky'],
        ['x', new DateTimeImmutable('2026-11-24'), 'Nová', 'Eva', new DateTimeImmutable('2026-11-25')],
    ]);

    $employees = app(EmployeeImport::class)->preview($path, 'z.xlsx');
    expect($employees['rows'][0]['osobne_cislo'])->toBe('2026-11-24'); // the date became text; never an exception

    $tickets = app(FinalTicketImport::class)->preview($path, 'l.xlsx', '2026-11', adminUser());
    expect($tickets['errors'][0]['messages'])->toContain('Počet lístkov musí byť celé nezáporné číslo (je „2026-11-25“).');
});

it('still imports the templates', function () {
    $menu = tempnam(sys_get_temp_dir(), 'm').'.csv';
    file_put_contents($menu, MenuImport::templateCsv());
    expect(app(MenuImport::class)->preview($menu, 'm.csv')['errors'])->toBe([]);

    $emp = tempnam(sys_get_temp_dir(), 'e').'.csv';
    file_put_contents($emp, EmployeeImport::templateCsv());
    expect(app(EmployeeImport::class)->preview($emp, 'e.csv')['rows'])->not->toBeEmpty();

    $tickets = tempnam(sys_get_temp_dir(), 't').'.csv';
    file_put_contents($tickets, FinalTicketImport::templateCsv());
    expect(app(FinalTicketImport::class)->preview($tickets, 't.csv', '2026-11', adminUser()))->toHaveKeys(['rows', 'errors']);
});
