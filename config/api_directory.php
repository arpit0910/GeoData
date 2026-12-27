<?php

// Curated GET operations. The route contract test keeps examples in sync.
return [
    'Location' => [
        ['PIN lookup','pincode/302001','Suggest city, state and country at checkout.','pincode-address'],
        ['Indian post offices','india/pincode/302001','Look up postal records using a six-digit PIN.'],
        ['Country directory','countries','Offer a country selector before narrowing the address.'],
        ['State directory','countries/IN/states','List the states for a selected country.'],
    ],
    'Banking' => [
        ['IFSC lookup','bank/ifsc/SBIN0000691','Show the bank and available branch details for a beneficiary.','banking-currency'],
        ['Nearby branches','pincodes/400001/banks','Find banking options by postal code.'],
        ['Bank directory','banks','List banks for a selection field.'],
    ],
    'Currency' => [
        ['Convert currency','currency/convert?from=INR&to=USD&amount=100','Estimate an invoice amount in another currency.'],
    ],
    'Stocks' => [
        ['Stock search','equities/search?q=TCS','Find a listed company by symbol for a watchlist.','stocks-mutual-funds'],
        ['Price history','equity/INE467B01029/history','Look up historical prices by ISIN.'],
        ['Top gainers','equities/analysis/top-gainers','Show rising equities in a market summary.'],
    ],
    'Indices' => [
        ['Index snapshot','indices/snapshot','Show stored index levels and daily ranges.','indices'],
        ['Index history','indices/NIFTY_50/history','Retrieve available history for an index code.'],
    ],
    'Mutual funds' => [
        ['Scheme directory','mf/list','Find schemes with available NAV and publication dates.','funds'],
        ['Fund history','mf/history/{isin}','Retrieve historical NAV records by fund ISIN.'],
        ['Compare funds','mf/compare','Compare two or more schemes using the isins parameter.'],
    ],
    'Vehicles' => [
        ['RC verification and challans',null,'Tell us what you need to check during fleet onboarding.'],
    ],
];
