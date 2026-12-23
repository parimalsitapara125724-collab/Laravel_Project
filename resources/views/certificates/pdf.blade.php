<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Certificate {{ $certificate->certificate_number }}</title>
    <style>
        @page { margin: 6mm; }
        body { margin: 0; padding: 0; }
        @include('certificates._style')
    </style>
</head>
<body>
    @include('certificates.document')
</body>
</html>
