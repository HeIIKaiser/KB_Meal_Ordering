<x-filament-panels::page>
    <x-filament::section>
        <form wire:submit="save" class="grid max-w-xl gap-6">
            <label class="grid gap-1">
                <span class="text-sm font-semibold">Názov aplikácie</span>
                <x-filament::input.wrapper :valid="! $errors->has('appName')">
                    <x-filament::input type="text" maxlength="30" wire:model="appName" placeholder="napr. KBZ" />
                </x-filament::input.wrapper>
                <span class="text-sm text-gray-500">Názov pod ikonou na ploche telefónu, v hlavičke aplikácie a v návode na prístupových listoch. Na telefóne sa zmestí asi 12 znakov. Už nainštalované ikony sa premenujú, keď si ich zamestnanec znova pridá na plochu.</span>
                @error('appName') <span class="text-sm text-danger-600">{{ $message }}</span> @enderror
            </label>

            <label class="grid gap-1">
                <span class="text-sm font-semibold">Názov firmy</span>
                <x-filament::input.wrapper :valid="! $errors->has('company')">
                    <x-filament::input type="text" maxlength="60" wire:model="company" placeholder="napr. KB SPA" />
                </x-filament::input.wrapper>
                <span class="text-sm text-gray-500">Zobrazí sa na prístupových listoch, na prihlasovacej stránke, pri ikone aplikácie a v aplikácii na overovanie (2FA). Prázdne = bez názvu.</span>
                @error('company') <span class="text-sm text-danger-600">{{ $message }}</span> @enderror
            </label>

            <label class="grid gap-1">
                <span class="text-sm font-semibold">Objednávať vopred (dní)</span>
                <x-filament::input.wrapper :valid="! $errors->has('horizon')">
                    <x-filament::input type="number" min="0" max="90" wire:model="horizon" />
                </x-filament::input.wrapper>
                <span class="text-sm text-gray-500">Koľko dní dopredu môžu zamestnanci objednávať (napr. 14).</span>
                @error('horizon') <span class="text-sm text-danger-600">{{ $message }}</span> @enderror
            </label>

            <label class="grid gap-1">
                <span class="text-sm font-semibold">Max. počet dokupovaných jedál (6 €) na jedlo a deň</span>
                <x-filament::input.wrapper :valid="! $errors->has('maxExtra')">
                    <x-filament::input type="number" min="0" max="50" wire:model="maxExtra" placeholder="bez obmedzenia" />
                </x-filament::input.wrapper>
                <span class="text-sm text-gray-500">Okrem zamestnaneckej stravy. Prázdne = bez obmedzenia (predvolené), 0 = extra sa nedá objednať.</span>
                @error('maxExtra') <span class="text-sm text-danger-600">{{ $message }}</span> @enderror
            </label>

            <label class="flex items-start gap-3">
                <input type="checkbox" wire:model="weekendFriday" class="mt-1 rounded">
                <span class="grid gap-1">
                    <span class="text-sm font-semibold">Víkendové objednávky uzatvárať v piatok</span>
                    <span class="text-sm text-gray-500">Obed a večera na sobotu a nedeľu sa dajú objednať len do piatku, v rovnakom čase ako piatkové (napr. sobotný obed aj nedeľná večera do piatku 7:30). Zamestnanci to vidia pri víkendových dňoch.</span>
                </span>
            </label>

            <label class="grid gap-1">
                <span class="text-sm font-semibold">Ďalšie nepracovné dni</span>
                <textarea wire:model="nonWorking" rows="4" class="rounded-lg border-gray-300 text-sm dark:border-white/10 dark:bg-gray-900" placeholder="24.12.2026–26.12.2026&#10;6.1.2027"></textarea>
                <span class="text-sm text-gray-500">Jeden dátum alebo rozsah na riadok. Jedlá sa v tieto dni podávajú, ale objednávky na ne sa uzavrú v posledný pracovný deň pred nimi v obvyklom čase (napr. sviatok v pondelok → v piatok). Ak sa v daný deň nevarí, použite <em>Uzavreté dni</em>.</span>
                @error('nonWorking') <span class="text-sm text-danger-600">{{ $message }}</span> @enderror
            </label>

            <label class="grid gap-1">
                <span class="text-sm font-semibold">Kuchyňa: pridávať a rušiť objednávky najviac dní dozadu</span>
                <x-filament::input.wrapper :valid="! $errors->has('kitchenDaysBack')">
                    <x-filament::input type="number" min="0" max="365" wire:model="kitchenDaysBack" />
                </x-filament::input.wrapper>
                <span class="text-sm text-gray-500">Kuchyňa môže objednať alebo zrušiť jedlo za zamestnanca (po uzávierke s dôvodom). 0 = bez obmedzenia (predvolené). Administrátor nie je obmedzený; uzavreté mesiace sa nedajú meniť nikdy.</span>
                @error('kitchenDaysBack') <span class="text-sm text-danger-600">{{ $message }}</span> @enderror
            </label>

            <p class="text-sm text-gray-500">
                Čas uzávierky pre obed a večeru nastavíte v časti
                <a class="font-semibold text-primary-600 underline" href="{{ \App\Filament\Resources\MealSlots\MealSlotResource::getUrl() }}">Jedlá a uzávierky</a>,
                ceny v časti <a class="font-semibold text-primary-600 underline" href="{{ \App\Filament\Resources\Prices\PriceResource::getUrl() }}">Ceny</a>.
            </p>

            <div><x-filament::button type="submit">Uložiť</x-filament::button></div>
        </form>
    </x-filament::section>
</x-filament-panels::page>
