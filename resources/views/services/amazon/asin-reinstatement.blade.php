@extends('layouts.site')

@section('title', 'Amazon ASIN Reinstatement Service | XpertVA')
@section('meta_description', 'Amazon ASIN reinstatement service: we find why each listing was deactivated, fix the cause and file the appeal to get your ASINs selling again.')
@section('head_tone', 'site-head--on-dark')

@push('head')
<link rel="canonical" href="{{ url('/services/amazon/asin-reinstatement') }}">
<meta property="og:type" content="website">
<meta property="og:title" content="Amazon ASIN Reinstatement Service | XpertVA">
<meta property="og:description" content="Deactivated or suppressed ASINs diagnosed, fixed and appealed in Seller Central, then checked until the offer is buyable again.">
<meta property="og:url" content="{{ url('/services/amazon/asin-reinstatement') }}">
<meta property="og:image" content="{{ asset('assets/amazon-cases/asin-reinstatement-approved.jpg') }}">
<meta name="twitter:card" content="summary_large_image">
@endpush

@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "Service",
  "name": "Amazon ASIN Reinstatement",
  "serviceType": "Amazon ASIN Reinstatement",
  "provider": { "@@id": "https://xpertva.com/#organization" },
  "areaServed": { "@@type": "Country", "name": "United States" },
  "description": "Diagnosis and appeal of deactivated, suppressed and blocked Amazon ASINs: finding the policy reason, fixing the listing or documents, filing the appeal or Plan of Action, and confirming the offer is buyable again.",
  "url": "{{ url('/services/amazon/asin-reinstatement') }}"
}
</script>
@endpush

