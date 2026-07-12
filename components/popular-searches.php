<?php
/**
 * Jai Bhim Products - Popular Searches FAQ Accordion Component
 * Centered, mobile-responsive, expandable Q&A section
 */

$popular_searches = [
    [
        'question' => 'Q. MLM Plans &amp; Commission Structure',
        'answer'   => 'Jai Bhim Products Pvt. Ltd. offers <strong>competitive MLM plans</strong> with attractive commission structures. Our plans include <strong>referral bonuses, level commissions, leadership rewards,</strong> and <strong>performance incentives.</strong> Contact our support team or visit our MLM Plans page to explore the complete compensation structure tailored for your growth.',
    ],
    [
        'question' => 'Q. How to Join as a Distributor?',
        'answer'   => 'Joining Jai Bhim Products as a distributor is simple! You can <strong>register online</strong> through our website or connect with an existing distributor. Choose your <strong>starter kit</strong> and <strong>business plan,</strong> complete the registration, and begin your journey toward <strong>financial independence</strong> with our premium wellness products.',
    ],
    [
        'question' => 'Q. Products &amp; Pricing',
        'answer'   => 'We offer a wide range of <strong>premium wellness products</strong> including dry fruits, nuts, seeds, health supplements, and organic food items. Our products are <strong>FSSAI certified</strong> and sourced from the best farms. Pricing is designed to be <strong>affordable for all</strong> with special <strong>distributor discounts</strong> and <strong>bulk pricing options.</strong>',
    ],
    [
        'question' => 'Q. Health Benefits of Our Products',
        'answer'   => 'Our products are packed with <strong>essential nutrients, antioxidants,</strong> and <strong>natural goodness.</strong> From <strong>heart-healthy almonds</strong> to <strong>immunity-boosting nuts and seeds,</strong> every product is selected to support a healthy lifestyle. Regular consumption helps in <strong>improving digestion, boosting immunity,</strong> and <strong>maintaining overall wellness.</strong>',
    ],
    [
        'question' => 'Q. Direct Selling Business Opportunity',
        'answer'   => 'Direct selling with Jai Bhim Products offers you the freedom to <strong>work from home, set your own hours,</strong> and <strong>build a passive income stream.</strong> We provide <strong>comprehensive training, marketing support,</strong> and a <strong>proven business model</strong> to help you succeed as an independent distributor.',
    ],
    [
        'question' => 'Q. Referral &amp; Bonus Program',
        'answer'   => 'Our <strong>referral program</strong> rewards you for spreading the word! Earn <strong>attractive referral bonuses</strong> when you introduce new distributors or customers to Jai Bhim Products. <strong>Monthly performance bonuses, leadership rewards,</strong> and <strong>special incentives</strong> make this a highly rewarding business opportunity.',
    ],
];
?>

<section class="unm-popular-searches-section" aria-label="Popular Searches FAQ">
    <div class="unm-popular-searches-inner">

        <div class="unm-popular-searches-heading">
            <h2>Popular Searches</h2>
        </div>

        <div class="unm-popular-searches-list" id="unm-faq-list">
            <?php foreach ($popular_searches as $index => $item): ?>
            <div class="unm-popular-search-item" id="unm-faq-item-<?php echo $index; ?>">
                <button
                    class="unm-popular-search-header"
                    aria-expanded="false"
                    aria-controls="unm-faq-body-<?php echo $index; ?>"
                    id="unm-faq-btn-<?php echo $index; ?>"
                >
                    <span class="unm-popular-search-question"><?php echo htmlspecialchars($item['question']); ?></span>
                    <svg class="unm-popular-search-toggle-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </button>

                <div
                    class="unm-popular-search-body"
                    id="unm-faq-body-<?php echo $index; ?>"
                    role="region"
                    aria-labelledby="unm-faq-btn-<?php echo $index; ?>"
                >
                    <p class="unm-popular-search-answer"><?php echo $item['answer']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<script>
(function () {
    'use strict';

    var items = document.querySelectorAll('#unm-faq-list .unm-popular-search-item');

    items.forEach(function (item) {
        var btn  = item.querySelector('.unm-popular-search-header');
        var body = item.querySelector('.unm-popular-search-body');

        if (!btn || !body) return;

        btn.addEventListener('click', function () {
            var isOpen = item.classList.contains('active');

            // Close all open items first (accordion behaviour)
            items.forEach(function (other) {
                var otherBody = other.querySelector('.unm-popular-search-body');
                var otherBtn  = other.querySelector('.unm-popular-search-header');
                other.classList.remove('active');
                if (otherBtn)  otherBtn.setAttribute('aria-expanded', 'false');
                if (otherBody) otherBody.style.maxHeight = null;
            });

            // Toggle clicked item
            if (!isOpen) {
                item.classList.add('active');
                btn.setAttribute('aria-expanded', 'true');
                body.style.maxHeight = body.scrollHeight + 'px';
            }
        });
    });
})();
</script>
