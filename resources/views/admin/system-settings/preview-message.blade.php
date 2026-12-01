<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pratinjau</title>
    <style>
        body { margin: 0; padding: 16px; font-family: system-ui, -apple-system, "Segoe UI", sans-serif; background: #f8fafc; color: #0f172a; }
        .kotak { max-width: 520px; margin: 24px auto; padding: 16px; border-radius: 12px; border: 1px solid #fcd34d; background: #fffbeb; }
        .judul { margin: 0 0 8px; font-size: 14px; font-weight: 800; color: #78350f; }
        ul { margin: 0; padding-left: 18px; font-size: 13px; line-height: 1.5; color: #92400e; }
        p { margin: 0; font-size: 13px; line-height: 1.5; color: #92400e; }
    </style>
</head>
<body>
    <div class="kotak" role="alert">
        <p class="judul">{{ $title }}</p>
        @if (count($messages) > 1)
            <ul>
                @foreach ($messages as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        @else
            <p>{{ $messages[0] ?? '' }}</p>
        @endif
    </div>
</body>
</html>
