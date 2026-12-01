@php
    $gs = $generalsetting ?? null;
    $activePixels = collect($pixels ?? []);
    $fbPixels = $activePixels->filter(fn($p) => ($p->platform ?? 'facebook') === 'facebook' && !empty($p->code))->values();
    $tiktokPixels = $activePixels->filter(fn($p) => ($p->platform ?? '') === 'tiktok' && !empty($p->code))->values();
    $ga4Pixels = $activePixels->filter(fn($p) => ($p->platform ?? '') === 'google_analytics' && !empty($p->code))->values();
    $snapPixels = $activePixels->filter(fn($p) => ($p->platform ?? '') === 'snapchat' && !empty($p->code))->values();
    $pinterestPixels = $activePixels->filter(fn($p) => ($p->platform ?? '') === 'pinterest' && !empty($p->code))->values();
    $twitterPixels = $activePixels->filter(fn($p) => ($p->platform ?? '') === 'twitter' && !empty($p->code))->values();
    $linkedinPixels = $activePixels->filter(fn($p) => ($p->platform ?? '') === 'linkedin' && !empty($p->code))->values();
    $gtmList = collect($gtm_code ?? [])->filter(fn($g) => !empty($g->code))->values();
@endphp

@if(!empty($gs?->facebook_domain_verification))
<meta name="facebook-domain-verification" content="{{ $gs->facebook_domain_verification }}" />
@else
<meta name="facebook-domain-verification" content="38f1w8335btoklo88dyfl63ba3st2e" />
@endif
@if(!empty($gs?->google_site_verification))
<meta name="google-site-verification" content="{{ $gs->google_site_verification }}" />
@endif

<script>
    window.dataLayer = window.dataLayer || [];
    window.gtag = window.gtag || function(){ window.dataLayer.push(arguments); };
    window.scTrackingConfig = {
        hasGtm: {{ $gtmList->isNotEmpty() ? 'true' : 'false' }},
        hasGa4: {{ $ga4Pixels->isNotEmpty() ? 'true' : 'false' }},
        hasFb: {{ $fbPixels->isNotEmpty() ? 'true' : 'false' }},
        hasTiktok: {{ $tiktokPixels->isNotEmpty() ? 'true' : 'false' }},
        hasSnap: {{ $snapPixels->isNotEmpty() ? 'true' : 'false' }},
        hasPinterest: {{ $pinterestPixels->isNotEmpty() ? 'true' : 'false' }},
        hasTwitter: {{ $twitterPixels->isNotEmpty() ? 'true' : 'false' }}
    };
</script>

@if($gtmList->isNotEmpty())
@foreach($gtmList as $gtm)
@php $gtmId = 'GTM-' . preg_replace('/^GTM-/i', '', trim((string) $gtm->code)); @endphp
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer', @json($gtmId));</script>
@endforeach
@endif

@if($ga4Pixels->isNotEmpty())
<!-- Google Analytics 4 -->
<script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($ga4Pixels->first()->code) }}"></script>
<script>
    gtag('js', new Date());
    @foreach($ga4Pixels as $ga4)
    gtag('config', @json($ga4->code));
    @endforeach
</script>
@endif

@if($fbPixels->isNotEmpty())
<!-- Facebook / Meta Pixel -->
<script>
    !(function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
    n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)})(window,
    document,'script','https://connect.facebook.net/en_US/fbevents.js');
    @foreach($fbPixels as $pixel)
    fbq('init', @json($pixel->code));
    @endforeach
    fbq('track', 'PageView');
</script>
<noscript>
    @foreach($fbPixels as $pixel)
    <img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id={{ urlencode($pixel->code) }}&ev=PageView&noscript=1" alt="" />
    @endforeach
</noscript>
@endif

