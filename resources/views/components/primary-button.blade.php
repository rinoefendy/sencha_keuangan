<button {{ $attributes->merge(['type' => 'submit', 'class' => 'sencha-btn sencha-btn-primary inline-flex items-center px-4 py-2 border border-transparent text-sm focus:outline-none focus:ring-2 focus:ring-sky-500/50 focus:ring-offset-2 focus:ring-offset-slate-900 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
