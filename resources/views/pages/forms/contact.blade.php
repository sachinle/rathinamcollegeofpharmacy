<section class="college-form" aria-labelledby="contact-form-title">
    <p class="eyebrow">Send us a message</p>
    <h2 id="contact-form-title">How can we help?</h2>
    <p class="college-form__intro">Share your question with our team and we’ll get back to you.</p>

    @include('pages.forms.messages')

    <form class="submission-form" method="POST" action="{{ route('contact.submit') }}" data-validate-form novalidate>
        @csrf

        <div class="submission-form__grid">
            <div class="form-field">
                <label for="contact-name">Your name <span aria-hidden="true">*</span></label>
                <input id="contact-name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" minlength="2" maxlength="120" data-validate-type="name" placeholder="Enter your full name" class="@error('name') is-invalid @enderror" @error('name') aria-invalid="true" @enderror required>
                @error('name')
                    <p class="form-field__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="contact-email">Email address <span aria-hidden="true">*</span></label>
                <input id="contact-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" placeholder="you@example.com" class="@error('email') is-invalid @enderror" @error('email') aria-invalid="true" @enderror required>
                @error('email')
                    <p class="form-field__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="contact-phone">Phone number</label>
                <input id="contact-phone" name="phone" type="tel" inputmode="tel" value="{{ old('phone') }}" autocomplete="tel" maxlength="30" data-validate-type="phone" placeholder="+91 90000 00000" class="@error('phone') is-invalid @enderror" @error('phone') aria-invalid="true" @enderror>
                @error('phone')
                    <p class="form-field__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="contact-subject">Subject <span aria-hidden="true">*</span></label>
                <input id="contact-subject" name="subject" type="text" value="{{ old('subject') }}" minlength="3" maxlength="180" placeholder="B. Pharmacy admission enquiry" class="@error('subject') is-invalid @enderror" @error('subject') aria-invalid="true" @enderror required>
                @error('subject')
                    <p class="form-field__error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field form-field--full">
                <label for="contact-message">Your message <span aria-hidden="true">*</span></label>
                <textarea id="contact-message" name="message" rows="6" minlength="10" maxlength="5000" placeholder="Tell us how we can assist you (at least 10 characters)..." class="@error('message') is-invalid @enderror" @error('message') aria-invalid="true" @enderror required>{{ old('message') }}</textarea>
                @error('message')
                    <p class="form-field__error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <button class="button button--primary" type="submit">Send Message</button>
        </div>
    </form>
</section>
