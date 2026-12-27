@php
    $available=collect(config('solutions'))->reject(fn($product)=>!empty($product['upcoming']));
    $requested=explode(',',is_string(request('products'))?request('products'):'pincode-address');
    $options=[];
    foreach($cycles as $period=>$plans){
        foreach($plans as $candidate){
            $options[]=[
                'period'=>$period,'name'=>$candidate->name,
                'price'=>round($candidate->amount-$candidate->discount_amount,2),
                'credits'=>$candidate->api_hits_limit,
                'products'=>$available->filter(fn($item)=>app(\App\Services\PublicPlanCatalog::class)->covers($candidate,$item))->keys()->all(),
                'url'=>route('pricing',['plan'=>$candidate->id,'billing'=>$period]).'#plan-'.$candidate->id,
            ];
        }
    }
@endphp
<section id="estimate" class="business sg-wrap">
    <small>Plan calculator</small>
    <h2>How many calls will you make?</h2>
    <div class="business-grid">
        <form id="estimate-form" data-sales="{{ route('contact') }}">
            <fieldset><legend>Required API products</legend>
                @foreach($available as $slug=>$item)
                    <label><input type="checkbox" name="products" value="{{ $slug }}" @checked(in_array($slug,$requested,true))> {{ $item['name'] }}</label>
                @endforeach
            </fieldset>
            <label>Successful requests per month<input type="number" min="1" max="999999999" name="volume" value="{{ filter_var(request('volume'), FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>999999999]]) ?: 10000 }}" required></label>
            <label>Expected growth (%)<input type="number" min="0" max="1000" name="growth" value="20" required></label>
            <label>Billing<select name="billing">@foreach($cycles as $period=>$plans)@if($plans->isNotEmpty())<option value="{{ $period }}" @selected($period===$billing)>{{ ucfirst($period) }}</option>@endif @endforeach</select></label>
            <button class="sg-btn">Compare plans →</button>
        </form>
        <div><div id="estimate-results" aria-live="polite"></div>
            <p>Estimates assume one credit per successful request. Yearly subscriptions refresh credits monthly. A match covers the complete selected product groups. Confirm individual endpoints before purchase.</p>
            <a href="{{ route('contact',['subject'=>'Enterprise sales']) }}" id="estimate-sales">Discuss enterprise access ↗</a>
        </div>
    </div>
    <script id="offers" type="application/json">@json($options)</script>
</section>
