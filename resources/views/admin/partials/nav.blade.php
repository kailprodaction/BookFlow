@php($active = request()->route()->getName())
<div class="mb-6 flex flex-wrap gap-2 border-b border-slate-200 pb-3 text-sm">
    @php
        $tabs = [
            'admin.dashboard' => ['Dashboard', route('admin.dashboard')],
            'admin.services.index' => ['Services', route('admin.services.index')],
            'admin.specialists.index' => ['Specialists', route('admin.specialists.index')],
            'admin.days-off.index' => ['Days off', route('admin.days-off.index')],
        ];
    @endphp
    @foreach ($tabs as $name => [$label, $url])
        <a href="{{ $url }}"
           class="rounded-md px-3 py-1.5 {{ str_starts_with($active, $name) ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
            {{ $label }}
        </a>
    @endforeach
</div>
