<?php

namespace Sunnysideup\PaymentDirectcredit;

use Override;
use SilverStripe\Core\Config\Config;
use Sunnysideup\Ecommerce\Config\EcommerceConfig;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\Form;
use SilverStripe\Forms\HiddenField;
use SilverStripe\Forms\LiteralField;
use Sunnysideup\Ecommerce\Model\Money\EcommercePayment;
use Sunnysideup\Ecommerce\Model\Order;
use Sunnysideup\Ecommerce\Money\Payment\PaymentResults\EcommercePaymentSuccess;

/**
 * Payment object representing a DirectCredit payment.
 */
class DirectCreditPayment extends EcommercePayment
{
    private static $table_name = 'DirectCreditPayment';

    /**
     * Message shown before payment is made.
     *
     * @var string
     */
    private static $before_payment_message = 'Pay by direct credit into our bank account.';

    /**
     * Message shown after payment is made.
     *
     * @var string
     */
    private static $after_payment_message = 'Please transfer the payment to our bank account. We will send you our bank account.';

    /**
     * Default Status for Payment.
     *
     * @var string
     */
    private static $default_status = EcommercePayment::PENDING_STATUS;

    /**
     * Process the DirectCredit payment method.
     *
     * @param mixed $data
     */
    #[Override]
    public function processPayment($data, Form $form)
    {
        $this->Status = Config::inst()->get(DirectCreditPayment::class, 'default_status');
        $this->Message = $this->afterPaymentMessage();
        $this->write();

        return EcommercePaymentSuccess::create();
    }

    #[Override]
    public function getPaymentFormFields($amount = 0, ?Order $order = null): FieldList
    {
        return FieldList::create(LiteralField::create($this->ClassName . '_BeforeMessage', '<div id="' . $this->ClassName . '_BeforeMessage">' .
            Config::inst()->get(DirectCreditPayment::class, 'before_payment_message') .
            '</div>'), HiddenField::create($this->ClassName, $this->ClassName, 0));
    }

    #[Override]
    public function getPaymentFormRequirements(): array
    {
        return [];
    }

    protected function afterPaymentMessage(): string
    {
        $message = (string) EcommerceConfig::inst()->DirectCreditPaymentAfterMessage;
        if ($message) {
            return $message;
        }

        return (string) Config::inst()->get(DirectCreditPayment::class, 'after_payment_message');
    }
}
