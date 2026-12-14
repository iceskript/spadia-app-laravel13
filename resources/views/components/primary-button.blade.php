<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-white transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-slate-900 focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-slate-900 text-slate-100 hover:bg-slate-800 hover:text-white px-4 py-2 ' . ($attributes->get('class') ?? '')])}} {{ $attributes->except(['class']) }}>
    {{ $slot }}
</button>
