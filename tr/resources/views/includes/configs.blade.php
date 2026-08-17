@php
    $name_prefix = Config::get('settings.name_prefix');
    $name_middle = Config::get('settings.name_middle');
    $name_suffix = Config::get('settings.name_suffix');
    $name_prefix = $name_prefix.' '.$name_middle;
@endphp