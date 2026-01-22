<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChapChap Internet - WiFi Login</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        html, body {
            width: 100%;
            height: 100%;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 12px;
            color: #333;
        }

        .container {
            max-width: 480px;
            width: 100%;
        }

        .header {
            text-align: center;
            color: white;
            margin-bottom: 24px;
            padding: 0 12px;
        }

        .header h1 {
            font-size: 1.8em;
            margin-bottom: 6px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .header p {
            font-size: 0.95em;
            opacity: 0.95;
            font-weight: 300;
        }

        .main-content {
            display: flex;
            flex-direction: column;
            gap: 0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        .form-section {
            background: white;
            padding: 24px;
            border-radius: 16px 16px 0 0;
        }

        .form-section h2 {
            color: #1a1a1a;
            margin-bottom: 20px;
            font-size: 1.25em;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: #444;
            font-weight: 600;
            font-size: 0.9em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input[type="tel"],
        select {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e5e5e5;
            border-radius: 10px;
            font-size: 1em;
            transition: all 0.3s ease;
            font-family: inherit;
            background: #f9f9f9;
        }

        input[type="tel"]:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.08);
        }

        input[type="tel"]::placeholder {
            color: #aaa;
        }

        .help-text {
            font-size: 0.8em;
            color: #888;
            margin-top: 6px;
            font-weight: 400;
        }

        .btn-connect {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 8px;
            letter-spacing: 0.5px;
        }

        .btn-connect:active {
            transform: scale(0.98);
        }

        .payment-methods {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }

        .payment-method {
            position: relative;
        }

        .payment-method input[type="radio"] {
            display: none;
        }

        .payment-method-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 18px 12px;
            border: 2px solid #e5e5e5;
            border-radius: 12px;
            background: #f9f9f9;
            transition: all 0.2s ease;
            cursor: pointer;
            min-height: 110px;
        }

        .payment-method input[type="radio"]:checked + .payment-method-label {
            border-color: #667eea;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.08), rgba(118, 75, 162, 0.08));
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
        }

        .payment-method-icon {
            font-size: 2.2em;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .payment-method-name {
            font-size: 0.8em;
            font-weight: 600;
            color: #444;
            text-align: center;
            line-height: 1.3;
            letter-spacing: 0.3px;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.3s ease;
            padding: 12px;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal-content {
            background-color: white;
            margin: auto;
            padding: 24px;
            border-radius: 16px;
            width: 100%;
            max-width: 440px;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.3s ease;
            max-height: 90vh;
            overflow-y: auto;
        }

        @keyframes slideUp {
            from {
                transform: translate(-50%, -40%);
                opacity: 0;
            }
            to {
                transform: translate(-50%, -50%);
                opacity: 1;
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 1px solid #f0f0f0;
            padding-bottom: 16px;
        }

        .modal-header h3 {
            margin: 0;
            color: #1a1a1a;
            font-size: 1.25em;
            font-weight: 600;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 1.8em;
            cursor: pointer;
            color: #ccc;
            transition: color 0.2s ease;
            padding: 0;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-close:active {
            color: #666;
        }

        .modal-body {
            margin-bottom: 24px;
        }

        .payment-details {
            background: #f5f7fa;
            padding: 16px;
            border-radius: 10px;
            margin-bottom: 16px;
            border-left: 4px solid #667eea;
        }

        .payment-detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            font-size: 0.95em;
        }

        .payment-detail-row:last-child {
            margin-bottom: 0;
        }

        .payment-detail-row strong {
            color: #444;
            font-weight: 600;
        }

        .payment-detail-row span {
            color: #666;
            text-align: right;
            word-break: break-word;
        }

        .payment-detail-row.total {
            border-top: 2px solid #e0e0e0;
            padding-top: 12px;
            margin-top: 12px;
            font-size: 1.05em;
            font-weight: 700;
        }

        .payment-detail-row.total strong {
            color: #667eea;
        }

        .payment-detail-row.total span {
            color: #667eea;
            font-size: 1.1em;
        }

        .info-box {
            background: #e3f2fd;
            padding: 14px;
            border-radius: 8px;
            font-size: 0.9em;
            color: #1565c0;
            border-left: 4px solid #1565c0;
            margin-bottom: 16px;
        }

        .info-box strong {
            display: block;
            margin-bottom: 4px;
        }

        .modal-footer {
            display: flex;
            gap: 12px;
        }

        .btn-confirm {
            flex: 1;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 0.95em;
        }

        .btn-confirm:active {
            transform: scale(0.98);
        }

        .btn-cancel {
            flex: 1;
            padding: 14px;
            background: #f0f0f0;
            color: #333;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 0.95em;
        }

        .btn-cancel:active {
            background: #e0e0e0;
            transform: scale(0.98);
        }

        .packages-section {
            background: white;
            padding: 24px;
            border-radius: 0 0 16px 16px;
            border-top: 1px solid #f0f0f0;
        }

        .packages-section h2 {
            color: #1a1a1a;
            margin-bottom: 18px;
            font-size: 1.1em;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .packages-list {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
            max-height: 280px;
            overflow-y: auto;
        }

        .packages-list::-webkit-scrollbar {
            width: 6px;
        }

        .packages-list::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .packages-list::-webkit-scrollbar-thumb {
            background: #ddd;
            border-radius: 10px;
        }

        .package-item {
            padding: 14px;
            border: 2px solid #e5e5e5;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
            background: #f9f9f9;
        }

        .package-item:active {
            transform: scale(0.98);
        }

        .package-item input[type="radio"] {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .package-item.popular {
            border-color: #ffc107;
            background: linear-gradient(135deg, #fffbf0, #fffcf5);
        }

        .package-item.popular::before {
            content: "⭐ POPULAR";
            position: absolute;
            top: -8px;
            left: 12px;
            background: #ffc107;
            color: #333;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 0.7em;
            font-weight: 600;
        }

        .package-name {
            font-size: 0.95em;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 6px;
            padding-right: 40px;
        }

        .package-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            font-size: 0.8em;
            color: #666;
            margin-bottom: 6px;
        }

        .package-detail-item {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .package-detail-item strong {
            color: #444;
        }

        .package-price {
            font-size: 1.1em;
            font-weight: 700;
            color: #667eea;
            margin-top: 4px;
        }

        .error-message {
            background: #ffebee;
            color: #c62828;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 16px;
            border-left: 4px solid #c62828;
            font-size: 0.9em;
        }

        .error-message strong {
            display: block;
            margin-bottom: 6px;
        }

        .error-message ul {
            margin: 0;
            padding-left: 16px;
        }

        .error-message li {
            margin-bottom: 3px;
        }

        .loading {
            display: none;
            text-align: center;
            color: #666;
            margin-top: 12px;
            padding: 12px;
        }

        .spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive adjustments */
        @media (max-width: 380px) {
            .header h1 {
                font-size: 1.6em;
            }

            .header {
                margin-bottom: 20px;
            }

            .form-section,
            .packages-section {
                padding: 20px;
            }

            .payment-methods {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }

            .payment-method-label {
                min-height: 100px;
                padding: 16px 10px;
            }

            .payment-method-icon {
                font-size: 2em;
            }

            .payment-method-name {
                font-size: 0.75em;
            }
        }

        @media (min-width: 768px) {
            body {
                padding: 20px;
            }

            .container {
                max-width: 500px;
            }

            .header {
                margin-bottom: 30px;
            }

            .header h1 {
                font-size: 2em;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🌐 ChapChap Internet</h1>
            <p>High-Speed WiFi Hotspot</p>
        </div>

        <form method="POST" action="{{ route('portal.authenticate') }}" class="main-content">
            @csrf

            <div class="form-section">
                <h2>💰 Select Payment Method</h2>

                @if ($errors->any())
                    <div class="error-message">
                        <strong>Error:</strong>
                        <ul style="margin-top: 5px; padding-left: 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="form-group">
                    <label>Choose Your Payment Method</label>
                    <div class="payment-methods">
                        <div class="payment-method">
                            <input type="radio" id="payment_airtel" name="payment_method" value="airtel" required onchange="updatePaymentMethod('airtel', 'Airtel Money')">
                            <label for="payment_airtel" class="payment-method-label">
                                <div class="payment-method-icon">📱</div>
                                <div class="payment-method-name">Airtel Money</div>
                            </label>
                        </div>

                        <div class="payment-method">
                            <input type="radio" id="payment_mpesa" name="payment_method" value="mpesa" onchange="updatePaymentMethod('mpesa', 'M-Pesa')">
                            <label for="payment_mpesa" class="payment-method-label">
                                <div class="payment-method-icon">🟢</div>
                                <div class="payment-method-name">M-Pesa</div>
                            </label>
                        </div>

                        <div class="payment-method">
                            <input type="radio" id="payment_mixx" name="payment_method" value="mixx" onchange="updatePaymentMethod('mixx', 'Mixx By Yas')">
                            <label for="payment_mixx" class="payment-method-label">
                                <div class="payment-method-icon">🎯</div>
                                <div class="payment-method-name">Mixx By Yas</div>
                            </label>
                        </div>

                        <div class="payment-method">
                            <input type="radio" id="payment_halopesa" name="payment_method" value="halopesa" onchange="updatePaymentMethod('halopesa', 'Halopesa')">
                            <label for="payment_halopesa" class="payment-method-label">
                                <div class="payment-method-icon">💳</div>
                                <div class="payment-method-name">Halopesa</div>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="phone_number">📱 Enter Your Mobile Number</label>
                    <input 
                        type="tel" 
                        id="phone_number" 
                        name="phone_number" 
                        placeholder="0XX XXX XXXX or +255XX XXX XXXX"
                        value="{{ old('phone_number') }}"
                        required
                    >
                    <div class="help-text">Enter your phone number for the selected payment method</div>
                </div>

                <div class="form-group">
                    <label for="package_id">📦 Select Package</label>
                    <select id="package_id" name="package_id" required onchange="updatePackageInfo()">
                        <option value="">-- Select a package --</option>
                        @foreach ($packages as $package)
                            <option value="{{ $package->id }}" data-price="{{ $package->price }}" {{ old('package_id') == $package->id ? 'selected' : '' }}>
                                {{ $package->name }} - {{ $package->duration_label ?? $package->duration_minutes . ' min' }} - TZS {{ number_format($package->price, 0) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                @if ($macAddress)
                    <input type="hidden" name="mac_address" value="{{ $macAddress }}">
                @endif

                <button type="button" class="btn-connect" onclick="showPaymentConfirmation()">Proceed to Payment</button>

                <div class="loading" id="loading">
                    <div class="spinner"></div>
                    <p>Processing...</p>
                </div>
            </div>

            <div class="packages-section">
                <h2>📋 Available Packages</h2>

                @if ($packages->count() > 0)
                    <div class="packages-list">
                        @foreach ($packages as $package)
                            <div class="package-item @if($package->is_popular) popular @endif">
                                <input type="radio" name="package_select" value="{{ $package->id }}" 
                                    {{ old('package_id') == $package->id ? 'checked' : '' }}
                                    onchange="document.getElementById('package_id').value = '{{ $package->id }}'">
                                
                                <div class="package-name">{{ $package->name }}</div>
                                
                                <div class="package-details">
                                    <div class="package-detail-item">
                                        <strong>⏱️ Duration:</strong>
                                        {{ $package->duration_label ?? $package->duration_minutes . ' minutes' }}
                                    </div>
                                    <div class="package-detail-item">
                                        <strong>🚀 Speed:</strong>
                                        {{ $package->speed_label ?? $package->speed_mbps . ' Mbps' }}
                                    </div>
                                </div>

                                @if ($package->description)
                                    <div style="font-size: 0.9em; color: #666; margin-bottom: 8px;">
                                        {{ $package->description }}
                                    </div>
                                @endif

                                <div class="package-price">TZS {{ number_format($package->price, 0) }}</div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div style="text-align: center; color: #999; padding: 40px 20px;">
                        <p>No packages available at the moment.</p>
                        <p style="font-size: 0.9em; margin-top: 10px;">Please try again later.</p>
                    </div>
                @endif
            </div>
        </form>
    </div>

    <!-- Payment Confirmation Modal -->
    <div id="paymentModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Confirm Payment</h3>
                <button type="button" class="modal-close" onclick="closePaymentModal()">×</button>
            </div>

            <div class="modal-body">
                <div class="payment-details">
                    <div class="payment-detail-row">
                        <strong>Payment Method:</strong>
                        <span id="modalPaymentMethod">-</span>
                    </div>
                    <div class="payment-detail-row">
                        <strong>Phone Number:</strong>
                        <span id="modalPhoneNumber">-</span>
                    </div>
                    <div class="payment-detail-row">
                        <strong>Package:</strong>
                        <span id="modalPackageName">-</span>
                    </div>
                    <div class="payment-detail-row">
                        <strong>Duration:</strong>
                        <span id="modalPackageDuration">-</span>
                    </div>
                    <div class="payment-detail-row total">
                        <strong>Total Amount:</strong>
                        <span id="modalTotalAmount">TZS 0</span>
                    </div>
                </div>

                <div class="info-box">
                    <strong>ℹ️ Note:</strong> You will be prompted to confirm payment on your selected mobile money account.
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closePaymentModal()">Cancel</button>
                <button type="button" class="btn-confirm" onclick="confirmPayment()">Confirm & Pay</button>
            </div>
        </div>
    </div>

    <script>
        let selectedPaymentMethod = '';
        let selectedPaymentMethodLabel = '';

        function updatePaymentMethod(method, label) {
            selectedPaymentMethod = method;
            selectedPaymentMethodLabel = label;
        }

        function updatePackageInfo() {
            const select = document.getElementById('package_id');
            const selectedOption = select.options[select.selectedIndex];
            if (selectedOption && selectedOption.value) {
                const radioButton = document.querySelector(`input[value="${selectedOption.value}"]`);
                if (radioButton) {
                    radioButton.click();
                }
            }
        }

        function getPackageDetails() {
            const packageSelect = document.getElementById('package_id');
            const selectedOption = packageSelect.options[packageSelect.selectedIndex];
            
            if (!selectedOption.value) {
                return null;
            }

            return {
                id: selectedOption.value,
                name: selectedOption.text.split(' - ')[0],
                price: selectedOption.dataset.price || 0,
                fullText: selectedOption.text
            };
        }

        function showPaymentConfirmation() {
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
            const phoneNumber = document.getElementById('phone_number');
            const packageDetails = getPackageDetails();

            // Validation
            if (!paymentMethod) {
                alert('Please select a payment method');
                return;
            }

            if (!phoneNumber.value.trim()) {
                alert('Please enter your phone number');
                return;
            }

            if (!packageDetails) {
                alert('Please select a package');
                return;
            }

            // Populate modal
            document.getElementById('modalPaymentMethod').textContent = selectedPaymentMethodLabel;
            document.getElementById('modalPhoneNumber').textContent = phoneNumber.value;
            document.getElementById('modalPackageName').textContent = packageDetails.name;
            document.getElementById('modalPackageDuration').textContent = packageDetails.fullText.split(' - ')[1];
            document.getElementById('modalTotalAmount').textContent = 'TZS ' + new Intl.NumberFormat('en-US').format(packageDetails.price);

            // Show modal
            document.getElementById('paymentModal').style.display = 'block';
        }

        function closePaymentModal() {
            document.getElementById('paymentModal').style.display = 'none';
        }

        function confirmPayment() {
            // Show loading
            document.getElementById('loading').style.display = 'block';
            closePaymentModal();

            // Submit the form
            const form = document.querySelector('form');
            
            // Create a hidden input for payment method if it doesn't exist
            let paymentMethodInput = document.querySelector('input[name="payment_method_hidden"]');
            if (!paymentMethodInput) {
                paymentMethodInput = document.createElement('input');
                paymentMethodInput.type = 'hidden';
                paymentMethodInput.name = 'payment_method_hidden';
                form.appendChild(paymentMethodInput);
            }
            paymentMethodInput.value = selectedPaymentMethod;

            // Simulate payment processing (replace with actual API call when available)
            setTimeout(() => {
                form.submit();
            }, 500);
        }

        // Close modal when clicking outside of it
        window.onclick = function(event) {
            const modal = document.getElementById('paymentModal');
            if (event.target == modal) {
                closePaymentModal();
            }
        }

        // Auto-select first package if none selected
        document.addEventListener('DOMContentLoaded', function() {
            const select = document.getElementById('package_id');
            if (select.value === '' && select.options.length > 1) {
                select.value = select.options[1].value;
                updatePackageInfo();
            }

            // Auto-select first payment method
            const firstPaymentMethod = document.querySelector('input[name="payment_method"]');
            if (firstPaymentMethod) {
                firstPaymentMethod.click();
            }
        });
    </script>
</body>
</html>
