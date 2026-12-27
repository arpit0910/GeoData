<section class="sg-wrap industries section-pad">
    <div><div class="eyebrow">Use cases</div><h2>Powering real business use cases.</h2></div>
    @foreach([
        ['building-columns','Fintech','Display the bank and branch before saving an IFSC.','banking-currency'],
        ['cart-shopping','E-commerce','Suggest city and state at checkout using a PIN code.','pincode-address'],
        ['truck','Logistics','Match postal areas to your delivery zones.','pincode-address'],
        ['chart-column','Investing','Build a stock or mutual fund watchlist.','stocks-mutual-funds'],
        ['chart-line','Financial research','Compare historical equity and benchmark prices.','stocks-mutual-funds'],
        ['code','Developers','Populate location pickers without storing directories.','pincode-address'],
        ['building','Enterprise','Convert amounts for multi-currency invoices.','banking-currency'],
    ] as [$icon,$name,$description,$link])
        <a href="{{ route('solutions.show',$link) }}"><i class="fas fa-{{ $icon }}"></i><h3>{{ $name }}</h3><p>{{ $description }}</p></a>
    @endforeach
</section>
