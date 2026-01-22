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
        :root {
            --primary: #667eea;
            --primary-dark: #764ba2;
            --success: #28a745;
            --danger: #dc3545;
            --warning: #ffc107;
            --light-bg: #f8f9fa;
            --border-color: #e9ecef;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px 0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif;
        }

        .wifi-container {
            width: 100%;
            margin: 0 auto;
            padding: 0 15px;
        }

        @media (min-width: 992px) {
            .wifi-container {
                max-width: 1100px;
            }
        }

        @media (max-width: 991px) {
            .wifi-container {
                max-width: 600px;
            }
        }

        @media (max-width: 576px) {
            .wifi-container {
                max-width: 100%;
                padding: 0 12px;
            }
        }

        .header-section {
            text-align: center;
            color: white;
            margin-bottom: 30px;
        }

        .header-section h1 {
            font-size: 2.2em;
            font-weight: 700;
            margin-bottom: 8px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .header-section p {
            font-size: 1.1em;
            opacity: 0.95;
            margin: 0;
        }

        .card {
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2) !important;
            border: none;
            border-radius: 16px;
            overflow: hidden;
        }

        .card-body {
            padding: 35px;
        }

        @media (max-width: 576px) {
            .card-body {
                padding: 25px;
            }
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            border: none;
            padding: 0;
            font-size: 1.2em;
            font-weight: 600;
            display: none;
        }

        /* Two-Card Layout Container */
        .cards-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        @media (max-width: 991px) {
            .cards-container {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }

        .card-title {
            font-size: 1.3em;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title i {
            color: var(--primary);
            font-size: 1.4em;
        }

        .payment-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
            margin-bottom: 25px;
        }

        @media (max-width: 576px) {
            .payment-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }
        }

        .payment-btn {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 22px 14px;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            background: var(--light-bg);
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            min-height: 150px;
            text-decoration: none;
            color: inherit;
        }

        @media (max-width: 576px) {
            .payment-btn {
                min-height: 120px;
                padding: 18px 12px;
            }
        }

        .payment-btn:hover {
            border-color: var(--primary);
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.08), rgba(118, 75, 162, 0.05));
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.12);
            color: inherit;
        }

        .payment-btn.active {
            border-color: var(--primary);
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.15), rgba(118, 75, 162, 0.12));
            box-shadow: 0 12px 28px rgba(102, 126, 234, 0.18);
            border-width: 2px;
        }

        .payment-icon {
            font-size: 2.5em;
            margin-bottom: 8px;
            line-height: 1;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .payment-icon img {
            max-height: 70px;
            max-width: 90%;
            object-fit: contain;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
        }

        .payment-name {
            font-size: 0.85em;
            font-weight: 600;
            color: #333;
            text-align: center;
        }

        .form-label {
            font-weight: 600;
            color: #495057;
            font-size: 0.95em;
            margin-bottom: 10px;
        }

        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid var(--border-color);
            padding: 12px 14px;
            transition: all 0.3s ease;
            font-size: 0.95em;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.3rem rgba(102, 126, 234, 0.1);
            outline: none;
        }

        .btn-proceed {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 14px 20px;
            border-radius: 10px;
            font-size: 1.05em;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            width: 100%;
            margin-top: auto;
        }

        .btn-proceed:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(102, 126, 234, 0.25);
        }

        .btn-proceed:active {
            transform: translateY(0);
        }

        .package-list {
            max-height: 520px;
            overflow-y: auto;
            padding-right: 8px;
        }

        @media (max-width: 991px) {
            .package-list {
                max-height: 400px;
            }
        }

        @media (max-width: 576px) {
            .package-list {
                max-height: 300px;
            }
        }

        .package-item {
            border: 2px solid var(--border-color);
            border-radius: 11px;
            padding: 16px;
            margin-bottom: 12px;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            background: white;
            position: relative;
        }

        .package-item:hover {
            border-color: var(--primary);
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05), rgba(118, 75, 162, 0.02));
            box-shadow: 0 6px 16px rgba(102, 126, 234, 0.1);
            transform: translateX(4px);
        }

        .package-item.popular {
            border-color: var(--primary);
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.08), rgba(118, 75, 162, 0.05));
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.08);
        }

        .badge-popular {
            position: absolute;
            top: -10px;
            left: 16px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7em;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.2);
        }

        .package-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
            gap: 10px;
        }

        .package-name {
            font-size: 1.05em;
            font-weight: 700;
            color: #1a1a1a;
            flex: 1;
        }

        .package-price {
            font-size: 1.2em;
            font-weight: 700;
            color: var(--primary);
            white-space: nowrap;
        }

        .package-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            font-size: 0.85em;
            color: #666;
        }

        .detail-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .detail-item i {
            color: var(--primary);
            font-size: 0.9em;
        }

        .detail-item strong {
            color: #444;
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            border: none;
            padding: 20px 25px;
        }

        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }

        .payment-summary {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.08), rgba(118, 75, 162, 0.05));
            border-left: 4px solid var(--primary);
            padding: 18px;
            border-radius: 10px;
            margin-bottom: 22px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            font-size: 0.95em;
        }

        .summary-row:last-child {
            margin-bottom: 0;
            border-top: 2px solid rgba(0, 0, 0, 0.1);
            padding-top: 12px;
            font-weight: 700;
            color: var(--primary);
        }

        .summary-label {
            color: #666;
        }

        .info-note {
            background: linear-gradient(135deg, #d1ecf1 0%, #c3e6ef 100%);
            border-left: 4px solid #0c5460;
            color: #0c5460;
            padding: 14px;
            border-radius: 8px;
            font-size: 0.9em;
            margin-bottom: 15px;
        }

        .package-list::-webkit-scrollbar {
            width: 6px;
        }

        .package-list::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .package-list::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 3px;
        }

        .alert {
            border-radius: 10px;
            border: none;
            margin-bottom: 20px;
        }

        .alert-danger {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
        }

        @media (max-width: 576px) {
            .header-section h1 {
                font-size: 1.8em;
            }

            .header-section p {
                font-size: 0.95em;
            }

            .split-section h5 {
                font-size: 1.15em;
            }
        }
    </style>
