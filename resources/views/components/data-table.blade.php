@props(['columns', 'rows', 'actions' => []])

<div class="rounded-md border border-slate-200 bg-white shadow-sm">
    <table class="w-full text-sm text-left">
        <thead>
            <tr class="bg-slate-50">
                @foreach ($columns as $column)
                    <th class="px-4 py-3 font-medium text-slate-900 border-b border-slate-200">
                        {{ $column }}
                    </th>
                @endforeach
                @if (count($actions) > 0)
                    <th class="px-4 py-3 font-medium text-slate-900 border-b border-slate-200 text-right w-20">
                        {{ __('Aksi') }}
                    </th>
                @endif
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @foreach ($rows as $row)
                <tr class="hover:bg-slate-50 transition-colors">
                    @foreach ($columns as $column)
                        <td class="px-4 py-4 text-slate-600 border-b border-slate-200">
                            {{ $row[$column] ?? '' }}
                        </td>
                    @endforeach
                    @if (count($actions) > 0)
                        <td class="px-4 py-4 border-b border-slate-200 text-right">
                            <div class="flex items-center justify-end gap-2">
                                @foreach ($actions as $action)
                                    <a
                                        href="{{ $action['url']($row) }}"
                                        {{ $action['method'] === 'delete' ? 'onsubmit="event.preventDefault(); this.closest(\'form\').submit();"' : '' }}
                                        class="text-xs font-medium rounded-md px-3 py-1.5 transition-colors {{ $action['color'] ?? 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
                                    >
                                        {{ $action['label'] }}
                                    </a>
                                    @if ($action['method'] === 'delete')
                                        <form action="{{ $action['url']($row) }}" method="POST" class="hidden">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    @endif
                                @endforeach
                            </div>
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
</div>