@props([
    'label' => '',
    'name',
    'options' => [],
    'selected' => [],
    'multiple' => false,
    'placeholder' => 'Select an option',
    'select2' => false,
])

@php
    use Illuminate\Support\Str;

    $fieldId = $attributes->get('id') ?? Str::slug($name, '_');
    $hasError = $errors->has($name);

    $isReadOnly = $attributes->get('readonly');
    $isDisabled = $attributes->get('disabled');
    $isNonInteractive = $isReadOnly || $isDisabled;

    // Kelas dasar
    $baseClass =
        'shadow-theme-xs min-h-11 w-full appearance-none rounded-lg px-4 py-2.5 pr-11 text-sm focus:ring-3 focus:outline-hidden';
    // Background tergantung kondisi
    $bgClass = $isNonInteractive ? 'bg-gray-100 dark:bg-gray-800' : 'bg-transparent dark:bg-gray-900';
    // Border tergantung error
    $borderClass = $hasError
        ? 'border border-error-300 focus:border-error-300 focus:ring-error-500/10 dark:border-error-700 dark:focus:border-error-800'
        : 'border border-gray-300 focus:border-brand-300 focus:ring-brand-500/10 dark:border-gray-700 dark:focus:border-brand-800';
    // Cursor jika readonly/disabled
    $nonInteractiveClass = $isNonInteractive
        ? 'cursor-not-allowed text-gray-600 dark:text-gray-400 placeholder:text-gray-600 dark:placeholder:text-white/90'
        : 'text-gray-800 dark:text-white/90 placeholder:text-gray-400 dark:placeholder:text-white/90';
    // Ada atribut select2
    $hasSelect2 = $select2 ? 'select2' : '';
    // Gabungkan semua class
    $fieldClass = implode(' ', [$baseClass, $bgClass, $borderClass, $nonInteractiveClass, $hasSelect2]);
    // Nama field untuk multiple
    $fieldName = $multiple ? $name . '[]' : $name;
@endphp

@if ($label)
    <div class="space-y-1">
        <label for="{{ $fieldId }}" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            {{ $label }}
        </label>
@endif

<div class="relative z-20">
    <select id="{{ $fieldId }}" name="{{ $fieldName }}" {{ $attributes->merge(['class' => $fieldClass]) }}
        @if ($multiple) multiple @endif>
        <option value="">{{ $placeholder }}</option>
        @foreach ($options as $key => $value)
            <option value="{{ $key }}" @selected(is_array($selected) ? in_array($key, $selected) : $selected == $key)
                class="text-gray-700 dark:bg-gray-900 dark:text-gray-400">
                {{ $value }}
            </option>
        @endforeach
    </select>

    @if (!$multiple && !$select2)
        <span
            class="pointer-events-none absolute top-1/2 right-4 z-30 -translate-y-1/2 text-gray-500 dark:text-gray-400">
            <svg class="stroke-current" width="20" height="20" viewBox="0 0 20 20" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <path d="M4.79175 7.396L10.0001 12.6043L15.2084 7.396" stroke="" stroke-width="1.5"
                    stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </span>
    @endif
</div>

@error($name)
    <span class="text-theme-xs text-error-500">{{ $message }}</span>
@enderror

@if ($label)
    </div>
@endif

@if ($select2)
    @push('styles')
        <style>
            /* Select2 Dark Mode */
            body.dark .select2-container--default .select2-selection--single,
            body.dark .select2-container--default .select2-selection--multiple {
                background-color: #111827 !important;
                /* bg-gray-900 */
                border-color: #374151 !important;
                /* border-gray-700 */
                color: #f9fafb !important;
                /* text-white */
            }

            body.dark .select2-container--default .select2-selection--single .select2-selection__rendered,
            body.dark .select2-container--default .select2-selection--multiple .select2-selection__rendered {
                color: rgba(255, 255, 255, 0.9) !important;
            }

            body.dark .select2-container--default .select2-selection--single .select2-selection__placeholder,
            body.dark .select2-container--default .select2-selection--multiple .select2-selection__placeholder {
                color: rgba(255, 255, 255, 0.6) !important;
            }

            body.dark .select2-dropdown {
                background-color: #111827 !important;
                /* bg-gray-900 */
                border-color: #374151 !important;
                /* border-gray-700 */
            }

            body.dark .select2-container--default .select2-results__option {
                background-color: #111827 !important;
                color: rgba(255, 255, 255, 0.9) !important;
            }

            body.dark .select2-container--default .select2-results__option--highlighted[aria-selected] {
                background-color: #1f2937 !important;
                /* bg-gray-800 */
                color: #fff !important;
            }

            body.dark .select2-container--default .select2-results__option[aria-selected=true] {
                background-color: #374151 !important;
                /* bg-gray-700 */
            }

            body.dark .select2-container--default .select2-search--dropdown .select2-search__field {
                background-color: #1f2937 !important;
                /* bg-gray-800 */
                border-color: #374151 !important;
                /* border-gray-700 */
                color: rgba(255, 255, 255, 0.9) !important;
            }

            body.dark .select2-container--default .select2-selection--multiple .select2-selection__choice {
                background-color: #374151 !important;
                /* bg-gray-700 */
                border-color: #4b5563 !important;
                /* border-gray-600 */
                color: #fff !important;
            }

            body.dark .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
                color: rgba(255, 255, 255, 0.7) !important;
            }

            body.dark .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
                color: #fff !important;
            }

            body.dark .select2-container--default.select2-container--focus .select2-selection--single,
            body.dark .select2-container--default.select2-container--focus .select2-selection--multiple {
                border-color: #4f46e5 !important;
                /* border-brand-600 */
            }

            body.dark .select2-container--default .select2-selection--single .select2-selection__arrow b {
                border-color: rgba(255, 255, 255, 0.7) transparent transparent transparent !important;
            }

            body.dark .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b {
                border-color: transparent transparent rgba(255, 255, 255, 0.7) transparent !important;
            }
        </style>
    @endpush
@endif
