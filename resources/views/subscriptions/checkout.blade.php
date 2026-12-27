@push('scripts')
@auth
    @if($paymentCheckoutEnabled && !$temporaryCheckoutEnabled)
        <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    @endif
@endauth
@auth
<script>
    const csrfToken = @json(csrf_token());
    const orderUrlTemplate = @json(route('pricing.order', ['plan' => '__PLAN__']));
    const homePurchaseUrl = @json(url('/pricing/payment/verify'));
    const dashboardUrl = @json(route('dashboard'));
    const temporaryCheckoutEnabled = @json($temporaryCheckoutEnabled);

    function showCheckoutMessage(message, success = false) {
        const element = document.getElementById('checkoutMessage');
        element.textContent = message;
        element.className = `mt-8 max-w-3xl mx-auto rounded-2xl border px-5 py-4 text-sm font-semibold ${success ? 'border-emerald-500/30 bg-emerald-500/10 text-emerald-200' : 'border-red-500/30 bg-red-500/10 text-red-200'}`;
        element.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    async function postJson(url, payload = {}) {
        const response = await fetch(url, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify(payload),
        });
        const data = await response.json().catch(() => ({}));
        if (!response.ok || response.redirected || !response.headers.get('content-type')?.includes('application/json')) throw new Error(data.message || data.error || 'The request could not be completed.');
        return data;
    }

    document.querySelectorAll('.js-buy-plan').forEach((button) => {
        button.addEventListener('click', async () => {
            const planId = button.dataset.planId;
            const originalText = button.textContent;
            button.disabled = true;
            button.textContent = temporaryCheckoutEnabled ? 'Activating…' : 'Preparing checkout…';

            try {
                if (temporaryCheckoutEnabled) {
                    const confirmed = window.confirm(`Activate ${button.dataset.planName}? No payment will be collected during the temporary checkout period.`);
                    if (!confirmed) {
                        button.disabled = false;
                        button.textContent = originalText;
                        return;
                    }

                    const result = await postJson(homePurchaseUrl, {
                        plan_id: planId,
                        temporary_checkout: true,
                    });
                    showCheckoutMessage(result.message || 'Subscription activated successfully.', true);
                    window.setTimeout(() => window.location.assign(result.redirect_url || dashboardUrl), 900);
                    return;
                }

                const order = await postJson(orderUrlTemplate.replace('__PLAN__', planId));
                if (order.amount === 0) {
                    const result = await postJson(homePurchaseUrl, { plan_id: planId, razorpay_order_id: order.order_id });
                    showCheckoutMessage(result.message, true);
                    window.location.assign(dashboardUrl);
                    return;
                }
                if (!window.Razorpay) throw new Error('Payment checkout could not be loaded. Please refresh and try again.');

                const checkout = new Razorpay({
                    key: order.key,
                    amount: order.amount,
                    currency: 'INR',
                    order_id: order.order_id,
                    name: 'SetuGeo',
                    description: 'API subscription',
                    handler: async (payment) => {
                        try {
                            const result = await postJson(homePurchaseUrl, {
                                plan_id: planId,
                                razorpay_order_id: payment.razorpay_order_id,
                                razorpay_payment_id: payment.razorpay_payment_id,
                                razorpay_signature: payment.razorpay_signature,
                            });
                            showCheckoutMessage(result.message || 'Subscription activated successfully.', true);
                            window.setTimeout(() => window.location.assign(dashboardUrl), 900);
                        } catch (error) {
                            showCheckoutMessage(error.message);
                        }
                    },
                    modal: { ondismiss: () => { button.disabled = false; button.textContent = originalText; } },
                    theme: { color: '#d97706' },
                });
                checkout.on('payment.failed', (response) => {
                    showCheckoutMessage(response.error?.description || 'Payment failed. Please try again.');
                    button.disabled = false;
                    button.textContent = originalText;
                });
                checkout.open();
            } catch (error) {
                showCheckoutMessage(error.message);
                button.disabled = false;
                button.textContent = originalText;
            }
        });
    });
</script>
@endauth
@endpush
