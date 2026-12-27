<?php

// Public, illustrative response excerpts. Never put credentials or account data here.
return [
    'pincode-address' => [
        'path' => 'pincode/', 'label' => 'PIN code', 'title' => 'Location intelligence',
        'samples' => [
            '302001' => ['pincode' => '302001', 'city' => 'Jaipur', 'state' => 'Rajasthan', 'country' => 'India', 'country_code' => 'IN'],
            '400001' => ['pincode' => '400001', 'city' => 'Mumbai', 'state' => 'Maharashtra', 'country' => 'India', 'country_code' => 'IN'],
        ],
        'fields' => 'PIN code, city, state, area, county, country and coordinates where available.',
        'faq' => ['Can a PIN code confirm a street address?', 'No. Use the returned locality as a suggestion and ask the user to confirm the street and building.'],
    ],
    'banking-currency' => [
        'path' => 'bank/ifsc/', 'label' => 'IFSC', 'title' => 'Banking infrastructure',
        'samples' => [
            'SBIN0000691' => ['ifsc' => 'SBIN0000691', 'bank_name' => 'State Bank of India', 'branch' => 'New Delhi Main Branch', 'city' => 'New Delhi'],
            'HDFC0000001' => ['ifsc' => 'HDFC0000001', 'bank_name' => 'HDFC Bank', 'city' => 'Mumbai', 'state' => 'Maharashtra'],
        ],
        'fields' => 'IFSC, bank name, branch address, MICR and payment network indicators.',
        'faq' => ['Does an IFSC lookup verify the account holder?', 'No. It returns branch reference data and does not access private accounts or balances.'],
    ],
    'stocks-mutual-funds' => [
        'path' => 'equities/search?q=', 'label' => 'Symbol', 'title' => 'Financial market data',
        'samples' => [
            'TCS' => [['nse_symbol' => 'TCS', 'company_name' => 'Tata Consultancy Services', 'isin' => 'INE467B01029']],
            'INFY' => [['nse_symbol' => 'INFY', 'company_name' => 'Infosys', 'isin' => 'INE009A01021']],
        ],
        'fields' => 'Equity search returns symbols, company names and ISINs. Separate endpoints provide index history, fund NAV and NAV dates.',
        'faq' => ['Can I compare a stock with a benchmark?', 'Use the equity comparison endpoint with an ISIN and an index. Comparison requires overlapping price history.'],
    ],
];
