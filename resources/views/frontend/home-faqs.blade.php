@php
    $faqEyebrow = option_field('faq_eyebrow') ?: ($data['sections']['faq_eyebrow'] ?? null);
    $faqTitle = option_field('faq_title') ?: ($data['sections']['faq_title'] ?? null);
    $faqContent = option_field('faq_content') ?: ($data['sections']['faq_content'] ?? null);
    $faqBtnTitle = option_field('faq_button_label') ?: ($data['sections']['faq_button_label'] ?? null);
    $faqBtnUrl = option_field('faq_button_url') ?: ($data['sections']['faq_button_url'] ?? route('faqs'));
    $faqBtnTarget = '';
@endphp
<section class="section">
    <div class="faq-layout wrap">
        <div class="stack">
            @if(filled($faqEyebrow))<p class="eyebrow">{{ $faqEyebrow }}</p>@endif
            @if(filled($faqTitle))<h2>{{ $faqTitle }}</h2>@endif
            @if(filled($faqContent))<p>{{ $faqContent }}</p>@endif
            @if(filled($faqBtnTitle))<a class="button secondary" href="{{ $faqBtnUrl }}" @if(!empty($faqBtnTarget)) target="{{ $faqBtnTarget }}" @if($faqBtnTarget === '_blank') rel="noopener noreferrer" @endif @endif>{{ $faqBtnTitle }}</a>@endif
        </div>
        <div class="faq">
            @foreach($faqs as $faq)
                <details>
                    <summary>{{ $faq->question }}</summary>
                    <div>{!! \App\Support\RichText::render($faq->answer) !!}</div>
                </details>
            @endforeach
        </div>
    </div>
</section>
