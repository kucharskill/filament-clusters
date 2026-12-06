@php
    use Filament\Forms\Components\Select;
    use Filament\Forms\Components\TextInput;

    $hasLabelTarget = ($field instanceof TextInput)
        || ($field instanceof Select && $field->isNative() && ! $field->isSearchable() && ! $field->isMultiple());
    $label = $hasLabelTarget ? $field->getLabel() : null;
    $input = $hasLabelTarget ? $field->getExtraInputAttributeBag() : null;
@endphp

<div>
    @if (filled($label) && blank($input->get('aria-label')) && blank($input->get('aria-labelledby')))
        <label for="{{ $field->getId() }}" class="sr-only">{{ $label }}</label>
    @endif
    {{ $slot }}
</div>
