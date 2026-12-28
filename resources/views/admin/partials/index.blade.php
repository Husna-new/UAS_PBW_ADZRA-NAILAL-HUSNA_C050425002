@extends('layouts.admin')

@section('title', $title)

@section('content')
    <div class="flex flex-col gap-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="flex flex-col gap-1">
                <h1 class="font-headline text-headline-md text-light-primary">{{ $title }}</h1>
                <p class="font-body text-body-md text-light-on-surface-variant">{{ $description ?: 'Kelola data yang tampil pada portal Poliban.' }}</p>
            </div>
            @can('create', $modelClass)
                <a
                    href="{{ route($routeName.'.create') }}"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-accent text-on-accent font-label text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change shadow-sm shrink-0"
                >
                    <x-icon name="add" class="w-5 h-5" />
                    Tambah {{ $title }}
                </a>
            @endcan
        </div>

        @if (session('success'))
            <div role="status" class="rounded-md border border-success/30 bg-success-container px-4 py-3 font-body text-body-md text-on-success-container">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div role="alert" class="rounded-md border border-light-error/30 bg-light-error-container px-4 py-3 font-body text-body-md text-light-on-error-container">
                {{ session('error') }}
            </div>
        @endif

        <form method="GET" action="{{ route($routeName.'.index') }}" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-4 flex flex-wrap items-end gap-4">
            <div class="flex-1 min-w-[200px] flex flex-col gap-1.5">
                <label for="admin-search" class="font-label text-label-sm text-light-on-surface-variant">Cari Data</label>
                <div class="relative flex items-center">
                    <x-icon name="search" class="w-5 h-5 text-light-outline absolute left-3 pointer-events-none" />
                    <input
                        id="admin-search"
                        type="search"
                        name="q"
                        value="{{ $q }}"
                        placeholder="Cari data di tabel..."
                        class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-3.5 py-2.5 text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-2 focus:ring-light-primary-container"
                    >
                </div>
            </div>

            @foreach ($filters as $filter)
                <div class="min-w-[160px] flex flex-col gap-1.5">
                    <label for="filter-{{ $filter['name'] }}" class="font-label text-label-sm text-light-on-surface-variant">{{ $filter['label'] }}</label>
                    <select id="filter-{{ $filter['name'] }}" name="{{ $filter['name'] }}" class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary-container">
                        <option value="">Semua</option>
                        @foreach ($filter['options'] as $value => $label)
                            <option value="{{ $value }}" @selected(request()->query($filter['name']) === (string) $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            @endforeach

            <button type="submit" class="px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-tertiary transition-colors duration-state-change">
                Terapkan
            </button>
            @if ($q !== '' || collect($filters)->contains(fn (array $filter): bool => request()->filled($filter['name'])))
                <a href="{{ route($routeName.'.index') }}" class="px-4 py-2.5 rounded border border-light-outline-variant font-label text-label-lg text-light-on-surface-variant hover:border-light-primary">Reset</a>
            @endif
        </form>

        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left border-collapse">
                    <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <tr>
                            @foreach ($columns as $column)
                                <th scope="col" class="px-4 py-3 font-label text-label-sm uppercase text-light-on-surface-variant">{{ $column['label'] }}</th>
                            @endforeach
                            <th scope="col" class="px-4 py-3 font-label text-label-sm uppercase text-light-on-surface-variant text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse ($records as $record)
                            <tr class="hover:bg-light-surface-container-low">
                                @foreach ($columns as $column)
                                    @php
                                        $value = data_get($record, $column['key']);
                                        $type = $column['type'] ?? 'text';
                                    @endphp
                                    <td class="px-4 py-3.5 font-body text-body-md text-light-on-surface-variant">
                                        @if ($type === 'title')
                                            <span class="font-title text-title-md text-light-on-surface">{{ $value ?: '—' }}</span>
                                        @elseif ($type === 'badge')
                                            <x-badge :status="(string) ($value ?? '—')" />
                                        @elseif ($type === 'status')
                                            @php
                                                $active = (bool) $value;
                                                $statusLabel = $active ? ($column['true'] ?? 'Aktif') : ($column['false'] ?? 'Nonaktif');
                                            @endphp
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full font-label text-label-sm {{ $active ? 'bg-success-container text-on-success-container' : 'bg-light-error-container text-light-on-error-container' }}">{{ $statusLabel }}</span>
                                        @elseif ($type === 'date')
                                            <span class="font-mono text-mono-sm tabular-nums">{{ $value ? $format::formatDate($value) : '—' }}</span>
                                        @elseif ($type === 'number')
                                            <span class="font-mono text-mono-sm tabular-nums">{{ $value ?? '—' }}</span>
                                        @elseif ($type === 'thumb' && $value)
                                            @php
                                                $thumbUrl = $media::url((string) $value);
                                            @endphp
                                            <img src="{{ str_starts_with((string) $thumbUrl, 'http') ? $thumbUrl : asset($thumbUrl) }}" alt="" class="w-10 h-10 rounded object-cover border border-light-outline-variant">
                                        @elseif ($type === 'list' && is_array($value))
                                            <span class="line-clamp-2">{{ implode(', ', $value) ?: '—' }}</span>
                                        @else
                                            <span class="line-clamp-2 max-w-xs block">{{ filled($value) ? $value : '—' }}</span>
                                        @endif
                                    </td>
                                @endforeach
                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-3">
                                        @can('update', $record)
                                            <a href="{{ route($routeName.'.edit', $record) }}" class="font-label text-label-sm text-light-primary hover:underline">Ubah</a>
                                        @endcan
                                        @can('delete', $record)
                                            <form
                                                method="POST"
                                                action="{{ route($routeName.'.destroy', $record) }}"
                                                x-data
                                                @submit="if (! window.confirm('Hapus data ini? Tindakan ini tidak dapat dibatalkan.')) $event.preventDefault()"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-label text-label-sm text-light-error hover:underline">Hapus</button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($columns) + 1 }}" class="px-4 py-8 text-center font-body text-body-md text-light-on-surface-variant">Belum ada data yang cocok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-4 border-t border-light-outline-variant">
                <x-pagination :paginator="$records" :label="strtolower($title)" />
            </div>
        </div>
    </div>
@endsection