</head>
<body>
    <div class="wifi-container">
        <!-- Header -->
        <div class="header-section">
            <h1><i class="fas fa-wifi"></i> ChapChap Internet</h1>
            <p>High-Speed WiFi Hotspot</p>
        </div>

        <!-- Main Cards Container -->
        <div class="cards-container">
            <!-- LEFT CARD: Packages -->
            <div class="card mb-0">
                <div class="card-body">
                    <h3 class="card-title"><i class="fas fa-box"></i> Available Packages</h3>
                    
                    @if ($packages->count() > 0)
                        <div class="package-list" id="packagesList">
                            @foreach ($packages as $package)
                                <div class="package-item @if($package->is_popular) popular @endif" onclick="selectPackageFromList(this, '{{ $package->id }}', '{{ $package->name }}', '{{ $package->price }}', '{{ $package->duration_label ?? $package->duration_minutes . ' min' }}')">
                                    @if($package->is_popular)
                                        <span class="badge-popular"><i class="fas fa-star"></i> POPULAR</span>
                                    @endif
                                    
                                    <div class="package-header">
                                        <div class="package-name">{{ $package->name }}</div>
                                        <div class="package-price">TZS {{ number_format($package->price, 0) }}</div>
                                    </div>

                                    <div class="package-details">
                                        <div class="detail-item">
                                            <i class="fas fa-clock"></i>
                                            <span>{{ $package->duration_label ?? $package->duration_minutes . ' min' }}</span>
                                        </div>
                                        <div class="detail-item">
                                            <i class="fas fa-tachometer-alt"></i>
                                            <span>{{ $package->speed_label ?? $package->speed_mbps . ' Mbps' }}</span>
                                        </div>
                                    </div>

                                    @if ($package->description)
                                        <small class="text-muted d-block mt-2">{{ $package->description }}</small>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center text-muted p-4">
                            <p class="mb-0"><i class="fas fa-inbox"></i> No packages available</p>
                            <small>Please try again later</small>
                        </div>
                    @endif
                </div>
            </div>

            <!-- RIGHT CARD: Payment Method -->
            <div class="card mb-0">
                <div class="card-body">
                    <h3 class="card-title"><i class="fas fa-credit-card"></i> Payment Method</h3>

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>⚠️ Error!</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('portal.authenticate') }}" id="paymentForm">
                        @csrf

                        <!-- Payment Methods Grid -->
                        <div class="mb-4">
                            <div class="payment-grid">
                                <button type="button" class="payment-btn" onclick="selectPaymentMethod(this, 'airtel', 'Airtel Money')">
                                    <div class="payment-icon"><img src="{{ asset('logos/Airtel-Money-Logo-PNG-thumb.png') }}" alt="Airtel Money"></div>
                                    <div class="payment-name">Airtel Money</div>
                                </button>
                                <button type="button" class="payment-btn" onclick="selectPaymentMethod(this, 'mpesa', 'M-Pesa')">
                                    <div class="payment-icon"><img src="{{ asset('logos/m-pesa-logo_brandlogos.net_9xhqs.png') }}" alt="M-Pesa"></div>
                                    <div class="payment-name">M-Pesa</div>
                                </button>
                                <button type="button" class="payment-btn" onclick="selectPaymentMethod(this, 'mixx', 'Mixx By Yas')">
                                    <div class="payment-icon"><img src="{{ asset('logos/Mixx_Logo_RGB_M.Blue_.png') }}" alt="Mixx By Yas"></div>
                                    <div class="payment-name">Mixx By Yas</div>
                                </button>
                                <button type="button" class="payment-btn" onclick="selectPaymentMethod(this, 'halopesa', 'Halopesa')">
                                    <div class="payment-icon"><img src="{{ asset('logos/halopesa.png') }}" alt="Halopesa"></div>
                                    <div class="payment-name">Halopesa</div>
                                </button>
                            </div>
                            <input type="hidden" name="payment_method" id="paymentMethodInput" required>
                            <input type="hidden" name="package_id" id="package_id" value="" required>
                        </div>

                        <!-- Phone Number Input -->
                        <div class="mb-4">
                            <label for="phone_number" class="form-label"><i class="fas fa-phone"></i> Mobile Number</label>
                            <input 
                                type="tel" 
                                class="form-control" 
                                id="phone_number" 
                                name="phone_number" 
                                placeholder="0XX XXX XXXX"
                                value="{{ old('phone_number') }}"
                                required
                            >
                            <small class="text-muted d-block mt-2">Enter phone for your payment method</small>
                        </div>

                        @if ($macAddress)
                            <input type="hidden" name="mac_address" value="{{ $macAddress }}">
                        @endif

                        <button type="button" class="btn btn-proceed" onclick="showPaymentModal()">
                            <i class="fas fa-lock"></i> Proceed to Payment
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Confirmation Modal -->
    <div class="modal fade" id="paymentModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-check-circle"></i> Confirm Your Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="payment-summary">
                        <div class="summary-row">
                            <span class="summary-label"><strong><i class="fas fa-credit-card"></i> Payment Method:</strong></span>
                            <span id="modalPaymentMethod">-</span>
                        </div>
                        <div class="summary-row">
                            <span class="summary-label"><strong><i class="fas fa-phone"></i> Phone Number:</strong></span>
                            <span id="modalPhoneNumber">-</span>
                        </div>
                        <div class="summary-row">
                            <span class="summary-label"><strong><i class="fas fa-box"></i> Package:</strong></span>
                            <span id="modalPackageName">-</span>
                        </div>
                        <div class="summary-row">
                            <span class="summary-label"><strong><i class="fas fa-clock"></i> Duration:</strong></span>
                            <span id="modalPackageDuration">-</span>
                        </div>
                        <div class="summary-row">
                            <strong><i class="fas fa-money-bill-wave"></i> Total Amount:</strong>
                            <span id="modalTotalAmount">TZS 0</span>
                        </div>
                    </div>

                    <div class="info-note">
                        <strong><i class="fas fa-info-circle"></i> Important:</strong> You will be prompted to confirm payment on your mobile money account
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); border: none;" onclick="confirmPayment()">Confirm & Pay</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let selectedPaymentMethod = '';
        let selectedPaymentMethodLabel = '';
        let selectedPaymentBtn = null;
        let selectedPackageId = '';
        let selectedPackageElement = null;
        const modal = new bootstrap.Modal(document.getElementById('paymentModal'));

        function selectPaymentMethod(btn, method, label) {
            // If clicking the same button, deselect it
            if (selectedPaymentBtn === btn) {
                deselectPaymentMethod();
                return;
            }

            // Remove active class from all buttons
            document.querySelectorAll('.payment-btn').forEach(b => b.classList.remove('active'));
            
            // Add active class to clicked button
            btn.classList.add('active');
            selectedPaymentBtn = btn;
            
            // Store selected method
            selectedPaymentMethod = method;
            selectedPaymentMethodLabel = label;
            document.getElementById('paymentMethodInput').value = method;
        }

        function updatePackageInfo() {
            const select = document.getElementById('package_id');
            const selectedOption = select.options[select.selectedIndex];
            if (selectedOption && selectedOption.value) {
                selectPackageFromList(null, selectedOption.value, selectedOption.text, selectedOption.dataset.price, '');
            }
        }

        function selectPackageFromList(element, packageId, packageName, packagePrice, packageDuration) {
            // If clicking the same package, deselect it
            if (selectedPackageElement === element && selectedPackageId === packageId) {
                deselectPackage();
                return;
            }

            // Remove highlight from all packages
            document.querySelectorAll('.package-item').forEach(item => {
                item.style.opacity = '0.7';
                item.style.borderColor = '#e0e0e0';
            });

            // Highlight the selected package
            if (element) {
                element.style.opacity = '1';
                element.style.borderColor = '#667eea';
                selectedPackageElement = element;
            }

            selectedPackageId = packageId;
            document.getElementById('package_id').value = packageId;
        }

        function getPackageDetails() {
            const packageId = document.getElementById('package_id').value;
            
            if (!packageId) {
                return null;
            }

            // Get package details from the selected item in the packages list
            const packageItem = document.querySelector(`.package-item[onclick*="'${packageId}'"]`);
            if (!packageItem) {
                return { id: packageId, name: 'Selected Package', price: 0 };
            }

            const packageName = packageItem.querySelector('.package-name').textContent.trim();
            const packagePrice = packageItem.querySelector('.package-price').textContent.replace('TZS ', '').trim();
            const durationText = packageItem.querySelector('.package-details .detail-item')?.textContent || '';

            return {
                id: packageId,
                name: packageName,
                price: packagePrice,
                duration: durationText
            };
        }

        function showPaymentModal() {
            const paymentMethod = document.getElementById('paymentMethodInput').value;
            const phoneNumber = document.getElementById('phone_number').value;
            const packageDetails = getPackageDetails();

            // Validation
            if (!paymentMethod) {
                alert('Please select a payment method');
                document.querySelector('.payment-btn').focus();
                return;
            }

            if (!phoneNumber.trim()) {
                alert('Please enter your phone number');
                document.getElementById('phone_number').focus();
                return;
            }

            if (!packageDetails) {
                alert('Please select a package');
                document.getElementById('package_id').focus();
                return;
            }

            // Populate modal
            document.getElementById('modalPaymentMethod').textContent = selectedPaymentMethodLabel;
            document.getElementById('modalPhoneNumber').textContent = phoneNumber;
            document.getElementById('modalPackageName').textContent = packageDetails.name;
            document.getElementById('modalPackageDuration').textContent = packageDetails.duration || 'N/A';
            document.getElementById('modalTotalAmount').textContent = 'TZS ' + new Intl.NumberFormat('en-US').format(packageDetails.price);

            // Show modal
            modal.show();
        }

        function confirmPayment() {
            document.getElementById('paymentForm').submit();
        }

        function deselectPaymentMethod() {
            document.querySelectorAll('.payment-btn').forEach(b => b.classList.remove('active'));
            selectedPaymentMethod = '';
            selectedPaymentMethodLabel = '';
            selectedPaymentBtn = null;
            document.getElementById('paymentMethodInput').value = '';
        }

        function deselectPackage() {
            document.querySelectorAll('.package-item').forEach(item => {
                item.style.opacity = '0.7';
                item.style.borderColor = '#e0e0e0';
            });
            selectedPackageId = '';
            selectedPackageElement = null;
            document.getElementById('package_id').value = '';
        }

        // Auto-select first payment method on page load
        document.addEventListener('DOMContentLoaded', function() {
            const firstPaymentBtn = document.querySelector('.payment-btn');
            if (firstPaymentBtn) {
                firstPaymentBtn.click();
            }

            // Auto-select first available package
            const firstPackageItem = document.querySelector('.package-item');
            if (firstPackageItem) {
                // Extract onclick parameters
                const onclickAttr = firstPackageItem.getAttribute('onclick');
                const match = onclickAttr.match(/selectPackageFromList\(this,\s*'([^']*)'/);
                if (match) {
                    const packageId = match[1];
                    selectedPackageId = packageId;
                    selectedPackageElement = firstPackageItem;
                    document.getElementById('package_id').value = packageId;
                    firstPackageItem.style.opacity = '1';
                    firstPackageItem.style.borderColor = '#667eea';
                }
            }

            // Click outside packages card to deselect packages
            document.addEventListener('click', function(event) {
                const packagesCard = Array.from(document.querySelectorAll('.card')).find(card => 
                    card.querySelector('#packagesList')
                );
                
                if (packagesCard && !packagesCard.contains(event.target) && 
                    !event.target.closest('.modal') &&
                    selectedPackageId !== '') {
                    deselectPackage();
                }
            });

            // Click outside payment card to deselect payment method
            document.addEventListener('click', function(event) {
                const paymentCard = Array.from(document.querySelectorAll('.card')).find(card => 
                    card.querySelector('.payment-grid')
                );
                
                if (paymentCard && !paymentCard.contains(event.target) && 
                    !event.target.closest('.modal') &&
                    selectedPaymentMethod !== '') {
                    deselectPaymentMethod();
                }
            });
        });

        // Close modal on Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                modal.hide();
            }
        });
    </script>
    </script>
</body>
</html>
