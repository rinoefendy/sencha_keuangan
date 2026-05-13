@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'sencha-field-input rounded-md']) }}>
