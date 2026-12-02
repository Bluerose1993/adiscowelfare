<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $status }} | Adisadel Welfare Portal</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; background: #f0f7f5; color: #172033; font: 1rem/1.55 system-ui, sans-serif; }
        main { width: min(100%, 480px); padding: clamp(24px, 7vw, 48px); background: #fff; border-top: 6px solid #0f766e; border-radius: 16px; box-shadow: 0 18px 50px #17365d16; }
        .brand { margin: 0; color: #115e59; font-weight: 700; }
        h1 { margin: .6rem 0; font-size: 2rem; line-height: 1.2; }
        a { display: inline-block; margin-top: 1rem; padding: .65rem 1rem; border-radius: 8px; background: #115e59; color: white; font-weight: 650; text-decoration: none; }
        a:focus-visible { outline: 3px solid #172033; outline-offset: 4px; }
    </style>
</head>
<body>
    <main>
        <p class="brand">Adisadel Welfare Portal</p>
        <h1>Error {{ $status }}</h1>
        <p>{{ $message }}</p>
        <a href="{{ url('/') }}">Return to portal</a>
    </main>
</body>
</html>
