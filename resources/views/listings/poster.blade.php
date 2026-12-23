<div class="tolet-wall" aria-label="টু-লেট নোটিশ">
    <div class="tolet-paper">
        <span class="tolet-tape" aria-hidden="true"></span>
        <div class="tolet-head">টু-লেট</div>
        <div class="tolet-sub">TO-LET · {{ $item->type }}</div>
        <div class="tolet-lines">
            @if($item->tenant_preference && isset(config('tolet.tenant_preferences')[$item->tenant_preference]))
                <div><b>কার জন্য:</b> {{ config('tolet.tenant_preferences')[$item->tenant_preference] }}</div>
            @endif
            @if($item->bedrooms !== null || $item->bathrooms !== null)
                <div>
                    @if($item->bedrooms !== null)<span>{{ $item->bedrooms }} বেড</span>@endif
                    @if($item->bedrooms !== null && $item->bathrooms !== null) · @endif
                    @if($item->bathrooms !== null)<span>{{ $item->bathrooms }} বাথ</span>@endif
                    @if($item->size_sqft) · <span>{{ number_format($item->size_sqft) }} বর্গফুট</span>@endif
                </div>
            @endif
            <div class="tolet-area">⌖ {{ $item->area }}</div>
            <div class="tolet-foot">
                <span class="tolet-rent">৳{{ number_format($item->rent) }}/মাস</span>
                <span class="tolet-month">{{ $item->available_month_label }}</span>
            </div>
        </div>
    </div>
</div>
