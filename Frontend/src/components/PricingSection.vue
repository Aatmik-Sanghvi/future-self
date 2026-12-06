<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';
import paymentService from '@/services/paymentService';
import { Check, Lock } from 'lucide-vue-next';

const router = useRouter();
const auth = useAuthStore();
const isProcessing = ref(false);
const planPrice = ref('₹186');

onMounted(async () => {
  try {
    const res = await paymentService.getPlan();
    if (res.data?.data?.amount_formatted) {
      planPrice.value = res.data.data.amount_formatted;
    }
  } catch (e) {
    // Graceful fallback to default
  }
});

const startMyJourney = () => {
  router.push({ name: 'Login', query: { redirect: '/#pricing' } });
}

const navigateToChat = () => {
  router.push({ name: 'Chat' });
}

const handleProAction = async () => {
  if (!auth.isAuthenticated) {
    startMyJourney();
    return;
  }

  if (auth.isPro) {
    router.push({ name: 'Missions' });
    return;
  }

  isProcessing.value = true;

  try {
    // 1. Ensure Razorpay SDK script is loaded
    await paymentService.loadRazorpayScript();

    // 2. Create Razorpay subscription on backend (includes 7-day trial if eligible)
    const response = await paymentService.createSubscription();
    const subData = response.data?.data;

    if (!subData || !subData.subscription_id) {
      throw new Error('Failed to initiate subscription. Please try again.');
    }

    const isTrial = subData.is_trial;
    const formattedPrice = subData.amount ? `₹${Math.round(subData.amount / 100)}` : planPrice.value;

    // 3. Configure Razorpay checkout modal with subscription_id
    const options = {
      key: subData.key,
      subscription_id: subData.subscription_id,
      name: 'FutureSelf',
      description: isTrial
        ? `Pro Monthly — 7-Day Free Trial (${formattedPrice}/month after trial)`
        : `Pro Monthly Subscription (${formattedPrice}/month)`,
      image: '/favicon.ico',
      prefill: {
        name: auth.user?.name || '',
        email: auth.user?.email || '',
        contact: auth.user?.mobile || '',
      },
      theme: {
        color: '#d99b43',
      },
      handler: async function (paymentResponse) {
        try {
          // 4. Verify subscription authorization signature on backend
          await paymentService.verifySubscription({
            razorpay_subscription_id: paymentResponse.razorpay_subscription_id,
            razorpay_payment_id: paymentResponse.razorpay_payment_id,
            razorpay_signature: paymentResponse.razorpay_signature,
          });

          // 5. Refresh user state in auth store
          await auth.fetchUser();
          auth.toastMessage(
            isTrial
              ? '7-day free trial activated. Daily Missions and Goal Tracking are now unlocked.'
              : 'Your FutureSelf Pro subscription is now active.',
            'success'
          );
          router.push({ name: 'Missions' });
        } catch (err) {
          auth.toastMessage(err.response?.data?.message || 'Subscription verification failed.', 'error');
        } finally {
          isProcessing.value = false;
        }
      },
      modal: {
        ondismiss: function () {
          isProcessing.value = false;
        },
      },
    };

    const rzp = new window.Razorpay(options);
    rzp.on('payment.failed', function (failResponse) {
      auth.toastMessage(failResponse.error?.description || 'Card authorization failed. Please try again.', 'error');
      isProcessing.value = false;
    });

    rzp.open();
  } catch (err) {
    auth.toastMessage(err.response?.data?.message || err.message || 'Unable to start checkout. Please try again.', 'error');
    isProcessing.value = false;
  }
};
</script>

