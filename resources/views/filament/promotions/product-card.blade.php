@php
    /** @var \App\Models\Motorcycle $record */
    $record = $getRecord();
    $original = (float) $record->original_price;
    $sale = $record->pivot?->sale_price !== null ? (float) $record->pivot->sale_price : null;
    $saving = $sale !== null ? max(0, $original - $sale) : 0;
    $percent = $original > 0 && $saving > 0 ? (int) round($saving / $original * 100) : 0;
    $note = $record->pivot?->offer_note;
    $isLoss = $sale !== null && $sale >= $original;
@endphp

<div class="ad-pcard">
    <div class="ad-pcard-media">
        <img src="{{ $record->listImageUrl() }}" alt="{{ $record->name }}" loading="lazy">

        @if ($record->brand)
            <span class="ad-pcard-chip">{{ $record->brand }}</span>
        @endif

        @if ($percent > 0)
            <span class="ad-pcard-off">−{{ $percent }}%</span>
        @endif
    </div>

    <div class="ad-pcard-body">
        <h4 class="ad-pcard-name" title="{{ $record->name }}">{{ $record->name }}</h4>

        <div class="ad-pcard-prices">
            <div>
                <span class="ad-pcard-label">Campaign price</span>
                <span class="ad-pcard-sale">{{ $sale !== null ? 'MVR '.number_format($sale) : '—' }}</span>
            </div>
            <div class="ad-pcard-was">
                <span class="ad-pcard-label">Was</span>
                <s>MVR {{ number_format($original) }}</s>
            </div>
        </div>

        @if ($isLoss)
            <div class="ad-pcard-save is-warn">Sale price is not below the original price, so this bike shows no offer on the site.</div>
        @elseif ($saving > 0)
            <div class="ad-pcard-save">Customer saves <b>MVR {{ number_format($saving) }}</b></div>
        @endif

        <div @class(['ad-pcard-note', 'is-empty' => blank($note)])>
            <span class="ad-pcard-label">Offer note</span>
            <p>{{ filled($note) ? $note : 'No note. Add one with Edit product.' }}</p>
        </div>
    </div>
</div>
