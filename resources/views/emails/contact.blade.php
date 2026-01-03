<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Nouveau message de contact</title>
        <style>
            body {
                font-family: system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial, sans-serif;
                color: #111827;
            }
            .container {
                max-width: 680px;
                margin: 24px auto;
                padding: 18px;
                background: #ffffff;
                border-radius: 8px;
                border: 1px solid #eee;
            }
            h1 {
                font-size: 20px;
                margin-bottom: 8px;
            }
            .meta {
                color: #475569;
                margin-bottom: 12px;
            }
            .message {
                white-space: pre-wrap;
                color: #0f172a;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>Nouveau message de contact</h1>

            <div class="meta">
                <strong>Nom :</strong> {{ $data['name'] }}<br>
                <strong>Email :</strong> {{ $data['email'] }}
            </div>

            <div class="message">
                {!! nl2br(e($data['message'])) !!}
            </div>

            <p style="color:#64748b;margin-top:18px">
                Merci,<br>
                L'équipe AutoDrive
            </p>
        </div>
    </body>
</html>
