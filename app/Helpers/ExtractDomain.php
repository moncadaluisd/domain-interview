<?php

namespace App\Helpers;

class ExtractDomain
{
    /**
     * Extract the domain from the input.
     *
     * @param string $input
     * @return string
     */
    public static function execute(string $input): string
    {

            $input = trim($input);
            
            if (!preg_match('#^https?://#i', $input)) {
                $input = 'http://' . $input;
            }
            
            $host = parse_url($input, PHP_URL_HOST) ?? $input;
            
            $host = preg_replace('/^www\./i', '', $host);
            
            if (function_exists('idn_to_ascii')) {
                $ascii = idn_to_ascii($host, 0, INTL_IDNA_VARIANT_UTS46);
                if ($ascii) $host = $ascii;
            }
            
            $host = strtolower($host);
            
            return $host;
        
    }
}