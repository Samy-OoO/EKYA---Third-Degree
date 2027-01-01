<?php
// Rule-based parts of the AI pipeline (not machine learning):
// the request rule (more rules are added next).
class TextRules
{
    private static function contains($text, $phrase)
    {
        return preg_match('/\b' . preg_quote($phrase, '/') . '\b/', $text) === 1;
    }

    // Same rule as is_clear_request() in ai/src/common.py. If you change one, change both.
    // The tweets taught the model that "rescue" usually means a rescue that already happened,
    // so "please send rescue team" can come out as help_offered. A clear ask + a need, and no offer words, is a request.
    const ASK_PHRASE = '/\b(please send|pls send|send (a |an |the )?(rescue|ambulance|doctor|boat|boats|helicopter)|we need|i need|we urgently need|need (a |an )?(rescue|ambulance|doctor)|rescue us|evacuate us)\b/';
    const NEED_WORD = '/\b(rescue|ambulance|doctor|medicine|medical|first aid|food|water|rice|tent|tents|tarpaulin|blanket|blankets|shelter|boat|boats|helicopter|evacuate|blood|insulin|help|trapped|stuck|stranded)\b/';
    const OFFER_WORD = '/\b(offering|offer|we can|i can|available|ready to|donate|donated|donation|free|volunteers welcome|distributed|delivering|deployed|reached|arrived|rescued|anyone who)\b/';

    // $cleaned must already be cleaned with Classifier::clean()
    public static function isClearRequest($cleaned)
    {
        return preg_match(self::ASK_PHRASE, $cleaned) && preg_match(self::NEED_WORD, $cleaned)
            && !preg_match(self::OFFER_WORD, $cleaned);
    }
}
