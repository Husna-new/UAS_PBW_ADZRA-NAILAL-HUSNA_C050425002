@extends('layouts.admin')

@section('title', ($record ? 'Ubah ' : 'Tambah ').$title)

@section('content')
    @php
        $isEdit = $record !== null;
        $hasFile = collect($fields)->contains(fn (array $field): bool => in_array($field['type'] ?? 'text', ['image'], true));
        $inputClass = 'w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-2 focus:ring-light-primary-container';
        $labelClass = 'font-label text-label-lg text-light-on-surface';
    @endphp

    <div class="flex flex-col gap-6 max-w-4xl">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="flex flex-col gap-1">
                <h1 class="font-headline text-headline-md text-light-primary">{{ $isEdit ? 'Ubah' : 'Tambah' }} {{ $title }}</h1>
                <p class="font-body text-body-md text-light-on-surface-variant">{{ $description ?: 'Lengkapi formulir berikut dengan data yang valid.' }}</p>
            </div>
            <a href="{{ route($routeName.'.index') }}" class="inline-flex items-center gap-1 font-label text-label-lg text-light-primary hover:underline">
                <x-icon name="arrow-left" class="w-4 h-4" />
                Kembali ke Daftar
            </a>
        </div>

        @if ($errors->any())
            <div role="alert" class="rounded-md border border-light-error/30 bg-light-error-container px-4 py-3 flex flex-col gap-1">
                <span class="font-label text-label-lg text-light-on-error-container">Periksa kembali isian berikut:</span>
                <ul class="list-disc pl-5 font-body text-body-md text-light-on-error-container">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            method="POST"
            action="{{ $isEdit ? route($routeName.'.update', $record) : route($routeName.'.store') }}"
            @if ($hasFile) enctype="multipart/form-data" @endif
            class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md shadow-xs p-5 lg:p-6 flex flex-col gap-5"
        >
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                @foreach ($fields as $field)
                    @php
                        $name = $field['name'];
                        $type = $field['type'] ?? 'text';
                        $raw = old($name, $record?->{$name} ?? $defaults[$name] ?? null);
                        $full = ($field['full'] ?? false) || in_array($type, ['textarea', 'image', 'lines', 'stats', 'json'], true);
                        $required = $field['required'] ?? false;
                    @endphp

                    @if ($type === 'hidden')
                        <input type="hidden" name="{{ $name }}" value="{{ $raw }}">
                        @continue
                    @endif

                    <div class="flex flex-col gap-1.5 {{ $full ? 'lg:col-span-2' : '' }}">
                        @if ($type !== 'checkbox')
                            <label for="field-{{ $name }}" class="{{ $labelClass }}">
                                {{ $field['label'] }}
                                @if ($required) <span class="text-light-error" aria-hidden="true">*</span> @endif
                            </label>
                        @endif

                        @if ($type === 'textarea')
                            <textarea
                                id="field-{{ $name }}"
                                name="{{ $name }}"
                                rows="{{ $field['rows'] ?? 4 }}"
                                placeholder="{{ $field['placeholder'] ?? '' }}"
                                @if ($required) required @endif
                                class="{{ $inputClass }}"
                            >{{ is_string($raw) ? $raw : '' }}</textarea>
                        @elseif ($type === 'select')
                            <select
                                id="field-{{ $name }}"
                                name="{{ $name }}"
                                @if ($required) required @endif
                                class="{{ $inputClass }}"
                            >
                                @if (! $required)
                                    <option value="">— Pilih —</option>
                                @endif
                                @foreach ($field['options'] as $optionValue => $optionLabel)
                                    <option value="{{ $optionValue }}" @selected((string) $raw === (string) $optionValue)>{{ $optionLabel }}</option>
                                @endforeach
                            </select>
                        @elseif ($type === 'checkbox')
                            <input type="hidden" name="{{ $name }}" value="0">
                            <label for="field-{{ $name }}" class="inline-flex items-center gap-2.5 cursor-pointer">
                                <input
                                    id="field-{{ $name }}"
                                    type="checkbox"
                                    name="{{ $name }}"
                                    value="1"
                                    @checked((bool) $raw)
                                    class="w-5 h-5 rounded border-light-outline-variant text-light-primary focus:ring-light-primary-container"
                                >
                                <span class="{{ $labelClass }}">{{ $field['label'] }}</span>
                            </label>
                        @elseif ($type === 'image')
                            @if ($raw)
                                @php
                                    $previewUrl = $media::url((string) $raw);
                                @endphp
                                <img
                                    src="{{ str_starts_with((string) $previewUrl, 'http') ? $previewUrl : asset($previewUrl) }}"
                                    alt="Pratinjau {{ $field['label'] }}"
                                    class="w-28 h-20 rounded object-cover border border-light-outline-variant mb-1"
                                >
                            @endif
                            <input
                                id="field-{{ $name }}"
                                type="file"
                                name="{{ $name }}"
                                accept="image/jpg,image/jpeg,image/png,image/webp"
                                class="{{ $inputClass }}"
                            >
                        @elseif ($type === 'lines' || $type === 'stats')
                            @php
                                if (is_array($raw)) {
                                    $textValue = $type === 'stats'
                                        ? collect($raw)->map(fn (array $row): string => ($row['value'] ?? '').'|'.($row['label'] ?? ''))->implode("\n")
                                        : implode("\n", $raw);
                                } else {
                                    $textValue = (string) ($raw ?? '');
                                }
                            @endphp
                            <textarea
                                id="field-{{ $name }}"
                                name="{{ $name }}"
                                rows="4"
                                placeholder="{{ $field['placeholder'] ?? ($type === 'stats' ? '142|Mitra Industri Aktif' : 'Satu item per baris') }}"
                                class="{{ $inputClass }} font-mono text-mono-sm"
                            >{{ $textValue }}</textarea>
                        @elseif ($type === 'json')
                            @php
                                $textValue = is_array($raw) ? json_encode($raw, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : (string) ($raw ?? '');
                            @endphp
                            <textarea
                                id="field-{{ $name }}"
                                name="{{ $name }}"
                                rows="5"
                                placeholder='{"facts": [{"label": "...", "value": "..."}]}'
                                class="{{ $inputClass }} font-mono text-mono-sm"
                            >{{ $textValue }}</textarea>
                        @else
                            <input
                                id="field-{{ $name }}"
                                type="{{ $type }}"
                                name="{{ $name }}"
                                value="{{ is_scalar($raw) ? $raw : '' }}"
                                placeholder="{{ $field['placeholder'] ?? '' }}"
                                @if ($required) required @endif
                                @if (isset($field['min'])) min="{{ $field['min'] }}" @endif
                                @if (isset($field['max'])) max="{{ $field['max'] }}" @endif
                                @if (isset($field['step'])) step="{{ $field['step'] }}" @endif
                                class="{{ $inputClass }}"
                            >
                        @endif

                        @if (! empty($field['hint']))
                            <p class="font-body text-label-sm text-light-on-surface-variant">{{ $field['hint'] }}</p>
                        @endif
                        @error($name)
                            <p class="font-body text-label-sm text-light-error">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach
            </div>

            <div class="pt-4 border-t border-light-outline-variant flex flex-wrap items-center gap-3">
                <button type="submit" class="px-5 py-2.5 rounded bg-accent text-on-accent font-label text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change shadow-sm">
                    Simpan {{ $title }}
                </button>
                <button type="reset" class="px-5 py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:border-light-primary transition-colors duration-state-change">
                    Atur Ulang
                </button>
                <a href="{{ route($routeName.'.index') }}" class="px-4 py-2.5 font-label text-label-lg text-light-on-surface-variant hover:text-light-primary hover:underline">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
