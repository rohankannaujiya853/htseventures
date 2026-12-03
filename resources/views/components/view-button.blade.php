@props(['title', 'fields' => [], 'link' => null, 'linkLabel' => 'Open file'])
@php
    $clean = [];
    foreach ($fields as $label => $value) {
        $clean[$label] = ($value === null || $value === '') ? '-' : (string) $value;
    }
@endphp
<button {{ $attributes->merge(['type' => 'button', 'class' => 'btn btn-sm btn-dark js-view-detail']) }}
    data-title="{{ $title }}"
    data-fields='@json($clean)'
    @if($link) data-link="{{ $link }}" data-link-label="{{ $linkLabel }}" @endif>View</button>
