<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Edel Bot</title>
    <link rel="icon" href="{{ asset('edelbot-mark.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/edelbot.css') }}?v={{ filemtime(public_path('css/edelbot.css')) }}">
</head>
<body class="kb-landing">
    <span class="kb-brand"><i>E</i>Edel Bot</span>
    <a class="kb-btn is-primary" href="{{ url('/admin') }}">Open the admin panel</a>
</body>
</html>