<template>
    <section class="pricing-section" id="pricing">
        <div class="container">
            <div class="pricing-header">
                <span class="section-label">Pricing</span>
                <h2 class="section-title">Invest in who you are becoming</h2>
                <p class="section-sub">Start free, or try Pro free for 7 days.</p>
            </div>
            <div class="pricing-grid">
                <!-- ── FREE TIER ── -->
                <div class="pricing-card">
                    <div class="pricing-card-header">
                        <div class="pricing-name">Free</div>
                    </div>
                    <div class="pricing-price">
                        <span class="pricing-amount tabular-nums">₹0</span>
                        <span class="pricing-period">/month</span>
                    </div>
                    <p class="pricing-tagline">Free forever</p>
                    <div class="pricing-features">
                        <div class="pricing-feature">
                            <div class="pricing-check"><Check :size="16" :stroke-width="1.5" /></div>
                            <span>Limited personalised chats every day</span>
                        </div>
                        <div class="pricing-feature">
                            <div class="pricing-check"><Check :size="16" :stroke-width="1.5" /></div>
                            <span>Complete onboarding &amp; personality profile</span>
                        </div>
                        <div class="pricing-feature">
                            <div class="pricing-check"><Check :size="16" :stroke-width="1.5" /></div>
                            <span>Full conversation history</span>
                        </div>
                    </div>
                    <button class="btn-plan secondary" @click="startMyJourney()" v-if="!auth.isAuthenticated">Get Started Free</button>
                    <button class="btn-plan secondary" @click="navigateToChat()" v-else>Start Chatting</button>
                    <p class="pricing-note">
                      <Lock :size="12" :stroke-width="1.5" style="display:inline;vertical-align:-2px;margin-right:4px;" />
                      No payment required
                    </p>
                </div>

                <!-- ── PAID TIER ── -->
                <div class="pricing-card highlight">
                    <div class="pricing-badges">
                        <span class="pricing-badge">7-day free trial</span>
                    </div>
                    <div class="pricing-card-header">
                        <div class="pricing-name">Pro</div>
                    </div>
                    <div class="pricing-price">
                        <span class="pricing-amount tabular-nums">{{ planPrice }}</span>
                        <span class="pricing-period">/month</span>
                    </div>
                    <p class="pricing-tagline">
                        <template v-if="auth.isAuthenticated && auth.hasUsedTrial && !auth.isPro">
                            Your 7-day free trial has ended. Subscribe to unlock Daily Missions &amp; Goal Tracking.
                        </template>
                        <template v-else-if="auth.isAuthenticated && auth.isPro && auth.isTrial">
                            Your 7-day free trial is active. Enjoy Daily Missions &amp; Goal Tracking.
                        </template>
                        <template v-else-if="auth.isAuthenticated && auth.isPro">
                            Your Pro plan is active. Full access to Missions &amp; Goal Tracking.
                        </template>
                        <template v-else>
                            Try Pro free for 7 days. Cancel anytime.
                        </template>
                    </p>
                    <div class="pricing-features">
                        <div class="pricing-feature included-free">
                            <div class="pricing-check"><Check :size="16" :stroke-width="1.5" /></div>
                            <span>Everything in Free</span>
                        </div>
                        <div class="pricing-divider"></div>
                        <div class="pricing-feature">
                            <div class="pricing-check accent"><Check :size="16" :stroke-width="1.5" /></div>
                            <span>Personalized daily missions to keep you moving forward</span>
                        </div>
                        <div class="pricing-feature">
                            <div class="pricing-check accent"><Check :size="16" :stroke-width="1.5" /></div>
                            <span>Track progress toward your goals</span>
                        </div>
                    </div>
                    <button
                        class="btn-plan primary"
                        :disabled="isProcessing"
                        @click="handleProAction()"
                        id="btn-pro-action"
                    >
                        <span v-if="isProcessing">Please wait...</span>
                        <span v-else-if="!auth.isAuthenticated">Start 7-Day Free Trial</span>
                        <span v-else-if="auth.isPro">Go to Missions</span>
                        <span v-else-if="!auth.hasUsedTrial">Try Pro Free for 7 Days</span>
                        <span v-else>Subscribe to Pro — {{ planPrice }}/month</span>
                    </button>
                    <p class="pricing-note">
                        <template v-if="auth.isAuthenticated && auth.hasUsedTrial && !auth.isPro">
                            7-day trial already used. Subscribe to regain access to Daily Missions &amp; Goal Tracking.
                        </template>
                        <template v-else-if="auth.isAuthenticated && auth.isPro && auth.isTrial">
                            Active 7-day free trial. Cancel anytime in profile settings.
                        </template>
                        <template v-else>
                            Free for 7 days, then {{ planPrice }}/month. Cancel anytime.
                        </template>
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.pricing-card-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 8px;
}

.pricing-badges {
  display: flex;
  gap: 8px;
  margin-bottom: 12px;
}

.pricing-divider {
  height: 1px;
  background: var(--border);
  margin: 4px 0;
}

.included-free span {
  color: var(--text-muted);
}

.pricing-note {
  margin-top: 12px;
  font-size: 12px;
  line-height: 1.5;
  color: var(--text-muted);
  text-align: center;
}

.btn-plan:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}
</style>