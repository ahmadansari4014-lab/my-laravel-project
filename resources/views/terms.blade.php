@extends('layouts.app')

@section('title', 'Terms of Service')

@section('content')
<div class="cd-photo bg-slate-50 py-20">
        @include('partials.section-bg', ['photo' => 'plans'])
    <div class="max-w-4xl mx-auto px-6">
        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 p-10 md:p-16 border border-slate-100">
            <h1 class="text-4xl font-extrabold text-slate-900 mb-6">Terms of Service</h1>
            <p class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-10">Last Updated: November 4, 2026</p>

            <div class="prose prose-slate max-w-none text-slate-600 space-y-6">
                <p>These Terms of Service ("Terms") govern your access to and use of the services provided by {{ config('company.legal_name') }}, {{ config('company.entity_description') }} ("{{ config('company.brand') }}," "we," "us," or "our"). By engaging our services or using our website, you agree to be bound by these Terms.</p>

                <h3 class="text-2xl font-bold text-slate-900 mt-10 mb-4">1. Scope of Services</h3>
                <p>{{ config('company.brand') }} provides remote operational support, including virtual assistance, digital marketing, website architecture, and bookkeeping. The specific deliverables, timelines, and fees for your engagement will be detailed in a customized Service Agreement or Proposal provided during onboarding.</p>

                <h3 class="text-2xl font-bold text-slate-900 mt-10 mb-4">2. Client Responsibilities</h3>
                <p>To ensure the successful delivery of our services, you agree to:</p>
                <ul class="list-disc pl-5 space-y-2">
                    <li>Provide timely access to the necessary platforms, software, and information required for our team to complete their tasks.</li>
                    <li>Ensure that you have the legal right to grant us access to any third-party systems (e.g., CRMs, financial software).</li>
                    <li>Review and approve deliverables in a timely manner.</li>
                </ul>

                <h3 class="text-2xl font-bold text-slate-900 mt-10 mb-4">3. Confidentiality and Non-Disclosure</h3>
                <p>We treat all client data, business strategies, and financial records with strict confidentiality. {{ config('company.brand') }} agrees not to disclose any proprietary business information to unauthorized third parties. Both parties may opt to sign a separate Non-Disclosure Agreement (NDA) prior to the commencement of services.</p>

                <h3 class="text-2xl font-bold text-slate-900 mt-10 mb-4">4. Intellectual Property</h3>
                <p>Upon receipt of full payment, all deliverables created specifically for your business (including website code, graphic assets, and written content) become your exclusive property. {{ config('company.brand') }} retains the right to display non-confidential project outcomes in our portfolio and case studies, unless explicitly requested otherwise.</p>

                <h3 class="text-2xl font-bold text-slate-900 mt-10 mb-4">5. Payment and Cancellation</h3>
                <p>Invoices are processed according to the schedule outlined in your specific Service Agreement. Our engagements operate without long-term lock-in contracts unless otherwise specified. Either party may terminate a month-to-month service agreement with a standard 14-day written notice.</p>

                <h3 class="text-2xl font-bold text-slate-900 mt-10 mb-4">6. Limitation of Liability</h3>
                <p>While we strive to provide flawless execution, {{ config('company.brand') }} shall not be held liable for any indirect, incidental, or consequential damages resulting from the use of our services, including data loss caused by third-party software outages or pre-existing system errors.</p>
                
                <h3 class="text-2xl font-bold text-slate-900 mt-10 mb-4">7. Text Messages</h3>
                <p>If you opt in to receive text messages from us, our <a href="{{ route('sms-terms') }}" class="text-blue-600 underline">SMS Terms</a> apply. Reply STOP to opt out at any time, or HELP for help.</p>

                <h3 class="text-2xl font-bold text-slate-900 mt-10 mb-4">8. Privacy</h3>
                <p>Our <a href="{{ route('privacy') }}" class="text-blue-600 underline">Privacy Policy</a> explains how we collect and use personal information.</p>

                <h3 class="text-2xl font-bold text-slate-900 mt-10 mb-4">9. Governing Law</h3>
                <p>These Terms are governed by the laws of the State of New Mexico, United States, without regard to its conflict-of-law rules.</p>

                <h3 class="text-2xl font-bold text-slate-900 mt-10 mb-4">10. Contact Information</h3>
                <address class="not-italic">
                    <p class="font-bold">{{ config('company.legal_name') }}</p>
                    <p>{{ config('company.address.street') }}, {{ config('company.address.suite') }}, {{ config('company.address.city') }}, {{ config('company.address.state') }} {{ config('company.address.zip') }}</p>
                    <p>Phone: <a href="tel:{{ config('company.phone.tel') }}" class="text-blue-600 underline">{{ config('company.phone.display') }}</a> &middot; Email: <a href="mailto:{{ config('company.email') }}" class="text-blue-600 underline">{{ config('company.email') }}</a></p>
                </address>
            </div>
        </div>
    </div>
</div>
@endsection