@section('content')
@include('site.service', [
    'parent'   => ['label' => 'Amazon services', 'route' => 'services.amazon'],
    'title'    => 'Amazon ASIN Reinstatement Service',
    'kicker'   => 'Amazon account health',
    'lede'     => 'A deactivated ASIN sells nothing and loses rank every day it is down. We find out why, fix it, and get it back.',
    'photo'    => 'assets/photos/analytics-screen.jpg',
    'photoAlt' => 'A screen of marketplace performance charts on an analyst\'s desk.',
    'intro'    => 'Amazon takes ASINs down for dozens of reasons: a listing policy flag, an intellectual property complaint, a missing safety document, a pricing alert or an authenticity complaint. Each one needs different evidence. Most failed appeals fail because the seller resubmitted without fixing the cause. Our ASIN reinstatement service starts with the exact reason on each ASIN and only appeals once the listing would pass.',
    'definition' => 'Amazon ASIN reinstatement is the work of getting a deactivated, suppressed or blocked product listing selling again. It means reading the reason in Account Health, correcting the listing or supplying the documents Amazon asks for, filing the appeal or Plan of Action, and checking the offer is live and buyable afterwards. XpertVA handles each step inside your Seller Central account.',
    'process' => [
        ['name' => 'Read the reason', 'desc' => 'We open Account Health, the policy violation and the performance notification for every affected ASIN and group them by cause, because the cause decides what Amazon will accept.'],
        ['name' => 'Fix the listing first', 'desc' => 'Restricted claims are removed, missing compliance documents are gathered, prices are corrected and detail pages are cleaned before anything is submitted.'],
        ['name' => 'File the appeal', 'desc' => 'We submit the appeal from Account Health, with a Plan of Action where Amazon requires one: root cause, the corrective steps taken and the preventive steps that stop it happening again.'],
        ['name' => 'Confirm it sells', 'desc' => 'After approval we check each offer is buyable, refresh price and quantity where needed and follow up on the same case for any detail page that does not come back.'],
    ],
    'deliverables' => [
        'A list of every affected ASIN with its reason and the fix it needs',
        'Corrected listings, with the changes recorded',
        'Compliance documents and invoices checked before upload',
        'Appeals and Plans of Action written and filed',
        'Case follow-up until each ASIN is reinstated or Amazon gives a final answer',
        'A short note on how to stop the same flag recurring',
    ],
    'fitFor' => [
        'Sellers with one or more ASINs deactivated, suppressed or marked "at risk" in Account Health',
        'Brands whose listings were taken down after an IP, authenticity or safety complaint',
        'Accounts where an appeal has already been refused and the next one has to be right',
        'Sellers who want a second person checking a Plan of Action before it goes in',
    ],
    'notFitFor' => [
        'The product itself breaks Amazon policy or the law and cannot be made compliant',
        'You need the whole selling account reinstated after a suspension: that is our account health service',
        'You want an appeal filed without changing the listing that caused the problem',
    ],
    'faqs' => [
        ['Why was my ASIN deactivated?', 'The reason is shown in Seller Central under Performance, Account Health, usually in the Listing policy violations or Product policy compliance sections, and in the notification Amazon sent. Common reasons are restricted product claims, intellectual property complaints, missing safety or compliance documents, pricing alerts and authenticity complaints.'],
        ['How long does ASIN reinstatement take?', 'It depends on the reason and on Amazon. Simple listing fixes can be reviewed within days. In one of our cases Amazon reinstated several ASINs and said they would be active within 24 hours. Appeals that need documents or a Plan of Action take longer, and Amazon can ask for more information.'],
        ['Do I need a Plan of Action to reinstate an ASIN?', 'Not always. Some listing issues are cleared by correcting the listing and requesting a review. Authenticity, safety and repeated policy issues usually need a Plan of Action that explains the root cause, what was corrected and what will prevent it happening again.'],
        ['What if my appeal was already rejected?', 'We read Amazon\'s reply for what was missing, fix that, and resubmit with the evidence it asked for. Resubmitting the same appeal again rarely works.'],
        ['How much does ASIN reinstatement cost?', 'We quote after a free consultation, in writing, based on the number of ASINs and what each one needs. You see the scope and the figure before we start.'],
    ],
    'capabilities' => [
        ['name' => 'Listing policy violations', 'desc' => 'Restricted words, prohibited claims, wrong category and detail page rule breaks corrected so the listing passes review.'],
        ['name' => 'IP and authenticity complaints', 'desc' => 'Complaint details read, supplier invoices and authorization checked, and the rights owner contacted for a retraction where that is the route.'],
        ['name' => 'Safety and compliance documents', 'desc' => 'Test reports, safety data sheets, certificates and labels gathered and matched to what the category requires.'],
        ['name' => 'Pricing and suppressed offers', 'desc' => 'Fair Pricing alerts and suppressed Featured Offers fixed by correcting the price, list price or shipping template.'],
        ['name' => 'Plans of Action', 'desc' => 'Root cause, corrective steps and preventive steps written plainly, specific to your account, with no copied templates.'],
        ['name' => 'Follow-through', 'desc' => 'Cases followed to a final answer, offers refreshed after approval and the fix logged so it does not recur.'],
    ],
    'proof' => [
        ['value' => '24 hrs', 'label' => 'Time Amazon gave for several ASINs to go live again in one of our cases'],
        ['value' => '15 yrs', 'label' => 'Working inside Seller Central for brands'],
    ],
    'evidence' => [
        'heading' => 'What a reinstatement looks like',
        'text'    => 'This is Amazon Selling Partner Support\'s reply on one of our cases. It confirms the ASINs were reviewed and reinstated, says the change takes up to 24 hours, and warns that price and quantity may need updating before the offers go live. That last step is easy to miss, so we check it every time.',
        'image'   => 'assets/amazon-cases/asin-reinstatement-approved.jpg',
        'alt'     => 'Amazon Selling Partner Support reply confirming that the requested ASINs have been reviewed and reinstated, active within 24 hours.',
        'ratio'   => '1920/540',
    ] + (\Illuminate\Support\Facades\Route::has('work.amazon-case') ? ['link' => ['Read the full case', route('work.amazon-case', 'amazon-asin-reinstatement')]] : []),
    'related' => [
        ['Amazon account health management', 'services.amazon.account-management'],
        ['Amazon brand protection', 'services.amazon.brand-protection'],
        ['Amazon listing optimization', 'services.amazon.listing-optimization'],
        ['Our Amazon case files', 'work.amazon-cases'],
    ],
])
@endsection
