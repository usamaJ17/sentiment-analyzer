<div>
    <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Sentiment Analyzer</h1>

    <div class="mt-4">
        <form wire:submit.prevent="analyze">
            <flux:input wire:model="sentence" placeholder="Enter a sentence...">
                <x-slot name="iconTrailing">
                    <flux:button type="submit" variant="subtle" icon="paper-airplane" size="sm" class="-mr-1" />
                </x-slot>
            </flux:input>
        </form>

        @if ($result)
        <div class="mt-4">
            <p class="text-gray-900 dark:text-white">Result: <span class="font-semibold">{{ $result }}</span></p>
        </div>
        @endif
    </div>

    {{-- Added mt-12 here for more space between Input and History section --}}
    <div class="mt-12">
        
        {{-- Added mb-6 here for more space between Heading and Table --}}
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">History</h2>

        <div class="w-full overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800">
            <table class="w-full divide-y divide-gray-200 dark:divide-gray-800 text-left text-sm">
                <thead class="bg-gray-50 dark:bg-white/5">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                            Sentence
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                            Result
                        </th>
                        <th scope="col" class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                            Date
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800 bg-white dark:bg-transparent">
                    @foreach ($history as $item)
                    <tr class="hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
                        <td class="px-4 py-3 font-medium text-gray-900 dark:text-white whitespace-nowrap">
                            {{ $item->sentence }}
                        </td>
                        <td class="px-4 py-3 text-gray-500 dark:text-gray-400 whitespace-nowrap">
                            <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset {{ $item->result === 'Positive' ? 'bg-green-50 text-green-700 ring-green-600/20 dark:bg-green-400/10 dark:text-green-400 dark:ring-green-400/20' : 'bg-gray-50 text-gray-600 ring-gray-500/10 dark:bg-gray-400/10 dark:text-gray-400 dark:ring-gray-400/20' }}">
                                {{ $item->result }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-500 dark:text-gray-400 whitespace-nowrap">
                            {{ $item->created_at->format('M d, Y H:i') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>