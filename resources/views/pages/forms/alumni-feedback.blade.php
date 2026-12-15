<section class="college-form" aria-labelledby="alumni-feedback-title">
    <p class="eyebrow"><span></span> Help us improve</p>
    <h2 id="alumni-feedback-title">Alumni feedback</h2>
    <p class="college-form__intro">We value your experience. Share your feedback to help us improve the quality of education and student life.</p>

    @include('pages.forms.messages')

    <form class="submission-form" method="POST" action="{{ route('alumni.feedback.submit') }}" data-validate-form novalidate>
        @csrf

        <div class="submission-form__grid">
            <div class="form-field">
                <label for="feedback-name">Name <span aria-hidden="true">*</span></label>
                <input id="feedback-name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" minlength="2" maxlength="120" data-validate-type="name" placeholder="Enter your full name" class="@error('name') is-invalid @enderror" @error('name') aria-invalid="true" @enderror required>
                @error('name')
                    <p class="form-field__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="feedback-enrollment">Enrollment number <span aria-hidden="true">*</span></label>
                <input id="feedback-enrollment" name="enrollment_number" type="text" value="{{ old('enrollment_number') }}" minlength="3" maxlength="60" data-validate-type="enrollment" placeholder="e.g., RPH-2023-001" class="@error('enrollment_number') is-invalid @enderror" @error('enrollment_number') aria-invalid="true" @enderror required>
                @error('enrollment_number')
                    <p class="form-field__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="feedback-batch">Batch <span aria-hidden="true">*</span></label>
                <input id="feedback-batch" name="batch" type="text" value="{{ old('batch') }}" minlength="2" maxlength="60" placeholder="e.g., 2023–2027" class="@error('batch') is-invalid @enderror" @error('batch') aria-invalid="true" @enderror required>
                @error('batch')
                    <p class="form-field__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="feedback-year">Year of leaving <span aria-hidden="true">*</span></label>
                <input id="feedback-year" name="year_of_leaving" type="text" inputmode="numeric" pattern="[0-9]{4}" data-validate-type="year" value="{{ old('year_of_leaving') }}" maxlength="4" placeholder="e.g., 2027" class="@error('year_of_leaving') is-invalid @enderror" @error('year_of_leaving') aria-invalid="true" @enderror required>
                @error('year_of_leaving')
                    <p class="form-field__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="feedback-email">Email address <span aria-hidden="true">*</span></label>
                <input id="feedback-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" placeholder="you@example.com" class="@error('email') is-invalid @enderror" @error('email') aria-invalid="true" @enderror required>
                @error('email')
                    <p class="form-field__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="feedback-mobile">Mobile number <span aria-hidden="true">*</span></label>
                <input id="feedback-mobile" name="mobile" type="tel" inputmode="tel" value="{{ old('mobile') }}" autocomplete="tel" maxlength="30" data-validate-type="phone" placeholder="+91 90000 00000" class="@error('mobile') is-invalid @enderror" @error('mobile') aria-invalid="true" @enderror required>
                @error('mobile')
                    <p class="form-field__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field form-field--full">
                <label for="feedback-address">Address</label>
                <textarea id="feedback-address" name="address" rows="3" autocomplete="street-address" minlength="4" maxlength="1000" placeholder="Enter your address (optional)" class="@error('address') is-invalid @enderror" @error('address') aria-invalid="true" @enderror>{{ old('address') }}</textarea>
                @error('address')
                    <p class="form-field__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field form-field--full">
                <label for="feedback-suggestions">Your suggestions <span aria-hidden="true">*</span></label>
                <textarea id="feedback-suggestions" name="suggestions" rows="6" minlength="10" maxlength="5000" placeholder="Share your feedback or suggestions (at least 10 characters)..." class="@error('suggestions') is-invalid @enderror" @error('suggestions') aria-invalid="true" @enderror required>{{ old('suggestions') }}</textarea>
                @error('suggestions')
                    <p class="form-field__error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <button class="button button--primary" type="submit">Submit Feedback</button>
        </div>
    </form>
</section>
