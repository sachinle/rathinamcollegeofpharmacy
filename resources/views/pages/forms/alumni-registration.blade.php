<section class="college-form" aria-labelledby="alumni-registration-title">
    <p class="eyebrow"><span></span> Stay connected</p>
    <h2 id="alumni-registration-title">Alumni registration</h2>
    <p class="college-form__intro">Share your details to stay connected with the Rathinam College of Pharmacy alumni community.</p>

    @include('pages.forms.messages')

    <form class="submission-form" method="POST" action="{{ route('alumni.registration.submit') }}" data-validate-form novalidate>
        @csrf

        <div class="submission-form__grid">
            <div class="form-field">
                <label for="registration-name">Name <span aria-hidden="true">*</span></label>
                <input id="registration-name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" minlength="2" maxlength="120" data-validate-type="name" placeholder="Enter your full name" class="@error('name') is-invalid @enderror" @error('name') aria-invalid="true" @enderror required>
                @error('name')
                    <p class="form-field__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="registration-enrollment">Enrollment number <span aria-hidden="true">*</span></label>
                <input id="registration-enrollment" name="enrollment_number" type="text" value="{{ old('enrollment_number') }}" minlength="3" maxlength="60" data-validate-type="enrollment" placeholder="e.g., RPH-2023-001" class="@error('enrollment_number') is-invalid @enderror" @error('enrollment_number') aria-invalid="true" @enderror required>
                @error('enrollment_number')
                    <p class="form-field__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="registration-batch">Batch <span aria-hidden="true">*</span></label>
                <input id="registration-batch" name="batch" type="text" value="{{ old('batch') }}" minlength="2" maxlength="60" placeholder="e.g., 2023–2027" class="@error('batch') is-invalid @enderror" @error('batch') aria-invalid="true" @enderror required>
                @error('batch')
                    <p class="form-field__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="registration-year">Year of leaving <span aria-hidden="true">*</span></label>
                <input id="registration-year" name="year_of_leaving" type="text" inputmode="numeric" pattern="[0-9]{4}" data-validate-type="year" value="{{ old('year_of_leaving') }}" maxlength="4" placeholder="e.g., 2027" class="@error('year_of_leaving') is-invalid @enderror" @error('year_of_leaving') aria-invalid="true" @enderror required>
                @error('year_of_leaving')
                    <p class="form-field__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="registration-email">Email address <span aria-hidden="true">*</span></label>
                <input id="registration-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" placeholder="you@example.com" class="@error('email') is-invalid @enderror" @error('email') aria-invalid="true" @enderror required>
                @error('email')
                    <p class="form-field__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="registration-mobile">Mobile number <span aria-hidden="true">*</span></label>
                <input id="registration-mobile" name="mobile" type="tel" inputmode="tel" value="{{ old('mobile') }}" autocomplete="tel" maxlength="30" data-validate-type="phone" placeholder="+91 90000 00000" class="@error('mobile') is-invalid @enderror" @error('mobile') aria-invalid="true" @enderror required>
                @error('mobile')
                    <p class="form-field__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field form-field--full">
                <label for="registration-designation">Current designation and organization</label>
                <textarea id="registration-designation" name="designation" rows="3" maxlength="500" placeholder="Role, company or hospital name (optional)" class="@error('designation') is-invalid @enderror" @error('designation') aria-invalid="true" @enderror>{{ old('designation') }}</textarea>
                @error('designation')
                    <p class="form-field__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field form-field--full">
                <label for="registration-address">Address <span aria-hidden="true">*</span></label>
                <textarea id="registration-address" name="address" rows="4" autocomplete="street-address" minlength="4" maxlength="1000" placeholder="Enter your current residential address" class="@error('address') is-invalid @enderror" @error('address') aria-invalid="true" @enderror required>{{ old('address') }}</textarea>
                @error('address')
                    <p class="form-field__error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <button class="button button--primary" type="submit">Submit Registration</button>
        </div>
    </form>
</section>
