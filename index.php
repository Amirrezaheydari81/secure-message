<!doctype html>
<html lang="fa">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Secure Message</title>

    <style>
        :root {
            --bg: #0d0f14;
            --card: #151924;
            --text: #e6e6eb;
            --muted: #9aa0b3;
            --accent: #4f8cff;
            --border: #24283a;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            line-height: 1.6;
        }

        .container {
            max-width: 720px;
            padding: 20px;
            margin: auto;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 22px;
            margin-bottom: 6px;
        }

        h2 {
            font-size: 16px;
            margin-bottom: 10px;
        }

        p {
            color: var(--muted);
            font-size: 14px;
            margin-top: 0;
        }

        textarea {
            width: 100%;
            min-height: 110px;
            resize: vertical;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: #0f1320;
            color: var(--text);
            padding: 12px;
            font-size: 14px;
            outline: none;
        }

        textarea:focus {
            border-color: var(--accent);
        }

        button {
            margin-top: 12px;
            background: var(--accent);
            color: #fff;
            border: none;
            padding: 10px 16px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 14px;
        }

        button.secondary {
            background: #1e2438;
        }

        .output {
            margin-top: 12px;
            background: #0f1320;
            border: 1px dashed var(--border);
            padding: 12px;
            border-radius: 10px;
            font-size: 14px;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .copy {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .copy button {
            white-space: nowrap;
        }

        .footer {
            text-align: center;
            color: var(--muted);
            font-size: 12px;
            margin-top: 30px;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>🔐 Secure Message</h1>
        <p>ساخت پیام انسانی با رمزگذاری مخفی</p>

        <!-- Encode -->
        <div class="card">
            <h2>رمزگذاری پیام</h2>
            <form id="encodeForm">
                <textarea name="message" placeholder="پیام اصلی که فقط گیرنده باید بفهمه..."></textarea>
                <button type="submit">ساخت پیام امن</button>
            </form>

            <div id="encodedBox" style="display:none">
                <div class="copy">
                    <strong>پیام خروجی</strong>
                    <button class="secondary" onclick="copyText()">کپی</button>
                </div>
                <div id="encodedText" class="output"></div>
            </div>
        </div>

        <!-- Decode -->
        <div class="card">
            <h2>باز کردن پیام</h2>
            <form method="post" action="decode.php">
                <textarea name="text" placeholder="متن دریافتی..."></textarea>
                <button class="secondary">دیکود</button>
            </form>
        </div>

        <div class="footer">
            End-to-End • No Logs • No Storage
        </div>

    </div>

    <script>
        const form = document.getElementById('encodeForm');
        const box = document.getElementById('encodedBox');
        const out = document.getElementById('encodedText');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const fd = new FormData(form);

            const res = await fetch('encode.php', {
                method: 'POST',
                body: fd
            });

            const text = await res.text();
            out.textContent = text.trim();
            box.style.display = 'block';
        });

        function copyText() {
            navigator.clipboard.writeText(out.textContent).then(() => {
                alert('کپی شد ✅');
            });
        }
    </script>

</body>

</html>