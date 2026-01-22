<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use EvilFreelancer\RouterOs\Client;
use App\Models\Transaction;

class PaymentController extends Controller
{
    // AzamPay config is now loaded securely from .env
    private $appName;
    private $clientId;
    private $clientSecret;
    private $azamBaseUrl;
    private $azamAuthUrl;

    public function __construct()
    {
        $this->appName = config('app.azampay_app_name');
        $this->clientId = config('app.azampay_client_id');
        $this->clientSecret = config('app.azampay_client_secret');

        // Set URLs based on environment (sandbox or production)
        if (config('app.env') == 'production') {
            $this->azamBaseUrl = 'https://checkout.azampay.co.tz';
            $this->azamAuthUrl = 'https://authenticator.azampay.co.tz';
        } else {
            $this->azamBaseUrl = 'https://sandbox.azampay.co.tz';
            $this->azamAuthUrl = 'https://authenticator-sandbox.azampay.co.tz';
        }
    }

    /**
     * Step 1: Initiate Payment
     */
    public function initiatePayment(Request $request)
    {
        $request->validate([
            'phone_number' => 'required',
            'package_id' => 'required',
        ]);

        $phone = $this->formatPhoneNumber($request->phone_number);
        $packageId = $request->package_id;

        $provider = $this->getProviderFromPhone($phone);
        if (!$provider) {
            return response()->json(['message' => 'Invalid or unsupported phone number provider.'], 400);
        }

        $amount = $this->getAmountForPackage($packageId);
        $externalId = uniqid('txn_');

        $paymentResponse = $this->triggerAzamPayCheckout($phone, $amount, $provider, $externalId);

        if ($paymentResponse['success']) {
            Transaction::create([
                'phone' => $phone,
                'amount' => $amount,
                'status' => 'pending',
                'external_reference' => $externalId,
                'package_id' => $packageId
            ]);

            return response()->json(['message' => 'Payment initiated. Check your phone for the PIN prompt.'], 200);
        }

        return response()->json(['message' => 'Failed to initiate payment: ' . $paymentResponse['error']], 500);
    }

    /**
     * Step 2: Payment Callback (Webhook)
     */
    public function paymentCallback(Request $request)
    {
        Log::info('AzamPay Callback:', $request->all());

        $isSuccessful = $request->input('success') === true || $request->input('transactionStatus') == 'COMPLETED';

        if ($isSuccessful) {
            $externalId = $request->input('externalId');
            $transaction = Transaction::where('external_reference', $externalId)->first();

            if ($transaction && $transaction->status !== 'paid') {
                $password = rand(1000, 9999);
                $profile = $this->getProfileName($transaction->package_id ?? '1');

                $transaction->update([
                    'status' => 'paid',
                    'voucher_code' => $password
                ]);

                $this->activateUserOnRouter($transaction->phone, $password, $profile);
            }

            return response()->json(['status' => 'acknowledged']);
        }

        return response()->json(['status' => 'failed or ignored']);
    }

    // --- AzamPay Logic ---

    private function triggerAzamPayCheckout($phone, $amount, $provider, $externalId)
    {
        try {
            $token = $this->getAzamToken();
            if (!$token) {
                return ['success' => false, 'error' => 'Authentication failed'];
            }

            $response = Http::withToken($token)
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post("{$this->azamBaseUrl}/azampay/mno/checkout", [
                    'accountNumber' => $phone,
                    'amount' => (string)$amount,
                    'currency' => 'TZS',
                    'externalId' => $externalId,
                    'provider' => $provider,
                    'additionalProperties' => null
                ]);

            if ($response->successful()) {
                return ['success' => true];
            } else {
                Log::error("AzamPay Error: " . $response->body());
                return ['success' => false, 'error' => $response->body()];
            }

        } catch (\Exception $e) {
            Log::error("Payment Exception: " . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    private function getAzamToken()
    {
        try {
            $response = Http::withHeaders(['Content-Type' => 'application/json'])
                ->post("{$this->azamAuthUrl}/App/Login", [
                    'appName' => $this->appName,
                    'clientId' => $this->clientId,
                    'clientSecret' => $this->clientSecret,
                ]);

            if ($response->successful()) {
                return $response->json()['data']['accessToken'] ?? null;
            }
        } catch (\Exception $e) {
            Log::error("AzamPay Auth Failed: " . $e->getMessage());
        }
        return null;
    }

    // --- Helper Methods & Router Logic ---

    private function formatPhoneNumber($phone)
    {
        if (strlen($phone) == 9) {
            return '0' . $phone;
        }
        return $phone;
    }

    private function getProviderFromPhone($phone)
    {
        if (strpos($phone, '255') === 0) {
            $phone = '0' . substr($phone, 3);
        }
        $prefix = substr($phone, 0, 3);
        if (in_array($prefix, ['074', '075', '076'])) return 'Mpesa';
        if (in_array($prefix, ['071', '065', '067', '077'])) return 'Tigo';
        if (in_array($prefix, ['078', '068', '069'])) return 'Airtel';
        if (in_array($prefix, ['062', '061'])) return 'Halopesa';
        if (in_array($prefix, ['073'])) return 'Azampesa';
        return null;
    }

    private function activateUserOnRouter($username, $password, $profile) { /* ... same as before ... */ }
    private function getAmountForPackage($id) { /* ... same as before ... */ }
    private function getProfileName($id) { /* ... same as before ... */ }
}