@if($tiktokPixels->isNotEmpty())
<!-- TikTok Pixel -->
<script>
    !function (w, d, t) {
        w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=["page","track","identify","instances","debug","on","off","once","ready","alias","group","enableCookie","disableCookie","holdConsent","revokeConsent","grantConsent"],ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);ttq.instance=function(t){for(var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++)ttq.setAndDefer(e,ttq.methods[n]);return e},ttq.load=function(e,n){var r="https://analytics.tiktok.com/i18n/pixel/events.js",o=n&&n.partner;ttq._i=ttq._i||{},ttq._i[e]=[],ttq._i[e]._u=r,ttq._t=ttq._t||{},ttq._t[e]=+new Date,ttq._o=ttq._o||{},ttq._o[e]=n||{};n=document.createElement("script");n.type="text/javascript",n.async=!0,n.src=r+"?sdkid="+e+"&lib="+t;e=document.getElementsByTagName("script")[0];e.parentNode.insertBefore(n,e)};
        @foreach($tiktokPixels as $ttp)
        ttq.load(@json($ttp->code));
        @endforeach
        ttq.page();
    }(window, document, 'ttq');
</script>
@endif

@if($snapPixels->isNotEmpty())
<!-- Snapchat Pixel -->
<script>
    (function(e,t,n){if(e.snaptr)return;var a=e.snaptr=function(){a.handleRequest?a.handleRequest.apply(a,arguments):a.queue.push(arguments)};a.queue=[];var s='script';r=t.createElement(s);r.async=!0;r.src=n;var u=t.getElementsByTagName(s)[0];u.parentNode.insertBefore(r,u);})(window,document,'https://sc-static.net/scevent.min.js');
    @foreach($snapPixels as $sp)
    snaptr('init', @json($sp->code));
    @endforeach
    snaptr('track', 'PAGE_VIEW');
</script>
@endif

@if($pinterestPixels->isNotEmpty())
<!-- Pinterest Tag -->
<script>
    !function(e){if(!window.pintrk){window.pintrk=function(){window.pintrk.queue.push(Array.prototype.slice.call(arguments))};var n=window.pintrk;n.queue=[],n.version="3.0";var t=document.createElement("script");t.async=!0,t.src=e;var r=document.getElementsByTagName("script")[0];r.parentNode.insertBefore(t,r)}}("https://s.pinimg.com/ct/core.js");
    @foreach($pinterestPixels as $pp)
    pintrk('load', @json($pp->code));
    @endforeach
    pintrk('page');
</script>
@endif

@if($twitterPixels->isNotEmpty())
<!-- X (Twitter) Pixel -->
<script>
    !function(e,t,n,s,u,a){e.twq||(s=e.twq=function(){s.exe?s.exe.apply(s,arguments):s.queue.push(arguments);},s.version='1.1',s.queue=[],u=t.createElement(n),u.async=!0,u.src='https://static.ads-twitter.com/uwt.js',a=t.getElementsByTagName(n)[0],a.parentNode.insertBefore(u,a))}(window,document,'script');
    @foreach($twitterPixels as $tp)
    twq('config', @json($tp->code));
    @endforeach
</script>
@endif

@if($linkedinPixels->isNotEmpty())
<!-- LinkedIn Insight Tag -->
<script>
    window._linkedin_data_partner_ids = window._linkedin_data_partner_ids || [];
    @foreach($linkedinPixels as $lp)
    window._linkedin_data_partner_ids.push(@json($lp->code));
    @endforeach
    (function(l){if(!l){window.lintrk=function(a,b){window.lintrk.q.push([a,b])};window.lintrk.q=[]}var s=document.getElementsByTagName("script")[0];var b=document.createElement("script");b.type="text/javascript";b.async=true;b.src="https://snap.licdn.com/li.lms-analytics/insight.min.js";s.parentNode.insertBefore(b,s);})(window.lintrk);
</script>
@endif

@if(!empty($gs?->custom_css))
<style id="sc-custom-css">
{!! $gs->custom_css !!}
</style>
@endif

@if(!empty($gs?->custom_head_html))
{!! $gs->custom_head_html !!}
@endif
