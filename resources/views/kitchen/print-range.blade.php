<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Zoznamy {{ $from->format('j. n.') }} – {{ $to->format('j. n. Y') }}</title>
    {{-- Several daily lists, each meal on its own page (e.g. Friday – Sunday before the weekend). --}}
    <style>
        body { margin: 0; background: #e7e5e4; }
        .toolbar { font-family: system-ui, sans-serif; padding: 10px 16px; background: #047857; color: #fff; display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
        .toolbar button, .toolbar a { font: inherit; font-weight: 700; background: #fff; color: #047857; border: 0; border-radius: 8px; padding: 8px 16px; text-decoration: none; cursor: pointer; }
        .paper { width: 192mm; margin: 12px auto; padding: 10mm 9mm; background: #fff; box-shadow: 0 1px 4px rgba(0,0,0,.2); }
        .list-page + .list-page { break-before: page; page-break-before: always; }
        @media print { body { background: #fff; } .toolbar { display: none; } .paper { width: auto; margin: 0; padding: 0; box-shadow: none; } }
    </style>
</head>
<body>
    <div class="toolbar">
        <button type="button" onclick="window.print()">Tlačiť ({{ count($sheets) }} {{ count($sheets) === 1 ? 'zoznam' : (count($sheets) < 5 ? 'zoznamy' : 'zoznamov') }})</button>
        <span>{{ \App\Support\SlovakDate::day($from) }} {{ $from->format('j. n.') }} – {{ \App\Support\SlovakDate::day($to) }} {{ $to->format('j. n. Y') }}, každé jedlo na samostatnej strane</span>
        <a href="javascript:window.close()">Zavrieť</a>
    </div>
    @foreach ($sheets as $o)
        <div class="paper list-page">
            @include('kitchen.sheet', ['o' => $o])
        </div>
    @endforeach
    @if ($autoPrint)
        <script>window.addEventListener('load', () => setTimeout(() => window.print(), 150));</script>
    @endif
</body>
</html>
