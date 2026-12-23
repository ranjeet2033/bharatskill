@extends('layouts.app')

@section('title', $formTitle . ' | BHARAT SKILLNOVA')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-lg-5">
                <div class="bg-white rounded-4 p-4 shadow-sm border h-100">
                    <span class="badge rounded-pill px-3 py-2 mb-3" style="background:rgba(15,157,88,0.12);color:#0F9D58;">DPDP Act 2023</span>
                    <h1 class="h3 fw-bold mb-2" style="color:#0B3D91;">{{ $formTitle }}</h1>
                    <p class="text-muted small mb-4">{{ $formSubtitle }}</p>
                    <ul class="list-unstyled d-grid gap-3 small text-secondary mb-0">
                        @foreach($details as $item)
                            <li class="d-flex gap-2"><i class="fa-solid fa-circle-check text-success mt-1"></i><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm border">
                    <form method="POST" action="{{ $submitRoute }}">
                        @csrf
                        <input type="hidden" name="type" value="{{ $enquiryType }}">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control rounded-3" required value="{{ old('name') }}">
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Mobile Number <span class="text-danger">*</span></label>
                                <input type="text" name="mobile" class="form-control rounded-3" required value="{{ old('mobile') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Email Address</label>
                                <input type="email" name="email" class="form-control rounded-3" value="{{ old('email') }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Subject / Registration ID <span class="text-danger">*</span></label>
                            <input type="text" name="subject" class="form-control rounded-3" required value="{{ old('subject') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Request Details <span class="text-danger">*</span></label>
                            <textarea name="message" rows="4" class="form-control rounded-3" required>{{ old('message') }}</textarea>
                        </div>
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input @error('dpdp_consent') is-invalid @enderror" type="checkbox" value="1" id="dpdp_consent" name="dpdp_consent" {{ old('dpdp_consent') ? 'checked' : '' }} required>
                                <label class="form-check-label small text-secondary" for="dpdp_consent">
                                    I give my explicit consent under the <strong>DPDP Act</strong> for Bharat SkillNova Development Mission to process the above information solely to verify my identity and resolve this request. <span class="text-danger">*</span>
                                </label>
                                @error('dpdp_consent')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <button type="submit" class="btn bsn-btn-primary-pill px-4">Submit Request &rarr;</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
