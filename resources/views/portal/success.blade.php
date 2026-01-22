<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connected - ChapChap Internet</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            width: 100%;
            background: white;
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            text-align: center;
        }

        .success-icon {
            font-size: 4em;
            margin-bottom: 20px;
            animation: bounce 0.6s ease-in-out;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        h1 {
            color: #28a745;
            font-size: 2.2em;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #666;
            font-size: 1.1em;
            margin-bottom: 30px;
        }

        .package-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .package-info h2 {
            font-size: 1.3em;
            margin-bottom: 15px;
        }

        .info-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            text-align: left;
            margin-bottom: 10px;
        }

        .info-row:last-child {
            margin-bottom: 0;
        }

        .info-item {
            background: rgba(255, 255, 255, 0.1);
            padding: 12px;
            border-radius: 8px;
        }

        .info-label {
            font-size: 0.85em;
            opacity: 0.9;
            display: block;
            margin-bottom: 4px;
        }

        .info-value {
            font-size: 1.1em;
            font-weight: 600;
        }

        .time-display {
            font-size: 1.3em;
            font-weight: bold;
            color: #667eea;
            margin: 15px 0;
        }

        .actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            padding: 14px 24px;
            font-size: 1em;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #f0f0f0;
            color: #333;
        }

        .btn-secondary:hover {
            background: #e0e0e0;
        }

        .status-badge {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .tips {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            text-align: left;
            margin-top: 30px;
            border-left: 4px solid #667eea;
        }

        .tips h3 {
            color: #333;
            margin-bottom: 10px;
            font-size: 1em;
        }

        .tips ul {
            list-style: none;
            color: #666;
            font-size: 0.9em;
        }

        .tips li {
            margin-bottom: 8px;
            padding-left: 20px;
            position: relative;
        }

        .tips li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #28a745;
            font-weight: bold;
        }

        @media (max-width: 600px) {
            .container {
                padding: 30px 20px;
            }

            h1 {
                font-size: 1.7em;
            }

            .info-row {
                grid-template-columns: 1fr;
            }

            .actions {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="success-icon">✅</div>
        
        <h1>Connected!</h1>
        <p class="subtitle">You now have internet access</p>

        <div class="status-badge">🌐 Online</div>

        <div class="package-info">
            <h2>{{ $package->name }}</h2>
            
            <div class="info-row">
                <div class="info-item">
                    <span class="info-label">📱 Phone Number</span>
                    <span class="info-value">{{ $phone }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">💰 Amount Paid</span>
                    <span class="info-value">TZS {{ number_format($package->price, 0) }}</span>
                </div>
            </div>

            <div class="info-row">
                <div class="info-item">
                    <span class="info-label">⏱️ Duration</span>
                    <span class="info-value">{{ $package->duration_label ?? $package->duration_minutes . ' min' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">🚀 Speed</span>
                    <span class="info-value">{{ $package->speed_label ?? $package->speed_mbps . ' Mbps' }}</span>
                </div>
            </div>

            <div style="margin-top: 15px;">
                <span class="info-label">⏳ Session Expires</span>
                <div class="time-display" id="countdown">
                    {{ $expiresAt->format('Y-m-d H:i:s') }}
                </div>
            </div>

            @if ($package->description)
                <div style="margin-top: 15px; font-size: 0.9em; opacity: 0.9;">
                    {{ $package->description }}
                </div>
            @endif
        </div>

        <div class="tips">
            <h3>💡 Tips</h3>
            <ul>
                <li>Keep this page open or bookmark it to check your session status</li>
                <li>Your session will automatically expire after the selected duration</li>
                <li>Close this tab to continue browsing the internet</li>
                <li>Use the "Disconnect" button below to end your session early</li>
            </ul>
        </div>

        <div class="actions">
            <button class="btn btn-primary" onclick="browseInternet()">
                🌐 Browse Internet
            </button>
            <form method="POST" action="{{ route('portal.disconnect') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="btn btn-secondary" style="width: 100%; margin: 0;">
                    🔌 Disconnect
                </button>
            </form>
        </div>
    </div>

    <script>
        const expiresAt = new Date('{{ $expiresAt->toIso8601String() }}');

        function updateCountdown() {
            const now = new Date();
            const diff = expiresAt - now;

            if (diff <= 0) {
                document.getElementById('countdown').textContent = 'Session Expired';
                document.getElementById('countdown').style.color = '#dc3545';
                // Redirect to login after 5 seconds
                setTimeout(() => {
                    window.location.href = '/portal/';
                }, 5000);
                return;
            }

            const hours = Math.floor(diff / 3600000);
            const minutes = Math.floor((diff % 3600000) / 60000);
            const seconds = Math.floor((diff % 60000) / 1000);

            const timeStr = `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
            document.getElementById('countdown').textContent = timeStr;

            // Change color when time is running out
            if (diff < 300000) { // Less than 5 minutes
                document.getElementById('countdown').style.color = '#dc3545';
            }
        }

        // Update countdown every second
        updateCountdown();
        setInterval(updateCountdown, 1000);

        function browseInternet() {
            // Open a new tab to start browsing
            window.open('https://www.google.com', '_blank');
        }

        // Check session status periodically
        function checkSessionStatus() {
            fetch('{{ route("portal.check-status") }}')
                .then(response => response.json())
                .then(data => {
                    if (!data.authenticated) {
                        window.location.href = '{{ route("portal.login") }}';
                    }
                })
                .catch(error => console.log('Status check error:', error));
        }

        // Check status every 30 seconds
        setInterval(checkSessionStatus, 30000);
    </script>
</body>
</html>
