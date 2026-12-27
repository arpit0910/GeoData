<?php

use App\Models\SubscriptionFeature as Feature;

return [
    'pincode-address' => [
        'name' => 'Pincode & Address',
        'icon' => 'location-dot',
        'features' => [Feature::MODULE_ADDRESS_API, Feature::MODULE_INDIA_PINCODE_API],
        'docs' => 'core-api',
        'summary' => 'Find localities by PIN code and fill in city, state and country details.',
        'intro' => 'Give shoppers a shorter checkout. Start with an Indian PIN code, let them select their locality and ask only for the street details you still need.',
        'uses' => [
            'Delivery addresses' => ['Suggest locality details and let the customer confirm the delivery address.', 'india/pincode/302001'],
            'Location search' => ['Let support teams search postal records using the pincode query parameter.', 'pincodes/search'],
            'International sign-up' => ['Populate country selectors from a shared directory, then narrow the choices to states and cities.', 'countries'],
        ],
    ],
    'banking-currency' => [
        'name' => 'Banking & Currency',
        'icon' => 'building-columns',
        'features' => [Feature::MODULE_BANKING_CURRENCY_API, Feature::MODULE_IFSC_API],
        'docs' => 'banking-api',
        'summary' => 'Look up IFSC codes, find bank branches and convert currencies.',
        'intro' => 'Show the bank and branch behind an IFSC before a customer saves a beneficiary. Add currency conversion to quotes and invoices.',
        'uses' => [
            'Beneficiary setup' => ['Show branch details for the entered IFSC so the customer can check their selection.', 'bank/ifsc/SBIN0000691'],
            'Branch finder' => ['Help users find nearby banking options by entering a PIN code.', 'pincodes/400001/banks'],
            'Cross-border quotes' => ['Convert an amount into a customer’s preferred currency for a price estimate. Supply from, to and amount.', 'currency/convert'],
        ],
    ],
    'stocks-mutual-funds' => [
        'name' => 'Stocks & Mutual Funds',
        'icon' => 'chart-line',
        'features' => [Feature::MODULE_STOCKS_MUTUAL_FUNDS_API],
        'docs' => 'equity-api',
        'summary' => 'Track stocks, indices, mutual fund NAVs and historical prices.',
        'intro' => 'Bring Indian equity and fund research into your product. Help investors discover securities, compare schemes and follow market movements.',
        'uses' => [
            'Stock discovery' => ['Build a directory of listed companies for your watchlist picker.', 'equities'],
            'Fund comparison' => ['Let investors select schemes to review side by side using two or more fund identifiers in the isins parameter.', 'mf/compare'],
            'Market overview' => ['Highlight rising equities in a daily market summary alongside your index dashboard.', 'equities/analysis/top-gainers'],
        ],
    ],
    'rc-verification-challan' => [
        'name' => 'RC Verification & Challan',
        'icon' => 'car-side',
        'upcoming' => true,
        'summary' => 'Planned registration certificate checks and traffic challan lookups.',
        'intro' => 'We’re planning APIs for registration certificate (RC) verification and traffic challan lookups. Tell us what your vehicle workflow needs before launch.',
        'uses' => [
            'Fleet onboarding' => ['Check registration details when adding a vehicle to a fleet.'],
            'Used vehicle checks' => ['Review registration information and outstanding challans before a handover.'],
            'Challan tracking' => ['Help fleet managers identify vehicles with traffic penalties that need attention.'],
        ],
    ],
];
