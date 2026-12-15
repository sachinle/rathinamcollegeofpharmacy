<?php

namespace Tests\Feature;

use App\Mail\CollegeFormSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class CollegeFormSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_enquiries_are_emailed_to_the_college(): void
    {
        Mail::fake();
        config(['mail.default' => 'smtp']);

        $this->from(route('pages.show', 'contact-us'))
            ->post(route('contact.submit'), [
                'name' => 'A Pharmacy Applicant',
                'email' => 'applicant@example.com',
                'phone' => '+91 90000 00000',
                'subject' => 'B. Pharmacy admission',
                'message' => 'Please share admission details.',
            ])
            ->assertRedirect(route('pages.show', 'contact-us'))
            ->assertSessionHas('form_success');

        Mail::assertSent(
            CollegeFormSubmission::class,
            fn (CollegeFormSubmission $mail): bool => $mail->formType === 'Contact enquiry'
                && $mail->hasTo('admission@rathinam.in')
                && $mail->fields['Email'] === 'applicant@example.com',
        );

        $this->assertDatabaseHas('form_submissions', [
            'form_type' => 'contact',
            'recipient_email' => 'admission@rathinam.in',
            'email' => 'applicant@example.com',
            'mail_status' => 'sent',
        ]);
    }

    public function test_alumni_registration_is_emailed_to_the_college(): void
    {
        Mail::fake();
        config(['mail.default' => 'smtp']);

        $this->from(route('pages.show', 'registration-form-5'))
            ->post(route('alumni.registration.submit'), [
                'name' => 'Former Student',
                'enrollment_number' => 'RPH-2023-001',
                'batch' => '2023',
                'year_of_leaving' => '2027',
                'email' => 'alumni@example.com',
                'mobile' => '+91 90000 00000',
                'designation' => 'Pharmacist',
                'address' => 'Coimbatore',
            ])
            ->assertRedirect(route('pages.show', 'registration-form-5'))
            ->assertSessionHas('form_success');

        Mail::assertSent(
            CollegeFormSubmission::class,
            fn (CollegeFormSubmission $mail): bool => $mail->formType === 'Alumni registration'
                && $mail->hasTo('principal.rph@rathinam.in')
                && $mail->fields['Enrollment number'] === 'RPH-2023-001',
        );

        $this->assertDatabaseHas('form_submissions', [
            'form_type' => 'alumni_registration',
            'recipient_email' => 'principal.rph@rathinam.in',
            'enrollment_number' => 'RPH-2023-001',
            'mail_status' => 'sent',
        ]);
    }

    public function test_alumni_feedback_is_emailed_to_the_college(): void
    {
        Mail::fake();
        config(['mail.default' => 'smtp']);

        $this->from(route('pages.show', 'feedback-form'))
            ->post(route('alumni.feedback.submit'), [
                'name' => 'Former Student',
                'enrollment_number' => 'RPH-2023-001',
                'batch' => '2023',
                'year_of_leaving' => '2027',
                'email' => 'alumni@example.com',
                'mobile' => '+91 90000 00000',
                'address' => 'Coimbatore',
                'suggestions' => 'More opportunities for industry visits.',
            ])
            ->assertRedirect(route('pages.show', 'feedback-form'))
            ->assertSessionHas('form_success');

        Mail::assertSent(
            CollegeFormSubmission::class,
            fn (CollegeFormSubmission $mail): bool => $mail->formType === 'Alumni feedback'
                && $mail->hasTo('principal.rph@rathinam.in')
                && $mail->fields['Suggestions'] === 'More opportunities for industry visits.',
        );

        $this->assertDatabaseHas('form_submissions', [
            'form_type' => 'alumni_feedback',
            'recipient_email' => 'principal.rph@rathinam.in',
            'email' => 'alumni@example.com',
            'mail_status' => 'sent',
        ]);
    }

    public function test_invalid_contact_enquiries_are_not_emailed(): void
    {
        Mail::fake();
        config(['mail.default' => 'smtp']);

        $this->from(route('pages.show', 'contact-us'))
            ->post(route('contact.submit'), [
                'name' => '',
                'email' => 'not-an-email',
                'subject' => '',
                'message' => '',
            ])
            ->assertRedirect(route('pages.show', 'contact-us'))
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        Mail::assertNothingSent();
    }

    public function test_alumni_registration_rejects_a_non_numeric_leaving_year(): void
    {
        Mail::fake();
        config(['mail.default' => 'smtp']);

        $this->from(route('pages.show', 'registration-form-5'))
            ->post(route('alumni.registration.submit'), [
                'name' => 'Former Student',
                'enrollment_number' => 'RPH-2023-001',
                'batch' => '2023',
                'year_of_leaving' => '20twenty',
                'email' => 'alumni@example.com',
                'mobile' => '+91 90000 00000',
                'address' => 'Coimbatore',
            ])
            ->assertRedirect(route('pages.show', 'registration-form-5'))
            ->assertSessionHasErrors(['year_of_leaving']);

        Mail::assertNothingSent();
    }

    public function test_delivery_failures_return_an_error_instead_of_a_success_message(): void
    {
        config(['mail.default' => 'smtp']);

        Mail::shouldReceive('to')
            ->once()
            ->with('admission@rathinam.in')
            ->andThrow(new TransportException('SMTP server is unavailable.'));

        $this->from(route('pages.show', 'contact-us'))
            ->post(route('contact.submit'), [
                'name' => 'A Pharmacy Applicant',
                'email' => 'applicant@example.com',
                'subject' => 'B. Pharmacy admission',
                'message' => 'Please share admission details.',
            ])
            ->assertRedirect(route('pages.show', 'contact-us'))
            ->assertSessionHas('form_error')
            ->assertSessionMissing('form_success');
    }

    public function test_form_submission_shows_an_error_when_email_is_not_configured(): void
    {
        Mail::fake();
        config(['mail.default' => 'log']);

        $this->from(route('pages.show', 'contact-us'))
            ->post(route('contact.submit'), [
                'name' => 'A Pharmacy Applicant',
                'email' => 'applicant@example.com',
                'subject' => 'B. Pharmacy admission',
                'message' => 'Please share admission details.',
            ])
            ->assertRedirect(route('pages.show', 'contact-us'))
            ->assertSessionHas('form_error')
            ->assertSessionMissing('form_success');

        Mail::assertNothingSent();
    }

    public function test_alumni_forms_render_their_local_laravel_submission_routes(): void
    {
        $this->get('/registration-form-5')
            ->assertOk()
            ->assertSee(route('alumni.registration.submit'), false)
            ->assertSee('name="enrollment_number"', false);

        $this->get('/feedback-form')
            ->assertOk()
            ->assertSee(route('alumni.feedback.submit'), false)
            ->assertSee('name="suggestions"', false);

        $this->get('/contact-us')
            ->assertOk()
            ->assertSee(route('contact.submit'), false)
            ->assertSee('name="message"', false);
    }
}
