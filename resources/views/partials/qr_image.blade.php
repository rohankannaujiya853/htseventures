{{-- Usage: @include('partials.qr_image', ['type' => 'main'|'donate', 'alt' => 'QR Code', 'style' => '...', 'class' => '']) --}}
@php
    $type = $type ?? 'main';
    $alt = $alt ?? 'QR Code';
    $class = $class ?? '';
    $style = $style ?? 'max-width:180px;width:100%;height:auto;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,0.1);object-fit:contain;';

    if ($type === 'donate') {
        $relative = 'assets/donate-army-qr-code.jpeg';
        $b64File = resource_path('qr/donate-army.b64');
        $mime = 'image/jpeg';
    } else {
        $relative = 'assets/main-account-qr-code.png';
        $b64File = resource_path('qr/main-account.b64');
        $mime = 'image/png';
    }

    $publicFile = public_path($relative);
    $docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
    $publicDir = realpath(public_path()) ?: '';
    $webPath = ($docRoot !== '' && $publicDir !== '' && $docRoot !== $publicDir)
        ? 'public/'.$relative
        : $relative;
    $assetUrl = asset($webPath);

    if (is_file($publicFile)) {
        $src = $assetUrl . '?v=' . @filemtime($publicFile);
    } elseif (is_file($b64File)) {
        $src = 'data:' . $mime . ';base64,' . trim(file_get_contents($b64File));
    } else {
        $src = $assetUrl;
    }
@endphp
<img src="{{ $src }}" alt="{{ $alt }}" class="{{ $class }}" style="{{ $style }}" loading="lazy">
