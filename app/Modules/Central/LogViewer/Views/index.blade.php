<flux:card>
    <div class="flex items-center justify-between gap-4">
        <div>
            <flux:heading size="xl">Application Logs</flux:heading>
            <flux:text class="mt-1">Recent entries from your Laravel application logs.</flux:text>
        </div>

        <div class="flex items-center gap-3">
            @can('logs.delete')
                <flux:button
                    variant="danger"
                    icon="trash"
                    wire:click="clearLogs"
                    wire:confirm="This permanently clears all Laravel log files. Do you want to continue?"
                >
                    Clear Logs
                </flux:button>
            @endcan

            <flux:button variant="primary" icon="arrow-path" wire:click="refreshLogs" wire:loading.attr="disabled">
                Refresh
            </flux:button>
        </div>
    </div>

    @if (session()->has('success'))
        <flux:callout variant="success" icon="check-circle">
            {{ session('success') }}
        </flux:callout>
    @endif

    <flux:table bleed container:class="mt-6">
        <flux:table.columns>
            <flux:table.column align="start">Level</flux:table.column>
            <flux:table.column>Date</flux:table.column>
            <flux:table.column>Message</flux:table.column>
            <flux:table.column align="end">Actions</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($logs as $index => $log)
                <flux:table.row :key="$index">
                    <!-- Level -->
                    <flux:table.cell>
                        <flux:badge size="sm" :variant="match ($log['level']) {
                            'emergency', 'alert', 'critical', 'error' => 'danger',
                            'warning' => 'warning',
                            default => 'outline',
                        }">
                            {{ strtoupper($log['level']) }}
                        </flux:badge>
                    </flux:table.cell>

                    <!-- Date -->
                    <flux:table.cell class="text-neutral-400">
                        {{ $log['date'] }}
                    </flux:table.cell>

                    <!-- Message -->
                    <flux:table.cell class="max-w-2xl text-neutral-200">
                        {{ \Illuminate\Support\Str::limit(str_replace("\n", ' ', $log['message']), 120) }}
                    </flux:table.cell>

                    <!-- Actions -->
                    <flux:table.cell align="end">
                        <flux:button size="sm" variant="ghost" icon="eye" wire:click="viewLog({{ $index }})">
                            View
                        </flux:button>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="4" class="text-center py-16">
                        <flux:icon name="document-text" class="mx-auto mb-3 size-10 text-neutral-500" />
                        <flux:heading size="sm">No log entries found</flux:heading>
                        <flux:text class="mt-1">There are no readable entries in the recent application log files.</flux:text>
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <!-- Modal -->
    <flux:modal name="log-details" wire:model="showDetails" @close="closeDetails" class="w-full max-w-4xl">
        @if ($selectedLog)
            <div class="space-y-5">
                <div>
                    <flux:heading size="lg">Log Entry</flux:heading>
                    <flux:subheading class="mt-1">{{ $selectedLog['date'] }}</flux:subheading>
                </div>

                <flux:badge :variant="match ($selectedLog['level']) {
                    'emergency', 'alert', 'critical', 'error' => 'danger',
                    'warning' => 'warning',
                    default => 'outline',
                }">
                    {{ strtoupper($selectedLog['level']) }}
                </flux:badge>

                <pre class="max-h-[55vh] overflow-auto whitespace-pre-wrap rounded-lg border border-neutral-700 bg-neutral-950 p-4 text-sm text-neutral-200">
                    {{ $selectedLog['message'] }}
                </pre>

                <div class="flex justify-end">
                    <flux:button variant="primary" wire:click="closeDetails">Close</flux:button>
                </div>
            </div>
        @endif
    </flux:modal>
</flux:card>

