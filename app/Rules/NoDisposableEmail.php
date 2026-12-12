<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NoDisposableEmail implements ValidationRule
{
    /**
     * Blocked disposable / fake email domains.
     * Only real providers like gmail, yahoo, outlook, etc. are allowed.
     */
    private array $blockedDomains = [
        'mailinator.com', 'guerrillamail.com', 'tempmail.com', 'throwam.com',
        'trashmail.com', 'yopmail.com', 'sharklasers.com', 'guerrillamailblock.com',
        'grr.la', 'guerrillamail.info', 'guerrillamail.biz', 'guerrillamail.de',
        'guerrillamail.net', 'guerrillamail.org', 'spam4.me', 'maildrop.cc',
        'dispostable.com', 'mailnull.com', 'spamgourmet.com', 'spamgourmet.net',
        'spamgourmet.org', 'trashmail.at', 'trashmail.io', 'trashmail.me',
        'trashmail.net', 'trashmail.org', 'trashmail.xyz', 'fakeinbox.com',
        'getonemail.com', 'discard.email', 'spamhereplease.com', 'spamhere.eu',
        'getairmail.com', 'filzmail.com', 'trbvm.com', 'mt2014.com', 'mt2015.com',
        'temporarymail.com', 'mytrashmail.com', 'throwam.com', 'tempinbox.com',
        'mailnesia.com', 'tempr.email', 'discard.cf', 'discard.ga', 'discard.gq',
        'discard.ml', 'discard.tk', 'armyspy.com', 'cuvox.de', 'dayrep.com',
        'einrot.com', 'fleckens.hu', 'gustr.com', 'jourrapide.com', 'rhyta.com',
        'superrito.com', 'teleworm.us', 'getnada.com', 'tempail.com',
        'temp-mail.org', 'temp-mail.io', 'throwaway.email', 'spamfree24.org',
        '10minutemail.com', '10minutemail.net', '10minutemail.org',
        'minutemail.com', 'mailmetrash.com', 'spamevader.com', 'receivemail.org',
        'spamex.com', 'binkmail.com', 'safetymail.info', 'privacy.net',
        'spaml.de', 'spaml.com', 'no-spam.ws', 'spam.la', 'mailzilla.com',
        'spamfree.eu', 'objectmail.com', 'tradermail.info', 'twoweirdtricks.com',
        'wegwerfmail.de', 'wegwerfmail.net', 'wegwerfmail.org', 'bspamfree.org',
        'tempsky.com', 'spacemail.info', 'mailpick.biz', 'discardmail.com',
        'discardmail.de', 'tempinbox.com', 'tempemail.net', 'inoutmail.de',
        'inoutmail.eu', 'inoutmail.info', 'inoutmail.net', 'spambox.us',
        'trashmail.fr', 'boxtemp.com.br', 'crazymailing.com', 'hmamail.com',
    ];

    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $fail('Please enter a valid email address.');
            return;
        }

        $domain = strtolower(substr(strrchr($value, '@'), 1));

        if (in_array($domain, $this->blockedDomains, true)) {
            $fail('Disposable or temporary email addresses are not allowed. Please use a real email (Gmail, Yahoo, Outlook, etc.).');
            return;
        }

        // Domain must have a valid TLD (at least 2 chars after last dot)
        $parts = explode('.', $domain);
        if (count($parts) < 2 || strlen(end($parts)) < 2) {
            $fail('Please enter a valid email address with a real domain.');
        }
    }
}
